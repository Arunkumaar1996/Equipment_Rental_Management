<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use App\Models\SupportTicketMessage;
use App\Services\AuditLogService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupportTicketController extends Controller
{
    public function index(Request $request)
    {
        $query = SupportTicket::with(['customer', 'equipment', 'booking']);

        if ($request->filled('status')) {
            $query->where('status', $request->get('status'));
        }

        $tickets = $query->latest()->paginate(10);

        return view('admin.support.index', compact('tickets'));
    }

    public function show($id)
    {
        $ticket = SupportTicket::with(['customer', 'equipment', 'booking', 'messages.user'])->findOrFail($id);

        return view('admin.support.show', compact('ticket'));
    }

    public function reply(Request $request, $id)
    {
        $ticket = SupportTicket::findOrFail($id);

        $data = $request->validate([
            'message' => ['required', 'string', 'max:3000'],
            'status' => ['nullable', 'in:open,in_progress,waiting,resolved,closed'],
        ]);

        SupportTicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'message' => $data['message'],
            'is_internal_note' => false,
        ]);

        if (!empty($data['status'])) {
            $ticket->update([
                'status' => $data['status'],
                'closed_at' => in_array($data['status'], ['resolved', 'closed']) ? Carbon::now() : null,
            ]);
        }

        AuditLogService::log('ticket_replied', 'support_tickets', $ticket->id);

        return back()->with('success', 'Reply submitted successfully!');
    }
}
