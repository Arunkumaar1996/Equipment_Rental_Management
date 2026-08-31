<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Equipment;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class OwnerSettlementController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('q');

        $query = User::where('role', 'owner')
            ->withCount('ownedEquipment')
            ->with(['ownedEquipment.pricing']);

        if ($search) {
            $query->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $owners = $query->latest()->paginate(15)->withQueryString();

        // Calculate platform payouts stats
        $totalGrossRevenue = Booking::whereIn('booking_status', ['confirmed', 'on_rent', 'completed'])->sum('base_rental_amount');
        $platformCommissionRate = 0.15; // 15% platform fee
        $ownerShareTotal = $totalGrossRevenue * (1 - $platformCommissionRate);
        $platformEarningsTotal = $totalGrossRevenue * $platformCommissionRate;

        $stats = [
            'total_owners' => User::where('role', 'owner')->count(),
            'total_partner_machines' => Equipment::where('owner_type', 'customer_owned')->count(),
            'gross_rental_revenue' => $totalGrossRevenue,
            'owner_payout_share' => $ownerShareTotal,
            'platform_commission' => $platformEarningsTotal,
        ];

        return view('admin.owners.index', compact('owners', 'stats', 'search'));
    }

    public function show($id)
    {
        $owner = User::where('role', 'owner')
            ->with(['ownedEquipment.primaryImage', 'ownedEquipment.category', 'ownerBookings.customer'])
            ->findOrFail($id);

        $grossEarnings = $owner->ownerBookings()
            ->whereIn('booking_status', ['confirmed', 'on_rent', 'completed'])
            ->sum('base_rental_amount');

        $platformCut = $grossEarnings * 0.15;
        $netPayable = $grossEarnings * 0.85;

        return view('admin.owners.show', compact('owner', 'grossEarnings', 'platformCut', 'netPayable'));
    }

    public function recordPayout(Request $request, $id)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_method' => ['required', 'in:bank_transfer,upi,cheque,cash'],
            'reference_number' => ['required', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $owner = User::where('role', 'owner')->findOrFail($id);

        AuditLogService::log('recorded_payout', 'users', $owner->id, null, [
            'amount' => $data['amount'],
            'method' => $data['payment_method'],
            'ref' => $data['reference_number']
        ]);

        return back()->with('success', "Payout of ₹" . number_format($data['amount']) . " successfully recorded for Partner {$owner->name}. Ref: {$data['reference_number']}");
    }
}
