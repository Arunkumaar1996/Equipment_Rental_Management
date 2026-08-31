<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Invoice;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class CustomerManagementController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('q');
        $status = $request->get('status');

        $query = User::where('role', 'customer')
            ->withCount('customerBookings')
            ->withSum(['invoices as total_spent' => function ($q) {
                $q->where('status', 'paid');
            }], 'paid_amount');

        if ($search) {
            $query->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('village', 'like', "%{$search}%")
                    ->orWhere('district', 'like', "%{$search}%");
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        $customers = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total_customers' => User::where('role', 'customer')->count(),
            'active_customers' => User::where('role', 'customer')->where('status', 'active')->count(),
            'kyc_verified' => User::where('role', 'customer')->where('is_verified', true)->count(),
            'total_customer_revenue' => Invoice::where('status', 'paid')->sum('paid_amount'),
        ];

        return view('admin.customers.index', compact('customers', 'stats', 'search', 'status'));
    }

    public function show($id)
    {
        $customer = User::where('role', 'customer')
            ->with([
                'customerBookings.equipment.primaryImage',
                'invoices.payments',
                'supportTickets',
                'reviews'
            ])
            ->findOrFail($id);

        $totalSpent = $customer->invoices()->where('status', 'paid')->sum('paid_amount');
        $outstandingDues = $customer->invoices()->where('status', 'unpaid')->sum('balance_amount');

        return view('admin.customers.show', compact('customer', 'totalSpent', 'outstandingDues'));
    }

    public function toggleStatus(Request $request, $id)
    {
        $customer = User::where('role', 'customer')->findOrFail($id);
        $newStatus = $customer->status === 'active' ? 'suspended' : 'active';
        $customer->update(['status' => $newStatus]);

        AuditLogService::log('updated_status', 'users', $customer->id, ['status' => $customer->status], ['status' => $newStatus]);

        return back()->with('success', "Customer {$customer->name} status changed to " . ucfirst($newStatus));
    }

    public function verifyKyc(Request $request, $id)
    {
        $customer = User::where('role', 'customer')->findOrFail($id);
        $customer->update([
            'is_verified' => true,
            'verified_at' => now(),
        ]);

        AuditLogService::log('verified_kyc', 'users', $customer->id);

        return back()->with('success', "Farmer KYC marked as verified for {$customer->name}");
    }
}
