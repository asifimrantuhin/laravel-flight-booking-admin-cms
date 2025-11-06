<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        try {
            // Check user exists (Allow B2B users as admins)
            $user = DB::table('users')
                ->where('email', $credentials['email'])
                ->whereIn('user_type', ['B2B', 'Admin']) // Only allow B2B or Admin users
                ->first();

            if (!$user) {
                return back()->withErrors(['email' => 'Invalid credentials or insufficient permissions'])->withInput();
            }

            // Verify password
            if (!Hash::check($credentials['password'], $user->password)) {
                return back()->withErrors(['email' => 'Invalid credentials'])->withInput();
            }

            // Store user in session
            session([
                'admin_id' => $user->id,
                'admin_email' => $user->email,
                'admin_name' => $user->first_name . ' ' . $user->last_name,
                'admin_type' => $user->user_type,
            ]);

            return redirect()->route('admin.dashboard')->with('success', 'Welcome back!');
        } catch (\Exception $e) {
            \Log::error('Admin login error: ' . $e->getMessage());
            return back()->withErrors(['email' => 'Login failed: ' . $e->getMessage()])->withInput();
        }
    }

    public function showRegister()
    {
        return view('admin.auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'phone' => 'nullable|string|max:20',
        ]);

        try {
            DB::table('users')->insert([
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'phone' => $validated['phone'] ?? null,
                'user_type' => 'B2B', // Create as B2B user
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect()->route('admin.login')->with('success', 'Admin account created! Please login.');
        } catch (\Exception $e) {
            \Log::error('Admin registration error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Registration failed: ' . $e->getMessage()])->withInput();
        }
    }

    public function logout(Request $request)
    {
        session()->forget(['admin_id', 'admin_email', 'admin_name', 'admin_type']);
        session()->flush();

        return redirect()->route('admin.login')->with('success', 'Logged out successfully');
    }
}

