<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Equipment;
use App\Models\Invoice;
use App\Models\Rental;
use App\Models\Review;
use App\Models\SupportTicket;
use App\Models\SupportTicketMessage;
use App\Services\AuditLogService;
use App\Services\LocationTrackingService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerDashboardController extends Controller
{
    protected LocationTrackingService $trackingService;

    public function __construct(LocationTrackingService $trackingService)
    {
        $this->trackingService = $trackingService;
    }

    public function index()
    {
        $user = Auth::user();

        $activeRentals = Rental::with(['equipment.primaryImage', 'booking'])
            ->where('customer_id', $user->id)
            ->where('status', 'active')
            ->get();

        $upcomingBookings = Booking::with(['equipment.primaryImage'])
            ->where('customer_id', $user->id)
            ->whereIn('booking_status', ['requested', 'pending_approval', 'approved', 'payment_pending', 'confirmed'])
            ->latest()
            ->take(5)
            ->get();

        $recentInvoices = Invoice::with('booking.equipment')
            ->where('customer_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $totalSpent = Invoice::where('customer_id', $user->id)->where('status', 'paid')->sum('paid_amount');
        $totalBookingsCount = Booking::where('customer_id', $user->id)->count();

        return view('customer.dashboard', compact('user', 'activeRentals', 'upcomingBookings', 'recentInvoices', 'totalSpent', 'totalBookingsCount'));
    }

    public function bookings(Request $request)
    {
        $user = Auth::user();
        $status = $request->get('status');

        $query = Booking::with(['equipment.primaryImage', 'invoices', 'rental', 'review'])
            ->where('customer_id', $user->id);

        if ($status) {
            $query->where('booking_status', $status);
        }

        $bookings = $query->latest()->paginate(10);

        return view('customer.bookings', compact('bookings', 'status'));
    }

    public function showBooking($id)
    {
        $booking = Booking::with([
            'equipment.primaryImage',
            'invoices.items',
            'invoices.payments',
            'rental.inspections',
            'rental.damageReports',
            'contract',
            'review',
        ])->where('customer_id', Auth::id())->findOrFail($id);

        return view('customer.booking_detail', compact('booking'));
    }

    public function tracking($equipmentId)
    {
        $user = Auth::user();
        
        // Authorization: Farmer must have active or completed booking/rental for this equipment
        $hasAccess = Booking::where('customer_id', $user->id)
            ->where('equipment_id', $equipmentId)
            ->exists();

        if (!$hasAccess && !$user->isAdmin() && !$user->isStaff()) {
            abort(403, 'Unauthorized access to equipment tracking telemetry.');
        }

        $equipment = Equipment::with('primaryImage')->findOrFail($equipmentId);
        $routeHistory = $this->trackingService->getRouteHistory($equipment->id, 50);

        return view('customer.tracking', compact('equipment', 'routeHistory'));
    }

    public function invoices()
    {
        $invoices = Invoice::with(['booking.equipment', 'items', 'payments'])
            ->where('customer_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('customer.invoices', compact('invoices'));
    }

    public function showInvoice($id)
    {
        $invoice = Invoice::with(['booking.equipment', 'customer', 'items', 'payments'])
            ->where('customer_id', Auth::id())
            ->findOrFail($id);

        return view('customer.invoice_detail', compact('invoice'));
    }

    public function storeReview(Request $request)
    {
        $data = $request->validate([
            'booking_id' => ['required', 'exists:bookings,id'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'review_title' => ['required', 'string', 'max:255'],
            'review_text' => ['required', 'string', 'max:2000'],
        ]);

        $booking = Booking::where('customer_id', Auth::id())->findOrFail($data['booking_id']);

        $existing = Review::where('booking_id', $booking->id)->first();
        if ($existing) {
            return back()->with('error', 'You have already submitted a review for this booking.');
        }

        Review::create([
            'booking_id' => $booking->id,
            'equipment_id' => $booking->equipment_id,
            'customer_id' => Auth::id(),
            'owner_id' => $booking->owner_id,
            'rating' => $data['rating'],
            'review_title' => $data['review_title'],
            'review_text' => $data['review_text'],
            'is_approved' => true,
        ]);

        // Recalculate equipment rating avg
        $avg = Review::where('equipment_id', $booking->equipment_id)->avg('rating') ?: 5.0;
        $cnt = Review::where('equipment_id', $booking->equipment_id)->count();
        $booking->equipment->update(['rating_avg' => $avg, 'rating_count' => $cnt]);

        return back()->with('success', 'Thank you! Your review has been published.');
    }

    public function supportTickets()
    {
        $tickets = SupportTicket::with(['equipment', 'booking'])
            ->where('customer_id', Auth::id())
            ->latest()
            ->paginate(10);

        $bookings = Booking::with('equipment')->where('customer_id', Auth::id())->latest()->get();

        return view('customer.support_tickets', compact('tickets', 'bookings'));
    }

    public function storeSupportTicket(Request $request)
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'booking_id' => ['nullable', 'exists:bookings,id'],
            'priority' => ['required', 'in:low,medium,high,urgent'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        $ticketNumber = 'TCK-' . date('Y') . '-' . str_pad((string) (SupportTicket::count() + 1), 5, '0', STR_PAD_LEFT);

        $booking = !empty($data['booking_id']) ? Booking::find($data['booking_id']) : null;

        $ticket = SupportTicket::create([
            'ticket_number' => $ticketNumber,
            'customer_id' => Auth::id(),
            'booking_id' => $booking?->id,
            'equipment_id' => $booking?->equipment_id,
            'subject' => $data['subject'],
            'priority' => $data['priority'],
            'status' => 'open',
        ]);

        SupportTicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'message' => $data['message'],
        ]);

        AuditLogService::log('created', 'support_tickets', $ticket->id);

        return back()->with('success', 'Your support ticket has been submitted. Our team will contact you shortly.');
    }
}
