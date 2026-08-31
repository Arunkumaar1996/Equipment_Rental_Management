<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Equipment;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\RentalContract;
use App\Models\RentalDamageReport;
use App\Models\RentalInspection;
use App\Services\AuditLogService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['customer', 'equipment.primaryImage', 'rental', 'invoices']);

        if ($request->filled('q')) {
            $q = $request->get('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('booking_number', 'like', "%{$q}%")
                    ->orWhereHas('customer', function ($c) use ($q) {
                        $c->where('name', 'like', "%{$q}%")->orWhere('phone', 'like', "%{$q}%");
                    })
                    ->orWhereHas('equipment', function ($e) use ($q) {
                        $e->where('name', 'like', "%{$q}%")->orWhere('equipment_code', 'like', "%{$q}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('booking_status', $request->get('status'));
        }

        $bookings = $query->latest()->paginate(10)->withQueryString();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show($id)
    {
        $booking = Booking::with([
            'customer',
            'equipment.primaryImage',
            'owner',
            'invoices.items',
            'invoices.payments',
            'rental.inspections.inspector',
            'rental.damageReports',
            'contract',
            'review',
        ])->findOrFail($id);

        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, $id)
    {
        $booking = Booking::with('equipment')->findOrFail($id);
        $status = $request->validate([
            'booking_status' => ['required', 'in:approved,rejected,confirmed,cancelled'],
            'cancellation_reason' => ['nullable', 'string'],
        ]);

        $oldStatus = $booking->booking_status;
        $newStatus = $status['booking_status'];

        $booking->update([
            'booking_status' => $newStatus,
            'cancellation_reason' => $status['cancellation_reason'] ?? $booking->cancellation_reason,
            'approved_at' => $newStatus === 'approved' ? Carbon::now() : $booking->approved_at,
            'cancelled_at' => $newStatus === 'cancelled' ? Carbon::now() : $booking->cancelled_at,
        ]);

        AuditLogService::log('status_updated', 'bookings', $booking->id, ['status' => $oldStatus], ['status' => $newStatus]);

        return back()->with('success', "Booking status updated to {$newStatus} successfully!");
    }

    public function recordPayment(Request $request, $bookingId)
    {
        $booking = Booking::with('invoices')->findOrFail($bookingId);

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_method' => ['required', 'in:cash,upi,bank_transfer,card,online_gateway'],
            'transaction_reference' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($booking, $data) {
            $invoice = $booking->invoices->first();

            $paymentNumber = 'PAY-' . date('Y') . '-' . str_pad((string) (Payment::count() + 1), 5, '0', STR_PAD_LEFT);

            Payment::create([
                'payment_number' => $paymentNumber,
                'invoice_id' => $invoice?->id,
                'booking_id' => $booking->id,
                'customer_id' => $booking->customer_id,
                'amount' => $data['amount'],
                'payment_method' => $data['payment_method'],
                'transaction_reference' => $data['transaction_reference'] ?? 'MANUAL-' . strtoupper(uniqid()),
                'payment_date' => Carbon::now(),
                'payment_status' => 'successful',
                'received_by' => Auth::id(),
                'notes' => $data['notes'] ?? null,
            ]);

            $newPaid = $booking->paid_amount + $data['amount'];
            $newBalance = max(0, $booking->total_amount - $newPaid);
            $payStatus = $newBalance <= 0 ? 'paid' : ($newPaid > 0 ? 'partially_paid' : 'pending');

            $booking->update([
                'paid_amount' => $newPaid,
                'balance_amount' => $newBalance,
                'payment_status' => $payStatus,
                'booking_status' => ($booking->booking_status === 'payment_pending' && $payStatus === 'paid') ? 'confirmed' : $booking->booking_status,
            ]);

            if ($invoice) {
                $invoice->update([
                    'paid_amount' => $newPaid,
                    'balance_amount' => $newBalance,
                    'status' => $payStatus === 'paid' ? 'paid' : 'partially_paid',
                ]);
            }

            AuditLogService::log('payment_recorded', 'payments', $booking->id, null, ['amount' => $data['amount']]);
        });

        return back()->with('success', 'Payment recorded successfully!');
    }

    public function startHandover(Request $request, $id)
    {
        $booking = Booking::with('equipment')->findOrFail($id);

        $data = $request->validate([
            'meter_reading' => ['required', 'numeric', 'min:0'],
            'engine_status' => ['required', 'string'],
            'tyres_status' => ['required', 'string'],
            'battery_status' => ['required', 'string'],
            'fuel_level_percentage' => ['required', 'integer', 'min:0', 'max:100'],
            'hydraulic_status' => ['required', 'string'],
            'lights_status' => ['required', 'string'],
            'body_condition' => ['required', 'string'],
            'inspector_notes' => ['nullable', 'string', 'max:1000'],
            'customer_signature' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($booking, $data) {
            $rentalNumber = 'RNT-' . date('Y') . '-' . str_pad((string) (Rental::count() + 1), 5, '0', STR_PAD_LEFT);

            $rental = Rental::create([
                'rental_number' => $rentalNumber,
                'booking_id' => $booking->id,
                'equipment_id' => $booking->equipment_id,
                'customer_id' => $booking->customer_id,
                'owner_id' => $booking->owner_id,
                'start_date' => Carbon::now(),
                'end_date' => Carbon::parse($booking->rental_end_date),
                'start_meter_reading' => $data['meter_reading'],
                'status' => 'active',
                'security_deposit_status' => 'held',
                'handover_staff_id' => Auth::id(),
                'remarks' => $data['inspector_notes'] ?? null,
            ]);

            RentalInspection::create([
                'rental_id' => $rental->id,
                'inspection_type' => 'pre_handover',
                'inspector_id' => Auth::id(),
                'engine_status' => $data['engine_status'],
                'tyres_status' => $data['tyres_status'],
                'battery_status' => $data['battery_status'],
                'fuel_level_percentage' => $data['fuel_level_percentage'],
                'hydraulic_status' => $data['hydraulic_status'],
                'lights_status' => $data['lights_status'],
                'body_condition' => $data['body_condition'],
                'meter_reading' => $data['meter_reading'],
                'inspector_notes' => $data['inspector_notes'] ?? null,
                'customer_signature' => $data['customer_signature'] ?? null,
                'customer_acknowledged' => true,
                'inspection_date' => Carbon::now(),
            ]);

            // Update Equipment & Booking Status
            $booking->update(['booking_status' => 'on_rent']);
            $booking->equipment->update([
                'status' => 'on_rent',
                'meter_reading' => $data['meter_reading'],
            ]);

            AuditLogService::log('rental_started', 'rentals', $rental->id);
        });

        return back()->with('success', 'Handover completed! Equipment is now on active rental.');
    }

    public function completeReturn(Request $request, $rentalId)
    {
        $rental = Rental::with(['booking', 'equipment'])->findOrFail($rentalId);

        $data = $request->validate([
            'end_meter_reading' => ['required', 'numeric', 'gte:' . $rental->start_meter_reading],
            'body_condition' => ['required', 'string'],
            'damage_severity' => ['nullable', 'string', 'in:none,minor,moderate,severe'],
            'damage_description' => ['nullable', 'string'],
            'damage_estimated_cost' => ['nullable', 'numeric', 'min:0'],
            'deposit_refund_amount' => ['required', 'numeric', 'min:0'],
            'inspector_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($rental, $data) {
            $hasDamage = !empty($data['damage_severity']) && $data['damage_severity'] !== 'none' && !empty($data['damage_estimated_cost']);

            RentalInspection::create([
                'rental_id' => $rental->id,
                'inspection_type' => 'post_return',
                'inspector_id' => Auth::id(),
                'body_condition' => $data['body_condition'],
                'meter_reading' => $data['end_meter_reading'],
                'inspector_notes' => $data['inspector_notes'] ?? null,
                'customer_acknowledged' => true,
                'inspection_date' => Carbon::now(),
            ]);

            if ($hasDamage) {
                RentalDamageReport::create([
                    'rental_id' => $rental->id,
                    'equipment_id' => $rental->equipment_id,
                    'customer_id' => $rental->customer_id,
                    'reported_by' => Auth::id(),
                    'damage_type' => 'Post Return Inspection Damage',
                    'severity' => $data['damage_severity'],
                    'description' => $data['damage_description'] ?? 'Damage observed during return inspection',
                    'estimated_repair_cost' => $data['damage_estimated_cost'],
                    'customer_liability_amount' => min($data['damage_estimated_cost'], $rental->booking->security_deposit),
                    'status' => 'cost_approved',
                ]);
            }

            $rental->update([
                'actual_return_date' => Carbon::now(),
                'end_meter_reading' => $data['end_meter_reading'],
                'status' => 'closed',
                'security_deposit_status' => $hasDamage ? 'partially_forfeited' : 'refunded',
                'security_deposit_refunded_amount' => $data['deposit_refund_amount'],
                'return_staff_id' => Auth::id(),
            ]);

            $rental->booking->update(['booking_status' => 'completed']);
            $rental->equipment->update([
                'status' => 'available',
                'meter_reading' => $data['end_meter_reading'],
            ]);

            AuditLogService::log('rental_completed', 'rentals', $rental->id);
        });

        return back()->with('success', 'Equipment return recorded, inspection completed, and rental closed successfully!');
    }
}
