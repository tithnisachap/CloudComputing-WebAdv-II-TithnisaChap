<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class AssetController extends Controller
{
    /**
     * Display a listing of all available assets for an officer to request.
     */
    public function index()
    {
        $assets = Asset::where('status', 'Available')->get();
        return view('officer.assets', ['assets' => $assets]);
    }

    /**
     * Display a listing of all assets for the admin.
     */
    public function adminIndex()
    {
        $assets = Asset::with('category')->get();
        return view('admin.assets', ['assets' => $assets]);
    }

    /**
     * Show the form for creating a new asset.
     */
    public function create()
    {
        $categories = Category::all();
        $statuses = ['available', 'in use', 'repairing', 'disposed'];
        return view('admin.create-asset', compact('categories', 'statuses'));
    }

    /**
     * Store a newly created asset in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'status' => ['required', 'string', Rule::in(['available', 'in use', 'repairing', 'disposed'])],
            'buy_at' => 'nullable|date',
            'category_id' => 'required|integer|exists:categories,category_id',
        ]);

        Asset::create($validated);

        return redirect()->route('admin.assets.index')->with('success', 'Asset created successfully!');
    }

    /**
     * Show the form for editing the specified asset.
     */
    public function edit(Asset $asset)
    {
        $categories = Category::all();
        $statuses = ['available', 'in use', 'repairing', 'disposed'];
        return view('admin.edit-asset', compact('asset', 'categories', 'statuses'));
    }

    /**
     * Update the specified asset in storage.
     */
    public function update(Request $request, Asset $asset)
    {
        $validated = $request->validate([
            'asset_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'status' => ['required', 'string', Rule::in(['available', 'in use', 'repairing', 'disposed'])],
            'buy_at' => 'nullable|date',
            'category_id' => 'required|integer|exists:categories,category_id',
        ]);

        $asset->update($validated);

        return redirect()->route('admin.assets.index')->with('success', 'Asset updated successfully!');
    }

    /**
     * Remove the specified asset from storage.
     */
    public function destroy(Asset $asset)
    {
        $asset->delete();

        return redirect()->route('admin.assets.index')->with('success', 'Asset deleted successfully!');
    }

    /**
     * Display a summary of available assets by category for the admin inventory page.
     */
    public function inventorySummary()
    {
        $inventoryItems = Asset::select('categories.category_name', DB::raw('count(*) as available_stock'))
            ->join('categories', 'assets.category_id', '=', 'categories.category_id')
            ->where('assets.status', 'available')
            ->groupBy('categories.category_name')
            ->get();

        return view('admin.inventory', compact('inventoryItems'));
    }


    /**
     * Shows only the assets currently assigned to the logged-in officer.
     */
    public function assignedAssets()
    {
        $userId = Auth::id();

        $assignedRequests = AssetRequest::where('user_id', $userId)
                                        ->where('status', 'approved')
                                        ->whereHas('asset', function ($query) {
                                            $query->where('status', 'In Use');
                                        })
                                        ->with('asset')
                                        ->get();

        return view('officer.assigned-assets', ['requests' => $assignedRequests]);
    }
}
