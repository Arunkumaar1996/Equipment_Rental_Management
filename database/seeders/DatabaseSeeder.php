<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Booking;
use App\Models\Equipment;
use App\Models\EquipmentCategory;
use App\Models\EquipmentDocument;
use App\Models\EquipmentImage;
use App\Models\EquipmentLocationHistory;
use App\Models\EquipmentOwnership;
use App\Models\EquipmentPricing;
use App\Models\EquipmentSubCategory;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\MaintenanceRecord;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\RentalContract;
use App\Models\RentalInspection;
use App\Models\Review;
use App\Models\ServiceRecord;
use App\Models\SparePart;
use App\Models\SparePartTransaction;
use App\Models\SupportTicket;
use App\Models\SupportTicketMessage;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users
        $admin = User::create([
            'name' => 'System Administrator',
            'email' => 'admin@agrirent.com',
            'phone' => '+91 9876543210',
            'role' => 'super_admin',
            'status' => 'active',
            'is_verified' => true,
            'email_verified_at' => now(),
            'phone_verified_at' => now(),
            'password' => Hash::make('password'),
            'address' => 'Agri Hub, NH-44',
            'district' => 'Bengaluru Rural',
            'state' => 'Karnataka',
            'pincode' => '562110',
        ]);

        $owner = User::create([
            'name' => 'Ramesh Agro Farm Equipment',
            'email' => 'owner@agrirent.com',
            'phone' => '+91 9845012345',
            'role' => 'owner',
            'status' => 'active',
            'is_verified' => true,
            'email_verified_at' => now(),
            'phone_verified_at' => now(),
            'password' => Hash::make('password'),
            'address' => 'Plot 12, Mandya Farm Zone',
            'village' => 'Ganjam',
            'taluk' => 'Srirangapatna',
            'district' => 'Mandya',
            'state' => 'Karnataka',
            'pincode' => '571438',
        ]);

        $customer = User::create([
            'name' => 'Kisan Kumar (Farmer)',
            'email' => 'customer@agrirent.com',
            'phone' => '+91 9123456789',
            'role' => 'customer',
            'status' => 'active',
            'is_verified' => true,
            'email_verified_at' => now(),
            'phone_verified_at' => now(),
            'password' => Hash::make('password'),
            'address' => 'Green Acres Farm, Village Road',
            'village' => 'Kanakapura',
            'taluk' => 'Ramanagara',
            'district' => 'Ramanagara',
            'state' => 'Karnataka',
            'pincode' => '562117',
        ]);

        $staff = User::create([
            'name' => 'Vijay Singh (Field Operator)',
            'email' => 'staff@agrirent.com',
            'phone' => '+91 9988776655',
            'role' => 'staff',
            'status' => 'active',
            'is_verified' => true,
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'district' => 'Bengaluru Urban',
            'state' => 'Karnataka',
            'pincode' => '560001',
        ]);

        // 2. Equipment Categories & Sub Categories
        $categoriesData = [
            [
                'name' => 'Tractors & Power Tillers',
                'slug' => 'tractors-power-tillers',
                'icon' => 'fa-tractor',
                'description' => 'Heavy-duty 2WD and 4WD tractors, mini tractors, and multi-purpose power tillers.',
                'image' => 'https://images.unsplash.com/photo-1592982537447-7440770cbfc9?w=800&auto=format&fit=crop&q=80',
                'subs' => ['Utility Tractors (40-60 HP)', 'Heavy Duty 4WD (65+ HP)', 'Compact & Orchard Tractors', 'Rotary Power Tillers'],
            ],
            [
                'name' => 'Harvesting & Threshing',
                'slug' => 'harvesting-threshing',
                'icon' => 'fa-wheat-awn',
                'description' => 'Combine harvesters, paddy reapers, maize shellers, and multi-crop threshing machines.',
                'image' => 'https://images.unsplash.com/photo-1586771107445-d3ca888129ff?w=800&auto=format&fit=crop&q=80',
                'subs' => ['Track Combine Harvesters', 'Wheel Harvesters', 'Multi-Crop Threshers', 'Grain Shellers'],
            ],
            [
                'name' => 'Land Prep & Tillage Implements',
                'slug' => 'land-prep-tillage',
                'icon' => 'fa-mountain-sun',
                'description' => 'Rotavators, disc harrows, mouldboard ploughs, laser land levelers, and subsoilers.',
                'image' => 'https://images.unsplash.com/photo-1574943320219-553eb213f72d?w=800&auto=format&fit=crop&q=80',
                'subs' => ['Rotavators & Rotary Tillers', 'Hydraulic MB Ploughs', 'Laser Land Levelers', 'Disc Harrows'],
            ],
            [
                'name' => 'Planting & Sowing Machinery',
                'slug' => 'planting-sowing',
                'icon' => 'fa-seedling',
                'description' => 'Paddy transplanters, automatic seed drills, potato planters, and fertilizer spreaders.',
                'image' => 'https://images.unsplash.com/photo-1500937386664-56d1dfef3854?w=800&auto=format&fit=crop&q=80',
                'subs' => ['Automatic Seed Drills', 'Paddy Transplanters', 'Precision Planters'],
            ],
            [
                'name' => 'Agri Drones & Smart Spraying',
                'slug' => 'drones-spraying',
                'icon' => 'fa-helicopter',
                'description' => 'Precision agricultural spraying drones, boom sprayers, mist blowers, and orchard sprayers.',
                'image' => 'https://images.unsplash.com/photo-1508614589041-895b88991e3e?w=800&auto=format&fit=crop&q=80',
                'subs' => ['Agricultural Spraying Drones (20L-40L)', 'Tractor-Mounted Boom Sprayers', 'High-Pressure Mist Blowers'],
            ],
            [
                'name' => 'Excavation & Haulage',
                'slug' => 'excavation-haulage',
                'icon' => 'fa-truck-front',
                'description' => 'Mini excavators, backhoe loaders, hydraulic tipping trailers, and post hole diggers.',
                'image' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?w=800&auto=format&fit=crop&q=80',
                'subs' => ['Mini Excavators', 'Backhoe Loaders', 'Hydraulic Tipping Trailers', 'Post Hole Diggers / Earth Augers'],
            ],
        ];

        $subCategoryMap = [];
        foreach ($categoriesData as $catData) {
            $cat = EquipmentCategory::create([
                'name' => $catData['name'],
                'slug' => $catData['slug'],
                'icon' => $catData['icon'],
                'description' => $catData['description'],
                'image' => $catData['image'],
                'is_active' => true,
            ]);

            foreach ($catData['subs'] as $subName) {
                $sub = EquipmentSubCategory::create([
                    'category_id' => $cat->id,
                    'name' => $subName,
                    'slug' => Str::slug($subName),
                    'description' => "Category for $subName",
                    'is_active' => true,
                ]);
                $subCategoryMap[$subName] = $sub->id;
            }
        }

        // 3. Equipment Fleet List
        $fleet = [
            [
                'name' => 'John Deere 5310 4WD Heavy Duty Tractor',
                'slug' => 'john-deere-5310-4wd-heavy-duty-tractor',
                'code' => 'EQ-JD-5310',
                'category_id' => 1,
                'sub_category_id' => $subCategoryMap['Utility Tractors (40-60 HP)'] ?? 1,
                'brand' => 'John Deere',
                'model' => '5310 GearPro 4WD',
                'year' => 2024,
                'reg_no' => 'KA-05-AG-4412',
                'serial_no' => 'JD5310IN2024887',
                'fuel' => 'Diesel',
                'hp' => 55,
                'capacity' => '2000 kg Lift Capacity',
                'weight' => '2210 kg',
                'meter' => 320.5,
                'price' => 1050000.00,
                'owner_type' => 'platform',
                'owner_id' => null,
                'status' => 'available',
                'location' => 'Mandya Agricultural Hub, Mandya, Karnataka',
                'lat' => 12.5218,
                'lng' => 76.8951,
                'featured' => true,
                'desc' => 'High-power 55 HP John Deere 5310 4WD tractor equipped with power steering, dual clutch, reverse PTO, and advanced hydraulics. Ideal for heavy rotavator operations, deep ploughing, and long-distance haulage.',
                'image' => 'https://images.unsplash.com/photo-1592982537447-7440770cbfc9?w=800&auto=format&fit=crop&q=80',
                'rates' => ['hour' => 850, 'half' => 3200, 'day' => 4800, 'week' => 28000, 'month' => 95000, 'deposit' => 15000, 'del_base' => 500, 'del_km' => 25, 'operator' => 800],
            ],
            [
                'name' => 'Mahindra 575 DI Sarpanch 2WD Tractor',
                'slug' => 'mahindra-575-di-sarpanch-2wd-tractor',
                'code' => 'EQ-MH-575',
                'category_id' => 1,
                'sub_category_id' => $subCategoryMap['Utility Tractors (40-60 HP)'] ?? 1,
                'brand' => 'Mahindra',
                'model' => '575 DI Sarpanch',
                'year' => 2023,
                'reg_no' => 'KA-11-TB-9021',
                'serial_no' => 'MH575SARP202311',
                'fuel' => 'Diesel',
                'hp' => 45,
                'capacity' => '1600 kg Lift Capacity',
                'weight' => '1860 kg',
                'meter' => 540.0,
                'price' => 780000.00,
                'owner_type' => 'customer_owned',
                'owner_id' => $owner->id,
                'status' => 'available',
                'location' => 'Srirangapatna Farm Base, Mandya',
                'lat' => 12.4226,
                'lng' => 76.6834,
                'featured' => true,
                'desc' => 'Reliable fuel-efficient 45 HP Mahindra 575 DI tractor. Highly recommended for cultivator work, seed drill operations, threshing, and general farm trolley transport.',
                'image' => 'https://images.unsplash.com/photo-1589923188900-85dae523342b?w=800&auto=format&fit=crop&q=80',
                'rates' => ['hour' => 700, 'half' => 2600, 'day' => 3800, 'week' => 22000, 'month' => 75000, 'deposit' => 10000, 'del_base' => 400, 'del_km' => 20, 'operator' => 700],
            ],
            [
                'name' => 'Claas Crop Tiger 30 Multi-Crop Combine Harvester',
                'slug' => 'claas-crop-tiger-30-multi-crop-combine-harvester',
                'code' => 'EQ-CL-CT30',
                'category_id' => 2,
                'sub_category_id' => $subCategoryMap['Track Combine Harvesters'] ?? 2,
                'brand' => 'Claas',
                'model' => 'Crop Tiger 30 Terra Trac',
                'year' => 2024,
                'reg_no' => 'KA-04-HV-1002',
                'serial_no' => 'CLAAST30IND876',
                'fuel' => 'Diesel',
                'hp' => 76,
                'capacity' => '1200 Litres Grain Tank',
                'weight' => '4800 kg',
                'meter' => 180.0,
                'price' => 2850000.00,
                'owner_type' => 'platform',
                'owner_id' => null,
                'status' => 'available',
                'location' => 'Kanakapura Agri Depot, Ramanagara',
                'lat' => 12.5463,
                'lng' => 77.4198,
                'featured' => true,
                'desc' => 'Compact rubber track combine harvester designed specifically for wet paddy, wheat, soybean, and mustard fields. Delivers ultra-clean grain sample with minimal losses.',
                'image' => 'https://images.unsplash.com/photo-1586771107445-d3ca888129ff?w=800&auto=format&fit=crop&q=80',
                'rates' => ['hour' => 2200, 'half' => 8500, 'day' => 14500, 'week' => 85000, 'month' => 290000, 'deposit' => 30000, 'del_base' => 1500, 'del_km' => 45, 'operator' => 1200],
            ],
            [
                'name' => 'DJI Agras T40 Smart Precision Spraying Drone',
                'slug' => 'dji-agras-t40-smart-precision-spraying-drone',
                'code' => 'EQ-DR-T40',
                'category_id' => 5,
                'sub_category_id' => $subCategoryMap['Agricultural Spraying Drones (20L-40L)'] ?? 5,
                'brand' => 'DJI Agriculture',
                'model' => 'Agras T40 Flagship',
                'year' => 2024,
                'reg_no' => 'UIN-DRN-2024-88',
                'serial_no' => 'DJIT40IND9981',
                'fuel' => 'Electric',
                'hp' => 12,
                'capacity' => '40L Liquid Spray / 50kg Granule Spreading',
                'weight' => '38 kg (dry)',
                'meter' => 95.0,
                'price' => 1250000.00,
                'owner_type' => 'platform',
                'owner_id' => null,
                'status' => 'available',
                'location' => 'Agri Drone Centre, Ramanagara Hub',
                'lat' => 12.7214,
                'lng' => 77.2811,
                'featured' => true,
                'desc' => 'Flagship smart spraying drone equipped with Coaxial Twin Rotor, Active Phased Array 360° Omnidirectional Radar, Binocular Vision, and Dual Atomized Centrifugal Spray Nozzles. Covers up to 40 acres/hour of precision pesticide, micronutrient, or Nano Urea liquid fertilizer spray with RTK centimeter precision.',
                'image' => 'https://images.unsplash.com/photo-1508614589041-895b88991e3e?w=800&auto=format&fit=crop&q=80',
                'is_drone' => true,
                'spray_tank' => 40.0,
                'spray_width' => 11.0,
                'spray_rate' => 40.0,
                'nozzle_type' => 'Dual Atomized Centrifugal (50-500 μm droplet)',
                'radar' => true,
                'rates' => ['hour' => 1500, 'per_acre' => 450, 'half' => 5500, 'day' => 8500, 'week' => 48000, 'month' => 160000, 'deposit' => 10000, 'del_base' => 400, 'del_km' => 15, 'operator' => 1000, 'pilot_acre' => 60],
            ],
            [
                'name' => 'IoTechWorld Agribot Pro DGCA Certified Drone',
                'slug' => 'iotechworld-agribot-pro-dgca-certified-drone',
                'code' => 'EQ-DR-AGRIBOT',
                'category_id' => 5,
                'sub_category_id' => $subCategoryMap['Agricultural Spraying Drones (20L-40L)'] ?? 5,
                'brand' => 'IoTechWorld',
                'model' => 'Agribot Pro 20L',
                'year' => 2024,
                'reg_no' => 'UIN-AGRI-BOT-2024',
                'serial_no' => 'IOTAGRIBOT202499',
                'fuel' => 'Electric',
                'hp' => 8,
                'capacity' => '20L Spray Tank Payload',
                'weight' => '24 kg',
                'meter' => 64.0,
                'price' => 850000.00,
                'owner_type' => 'customer_owned',
                'owner_id' => $owner->id,
                'status' => 'available',
                'location' => 'Mandya Agricultural Hub, Mandya',
                'lat' => 12.5225,
                'lng' => 76.8965,
                'featured' => true,
                'desc' => 'Government DGCA Type-Certified Kisan Drone designed for Indian agricultural conditions. Features multi-terrain terrain following radar, collision avoidance, and automated flight path planning. Highly suited for Paddy, Sugarcane, Cotton, Maize, and Arecanut plantations.',
                'image' => 'https://images.unsplash.com/photo-1527977966376-1c8408f9f108?w=800&auto=format&fit=crop&q=80',
                'is_drone' => true,
                'spray_tank' => 20.0,
                'spray_width' => 7.5,
                'spray_rate' => 25.0,
                'nozzle_type' => '4-Nozzle Pressure Fan & Micron Droplets',
                'radar' => true,
                'rates' => ['hour' => 1200, 'per_acre' => 380, 'half' => 4500, 'day' => 7000, 'week' => 38000, 'month' => 125000, 'deposit' => 8000, 'del_base' => 350, 'del_km' => 12, 'operator' => 800, 'pilot_acre' => 50],
            ],
            [
                'name' => 'Shaktiman Regular Light Rotavator 6 Feet',
                'slug' => 'shaktiman-regular-light-rotavator-6-feet',
                'code' => 'EQ-SK-RT6',
                'category_id' => 3,
                'sub_category_id' => $subCategoryMap['Rotavators & Rotary Tillers'] ?? 3,
                'brand' => 'Shaktiman',
                'model' => 'SRL-180 (48 Blades)',
                'year' => 2023,
                'reg_no' => 'IMP-SHAKTI-6FT',
                'serial_no' => 'SHKRT62023881',
                'fuel' => 'None',
                'hp' => 40,
                'capacity' => '6 Feet Working Width',
                'weight' => '420 kg',
                'meter' => 210.0,
                'price' => 135000.00,
                'owner_type' => 'customer_owned',
                'owner_id' => $owner->id,
                'status' => 'available',
                'location' => 'Srirangapatna Farm Base, Mandya',
                'lat' => 12.4230,
                'lng' => 76.6850,
                'featured' => false,
                'desc' => 'High-grade boron steel 48 L-type blades. Prepares fine seedbed in single pass with low tractor load and minimal fuel consumption.',
                'image' => 'https://images.unsplash.com/photo-1574943320219-553eb213f72d?w=800&auto=format&fit=crop&q=80',
                'rates' => ['hour' => 350, 'half' => 1200, 'day' => 1800, 'week' => 9500, 'month' => 28000, 'deposit' => 5000, 'del_base' => 300, 'del_km' => 15, 'operator' => 0],
            ],
            [
                'name' => 'JCB 3DX Plus Heavy Agri Excavator & Loader',
                'slug' => 'jcb-3dx-plus-heavy-agri-excavator-loader',
                'code' => 'EQ-JCB-3DXP',
                'category_id' => 6,
                'sub_category_id' => $subCategoryMap['Backhoe Loaders'] ?? 6,
                'brand' => 'JCB',
                'model' => '3DX Plus ecoMAX',
                'year' => 2023,
                'reg_no' => 'KA-05-MC-8819',
                'serial_no' => 'JCB3DXP2023001',
                'fuel' => 'Diesel',
                'hp' => 76,
                'capacity' => '1.1 cu.m Loader / 0.26 cu.m Excavator',
                'weight' => '7460 kg',
                'meter' => 890.0,
                'price' => 3450000.00,
                'owner_type' => 'platform',
                'owner_id' => null,
                'status' => 'available',
                'location' => 'Agri Hub, Ramanagara',
                'lat' => 12.7240,
                'lng' => 77.2840,
                'featured' => true,
                'desc' => 'Versatile backhoe loader for farm pond excavation, trenching, farm road levelling, bund creation, and heavy manure/fertilizer loading.',
                'image' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?w=800&auto=format&fit=crop&q=80',
                'rates' => ['hour' => 1800, 'half' => 6800, 'day' => 11000, 'week' => 65000, 'month' => 230000, 'deposit' => 20000, 'del_base' => 1200, 'del_km' => 40, 'operator' => 1000],
            ],
        ];

        $createdEquipment = [];
        foreach ($fleet as $f) {
            $eq = Equipment::create([
                'equipment_code' => $f['code'],
                'name' => $f['name'],
                'slug' => $f['slug'],
                'category_id' => $f['category_id'],
                'sub_category_id' => $f['sub_category_id'],
                'brand' => $f['brand'],
                'model' => $f['model'],
                'manufacturing_year' => $f['year'],
                'registration_number' => $f['reg_no'],
                'serial_number' => $f['serial_no'],
                'description' => $f['desc'],
                'fuel_type' => $f['fuel'],
                'hp_power' => $f['hp'],
                'capacity' => $f['capacity'],
                'spray_tank_capacity_liters' => $f['spray_tank'] ?? null,
                'spray_width_meters' => $f['spray_width'] ?? null,
                'spray_rate_acres_per_hour' => $f['spray_rate'] ?? null,
                'nozzle_type' => $f['nozzle_type'] ?? null,
                'radar_obstacle_avoidance' => $f['radar'] ?? false,
                'is_drone' => $f['is_drone'] ?? false,
                'weight' => $f['weight'],
                'meter_reading' => $f['meter'],
                'purchase_date' => Carbon::now()->subMonths(14),
                'purchase_price' => $f['price'],
                'current_value' => $f['price'] * 0.9,
                'owner_type' => $f['owner_type'],
                'owner_id' => $f['owner_id'],
                'status' => $f['status'],
                'current_location_name' => $f['location'],
                'latitude' => $f['lat'],
                'longitude' => $f['lng'],
                'maintenance_interval_days' => 90,
                'maintenance_interval_hours' => 250,
                'last_maintenance_date' => Carbon::now()->subDays(30),
                'next_maintenance_date' => Carbon::now()->addDays(60),
                'last_service_date' => Carbon::now()->subDays(30),
                'next_service_date' => Carbon::now()->addDays(60),
                'insurance_expiry' => Carbon::now()->addMonths(8),
                'registration_expiry' => Carbon::now()->addYears(10),
                'pollution_cert_expiry' => Carbon::now()->addMonths(5),
                'is_verified' => true,
                'is_featured' => $f['featured'],
                'rating_avg' => 4.9,
                'rating_count' => 8,
            ]);

            // Primary Image
            EquipmentImage::create([
                'equipment_id' => $eq->id,
                'image_path' => $f['image'],
                'is_primary' => true,
                'sort_order' => 1,
            ]);

            // Pricing
            EquipmentPricing::create([
                'equipment_id' => $eq->id,
                'hourly_rate' => $f['rates']['hour'],
                'per_acre_rate' => $f['rates']['per_acre'] ?? null,
                'half_day_rate' => $f['rates']['half'],
                'daily_rate' => $f['rates']['day'],
                'weekly_rate' => $f['rates']['week'],
                'monthly_rate' => $f['rates']['month'],
                'security_deposit' => $f['rates']['deposit'],
                'delivery_base_charge' => $f['rates']['del_base'],
                'delivery_per_km_charge' => $f['rates']['del_km'],
                'pickup_base_charge' => $f['rates']['del_base'] * 0.8,
                'extra_hour_charge' => $f['rates']['hour'] * 1.2,
                'late_return_hourly_charge' => $f['rates']['hour'] * 1.5,
                'operator_daily_charge' => $f['rates']['operator'],
                'pilot_charge_per_acre' => $f['rates']['pilot_acre'] ?? null,
                'fuel_policy' => 'excluded',
                'tax_percentage' => 18.00,
                'is_active' => true,
            ]);

            // Ownership record if owner owned
            if ($f['owner_id']) {
                EquipmentOwnership::create([
                    'equipment_id' => $eq->id,
                    'user_id' => $f['owner_id'],
                    'ownership_type' => 'rental',
                    'purchase_date' => Carbon::now()->subMonths(18),
                    'purchase_price' => $f['price'],
                    'verification_status' => 'verified',
                    'verified_at' => Carbon::now()->subMonths(6),
                    'verified_by' => $admin->id,
                ]);
            }

            // Location telemetry breadcrumb
            EquipmentLocationHistory::create([
                'equipment_id' => $eq->id,
                'latitude' => $f['lat'],
                'longitude' => $f['lng'],
                'speed' => 0.0,
                'battery_level' => 98,
                'address' => $f['location'],
                'source' => 'gps_device',
                'recorded_at' => Carbon::now(),
            ]);

            $createdEquipment[] = $eq;
        }

        // 4. Sample Booking & Rental
        $sampleEq = $createdEquipment[0]; // John Deere 5310
        $booking = Booking::create([
            'booking_number' => 'BK-' . date('Y') . '-00001',
            'customer_id' => $customer->id,
            'equipment_id' => $sampleEq->id,
            'owner_id' => null,
            'booking_source' => 'web',
            'booking_date' => Carbon::today(),
            'rental_start_date' => Carbon::today()->addDays(2),
            'rental_end_date' => Carbon::today()->addDays(4),
            'start_time' => '08:00',
            'end_time' => '18:00',
            'rental_duration_type' => 'daily',
            'duration_value' => 3.00,
            'base_rental_amount' => 14400.00,
            'delivery_charge' => 750.00,
            'pickup_charge' => 400.00,
            'operator_charge' => 2400.00,
            'security_deposit' => 15000.00,
            'discount_amount' => 0.00,
            'tax_amount' => 3231.00,
            'total_amount' => 36181.00,
            'paid_amount' => 36181.00,
            'balance_amount' => 0.00,
            'payment_status' => 'paid',
            'booking_status' => 'confirmed',
            'pickup_address' => 'Mandya Agricultural Hub, Mandya, Karnataka',
            'delivery_address' => 'Green Acres Farm, Kanakapura, Ramanagara',
            'latitude' => 12.5463,
            'longitude' => 77.4198,
            'notes' => 'Farmer needs John Deere tractor for 3 days rotavator operation.',
            'approved_at' => now(),
        ]);

        $invoice = Invoice::create([
            'invoice_number' => 'INV-' . date('Y') . '-00001',
            'booking_id' => $booking->id,
            'customer_id' => $customer->id,
            'invoice_type' => 'rental',
            'subtotal' => 17950.00,
            'tax_amount' => 3231.00,
            'discount_amount' => 0.00,
            'total_amount' => 36181.00,
            'paid_amount' => 36181.00,
            'balance_amount' => 0.00,
            'due_date' => Carbon::today()->addDays(2),
            'status' => 'paid',
        ]);

        InvoiceItem::create([
            'invoice_id' => $invoice->id,
            'description' => "Rental: {$sampleEq->name} (3 Days)",
            'quantity' => 3,
            'unit_price' => 4800.00,
            'tax_rate' => 18.00,
            'total' => 14400.00,
        ]);

        Payment::create([
            'payment_number' => 'PAY-' . date('Y') . '-00001',
            'invoice_id' => $invoice->id,
            'booking_id' => $booking->id,
            'customer_id' => $customer->id,
            'amount' => 36181.00,
            'payment_method' => 'upi',
            'transaction_reference' => 'UPI9988221199',
            'payment_date' => Carbon::now(),
            'payment_status' => 'successful',
            'received_by' => $admin->id,
            'notes' => 'Received via UPI QR Code',
        ]);

        // 4b. Sample Drone Spraying Booking
        $droneEq = $createdEquipment[3]; // DJI Agras T40
        $droneBooking = Booking::create([
            'booking_number' => 'BK-' . date('Y') . '-00002',
            'customer_id' => $customer->id,
            'equipment_id' => $droneEq->id,
            'owner_id' => null,
            'booking_source' => 'web',
            'booking_date' => Carbon::today()->subDays(1),
            'rental_start_date' => Carbon::today()->addDays(1),
            'rental_end_date' => Carbon::today()->addDays(1),
            'start_time' => '06:00',
            'end_time' => '11:00',
            'rental_duration_type' => 'acre',
            'is_drone_spraying' => true,
            'crop_type' => 'Paddy (Basmati)',
            'field_acreage' => 15.00,
            'spray_chemical_type' => 'Nano Urea + Bio-Fungicide',
            'dgca_pilot_assigned' => true,
            'acre_rate_applied' => 450.00,
            'duration_value' => 15.00,
            'base_rental_amount' => 6750.00, // 450 * 15
            'delivery_charge' => 400.00,
            'pickup_charge' => 0.00,
            'operator_charge' => 900.00, // Pilot 60 * 15
            'security_deposit' => 5000.00,
            'discount_amount' => 0.00,
            'tax_amount' => 1449.00, // 18% of 8050
            'total_amount' => 14499.00,
            'paid_amount' => 14499.00,
            'balance_amount' => 0.00,
            'payment_status' => 'paid',
            'booking_status' => 'confirmed',
            'pickup_address' => 'Agri Drone Centre, Ramanagara Hub',
            'delivery_address' => 'Green Acres Farm, Kanakapura (Sector 2 Paddy)',
            'latitude' => 12.5470,
            'longitude' => 77.4210,
            'notes' => 'Drone spraying requested for 15 Acres paddy field. Certified pilot needed for early morning flight.',
            'approved_at' => now(),
        ]);

        $droneInvoice = Invoice::create([
            'invoice_number' => 'INV-' . date('Y') . '-00002',
            'booking_id' => $droneBooking->id,
            'customer_id' => $customer->id,
            'invoice_type' => 'rental',
            'subtotal' => 8050.00,
            'tax_amount' => 1449.00,
            'discount_amount' => 0.00,
            'total_amount' => 14499.00,
            'paid_amount' => 14499.00,
            'balance_amount' => 0.00,
            'due_date' => Carbon::today()->addDays(1),
            'status' => 'paid',
        ]);

        InvoiceItem::create([
            'invoice_id' => $droneInvoice->id,
            'description' => "Precision Drone Spraying: {$droneEq->name} (15 Acres Paddy)",
            'quantity' => 15,
            'unit_price' => 450.00,
            'tax_rate' => 18.00,
            'total' => 6750.00,
        ]);

        InvoiceItem::create([
            'invoice_id' => $droneInvoice->id,
            'description' => "DGCA Certified Pilot Fee (15 Acres)",
            'quantity' => 15,
            'unit_price' => 60.00,
            'tax_rate' => 18.00,
            'total' => 900.00,
        ]);

        Payment::create([
            'payment_number' => 'PAY-' . date('Y') . '-00002',
            'invoice_id' => $droneInvoice->id,
            'booking_id' => $droneBooking->id,
            'customer_id' => $customer->id,
            'amount' => 14499.00,
            'payment_method' => 'upi',
            'transaction_reference' => 'UPI_DRONE_SPRAY_01',
            'payment_date' => Carbon::now(),
            'payment_status' => 'successful',
            'received_by' => $admin->id,
            'notes' => 'Received via UPI for Drone Spraying Order',
        ]);

        // 5. Spare Parts Inventory
        $spareParts = [
            ['name' => 'Hydraulic Filter HF-65', 'code' => 'SP-FL-001', 'cat' => 'filters', 'qty' => 18, 'min' => 5, 'unit' => 'pcs', 'p_price' => 850, 's_price' => 1200],
            ['name' => 'Diesel Engine Oil 15W-40', 'code' => 'SP-LUB-002', 'cat' => 'lubricants', 'qty' => 60, 'min' => 15, 'unit' => 'liters', 'p_price' => 320, 's_price' => 450],
            ['name' => 'Rotavator Boron Blade L-Type', 'code' => 'SP-BLD-003', 'cat' => 'general', 'qty' => 120, 'min' => 30, 'unit' => 'pcs', 'p_price' => 180, 's_price' => 260],
            ['name' => 'Heavy Duty PTO Universal Joint', 'code' => 'SP-PTO-004', 'cat' => 'general', 'qty' => 8, 'min' => 3, 'unit' => 'sets', 'p_price' => 1400, 's_price' => 1950],
            ['name' => 'Tractor Fan Belt B-52', 'code' => 'SP-BELT-005', 'cat' => 'engine', 'qty' => 14, 'min' => 4, 'unit' => 'pcs', 'p_price' => 280, 's_price' => 420],
            ['name' => 'Drone Centrifugal Spray Nozzle Set', 'code' => 'SP-DRN-NZ01', 'cat' => 'general', 'qty' => 12, 'min' => 3, 'unit' => 'sets', 'p_price' => 2200, 's_price' => 3100],
            ['name' => 'Drone Smart Flight Battery 30000mAh', 'code' => 'SP-DRN-BAT02', 'cat' => 'electrical', 'qty' => 6, 'min' => 2, 'unit' => 'pcs', 'p_price' => 35000, 's_price' => 42000],
        ];

        foreach ($spareParts as $sp) {
            SparePart::create([
                'part_name' => $sp['name'],
                'part_code' => $sp['code'],
                'category' => $sp['cat'],
                'stock_quantity' => $sp['qty'],
                'min_stock_threshold' => $sp['min'],
                'unit' => $sp['unit'],
                'purchase_price' => $sp['p_price'],
                'selling_price' => $sp['s_price'],
                'supplier_name' => 'Kisan Auto Spares & Agritech Supplies',
            ]);
        }

        // 6. Reviews
        Review::create([
            'booking_id' => $booking->id,
            'equipment_id' => $sampleEq->id,
            'customer_id' => $customer->id,
            'rating' => 5,
            'review_title' => 'Top Performance & Quick Delivery!',
            'review_text' => 'The John Deere 5310 tractor was delivered right on time in pristine condition. Field work was completed with great fuel economy. Highly recommended!',
            'is_approved' => true,
        ]);

        Review::create([
            'booking_id' => $droneBooking->id,
            'equipment_id' => $droneEq->id,
            'customer_id' => $customer->id,
            'rating' => 5,
            'review_title' => 'Saved 80% Time & Water with Drone Spraying!',
            'review_text' => 'Sprayed 15 acres of paddy in just 45 minutes with the DJI Agras T40 and certified pilot. Perfect uniform droplet coverage and zero crop trampling damage.',
            'is_approved' => true,
        ]);
    }
}
