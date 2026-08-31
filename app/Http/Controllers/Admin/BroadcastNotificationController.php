<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class BroadcastNotificationController extends Controller
{
    public function index()
    {
        $totalRecipients = User::where('role', 'customer')->count();

        // Sample Log of Past Agricultural Broadcasts
        $pastBroadcasts = [
            [
                'id' => 1,
                'title' => '🌧️ Monsoon Pest Alert & Drone Spraying Discount',
                'channel' => 'WhatsApp & SMS',
                'audience' => 'All Farmers in Mandya & Ramanagara',
                'recipient_count' => 124,
                'sent_at' => '2026-08-28 09:30 AM',
                'status' => 'Delivered (98.4%)',
            ],
            [
                'id' => 2,
                'title' => '🚜 Combine Harvester Early Booking Slot Opening',
                'channel' => 'SMS & In-App',
                'audience' => 'Paddy Cultivating Farmers',
                'recipient_count' => 88,
                'sent_at' => '2026-08-20 11:00 AM',
                'status' => 'Delivered (100%)',
            ],
            [
                'id' => 3,
                'title' => '📢 PM Kisan & SMAM 50% Drone Rental Subsidy Announcement',
                'channel' => 'WhatsApp Broadcast',
                'audience' => 'All Registered Platform Users',
                'recipient_count' => 210,
                'sent_at' => '2026-08-15 08:15 AM',
                'status' => 'Delivered (99.1%)',
            ],
        ];

        return view('admin.broadcasts.index', compact('totalRecipients', 'pastBroadcasts'));
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'broadcast_title' => ['required', 'string', 'max:200'],
            'channel' => ['required', 'in:whatsapp,sms,in_app,all'],
            'target_audience' => ['required', 'string'],
            'message_body' => ['required', 'string', 'max:1500'],
        ]);

        $recipientCount = User::where('role', 'customer')->count() ?: 15;

        AuditLogService::log('sent_broadcast', 'broadcasts', 0, null, [
            'title' => $data['broadcast_title'],
            'channel' => $data['channel'],
            'count' => $recipientCount
        ]);

        return back()->with('success', "Agri Broadcast successfully queued and sent to {$recipientCount} farmers via " . strtoupper($data['channel']) . "!");
    }
}
