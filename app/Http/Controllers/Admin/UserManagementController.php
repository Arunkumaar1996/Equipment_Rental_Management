<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('q');
        $role = $request->get('role');
        $status = $request->get('status');

        $query = User::query();

        if ($search) {
            $query->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('village', 'like', "%{$search}%")
                    ->orWhere('district', 'like', "%{$search}%");
            });
        }

        if ($role) {
            $query->where('role', $role);
        }

        if ($status) {
            $query->where('status', $status);
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total_users' => User::count(),
            'admins_count' => User::whereIn('role', ['admin', 'super_admin'])->count(),
            'staff_count' => User::where('role', 'staff')->count(),
            'owners_count' => User::where('role', 'owner')->count(),
            'customers_count' => User::where('role', 'customer')->count(),
        ];

        return view('admin.users.index', compact('users', 'stats', 'search', 'role', 'status'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20', 'unique:users,phone'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'in:customer,owner,staff,admin,super_admin'],
            'status' => ['required', 'in:active,inactive,suspended'],
            'is_verified' => ['nullable', 'boolean'],
            'address' => ['nullable', 'string', 'max:500'],
            'village' => ['nullable', 'string', 'max:100'],
            'taluk' => ['nullable', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'pincode' => ['nullable', 'string', 'max:10'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'status' => $data['status'],
            'is_verified' => $request->boolean('is_verified', true),
            'address' => $data['address'] ?? null,
            'village' => $data['village'] ?? null,
            'taluk' => $data['taluk'] ?? null,
            'district' => $data['district'] ?? null,
            'state' => $data['state'] ?? 'Karnataka',
            'pincode' => $data['pincode'] ?? null,
            'email_verified_at' => now(),
            'phone_verified_at' => now(),
        ]);

        AuditLogService::log('created_user', 'users', $user->id, null, ['role' => $user->role, 'email' => $user->email]);

        return redirect()->route('admin.users.index')
            ->with('success', "User account for {$user->name} ({$user->role}) created successfully!");
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'string', 'max:20', Rule::unique('users', 'phone')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:6'],
            'role' => ['required', 'in:customer,owner,staff,admin,super_admin'],
            'status' => ['required', 'in:active,inactive,suspended'],
            'is_verified' => ['nullable', 'boolean'],
            'address' => ['nullable', 'string', 'max:500'],
            'village' => ['nullable', 'string', 'max:100'],
            'taluk' => ['nullable', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'pincode' => ['nullable', 'string', 'max:10'],
        ]);

        $updateData = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'role' => $data['role'],
            'status' => $data['status'],
            'is_verified' => $request->boolean('is_verified'),
            'address' => $data['address'] ?? $user->address,
            'village' => $data['village'] ?? $user->village,
            'taluk' => $data['taluk'] ?? $user->taluk,
            'district' => $data['district'] ?? $user->district,
            'state' => $data['state'] ?? $user->state,
            'pincode' => $data['pincode'] ?? $user->pincode,
        ];

        if (!empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        $oldRole = $user->role;
        $user->update($updateData);

        AuditLogService::log('updated_user', 'users', $user->id, ['role' => $oldRole], ['role' => $user->role]);

        return redirect()->route('admin.users.index')
            ->with('success', "User account {$user->name} updated successfully!");
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot delete your own currently logged-in account!');
        }

        $userName = $user->name;
        $user->delete();

        AuditLogService::log('deleted_user', 'users', $id, ['name' => $userName]);

        return back()->with('success', "User account {$userName} has been removed.");
    }

    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot suspend your own account!');
        }

        $newStatus = $user->status === 'active' ? 'suspended' : 'active';
        $user->update(['status' => $newStatus]);

        AuditLogService::log('toggle_user_status', 'users', $user->id, null, ['status' => $newStatus]);

        return back()->with('success', "User {$user->name} status changed to " . ucfirst($newStatus));
    }
}
