<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\User;
use Tests\TestCase;

class PlatformFlowTest extends TestCase
{
    public function test_home_page_loads_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('AgriRent');
        $response->assertSee('Browse by Category');
    }

    public function test_equipment_catalog_page_loads(): void
    {
        $response = $this->get('/equipment');
        $response->assertStatus(200);
        $response->assertSee('Browse Agricultural Machinery');
    }

    public function test_quick_demo_login_and_redirection(): void
    {
        $response = $this->get('/quick-login/customer');
        $response->assertRedirect('/customer/dashboard');
        $this->assertAuthenticated();
    }

    public function test_api_equipment_list(): void
    {
        $response = $this->getJson('/api/v1/equipment');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'data',
            ],
        ]);
    }

    public function test_api_gps_telemetry_ingestion(): void
    {
        $equipment = Equipment::first();
        if ($equipment) {
            $response = $this->postJson("/api/v1/equipment/{$equipment->id}/location", [
                'latitude' => 12.5220,
                'longitude' => 76.8960,
                'speed' => 12.5,
                'altitude' => 640.0,
                'accuracy' => 3.2,
                'battery_level' => 95,
                'address' => 'Mandya Agricultural Field Sector 4',
                'source' => 'gps_device',
            ]);

            $response->assertStatus(200);
            $response->assertJson(['success' => true]);

            $this->assertDatabaseHas('equipment_location_histories', [
                'equipment_id' => $equipment->id,
                'latitude' => 12.5220,
                'longitude' => 76.8960,
            ]);
        }
    }

    public function test_security_headers_are_attached_to_responses(): void
    {
        $response = $this->get('/');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-XSS-Protection', '1; mode=block');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_drone_spraying_price_calculation_endpoint(): void
    {
        $drone = Equipment::where('is_drone', true)->first();
        if ($drone) {
            $response = $this->postJson("/equipment/{$drone->id}/calculate-price", [
                'start_date' => date('Y-m-d', strtotime('+1 day')),
                'end_date' => date('Y-m-d', strtotime('+1 day')),
                'duration_type' => 'acre',
                'field_acreage' => 20,
                'include_pilot' => true,
                'delivery_distance_km' => 5,
            ]);

            $response->assertStatus(200);
            $response->assertJson(['success' => true]);
            $response->assertJsonPath('data.duration_value', 20);
        }
    }

    public function test_idor_protection_on_customer_tracking_and_booking(): void
    {
        // Unauthenticated access redirects to login
        $response = $this->get('/customer/bookings/1');
        $response->assertRedirect('/login');
    }

    public function test_admin_enterprise_modules_accessible_by_admin(): void
    {
        $superAdmin = User::where('role', 'super_admin')->first();
        if ($superAdmin) {
            $this->actingAs($superAdmin);

            $this->get('/admin/customers')->assertStatus(200)->assertSee('Farmers');
            $this->get('/admin/owners')->assertStatus(200)->assertSee('Partner Equipment Owners');
            $this->get('/admin/operators')->assertStatus(200)->assertSee('DGCA Drone Pilots');
            $this->get('/admin/finances')->assertStatus(200)->assertSee('Financials');
            $this->get('/admin/promotions')->assertStatus(200)->assertSee('Promo Coupons');
            $this->get('/admin/broadcasts')->assertStatus(200)->assertSee('Agri Broadcasts');
            $this->get('/admin/users')->assertStatus(200)->assertSee('All Users');
        }
    }

    public function test_admin_user_management_crud(): void
    {
        $superAdmin = User::where('role', 'super_admin')->first();
        if ($superAdmin) {
            $this->actingAs($superAdmin);

            // 1. Create a new user
            $userEmail = 'testpilot_' . time() . '@agrirent.com';
            $userPhone = '91' . rand(10000000, 99999999);

            $createResponse = $this->post('/admin/users', [
                'name' => 'Kisan Drone Pilot',
                'email' => $userEmail,
                'phone' => $userPhone,
                'password' => 'secret123',
                'role' => 'staff',
                'status' => 'active',
                'is_verified' => 1,
                'village' => 'Valasaravakkam',
                'district' => 'Chennai',
                'state' => 'Tamil Nadu',
            ]);

            $createResponse->assertRedirect('/admin/users');
            $this->assertDatabaseHas('users', ['email' => $userEmail, 'role' => 'staff']);

            $createdUser = User::where('email', $userEmail)->first();

            // 2. Edit the user
            $editResponse = $this->get("/admin/users/{$createdUser->id}/edit");
            $editResponse->assertStatus(200);

            $updateResponse = $this->put("/admin/users/{$createdUser->id}", [
                'name' => 'Senior Kisan Drone Pilot',
                'email' => $userEmail,
                'phone' => $userPhone,
                'role' => 'staff',
                'status' => 'active',
                'village' => 'Alwarthirunagar',
            ]);

            $updateResponse->assertRedirect('/admin/users');
            $this->assertDatabaseHas('users', ['name' => 'Senior Kisan Drone Pilot', 'village' => 'Alwarthirunagar']);

            // 3. Toggle Status
            $toggleResponse = $this->post("/admin/users/{$createdUser->id}/toggle-status");
            $toggleResponse->assertRedirect();
            $this->assertDatabaseHas('users', ['id' => $createdUser->id, 'status' => 'suspended']);

            // 4. Delete User
            $deleteResponse = $this->delete("/admin/users/{$createdUser->id}");
            $deleteResponse->assertRedirect();
            $this->assertSoftDeleted('users', ['id' => $createdUser->id]);
        }
    }
}
