<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Refund;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class FinanceManagementController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');
        $tab = $request->get('tab', 'invoices');

        $invoicesQuery = Invoice::with(['booking.equipment', 'customer', 'payments']);
        if ($status) {
            $invoicesQuery->where('status', $status);
        }
        $invoices = $invoicesQuery->latest()->paginate(15, ['*'], 'invoices_page');

        $payments = Payment::with(['invoice.booking.equipment', 'customer'])->latest()->paginate(15, ['*'], 'payments_page');
        $refunds = Refund::with(['payment.invoice', 'customer'])->latest()->paginate(15, ['*'], 'refunds_page');

        $stats = [
            'total_invoiced' => Invoice::sum('total_amount'),
            'total_collected' => Invoice::sum('paid_amount'),
            'total_outstanding' => Invoice::where('status', '!=', 'paid')->sum('balance_amount'),
            'security_deposits_held' => Booking::whereIn('booking_status', ['confirmed', 'on_rent'])->sum('security_deposit'),
            'total_refunds' => Refund::where('status', 'completed')->sum('amount'),
        ];

        return view('admin.finances.index', compact('invoices', 'payments', 'refunds', 'stats', 'tab', 'status'));
    }

    public function recordRefund(Request $request)
    {
        $data = $request->validate([
            'payment_id' => ['required', 'exists:payments,id'],
            'amount' => ['required', 'numeric', 'min:1'],
            'refund_reason' => ['required', 'string', 'max:255'],
        ]);

        $payment = Payment::findOrFail($data['payment_id']);

        $refund = Refund::create([
            'payment_id' => $payment->id,
            'customer_id' => $payment->customer_id,
            'refund_number' => 'RF-' . date('Y') . '-' . str_pad((string) (Refund::count() + 1), 5, '0', STR_PAD_LEFT),
            'amount' => $data['amount'],
            'refund_reason' => $data['refund_reason'],
            'refund_date' => now(),
            'refund_method' => 'bank_transfer',
            'status' => 'completed',
        ]);

        AuditLogService::log('processed_refund', 'refunds', $refund->id);

        return back()->with('success', 'Security deposit refund processed successfully!');
    }
}
