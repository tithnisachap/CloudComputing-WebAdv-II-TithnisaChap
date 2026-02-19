@extends('layouts.app')

@section('content')
    <!-- Admin Sidebar Menu (Removed as per user's previous request for officer pages, assuming consistent design) -->
    {{-- If you want to keep a sidebar for admin, uncomment and adjust --}}
    {{-- <aside class="col-span-1">
        <h3 class="font-bold text-lg mb-4">Admin Menu</h3>
        <ul class="space-y-2">
            <li><a href="{{ route('admin.requests') }}" class="block px-4 py-2 hover:bg-gray-100 rounded-lg">Manage Requests</a></li>
            <li><a href="{{ route('admin.assets.index') }}" class="block px-4 py-2 hover:bg-gray-100 rounded-lg">Asset Management</a></li>
            <li><a href="{{ route('admin.inventory') }}" class="block px-4 py-2 hover:bg-gray-100 rounded-lg">Asset Inventory (Placeholder)</a></li>
            <li><a href="{{ route('admin.maintenance') }}" class="block px-4 py-2 hover:bg-gray-100 rounded-lg">Maintenance History (Placeholder)</a></li>
            <li><a href="{{ route('admin.profile') }}" class="block px-4 py-2 hover:bg-gray-100 rounded-lg">Profile (Placeholder)</a></li>
            <li><a href="{{ route('admin.invite') }}" class="block px-4 py-2 hover:bg-gray-100 rounded-lg">Invite Users</a></li>
        </ul>
    </aside> --}}

    <!-- Main Content Area (Adjusted col-span if sidebar is removed) -->
    <div class="col-span-4"> {{-- Changed to col-span-4 to take full width if sidebar is removed --}}
        <!-- Welcome Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold">Admin Dashboard</h1>
                <p class="text-gray-500">Welcome back, Administrator. Here's an overview of the system.</p>
            </div>
            <div>
                <a href="{{ route('admin.assets.create') }}" class="bg-blue-600 text-white font-semibold py-2 px-5 rounded-lg hover:bg-blue-700 transition-colors">
                    + Add New Asset
                </a>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 text-left mb-8">
            {{-- Dynamic Stats Cards --}}
            <div class="bg-white p-6 rounded-lg shadow-md flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-gray-500">Total Assets</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $totalAssets }}</p>
                </div>
                <div class="w-12 h-12 flex items-center justify-center rounded-full bg-gray-100 text-gray-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V7m-4 0V5a2 2 0 00-2-2H9a2 2 0 00-2 2v2m5 0h.01M12 12h.01M12 16h.01M16 12h.01M16 16h.01"></path></svg>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-gray-500">Available Assets</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $availableAssets }}</p>
                </div>
                <div class="w-12 h-12 flex items-center justify-center rounded-full bg-green-100 text-green-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-gray-500">Assets In Use</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $assetsInUse }}</p>
                </div>
                <div class="w-12 h-12 flex items-center justify-center rounded-full bg-blue-100 text-blue-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.523 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.523 18.246 18 16.5 18c-1.747 0-3.332.477-4.5 1.253"></path></svg>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-gray-500">Pending Requests</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $pendingRequests }}</p>
                </div>
                <div class="w-12 h-12 flex items-center justify-center rounded-full bg-yellow-100 text-yellow-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17l-3 3m0 0l-3-3m3 3V3"></path></svg>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-gray-500">Approved This Month</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $approvedRequestsThisMonth }}</p>
                </div>
                <div class="w-12 h-12 flex items-center justify-center rounded-full bg-green-100 text-green-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-gray-500">Total Users</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $totalUsers }}</p>
                </div>
                <div class="w-12 h-12 flex items-center justify-center rounded-full bg-purple-100 text-purple-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H2v-2a3 3 0 015.356-1.857M17 20v-2c0-.653-.122-1.278-.356-1.857M12 11V9m0 0V7m0 2h2m-2 0H8m7 10v-2c0-.653-.122-1.278-.356-1.857m-4.5-1.5a4 4 0 11-8 0 4 4 0 018 0zm9 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-gray-500">Total Invitations</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $totalInvitations }}</p>
                </div>
                <div class="w-12 h-12 flex items-center justify-center rounded-full bg-pink-100 text-pink-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8m-9 13h9V8L12 3 3 8v13h9z"></path></svg>
                </div>
            </div>
        </div>

        <!-- Dashboard Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow-md">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-bold text-xl">Recent Asset Requests</h3>
                    <a href="{{ route('admin.requests') }}" class="text-sm font-semibold text-blue-600 hover:underline">View All &rarr;</a>
                </div>
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-50 border-b-2">
                            <th class="p-3 font-semibold text-sm">Asset</th>
                            <th class="p-3 font-semibold text-sm">Requested By</th>
                            <th class="p-3 font-semibold text-sm">Date</th>
                            <th class="p-3 font-semibold text-sm">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentRequests as $request)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3 text-sm font-medium">{{ $request->asset->asset_name ?? 'N/A' }}</td>
                            <td class="p-3 text-sm">{{ $request->user->full_name ?? 'N/A' }}</td>
                            <td class="p-3 text-sm">{{ \Carbon\Carbon::parse($request->request_date)->format('M d, Y') }}</td>
                            <td class="p-3 text-sm">
                                @php
                                    $colorClass = 'bg-gray-100 text-gray-800';
                                    if ($request->status == 'approved') $colorClass = 'bg-green-100 text-green-800';
                                    if ($request->status == 'pending') $colorClass = 'bg-yellow-100 text-yellow-800';
                                    if ($request->status == 'denied') $colorClass = 'bg-red-100 text-red-800';
                                @endphp
                                <span class="text-xs font-bold inline-block py-1 px-3 uppercase rounded-full {{ $colorClass }}">{{ $request->status }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="p-3 text-center text-gray-500">No recent requests found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Quick Actions & Inventory Summary -->
            <div class="space-y-8">
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="font-bold text-xl mb-4">Quick Actions</h3>
                    <div class="space-y-3">
                        <a href="{{ route('admin.requests') }}" class="block w-full text-center bg-gray-800 text-white font-semibold py-3 rounded-lg hover:bg-gray-900 transition-colors">Manage Requests</a>
                        <a href="{{ route('admin.invite') }}" class="block w-full text-center bg-blue-600 text-white font-semibold py-3 rounded-lg hover:bg-blue-700 transition-colors">Invite New User</a>
                        <a href="{{ route('admin.assets.index') }}" class="block w-full text-center bg-purple-600 text-white font-semibold py-3 rounded-lg hover:bg-purple-700 transition-colors">Manage Assets</a>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="font-bold text-xl mb-4">Inventory Summary by Category</h3>
                    <ul class="space-y-3">
                        @forelse($categorizedAssets as $item)
                        <li class="flex justify-between items-center text-sm">
                            <span class="text-gray-600">{{ $item->category_name }}</span>
                            <span class="font-bold">{{ $item->count }} units</span>
                        </li>
                        @empty
                        <li class="p-3 text-center text-gray-500">No categorized assets found.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection