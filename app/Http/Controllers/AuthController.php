<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\UpdateProfileRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function __construct(protected AuthService $authService)
    {
    }

    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle authentication attempt.
     */
    public function login(LoginRequest $request)
    {
        try {
            if ($this->authService->login($request->validated())) {
                $request->session()->regenerate();
                return redirect()->intended(route('dashboard.index'))->with('success', 'Logged in successfully.');
            }
            return back()->withErrors(['email' => 'Invalid credentials'])->onlyInput('email');
        } catch (\Exception $e) {
            Log::error('Login error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'An error occurred during login.']);
        }
    }

    /**
     * Log the user out.
     */
    public function logout(Request $request)
    {
        $this->authService->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }

    /**
     * Show registration form.
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Handle user registration.
     */
    public function register(RegisterRequest $request)
    {
        try {
            $user = $this->authService->register($request->validated());
            $this->authService->loginUser($user);
            return redirect()->route('dashboard.index')->with('success', 'Registration successful.');
        } catch (\Exception $e) {
            Log::error('Registration error: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'Registration failed.']);
        }
    }

    /**
     * Display current user profile.
     */
    public function profile()
    {
        $user = auth()->user();
        
        if ($user->employee) {
            $user->load([
                'employee.departement',
                'employee.salaries' => fn($q) => $q->latest(),
                'employee.promotionsHistory' => fn($q) => $q->latest(),
                'employee.departementsHistory.departement' => fn($q) => $q->latest(),
                'employee.etatsHistory' => fn($q) => $q->latest(),
                'employee.benefices' => fn($q) => $q->where('statut', 'actif')
            ]);
        }

        return view('auth.profile', compact('user'));
    }

    /**
     * Update current user profile.
     */
    public function updateProfile(UpdateProfileRequest $request)
    {
        try {
            $this->authService->updateProfile(auth()->user(), $request->validated());
            return redirect()->route('profile')->with('success', 'Profile updated successfully.');
        } catch (\Exception $e) {
            Log::error('Profile update error: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'Failed to update profile.']);
        }
    }
}
