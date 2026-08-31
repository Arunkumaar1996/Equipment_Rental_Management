<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Equipment;
use App\Models\EquipmentCategory;
use App\Services\RentalPriceCalculatorService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class EquipmentCatalogController extends Controller
{
    protected RentalPriceCalculatorService $calculatorService;

    public function __construct(RentalPriceCalculatorService $calculatorService)
    {
        $this->calculatorService = $calculatorService;
    }

    public function index(Request $request)
    {
        $query = Equipment::with(['category', 'subCategory', 'primaryImage', 'pricing', 'owner'])
            ->where('is_verified', true);

        // Search Keyword
        if ($request->filled('q')) {
            $q = $request->get('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('brand', 'like', "%{$q}%")
                    ->orWhere('model', 'like', "%{$q}%")
                    ->orWhere('equipment_code', 'like', "%{$q}%")
                    ->orWhere('current_location_name', 'like', "%{$q}%");
            });
        }

        // Category Filter
        if ($request->filled('category')) {
            $catSlug = $request->get('category');
            $query->whereHas('category', function ($c) use ($catSlug) {
                $c->where('slug', $catSlug);
            });
        }

        // Brand Filter
        if ($request->filled('brand')) {
            $query->where('brand', $request->get('brand'));
        }

        // HP Power Filter
        if ($request->filled('min_hp')) {
            $query->where('hp_power', '>=', (int) $request->get('min_hp'));
        }
        if ($request->filled('max_hp')) {
            $query->where('hp_power', '<=', (int) $request->get('max_hp'));
        }

        // Fuel Type Filter
        if ($request->filled('fuel_type')) {
            $query->where('fuel_type', $request->get('fuel_type'));
        }

        // Availability Filter
        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        // Sorting
        $sort = $request->get('sort', 'featured');
        switch ($sort) {
            case 'price_low':
                $query->leftJoin('equipment_pricing', 'equipment.id', '=', 'equipment_pricing.equipment_id')
                    ->orderBy('equipment_pricing.daily_rate', 'asc')
                    ->select('equipment.*');
                break;
            case 'price_high':
                $query->leftJoin('equipment_pricing', 'equipment.id', '=', 'equipment_pricing.equipment_id')
                    ->orderBy('equipment_pricing.daily_rate', 'desc')
                    ->select('equipment.*');
                break;
            case 'hp_high':
                $query->orderBy('hp_power', 'desc');
                break;
            case 'latest':
                $query->latest();
                break;
            case 'featured':
            default:
                $query->orderBy('is_featured', 'desc')->latest();
                break;
        }

        $equipmentList = $query->paginate(9)->withQueryString();

        // Data for filters
        $categories = EquipmentCategory::withCount('equipment')->where('is_active', true)->get();
        $brands = Equipment::distinct()->whereNotNull('brand')->pluck('brand');

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('equipment.partials.cards_grid', ['equipmentList' => $equipmentList])->render(),
                'pagination' => (string) $equipmentList->links('pagination::bootstrap-5'),
                'total' => $equipmentList->total(),
            ]);
        }

        return view('equipment.index', compact('equipmentList', 'categories', 'brands'));
    }

    public function show($slug)
    {
        $equipment = Equipment::with([
            'category',
            'subCategory',
            'images',
            'documents',
            'pricing',
            'owner',
            'reviews.customer',
        ])->where('slug', $slug)->firstOrFail();

        // Get booked dates for interactive availability calendar
        $bookedDates = Booking::where('equipment_id', $equipment->id)
            ->whereIn('booking_status', ['confirmed', 'approved', 'on_rent', 'requested'])
            ->where('rental_end_date', '>=', Carbon::today())
            ->get(['rental_start_date', 'rental_end_date', 'booking_status']);

        // Similar equipment in same category
        $similarEquipment = Equipment::with(['category', 'primaryImage', 'pricing'])
            ->where('category_id', $equipment->category_id)
            ->where('id', '!=', $equipment->id)
            ->available()
            ->take(3)
            ->get();

        return view('equipment.show', compact('equipment', 'bookedDates', 'similarEquipment'));
    }

    public function calculatePrice(Request $request, $id)
    {
        $equipment = Equipment::with('pricing')->findOrFail($id);

        $data = $request->validate([
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'start_time' => ['nullable', 'string'],
            'end_time' => ['nullable', 'string'],
            'duration_type' => ['required', 'in:hourly,half_day,daily,weekly,monthly,acre,per_acre'],
            'delivery_distance_km' => ['nullable', 'numeric', 'min:0'],
            'include_operator' => ['nullable', 'boolean'],
            'include_pilot' => ['nullable', 'boolean'],
            'field_acreage' => ['nullable', 'numeric', 'min:0'],
            'discount_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        $calculation = $this->calculatorService->calculate(
            $equipment,
            $data['start_date'],
            $data['end_date'],
            $data['start_time'] ?? '08:00',
            $data['end_time'] ?? '18:00',
            $data['duration_type'],
            (float) ($data['delivery_distance_km'] ?? 0),
            (bool) ($data['include_operator'] ?? false),
            (float) ($data['discount_percent'] ?? 0),
            (float) ($data['field_acreage'] ?? 0),
            (bool) ($data['include_pilot'] ?? false)
        );

        return response()->json([
            'success' => true,
            'data' => $calculation,
        ]);
    }
}
