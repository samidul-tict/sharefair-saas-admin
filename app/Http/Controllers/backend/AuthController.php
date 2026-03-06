<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserRoleMapping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function index(){
        return view('backend.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Find user by email
        $user = User::where('email', $credentials['email'])->first();

        // Verify password and check role
        // if ($user && Hash::check($credentials['password'], $user->password)) {
        if ($user->password === md5($credentials['password'])) {

            // Check if the user has role_value = 'SAAS_ADM'
            $hasRole = UserRoleMapping::where('user_id', $user->id)
                        ->where('role_value', 'SAAS_ADM')
                        ->where('is_active', true)
                        ->exists();

            if (!$hasRole) {
                return back()->withErrors([
                    'email' => 'Access denied. You do not have the required role.',
                ])->withInput($request->only('email'));
            }

            // ✅ Passed all checks → Login
            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'))
                            ->with('success', 'Login successful!');
        }

        // ❌ Invalid credentials
        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->withInput($request->only('email'));
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
