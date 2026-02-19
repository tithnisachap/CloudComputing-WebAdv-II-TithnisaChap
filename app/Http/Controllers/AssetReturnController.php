<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetRequest; // We need AssetRequest to update its status
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AssetReturnController extends Controller
{
    /**
     * Show the form for returning an asset, listing assets assigned to the officer.
     */
    public function create()
    {
        $userId = Auth::id();

        // Fetch asset requests that are approved and currently 'In Use' by the logged-in user
        $assignedRequests = AssetRequest::where('user_id', $userId)
                                        ->where('status', 'approved')
                                        ->whereHas('asset', function ($query) {
                                            $query->where('status', 'In Use');
                                        })
                                        ->with('asset') // Eager load asset details
                                        ->get();

        return view('officer.return', compact('assignedRequests'));
    }

    /**
     * Store a newly created asset return in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_request_id' => 'required|integer|exists:asset_requests,request_id',
            'return_condition' => ['required', 'string', Rule::in(['good', 'fair', 'damaged'])],
            'return_remarks' => 'nullable|string|max:5000',
            'return_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Optional photo upload
        ]);

        // Find the original asset request
        $assetRequest = AssetRequest::findOrFail($validated['asset_request_id']);

        // Update the asset request status to 'returned' and add return details
        $assetRequest->status = 'returned';
        $assetRequest->returned_at = now();
        $assetRequest->return_condition = $validated['return_condition'];
        $assetRequest->return_remarks = $validated['return_remarks'];

        // Handle photo upload if present
        if ($request->hasFile('return_photo')) {
            $photoPath = $request->file('return_photo')->store('returns', 'public');
            $assetRequest->return_photo_path = $photoPath;
        }

        $assetRequest->save();

        // Update the asset's status back to 'Available'
        $asset = Asset::findOrFail($assetRequest->asset_id);
        $asset->status = 'Available';
        $asset->save();

        return redirect()->route('officer.assigned-assets')->with('success', 'Asset has been successfully returned!');
    }
}
