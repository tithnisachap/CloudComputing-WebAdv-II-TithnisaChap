<?php

namespace App\Http\Controllers;

use App\Models\AssetRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class OfficerDashboardController extends Controller
{
    /**
     * Display the officer dashboard with personalized statistics and recent activities.
     */
    public function index()
    {
        $user = Auth::user(); // Get the currently logged-in user

        // 1. Fetch counts for officer's requests
        $pendingRequests = AssetRequest::where('user_id', $user->user_id)
                                       ->where('status', 'pending')
                                       ->count();

        $approvedRequests = AssetRequest::where('user_id', $user->user_id)
                                        ->where('status', 'approved')
                                        ->count();

        $deniedRequests = AssetRequest::where('user_id', $user->user_id)
                                      ->where('status', 'denied')
                                      ->count();

        // 2. Fetch officer's current assigned assets (status 'approved' in request, 'In Use' in asset)
        $currentAssignedRequests = AssetRequest::where('user_id', $user->user_id)
                                               ->where('status', 'approved')
                                               ->whereHas('asset', function ($query) {
                                                   $query->where('status', 'In Use');
                                               })
                                               ->with('asset') // Eager load asset details
                                               ->get();

        // 3. Fetch recent activities (e.g., last 5 requests/returns by this officer)
        // Combine requests (pending, approved, denied) and returned items for activity log
        $recentActivities = AssetRequest::where('user_id', $user->user_id)
                                        ->with(['asset']) // Load asset details
                                        ->orderBy('request_date', 'desc') // CHANGED: Order by request_date instead of created_at
                                        ->limit(5) // Limit to a few recent activities
                                        ->get();

        return view('officer.dashboard', compact(
            'user',
            'pendingRequests',
            'approvedRequests',
            'deniedRequests',
            'currentAssignedRequests',
            'recentActivities'
        ));
    }
}
