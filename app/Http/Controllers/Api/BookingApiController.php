<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Equipment;
use App\Services\BookingConflictPreventionService;
use App\Services\InvoiceGeneratorService;
use App\Services\RentalPriceCalculatorService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingApiController extends Controller
{
    protected RentalPriceCalculatorService $calculatorService;
    protected BookingConflictPreventionService $conflictService;
    protected InvoiceGeneratorService $invoiceService;

    public function __construct(
        RentalPriceCalculatorService $calculatorService,
        BookingConflictPreventionService $conflictService,
        InvoiceGeneratorService $invoiceService
    ) {
        $this->calculatorService = $calculatorService;
        $this->conflictService = $conflictService;
        $this->invoiceService = $invoiceService;
    }

    public function calculatePrice(Request $request): JsonResponse
    {
        $data = $request->validate([
            'equipment_id' => ['required', 'exists:equipment,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'duration_type' => ['required', 'in:hourly,half_day,daily,weekly,monthly'],
            'delivery_distance_km' => ['nullable', 'numeric'],
            'include_operator' => ['nullable', 'boolean'],
        ]);

        $equipment = Equipment::with('pricing')->findOrFail($data['equipment_id']);

        $calculation = $this->calculatorService->calculate(
            $equipment,
            $data['start_date'],
            $data['end_date'],
            '08:00',
            '18:00',
            $data['duration_type'],
            (float) ($data['delivery_distance_km'] ?? 0),
            (bool) ($data['include_operator'] ?? false)
        );

        return response()->json([
            'success' => true,
            'message' => 'Price calculated successfully',
            'data' => $calculation,
            'errors' => null,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'equipment_id' => ['required', 'exists:equipment,id'],
            'rental_start_date' => ['required', 'date', 'after_or_equal:today'],
            'rental_end_date' => ['required', 'date', 'after_or_equal:rental_start_date'],
            'rental_duration_type' => ['required', 'in:hourly,half_day,daily,weekly,monthly'],
            'delivery_address' => ['required', 'string'],
            'delivery_distance_km' => ['nullable', 'numeric'],
            'include_operator' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string'],
        ]);

        $equipment = Equipment::with('pricing')->findOrFail($data['equipment_id']);
        $user = $request->user();

        // Conflict check
        if (!$this->conflictService->isAvailable($equipment->id, $data['rental_start_date'], $data['rental_end_date'])) {
            return response()->json([
                'success' => false,
                'message' => 'Equipment is not available for the selected dates.',
                'data' => null,
                'errors' => ['dates' => ['Date conflict with existing rental.']],
            ], 422);
        }

        $calc = $this->calculatorService->calculate(
            $equipment,
            $data['rental_start_date'],
            $data['rental_end_date'],
            '08:00',
            '18:00',
            $data['rental_duration_type'],
            (float) ($data['delivery_distance_km'] ?? 0),
            (bool) ($data['include_operator'] ?? false)
        );

        $booking = DB::transaction(function () use ($data, $equipment, $user, $calc) {
            $bookingNumber = 'BK-API-' . date('Y') . '-' . str_pad((string) (Booking::count() + 1), 5, '0', STR_PAD_LEFT);

            $newBooking = Booking::create([
                'booking_number' => $bookingNumber,
                'customer_id' => $user->id,
                'equipment_id' => $equipment->id,
                'owner_id' => $equipment->owner_id,
                'booking_source' => 'mobile',
                'booking_date' => Carbon::today(),
                'rental_start_date' => $data['rental_start_date'],
                'rental_end_date' => $data['rental_end_date'],
                'rental_duration_type' => $data['rental_duration_type'],
                'duration_value' => $calc['duration_value'],
                'base_rental_amount' => $calc['base_rental_amount'],
                'delivery_charge' => $calc['delivery_charge'],
                'pickup_charge' => $calc['pickup_charge'],
                'operator_charge' => $calc['operator_charge'],
                'security_deposit' => $calc['security_deposit'],
                'discount_amount' => $calc['discount_amount'],
                'tax_amount' => $calc['tax_amount'],
                'total_amount' => $calc['total_amount'],
                'paid_amount' => 0.00,
                'balance_amount' => $calc['total_amount'],
                'payment_status' => 'pending',
                'booking_status' => 'requested',
                'delivery_address' => $data['delivery_address'],
                'notes' => $data['notes'] ?? null,
            ]);

            $this->invoiceService->generateForBooking($newBooking);

            return $newBooking;
        });

        return response()->json([
            'success' => true,
            'message' => 'Booking created successfully',
            'data' => $booking->load(['equipment', 'invoices']),
            'errors' => null,
        ], 201);
    }

    public function index(Request $request): JsonResponse
    {
        $bookings = Booking::with(['equipment.primaryImage', 'invoices'])
            ->where('customer_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Bookings retrieved successfully',
            'data' => $bookings,
            'errors' => null,
        ]);
    }

    public function show($id, Request $request): JsonResponse
    {
        $booking = Booking::with(['equipment.primaryImage', 'invoices.items', 'rental'])
            ->where('customer_id', $request->user()->id)
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Booking details retrieved',
            'data' => $booking,
            'errors' => null,
        ]);
    }
}
