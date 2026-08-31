<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            AuditLogService::log('login', 'auth', $user->id, null, ['status' => 'logged_in']);

            return $this->redirectBasedOnRole($user);
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function quickLogin($role)
    {
        $emailMap = [
            'admin' => 'admin@agrirent.com',
            'owner' => 'owner@agrirent.com',
            'customer' => 'customer@agrirent.com',
            'staff' => 'staff@agrirent.com',
        ];

        if (isset($emailMap[$role])) {
            $user = User::where('email', $emailMap[$role])->first();
            if ($user) {
                Auth::login($user);
                AuditLogService::log('quick_login', 'auth', $user->id);
                return $this->redirectBasedOnRole($user);
            }
        }

        return redirect()->route('login')->with('error', 'Demo user not found.');
    }

    public function showRegisterForm()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'max:20'],
            'role' => ['required', 'in:customer,owner'],
            'district' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'role' => $data['role'],
            'district' => $data['district'] ?? null,
            'state' => $data['state'] ?? 'Karnataka',
            'status' => 'active',
            'is_verified' => $data['role'] === 'customer', // owners need verification
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);
        AuditLogService::log('register', 'auth', $user->id, null, ['role' => $user->role]);

        return $this->redirectBasedOnRole($user);
    }

    public function profile()
    {
        $user = Auth::user();
        return view('auth.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'village' => ['nullable', 'string', 'max:100'],
            'taluk' => ['nullable', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'pincode' => ['nullable', 'string', 'max:10'],
            'password' => ['nullable', 'confirmed', Password::min(6)],
        ]);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);
        AuditLogService::log('profile_updated', 'users', $user->id);

        return back()->with('success', 'Profile updated successfully!');
    }

    public function logout(Request $request)
    {
        $userId = Auth::id();
        AuditLogService::log('logout', 'auth', $userId);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'You have been logged out successfully.');
    }

    private function redirectBasedOnRole(User $user)
    {
        if ($user->isAdmin() || $user->isStaff()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isOwner()) {
            return redirect()->route('owner.dashboard');
        } else {
            return redirect()->route('customer.dashboard');
        }
    }
}
