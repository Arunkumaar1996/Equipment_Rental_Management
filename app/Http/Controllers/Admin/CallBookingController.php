<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Equipment;
use App\Models\User;
use App\Services\AuditLogService;
use App\Services\BookingConflictPreventionService;
use App\Services\InvoiceGeneratorService;
use App\Services\RentalPriceCalculatorService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CallBookingController extends Controller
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

    public function create()
    {
        $customers = User::where('role', 'customer')->orderBy('name')->get();
        $equipmentList = Equipment::with('pricing')->where('status', 'available')->where('is_verified', true)->get();

        return view('admin.call_booking.create', compact('customers', 'equipmentList'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_selection_type' => ['required', 'in:existing,new'],
            'customer_id' => ['nullable', 'required_if:customer_selection_type,existing', 'exists:users,id'],
            'new_customer_name' => ['nullable', 'required_if:customer_selection_type,new', 'string', 'max:255'],
            'new_customer_phone' => ['nullable', 'required_if:customer_selection_type,new', 'string', 'max:20'],
            'new_customer_village' => ['nullable', 'string', 'max:100'],
            'new_customer_district' => ['nullable', 'string', 'max:100'],
            'equipment_id' => ['required', 'exists:equipment,id'],
            'rental_start_date' => ['required', 'date', 'after_or_equal:today'],
            'rental_end_date' => ['required', 'date', 'after_or_equal:rental_start_date'],
            'rental_duration_type' => ['required', 'in:hourly,half_day,daily,weekly,monthly'],
            'delivery_address' => ['required', 'string', 'max:500'],
            'delivery_distance_km' => ['nullable', 'numeric', 'min:0'],
            'include_operator' => ['nullable', 'boolean'],
            'call_reference' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $equipment = Equipment::with('pricing')->findOrFail($data['equipment_id']);

        // Check availability
        $isAvailable = $this->conflictService->isAvailable(
            $equipment->id,
            $data['rental_start_date'],
            $data['rental_end_date']
        );

        if (!$isAvailable) {
            return back()->withInput()->with('error', 'The selected equipment is already reserved or unavailable for these dates.');
        }

        // Calculate Pricing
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

        $booking = DB::transaction(function () use ($data, $equipment, $calc) {
            // Find or create customer
            if ($data['customer_selection_type'] === 'new') {
                $phone = $data['new_customer_phone'];
                $existingUser = User::where('phone', $phone)->first();

                if ($existingUser) {
                    $customer = $existingUser;
                } else {
                    $customer = User::create([
                        'name' => $data['new_customer_name'],
                        'email' => 'farmer_' . time() . '_' . Str::random(4) . '@agrirent.local',
                        'phone' => $phone,
                        'role' => 'customer',
                        'village' => $data['new_customer_village'] ?? null,
                        'district' => $data['new_customer_district'] ?? 'Mandya',
                        'state' => 'Karnataka',
                        'status' => 'active',
                        'is_verified' => true,
                        'password' => Hash::make('Farmer@123'),
                    ]);
                }
            } else {
                $customer = User::findOrFail($data['customer_id']);
            }

            $bookingNumber = 'BK-CALL-' . date('Y') . '-' . str_pad((string) (Booking::count() + 1), 5, '0', STR_PAD_LEFT);

            $newBooking = Booking::create([
                'booking_number' => $bookingNumber,
                'customer_id' => $customer->id,
                'equipment_id' => $equipment->id,
                'owner_id' => $equipment->owner_id,
                'booking_source' => 'phone_call',
                'staff_created_id' => Auth::id(),
                'call_reference' => $data['call_reference'] ?? ('Call at ' . Carbon::now()->format('H:i d-M')),
                'booking_date' => Carbon::today(),
                'rental_start_date' => $data['rental_start_date'],
                'rental_end_date' => $data['rental_end_date'],
                'start_time' => '08:00',
                'end_time' => '18:00',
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
                'booking_status' => 'confirmed', // staff-created bookings default to confirmed
                'delivery_address' => $data['delivery_address'],
                'notes' => $data['notes'] ?? null,
                'approved_at' => Carbon::now(),
            ]);

            $this->invoiceService->generateForBooking($newBooking);

            AuditLogService::log('phone_booking_created', 'bookings', $newBooking->id);

            return $newBooking;
        });

        return redirect()->route('admin.bookings.show', $booking->id)
            ->with('success', "Phone booking {$booking->booking_number} created successfully!");
    }
}
