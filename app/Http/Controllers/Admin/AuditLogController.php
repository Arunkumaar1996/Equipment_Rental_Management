<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::with('user');

        if ($request->filled('module')) {
            $query->where('module', $request->get('module'));
        }

        if ($request->filled('action')) {
            $query->where('action', $request->get('action'));
        }

        $logs = $query->latest()->paginate(20)->withQueryString();

        return view('admin.audit_logs.index', compact('logs'));
    }
}
