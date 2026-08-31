<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EquipmentCategory;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class PromotionManagementController extends Controller
{
    public function index()
    {
        $categories = EquipmentCategory::withCount('equipment')->get();

        // Active Promotional Coupons Roster
        $coupons = [
            [
                'id' => 1,
                'code' => 'KHARIF2026',
                'title' => 'Kharif Sowing Season Special',
                'discount_percent' => 15,
                'min_booking_amount' => 5000,
                'max_discount' => 2000,
                'category' => 'Tractors & Tillers',
                'valid_until' => '2026-10-31',
                'usage_count' => 84,
                'is_active' => true,
            ],
            [
                'id' => 2,
                'code' => 'DRONEDIDI50',
                'title' => 'Kisan Drone Spraying Subsidy Special',
                'discount_percent' => 25,
                'min_booking_amount' => 3000,
                'max_discount' => 3500,
                'category' => 'Agri Spraying Drones',
                'valid_until' => '2026-12-31',
                'usage_count' => 142,
                'is_active' => true,
            ],
            [
                'id' => 3,
                'code' => 'HARVEST10',
                'title' => 'Combine Harvester Early Bird',
                'discount_percent' => 10,
                'min_booking_amount' => 8000,
                'max_discount' => 1500,
                'category' => 'Harvesting & Threshing',
                'valid_until' => '2026-11-15',
                'usage_count' => 37,
                'is_active' => true,
            ],
            [
                'id' => 4,
                'code' => 'FIRSTFARM500',
                'title' => 'New Farmer Onboarding Discount',
                'discount_percent' => 20,
                'min_booking_amount' => 2000,
                'max_discount' => 500,
                'category' => 'All Categories',
                'valid_until' => '2026-12-31',
                'usage_count' => 210,
                'is_active' => true,
            ],
        ];

        // Seasonal Surge Multiplier Rules
        $surgeRules = [
            [
                'season_name' => 'Paddy Harvesting Peak Surge',
                'category' => 'Harvesting & Threshing',
                'multiplier' => '+20%',
                'months' => 'October – December',
                'status' => 'Scheduled',
            ],
            [
                'season_name' => 'Summer Land Preparation Surge',
                'category' => 'Land Prep & Tillage',
                'multiplier' => '+15%',
                'months' => 'March – May',
                'status' => 'Inactive',
            ],
            [
                'season_name' => 'Nano Urea Monsoon Spraying Surge',
                'category' => 'Agri Spraying Drones',
                'multiplier' => '+10%',
                'months' => 'July – September',
                'status' => 'Active',
            ],
        ];

        return view('admin.promotions.index', compact('coupons', 'surgeRules', 'categories'));
    }

    public function storeCoupon(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string', 'max:30'],
            'discount_percent' => ['required', 'numeric', 'min:1', 'max:100'],
            'title' => ['required', 'string', 'max:150'],
        ]);

        AuditLogService::log('created_coupon', 'promotions', 0, null, ['code' => strtoupper($request->code)]);

        return back()->with('success', "Promotional coupon code " . strtoupper($request->code) . " created successfully!");
    }
}
