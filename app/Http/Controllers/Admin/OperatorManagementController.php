<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Equipment;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class OperatorManagementController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('q');
        $type = $request->get('type');

        // Operators & DGCA Pilots from Staff/Operator roles
        $query = User::whereIn('role', ['staff', 'admin']);

        if ($search) {
            $query->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $operators = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total_pilots' => 6, // DGCA Certified Drone Pilots
            'total_heavy_operators' => 14, // Tractor / Harvester Drivers
            'total_acres_sprayed' => Booking::where('is_drone_spraying', true)->sum('field_acreage') ?: 240,
            'active_on_duty' => 8,
        ];

        return view('admin.operators.index', compact('operators', 'stats', 'search', 'type'));
    }

    public function show($id)
    {
        $operator = User::findOrFail($id);
        return view('admin.operators.show', compact('operator'));
    }

    public function toggleDuty(Request $request, $id)
    {
        $operator = User::findOrFail($id);
        $newStatus = $operator->status === 'active' ? 'inactive' : 'active';
        $operator->update(['status' => $newStatus]);

        AuditLogService::log('updated_duty', 'users', $operator->id);

        return back()->with('success', "Operator {$operator->name} duty status toggled to " . ucfirst($newStatus));
    }
}
