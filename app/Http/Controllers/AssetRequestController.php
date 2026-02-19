<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Carbon\Carbon; // Added for date calculations

class AssetRequestController extends Controller
{
    /**
     * Display a listing of all asset requests for the admin.
     */
    public function index()
    {
        $requests = AssetRequest::with(['user', 'asset'])->latest('request_date')->get();
        return view('admin.requests', ['requests' => $requests]);
    }

    /**
     * Update the status of a specific asset request.
     */
    public function updateStatus(Request $request, AssetRequest $assetRequest)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['approved', 'denied'])],
        ]);

        $assetRequest->status = $validated['status'];
        $assetRequest->approved_by = Auth::id();
        $assetRequest->approved_at = now();
        $assetRequest->save();

        if ($validated['status'] === 'approved') {
            $assetRequest->asset->status = 'In Use';
        } else {
            $assetRequest->asset->status = 'Available';
        }
        $assetRequest->asset->save();

        return redirect()->route('admin.requests')->with('success', 'The request has been updated successfully.');
    }

    /**
     * Store a newly created asset request from an officer.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_id' => 'required|integer|exists:assets,asset_id',
            'borrow_from' => 'required|date',
            'return_date' => 'required|date|after_or_equal:borrow_from',
            'reason' => 'required|string|max:5000',
        ]);

        $asset = Asset::findOrFail($validated['asset_id']);
        if (strtolower($asset->status) !== 'available') {
            return back()->withErrors(['asset_id' => 'This asset is no longer available.']);
        }

        AssetRequest::create([
            'user_id' => Auth::id(),
            'asset_id' => $validated['asset_id'],
            'request_date' => $validated['borrow_from'],
            'pickup_date' => $validated['return_date'],
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

        $asset->status = 'Pending';
        $asset->save();

        return redirect()->route('officer.assets')
            ->with('success', 'Your request has been submitted and is pending approval.');
    }

    /**
     * Display the logged-in officer's request history.
     */
    public function history()
    {
        $userId = Auth::id();
        // Get all requests for the logged-in user, eager load asset and user details
        $requests = AssetRequest::where('user_id', $userId)
                                ->with(['asset', 'user'])
                                ->latest('request_date') // Order by most recent request
                                ->get();

        return view('officer.request-history', ['requests' => $requests]);
    }
}
