<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use App\Models\EquipmentCategory;
use App\Models\EquipmentDocument;
use App\Models\EquipmentImage;
use App\Models\EquipmentPricing;
use App\Models\EquipmentSubCategory;
use App\Models\User;
use App\Services\AuditLogService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EquipmentManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = Equipment::with(['category', 'subCategory', 'primaryImage', 'pricing', 'owner']);

        if ($request->filled('q')) {
            $q = $request->get('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('equipment_code', 'like', "%{$q}%")
                    ->orWhere('brand', 'like', "%{$q}%")
                    ->orWhere('registration_number', 'like', "%{$q}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->get('category_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        $equipmentList = $query->latest()->paginate(10)->withQueryString();
        $categories = EquipmentCategory::where('is_active', true)->get();

        return view('admin.equipment.index', compact('equipmentList', 'categories'));
    }

    public function create()
    {
        $categories = EquipmentCategory::with('subCategories')->where('is_active', true)->get();
        $owners = User::where('role', 'owner')->get();

        return view('admin.equipment.create', compact('categories', 'owners'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'equipment_code' => ['required', 'string', 'max:50', 'unique:equipment,equipment_code'],
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:equipment_categories,id'],
            'sub_category_id' => ['nullable', 'exists:equipment_sub_categories,id'],
            'brand' => ['required', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'manufacturing_year' => ['required', 'integer', 'min:1990', 'max:' . (date('Y') + 1)],
            'registration_number' => ['nullable', 'string', 'max:50'],
            'serial_number' => ['nullable', 'string', 'max:100'],
            'engine_number' => ['nullable', 'string', 'max:100'],
            'chassis_number' => ['nullable', 'string', 'max:100'],
            'fuel_type' => ['required', 'string'],
            'hp_power' => ['nullable', 'integer', 'min:1'],
            'capacity' => ['nullable', 'string', 'max:100'],
            'weight' => ['nullable', 'string', 'max:100'],
            'meter_reading' => ['nullable', 'numeric', 'min:0'],
            'purchase_price' => ['nullable', 'numeric', 'min:0'],
            'current_value' => ['nullable', 'numeric', 'min:0'],
            'owner_type' => ['required', 'in:platform,customer_owned'],
            'owner_id' => ['nullable', 'exists:users,id'],
            'status' => ['required', 'in:available,reserved,booked,on_rent,maintenance,service,damaged,under_repair,unavailable,retired'],
            'current_location_name' => ['required', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'description' => ['required', 'string', 'max:5000'],
            'is_featured' => ['nullable', 'boolean'],
            'is_verified' => ['nullable', 'boolean'],
            'image_url' => ['nullable', 'url'],

            // Pricing fields
            'daily_rate' => ['required', 'numeric', 'min:50'],
            'hourly_rate' => ['nullable', 'numeric', 'min:10'],
            'half_day_rate' => ['nullable', 'numeric', 'min:30'],
            'weekly_rate' => ['nullable', 'numeric', 'min:100'],
            'monthly_rate' => ['nullable', 'numeric', 'min:500'],
            'security_deposit' => ['nullable', 'numeric', 'min:0'],
            'delivery_base_charge' => ['nullable', 'numeric', 'min:0'],
            'delivery_per_km_charge' => ['nullable', 'numeric', 'min:0'],
            'operator_daily_charge' => ['nullable', 'numeric', 'min:0'],
            'tax_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        $equipment = DB::transaction(function () use ($data) {
            $slug = Str::slug($data['name'] . '-' . Str::random(5));

            $eq = Equipment::create([
                'equipment_code' => $data['equipment_code'],
                'name' => $data['name'],
                'slug' => $slug,
                'category_id' => $data['category_id'],
                'sub_category_id' => $data['sub_category_id'] ?? null,
                'brand' => $data['brand'],
                'model' => $data['model'] ?? null,
                'manufacturing_year' => $data['manufacturing_year'],
                'registration_number' => $data['registration_number'] ?? null,
                'serial_number' => $data['serial_number'] ?? null,
                'engine_number' => $data['engine_number'] ?? null,
                'chassis_number' => $data['chassis_number'] ?? null,
                'fuel_type' => $data['fuel_type'],
                'hp_power' => $data['hp_power'] ?? 45,
                'capacity' => $data['capacity'] ?? null,
                'weight' => $data['weight'] ?? null,
                'meter_reading' => $data['meter_reading'] ?? 0.00,
                'purchase_price' => $data['purchase_price'] ?? null,
                'current_value' => $data['current_value'] ?? null,
                'owner_type' => $data['owner_type'],
                'owner_id' => $data['owner_type'] === 'customer_owned' ? $data['owner_id'] : null,
                'status' => $data['status'],
                'current_location_name' => $data['current_location_name'],
                'latitude' => $data['latitude'] ?? 12.5218,
                'longitude' => $data['longitude'] ?? 76.8951,
                'description' => $data['description'],
                'is_featured' => !empty($data['is_featured']),
                'is_verified' => !empty($data['is_verified']),
            ]);

            // Primary Image
            EquipmentImage::create([
                'equipment_id' => $eq->id,
                'image_path' => $data['image_url'] ?? 'https://images.unsplash.com/photo-1592982537447-7440770cbfc9?w=800&auto=format&fit=crop&q=80',
                'is_primary' => true,
                'sort_order' => 1,
            ]);

            // Pricing Rules
            EquipmentPricing::create([
                'equipment_id' => $eq->id,
                'daily_rate' => $data['daily_rate'],
                'hourly_rate' => $data['hourly_rate'] ?? ($data['daily_rate'] / 8),
                'half_day_rate' => $data['half_day_rate'] ?? ($data['daily_rate'] * 0.6),
                'weekly_rate' => $data['weekly_rate'] ?? ($data['daily_rate'] * 6),
                'monthly_rate' => $data['monthly_rate'] ?? ($data['daily_rate'] * 22),
                'security_deposit' => $data['security_deposit'] ?? 5000,
                'delivery_base_charge' => $data['delivery_base_charge'] ?? 500,
                'delivery_per_km_charge' => $data['delivery_per_km_charge'] ?? 25,
                'operator_daily_charge' => $data['operator_daily_charge'] ?? 800,
                'tax_percentage' => $data['tax_percentage'] ?? 18.00,
                'is_active' => true,
            ]);

            AuditLogService::log('created', 'equipment', $eq->id);

            return $eq;
        });

        return redirect()->route('admin.equipment.index')
            ->with('success', "Equipment {$equipment->name} created successfully!");
    }

    public function edit($id)
    {
        $equipment = Equipment::with(['pricing', 'primaryImage', 'images', 'documents'])->findOrFail($id);
        $categories = EquipmentCategory::with('subCategories')->where('is_active', true)->get();
        $owners = User::where('role', 'owner')->get();

        return view('admin.equipment.edit', compact('equipment', 'categories', 'owners'));
    }

    public function update(Request $request, $id)
    {
        $equipment = Equipment::with('pricing')->findOrFail($id);

        $data = $request->validate([
            'equipment_code' => ['required', 'string', 'max:50', 'unique:equipment,equipment_code,' . $equipment->id],
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:equipment_categories,id'],
            'sub_category_id' => ['nullable', 'exists:equipment_sub_categories,id'],
            'brand' => ['required', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'manufacturing_year' => ['required', 'integer', 'min:1990', 'max:' . (date('Y') + 1)],
            'registration_number' => ['nullable', 'string', 'max:50'],
            'serial_number' => ['nullable', 'string', 'max:100'],
            'fuel_type' => ['required', 'string'],
            'hp_power' => ['nullable', 'integer', 'min:1'],
            'status' => ['required', 'in:available,reserved,booked,on_rent,maintenance,service,damaged,under_repair,unavailable,retired'],
            'current_location_name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'is_featured' => ['nullable', 'boolean'],
            'is_verified' => ['nullable', 'boolean'],

            // Pricing fields
            'daily_rate' => ['required', 'numeric', 'min:50'],
            'hourly_rate' => ['nullable', 'numeric', 'min:10'],
            'half_day_rate' => ['nullable', 'numeric', 'min:30'],
            'weekly_rate' => ['nullable', 'numeric', 'min:100'],
            'monthly_rate' => ['nullable', 'numeric', 'min:500'],
            'security_deposit' => ['nullable', 'numeric', 'min:0'],
            'delivery_base_charge' => ['nullable', 'numeric', 'min:0'],
            'delivery_per_km_charge' => ['nullable', 'numeric', 'min:0'],
            'operator_daily_charge' => ['nullable', 'numeric', 'min:0'],
        ]);

        $equipment->update([
            'equipment_code' => $data['equipment_code'],
            'name' => $data['name'],
            'category_id' => $data['category_id'],
            'sub_category_id' => $data['sub_category_id'] ?? null,
            'brand' => $data['brand'],
            'model' => $data['model'] ?? null,
            'manufacturing_year' => $data['manufacturing_year'],
            'registration_number' => $data['registration_number'] ?? null,
            'serial_number' => $data['serial_number'] ?? null,
            'fuel_type' => $data['fuel_type'],
            'hp_power' => $data['hp_power'] ?? 45,
            'status' => $data['status'],
            'current_location_name' => $data['current_location_name'],
            'description' => $data['description'],
            'is_featured' => !empty($data['is_featured']),
            'is_verified' => !empty($data['is_verified']),
        ]);

        if ($equipment->pricing) {
            $equipment->pricing->update([
                'daily_rate' => $data['daily_rate'],
                'hourly_rate' => $data['hourly_rate'] ?? ($data['daily_rate'] / 8),
                'half_day_rate' => $data['half_day_rate'] ?? ($data['daily_rate'] * 0.6),
                'weekly_rate' => $data['weekly_rate'] ?? ($data['daily_rate'] * 6),
                'monthly_rate' => $data['monthly_rate'] ?? ($data['daily_rate'] * 22),
                'security_deposit' => $data['security_deposit'] ?? 5000,
                'delivery_base_charge' => $data['delivery_base_charge'] ?? 500,
                'delivery_per_km_charge' => $data['delivery_per_km_charge'] ?? 25,
                'operator_daily_charge' => $data['operator_daily_charge'] ?? 800,
            ]);
        }

        AuditLogService::log('updated', 'equipment', $equipment->id);

        return redirect()->route('admin.equipment.index')
            ->with('success', "Equipment {$equipment->name} updated successfully!");
    }

    public function destroy($id)
    {
        $equipment = Equipment::findOrFail($id);
        $equipment->delete();

        AuditLogService::log('deleted', 'equipment', $id);

        return back()->with('success', 'Equipment moved to trash successfully.');
    }
}
