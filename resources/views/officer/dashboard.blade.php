@extends('layouts.app')

@section('content')
    <!-- Welcome Header -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center mb-12">
        <div>
            <p class="text-sm font-semibold text-blue-600">WELCOME, {{ strtoupper($user->full_name ?? 'OFFICER') }}</p>
            <h1 class="text-6xl font-extrabold text-gray-800 leading-tight">GAVNR<br>ASSET MANAGEMENT</h1>
            <p class="mt-4 text-gray-600 max-w-md">Securely request, manage, and track ministry assets - all in one place.</p>
        </div>
        <div class="relative flex justify-center items-center">
            <img src="{{ asset('images/building.jpg') }}" alt="Building" class="w-96 h-96 rounded-full object-cover shadow-xl">
        </div>
    </div>

    <!-- Stats Section -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center mb-12">
        {{-- Dynamic Stats Cards for Officer Requests --}}
        <div class="bg-white p-6 rounded-lg shadow-md border-b-4 border-yellow-400">
            <h3 class="font-bold text-lg mb-2 text-gray-600">Pending Requests</h3>
            <p class="text-5xl font-bold text-yellow-500">{{ $pendingRequests }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md border-b-4 border-green-400">
            <h3 class="font-bold text-lg mb-2 text-gray-600">Approved Requests</h3>
            <p class="text-5xl font-bold text-green-500">{{ $approvedRequests }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md border-b-4 border-red-400">
            <h3 class="font-bold text-lg mb-2 text-gray-600">Denied Requests</h3>
            <p class="text-5xl font-bold text-red-500">{{ $deniedRequests }}</p>
        </div>
    </div>

    <!-- Dashboard Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow-md">
            <h3 class="font-bold text-xl mb-4">My Current Assets</h3>
            <div class="space-y-4">
                @forelse($currentAssignedRequests as $request)
                <div class="flex items-center space-x-4 p-3 bg-gray-50 rounded-lg">
                    {{-- Use a placeholder image if asset->image_path is not available --}}
                    <img src="{{ asset($request->asset->image_path ?? 'images/placeholder.png') }}"
                         onerror="this.onerror=null;this.src='{{ asset('images/placeholder.png') }}';"
                         alt="{{ $request->asset->asset_name ?? 'Asset' }}"
                         class="w-16 h-12 object-contain bg-white p-1 rounded-md">
                    <div class="flex-grow">
                        <p class="font-semibold">{{ $request->asset->asset_name ?? 'N/A' }}</p>
                        <p class="text-xs text-gray-500">{{ $request->asset->description ?? 'N/A' }}</p>
                    </div>
                    <div class="text-right">
                        {{-- Check if pickup_date (which is return_date in form) exists and format it --}}
                        <p class="text-sm font-semibold text-red-600">Return by {{ \Carbon\Carbon::parse($request->pickup_date)->format('d M, Y') }}</p>
                        <a href="{{ route('officer.return') }}" class="text-xs text-blue-600 hover:underline">Return Now</a>
                    </div>
                </div>
                @empty
                <div class="text-center text-gray-500 p-4">
                    You currently have no assigned assets.
                </div>
                @endforelse
                <div class="text-center text-gray-500 pt-4">
                    <a href="{{ route('officer.assigned-assets') }}" class="text-sm font-semibold text-blue-600 hover:underline">View All My Assets &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Recent Activity Section -->
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="font-bold text-xl mb-4">Recent Activity</h3>
            <ul class="space-y-4">
                @forelse($recentActivities as $activity)
                <li class="flex items-start space-x-3">
                    <div class="w-3 h-3 rounded-full bg-blue-500 mt-1.5 flex-shrink-0"></div>
                    <div>
                        <p class="text-sm text-gray-700">
                            @if($activity->status == 'approved')
                                Your request for <strong class="font-semibold">{{ $activity->asset->asset_name ?? 'an asset' }}</strong> was approved.
                            @elseif($activity->status == 'denied')
                                Your request for <strong class="font-semibold">{{ $activity->asset->asset_name ?? 'an asset' }}</strong> was denied.
                            @elseif($activity->status == 'returned')
                                You returned the <strong class="font-semibold">{{ $activity->asset->asset_name ?? 'asset' }}</strong>.
                            @elseif($activity->status == 'pending')
                                Your request for <strong class="font-semibold">{{ $activity->asset->asset_name ?? 'an asset' }}</strong> is pending.
                            @else
                                Activity for <strong class="font-semibold">{{ $activity->asset->asset_name ?? 'an asset' }}</strong>: {{ ucfirst($activity->status) }}.
                            @endif
                        </p>
                        {{-- CHANGED: Use request_date for diffForHumans() and add null-safe operator --}}
                        <p class="text-xs text-gray-400">{{ $activity->request_date?->diffForHumans() ?? 'N/A' }}</p>
                    </div>
                </li>
                @empty
                <li class="p-3 text-center text-gray-500">No recent activity found.</li>
                @endforelse
            </ul>
        </div>
    </div>
@endsection
