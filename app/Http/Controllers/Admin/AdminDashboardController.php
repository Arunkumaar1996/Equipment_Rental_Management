<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Equipment;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\SparePart;
use App\Models\User;
use App\Services\MaintenanceSchedulerService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    protected MaintenanceSchedulerService $maintenanceScheduler;

    public function __construct(MaintenanceSchedulerService $maintenanceScheduler)
    {
        $this->maintenanceScheduler = $maintenanceScheduler;
    }

    public function index()
    {
        $totalEquipment = Equipment::count();
        $availableEquipment = Equipment::where('status', 'available')->count();
        $onRentEquipment = Equipment::where('status', 'on_rent')->count();
        $maintenanceEquipment = Equipment::whereIn('status', ['maintenance', 'service', 'damaged', 'under_repair'])->count();

        $totalCustomers = User::where('role', 'customer')->count();
        $totalOwners = User::where('role', 'owner')->count();

        $pendingBookingsCount = Booking::whereIn('booking_status', ['requested', 'pending_approval'])->count();
        $activeRentalsCount = Rental::where('status', 'active')->count();

        $totalRevenue = Payment::where('payment_status', 'successful')->sum('amount');
        $outstandingAmount = Invoice::whereIn('status', ['issued', 'partially_paid', 'overdue'])->sum('balance_amount');

        // Recent Bookings
        $recentBookings = Booking::with(['customer', 'equipment.primaryImage'])
            ->latest()
            ->take(6)
            ->get();

        // Recent Payments
        $recentPayments = Payment::with(['customer', 'invoice'])
            ->latest('payment_date')
            ->take(5)
            ->get();

        // Fleet Health Alerts
        $alerts = $this->maintenanceScheduler->getFleetAlerts();

        // Low stock spare parts
        $lowStockParts = SparePart::whereRaw('stock_quantity <= min_stock_threshold')->get();

        // Chart Data (Last 6 Months Revenue)
        $revenueMonths = [];
        $revenueValues = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthLabel = $month->format('M Y');
            $rev = Payment::whereYear('payment_date', $month->year)
                ->whereMonth('payment_date', $month->month)
                ->where('payment_status', 'successful')
                ->sum('amount');

            $revenueMonths[] = $monthLabel;
            $revenueValues[] = (float) $rev;
        }

        // Equipment status distribution
        $statusDistribution = [
            'available' => $availableEquipment,
            'on_rent' => $onRentEquipment,
            'maintenance' => $maintenanceEquipment,
            'reserved' => Equipment::where('status', 'reserved')->count(),
        ];

        return view('admin.dashboard', compact(
            'totalEquipment',
            'availableEquipment',
            'onRentEquipment',
            'maintenanceEquipment',
            'totalCustomers',
            'totalOwners',
            'pendingBookingsCount',
            'activeRentalsCount',
            'totalRevenue',
            'outstandingAmount',
            'recentBookings',
            'recentPayments',
            'alerts',
            'lowStockParts',
            'revenueMonths',
            'revenueValues',
            'statusDistribution'
        ));
    }
}
