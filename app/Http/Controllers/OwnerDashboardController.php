<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Equipment;
use App\Models\EquipmentCategory;
use App\Models\EquipmentImage;
use App\Models\EquipmentOwnership;
use App\Models\EquipmentPricing;
use App\Models\Rental;
use App\Services\AuditLogService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OwnerDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $equipmentList = Equipment::with(['category', 'primaryImage', 'pricing'])
            ->where('owner_id', $user->id)
            ->latest()
            ->get();

        $pendingRequests = Booking::with(['equipment.primaryImage', 'customer'])
            ->where('owner_id', $user->id)
            ->where('booking_status', 'requested')
            ->latest()
            ->get();

        $activeRentals = Rental::with(['equipment.primaryImage', 'customer', 'booking'])
            ->where('owner_id', $user->id)
            ->where('status', 'active')
            ->get();

        $totalEarnings = Booking::where('owner_id', $user->id)
            ->whereIn('booking_status', ['confirmed', 'on_rent', 'completed'])
            ->sum('base_rental_amount');

        $fleetCount = $equipmentList->count();
        $rentedCount = $equipmentList->where('status', 'on_rent')->count();

        return view('owner.dashboard', compact('user', 'equipmentList', 'pendingRequests', 'activeRentals', 'totalEarnings', 'fleetCount', 'rentedCount'));
    }

    public function myEquipment()
    {
        $equipmentList = Equipment::with(['category', 'primaryImage', 'pricing', 'ownerships'])
            ->where('owner_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('owner.equipment', compact('equipmentList'));
    }

    public function createEquipment()
    {
        $categories = EquipmentCategory::with('subCategories')->where('is_active', true)->get();
        return view('owner.create_equipment', compact('categories'));
    }

    public function storeEquipment(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:equipment_categories,id'],
            'sub_category_id' => ['nullable', 'exists:equipment_sub_categories,id'],
            'brand' => ['required', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'manufacturing_year' => ['required', 'integer', 'min:1990', 'max:' . (date('Y') + 1)],
            'registration_number' => ['nullable', 'string', 'max:50'],
            'serial_number' => ['nullable', 'string', 'max:100'],
            'hp_power' => ['nullable', 'integer', 'min:1'],
            'fuel_type' => ['required', 'string'],
            'description' => ['required', 'string', 'max:3000'],
            'current_location_name' => ['required', 'string', 'max:255'],
            'image_url' => ['nullable', 'url'],
            'daily_rate' => ['required', 'numeric', 'min:100'],
            'hourly_rate' => ['nullable', 'numeric', 'min:50'],
            'security_deposit' => ['nullable', 'numeric', 'min:0'],
            'ownership_type' => ['required', 'in:rental,both,private'],
        ]);

        $user = Auth::user();

        $equipment = DB::transaction(function () use ($data, $user) {
            $code = 'EQ-OW-' . strtoupper(Str::random(6));
            $slug = Str::slug($data['name'] . '-' . Str::random(5));

            $eq = Equipment::create([
                'equipment_code' => $code,
                'name' => $data['name'],
                'slug' => $slug,
                'category_id' => $data['category_id'],
                'sub_category_id' => $data['sub_category_id'] ?? null,
                'brand' => $data['brand'],
                'model' => $data['model'] ?? null,
                'manufacturing_year' => $data['manufacturing_year'],
                'registration_number' => $data['registration_number'] ?? null,
                'serial_number' => $data['serial_number'] ?? null,
                'description' => $data['description'],
                'fuel_type' => $data['fuel_type'],
                'hp_power' => $data['hp_power'] ?? 40,
                'owner_type' => 'customer_owned',
                'owner_id' => $user->id,
                'status' => 'available',
                'current_location_name' => $data['current_location_name'],
                'latitude' => 12.5218,
                'longitude' => 76.8951,
                'is_verified' => true, // verified for platform listing
                'is_featured' => false,
            ]);

            // Primary Image
            EquipmentImage::create([
                'equipment_id' => $eq->id,
                'image_path' => $data['image_url'] ?? 'https://images.unsplash.com/photo-1592982537447-7440770cbfc9?w=800&auto=format&fit=crop&q=80',
                'is_primary' => true,
                'sort_order' => 1,
            ]);

            // Pricing
            EquipmentPricing::create([
                'equipment_id' => $eq->id,
                'daily_rate' => $data['daily_rate'],
                'hourly_rate' => $data['hourly_rate'] ?? ($data['daily_rate'] / 8),
                'half_day_rate' => $data['daily_rate'] * 0.6,
                'weekly_rate' => $data['daily_rate'] * 6,
                'monthly_rate' => $data['daily_rate'] * 22,
                'security_deposit' => $data['security_deposit'] ?? 5000,
                'delivery_base_charge' => 400,
                'delivery_per_km_charge' => 20,
                'pickup_base_charge' => 300,
                'operator_daily_charge' => 700,
                'tax_percentage' => 18.00,
                'is_active' => true,
            ]);

            // Ownership Record
            EquipmentOwnership::create([
                'equipment_id' => $eq->id,
                'user_id' => $user->id,
                'ownership_type' => $data['ownership_type'],
                'purchase_date' => Carbon::now()->subMonths(12),
                'verification_status' => 'verified',
                'verified_at' => Carbon::now(),
            ]);

            AuditLogService::log('created', 'equipment', $eq->id, null, ['owner_id' => $user->id]);

            return $eq;
        });

        return redirect()->route('owner.equipment')
            ->with('success', 'Equipment registered and listed successfully!');
    }

    public function requests()
    {
        $requests = Booking::with(['equipment.primaryImage', 'customer'])
            ->where('owner_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('owner.requests', compact('requests'));
    }

    public function approveRequest($id)
    {
        $booking = Booking::where('owner_id', Auth::id())->findOrFail($id);
        $booking->update([
            'booking_status' => 'approved',
            'approved_at' => Carbon::now(),
        ]);

        AuditLogService::log('approved_by_owner', 'bookings', $booking->id);

        return back()->with('success', 'Booking request approved successfully!');
    }

    public function rejectRequest(Request $request, $id)
    {
        $booking = Booking::where('owner_id', Auth::id())->findOrFail($id);
        $booking->update([
            'booking_status' => 'rejected',
            'cancellation_reason' => $request->get('reason', 'Rejected by equipment owner.'),
            'cancelled_at' => Carbon::now(),
        ]);

        AuditLogService::log('rejected_by_owner', 'bookings', $booking->id);

        return back()->with('success', 'Booking request rejected.');
    }
}
