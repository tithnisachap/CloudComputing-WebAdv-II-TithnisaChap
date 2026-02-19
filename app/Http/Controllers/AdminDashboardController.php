<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetRequest;
use App\Models\User;
use App\Models\Invitation;
use App\Models\Category;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    /**
     * Display the admin dashboard with summary statistics.
     */
    public function index()
    {
        $totalAssets = Asset::count();
        $availableAssets = Asset::where('status', 'available')->count();
        $assetsInUse = Asset::whereIn('status', ['in use', 'borrowed'])->count();
        $pendingRequests = AssetRequest::where('status', 'pending')->count();
        $totalUsers = User::count();
        $totalInvitations = Invitation::count();

        $approvedRequestsThisMonth = AssetRequest::where('status', 'approved')
                                                ->whereYear('approved_at', Carbon::now()->year)
                                                ->whereMonth('approved_at', Carbon::now()->month)
                                                ->count();

        $recentRequests = AssetRequest::with(['user', 'asset'])
                                      ->latest('request_date')
                                      ->limit(5)
                                      ->get();

        $categorizedAssets = Asset::select('categories.category_name', DB::raw('count(assets.asset_id) as count'))
                                  ->join('categories', 'assets.category_id', '=', 'categories.category_id')
                                  ->groupBy('categories.category_name')
                                  ->get();

        return view('admin.dashboard', compact(
            'totalAssets',
            'availableAssets',
            'assetsInUse',
            'pendingRequests',
            'totalUsers',
            'totalInvitations',
            'approvedRequestsThisMonth',
            'recentRequests',
            'categorizedAssets'
        ));
    }
}
