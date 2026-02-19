<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Invitation;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\URL;

class AuthController extends Controller
{
    // --- REGULAR USER AUTHENTICATION ---

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            // Check if the authenticated user has the 'admin' role
            if (Auth::user()->role === 'admin') {
                Auth::logout(); // Log them out immediately
                return back()->withErrors([
                    'email' => 'Administrators must use the admin login page.',
                ])->onlyInput('email');
            }

            // If not an admin, proceed with regular login
            $request->session()->regenerate();
            return redirect()->intended(route('officer.dashboard'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    // --- ADMIN AUTHENTICATION ---

    /**
     * Display the admin login form.
     */
    public function showAdminLoginForm()
    {
        return view('auth.admin-login');
    }

    /**
     * Handle an admin login request.
     */
    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            if (Auth::user()->role === 'admin') {
                $request->session()->regenerate();
                return redirect()->intended(route('admin.dashboard'));
            }

            Auth::logout();
            return back()->withErrors([
                'email' => 'You do not have admin access.',
            ])->onlyInput('email');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    // --- USER REGISTRATION (DIRECT SIGNUP) ---

    /**
     * Handle a direct user registration request.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:user,username',
            'email' => 'required|string|email|max:255|unique:user,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'full_name' => $validated['full_name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'borrower', // Default role for direct signups
            'phone_number' => null,
            'department' => null,
            'ministry_id' => null,
        ]);

        Auth::login($user);

        return redirect()->route('officer.dashboard')->with('success', 'Account created and logged in!');
    }


    // --- LOGOUT ---

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    // --- ADMIN INVITATION METHODS (Still available if needed for admin to invite specific roles) ---
    public function indexInvite()
    {
        $invitations = Invitation::all();
        return view('admin.invite', compact('invitations'));
    }

    public function storeInvite(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:user,email|unique:invitations,email',
            'role' => 'required|string',
        ]);

        $token = Str::random(32);
        $expiresAt = now()->addDays(7);

        $invitation = Invitation::create([
            'email' => $validated['email'],
            'role' => $validated['role'],
            'token' => $token,
            'expires_at' => $expiresAt,
        ]);

        $inviteLink = URL::temporarySignedRoute(
            'signup',
            $expiresAt,
            ['token' => $token, 'email' => $validated['email']]
        );

        $successMessage = 'Invitation sent successfully to ' . $invitation->email . '!';
        $successMessage .= ' Invite Link: ' . $inviteLink;

        return back()->with('success', $successMessage);
    }
}
