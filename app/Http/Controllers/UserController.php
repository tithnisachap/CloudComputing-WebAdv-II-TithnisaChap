<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // =========================================================================
    // USER PROFILE METHODS (for both Officer and Admin)
    // =========================================================================

    /**
     * Show the user's profile page with their current information.
     */
    public function showProfile()
    {
        $user = Auth::user();
        // Determine which view to return based on user role
        if ($user->role === 'admin') {
            return view('admin.profile', ['user' => $user]);
        }
        return view('officer.profile', ['user' => $user]);
    }

    /**
     * Update the user's profile information.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:255', Rule::unique('user')->ignore($user->user_id, 'user_id')],
            'phone_number' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->full_name = $validated['full_name'];
        $user->username = $validated['username'];
        $user->phone_number = $validated['phone_number'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        // Redirect based on user role
        if ($user->role === 'admin') {
            return redirect()->route('admin.profile')->with('success', 'Your profile has been updated successfully!');
        }
        return redirect()->route('officer.profile')->with('success', 'Your profile has been updated successfully!');
    }


    // =========================================================================
    // ADMIN INVITATION METHODS
    // =========================================================================

    /**
     * Display a listing of all invitations (Admin functionality).
     */
    public function indexInvite()
    {
        $invitations = Invitation::all();
        return view('admin.invite', compact('invitations'));
    }

    /**
     * Store a new invitation (Admin functionality).
     */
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
            ['token' => $token, 'email' => $validated['email']] // Pass email to pre-fill form
        );

        $successMessage = 'Invitation sent successfully to ' . $invitation->email . '!';
        $successMessage .= ' Invite Link: ' . $inviteLink; // Uncomment for debugging/displaying link

        return back()->with('success', $successMessage);
    }
}
