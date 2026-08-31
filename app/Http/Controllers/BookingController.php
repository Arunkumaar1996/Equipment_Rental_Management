<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Equipment;
use App\Services\AuditLogService;
use App\Services\BookingConflictPreventionService;
use App\Services\InvoiceGeneratorService;
use App\Services\RentalPriceCalculatorService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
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

    public function create(Request $request, $equipmentId)
    {
        $equipment = Equipment::with(['pricing', 'primaryImage', 'owner', 'category'])->findOrFail($equipmentId);

        if ($equipment->status !== 'available') {
            return redirect()->route('equipment.show', $equipment->slug)
                ->with('error', 'This equipment is currently not available for booking.');
        }

        $prefill = [
            'start_date' => $request->get('start_date', Carbon::tomorrow()->format('Y-m-d')),
            'end_date' => $request->get('end_date', Carbon::tomorrow()->addDays(2)->format('Y-m-d')),
            'duration_type' => $request->get('duration_type', ($equipment->is_drone ? 'acre' : 'daily')),
            'field_acreage' => $request->get('field_acreage', 10),
            'crop_type' => $request->get('crop_type', 'Paddy'),
            'spray_chemical_type' => $request->get('spray_chemical_type', 'Nano Urea & Bio-Fertilizer'),
            'include_operator' => $request->boolean('include_operator'),
            'include_pilot' => $request->boolean('include_pilot', true),
        ];

        return view('bookings.create', compact('equipment', 'prefill'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'equipment_id' => ['required', 'exists:equipment,id'],
            'rental_start_date' => ['required', 'date', 'after_or_equal:today'],
            'rental_end_date' => ['required', 'date', 'after_or_equal:rental_start_date'],
            'start_time' => ['nullable', 'string'],
            'end_time' => ['nullable', 'string'],
            'rental_duration_type' => ['required', 'in:hourly,half_day,daily,weekly,monthly,acre,per_acre'],
            'is_drone_spraying' => ['nullable', 'boolean'],
            'crop_type' => ['nullable', 'string', 'max:100'],
            'field_acreage' => ['nullable', 'numeric', 'min:0'],
            'spray_chemical_type' => ['nullable', 'string', 'max:150'],
            'dgca_pilot_assigned' => ['nullable', 'boolean'],
            'delivery_address' => ['required', 'string', 'max:500'],
            'pickup_address' => ['nullable', 'string', 'max:500'],
            'delivery_distance_km' => ['nullable', 'numeric', 'min:0'],
            'include_operator' => ['nullable', 'boolean'],
            'include_pilot' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $equipment = Equipment::with('pricing')->findOrFail($data['equipment_id']);
        $user = Auth::user();

        // 1. Check double booking conflict
        $isAvailable = $this->conflictService->isAvailable(
            $equipment->id,
            $data['rental_start_date'],
            $data['rental_end_date']
        );

        if (!$isAvailable) {
            return back()->withInput()->with('error', 'Selected equipment is already booked or unavailable for these dates. Please choose different dates.');
        }

        // 2. Server-side price calculation
        $calc = $this->calculatorService->calculate(
            $equipment,
            $data['rental_start_date'],
            $data['rental_end_date'],
            $data['start_time'] ?? '08:00',
            $data['end_time'] ?? '18:00',
            $data['rental_duration_type'],
            (float) ($data['delivery_distance_km'] ?? 0),
            (bool) ($data['include_operator'] ?? false),
            0.0,
            (float) ($data['field_acreage'] ?? 0),
            (bool) ($data['include_pilot'] ?? $data['dgca_pilot_assigned'] ?? false)
        );

        $booking = DB::transaction(function () use ($data, $equipment, $user, $calc) {
            $bookingNumber = 'BK-' . date('Y') . '-' . str_pad((string) (Booking::count() + 1), 5, '0', STR_PAD_LEFT);

            $newBooking = Booking::create([
                'booking_number' => $bookingNumber,
                'customer_id' => $user->id,
                'equipment_id' => $equipment->id,
                'owner_id' => $equipment->owner_id,
                'booking_source' => 'web',
                'booking_date' => Carbon::today(),
                'rental_start_date' => $data['rental_start_date'],
                'rental_end_date' => $data['rental_end_date'],
                'start_time' => $data['start_time'] ?? '08:00',
                'end_time' => $data['end_time'] ?? '18:00',
                'rental_duration_type' => $data['rental_duration_type'],
                'is_drone_spraying' => (bool) ($data['is_drone_spraying'] ?? $equipment->is_drone),
                'crop_type' => $data['crop_type'] ?? null,
                'field_acreage' => $data['field_acreage'] ?? null,
                'spray_chemical_type' => $data['spray_chemical_type'] ?? null,
                'dgca_pilot_assigned' => (bool) ($data['dgca_pilot_assigned'] ?? $data['include_pilot'] ?? false),
                'acre_rate_applied' => in_array($data['rental_duration_type'], ['acre', 'per_acre']) ? ($equipment->pricing->per_acre_rate ?? 400) : null,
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
                'pickup_address' => $data['pickup_address'] ?? $equipment->current_location_name,
                'notes' => $data['notes'] ?? null,
            ]);

            // Generate initial invoice
            $this->invoiceService->generateForBooking($newBooking);

            // Audit
            AuditLogService::log('created', 'bookings', $newBooking->id, null, ['booking_number' => $bookingNumber]);

            return $newBooking;
        });

        return redirect()->route('bookings.confirmation', $booking->id)
            ->with('success', 'Your booking request has been submitted successfully!');
    }

    public function confirmation($id)
    {
        $booking = Booking::with(['equipment.primaryImage', 'customer', 'invoices.items'])
            ->where('customer_id', Auth::id())
            ->findOrFail($id);

        return view('bookings.confirmation', compact('booking'));
    }

    public function cancel(Request $request, $id)
    {
        $booking = Booking::where('customer_id', Auth::id())->findOrFail($id);

        if (!in_array($booking->booking_status, ['requested', 'pending_approval', 'payment_pending', 'approved'])) {
            return back()->with('error', 'This booking cannot be cancelled at its current status.');
        }

        $booking->update([
            'booking_status' => 'cancelled',
            'cancellation_reason' => $request->get('reason', 'Cancelled by customer'),
            'cancelled_at' => Carbon::now(),
        ]);

        AuditLogService::log('cancelled', 'bookings', $booking->id, ['status' => 'requested'], ['status' => 'cancelled']);

        return back()->with('success', 'Booking cancelled successfully.');
    }
}
