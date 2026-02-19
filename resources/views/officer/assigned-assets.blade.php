@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-8">
    {{-- Sidebar Navigation --}}
    <aside class="col-span-1">
        <h3 class="font-bold text-lg mb-4">Request Menu</h3>
        <ul class="space-y-2">
            <li><a href="{{ route('officer.request-history') }}" class="block px-4 py-2 hover:bg-gray-100 rounded-lg">My Request History</a></li>
            <li><a href="{{ route('officer.assigned-assets') }}" class="block px-4 py-2 bg-blue-100 text-blue-700 font-bold rounded-lg">My Assigned Assets</a></li>
            <li><a href="{{ route('officer.return') }}" class="block px-4 py-2 hover:bg-gray-100 rounded-lg">Return an Asset</a></li>
        </ul>
    </aside>

    {{-- Main Content Area --}}
    <div class="col-span-1 md:col-span-3 bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold mb-6">My Assigned Assets</h2>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 border-b-2 border-gray-200">
                        <th class="p-3 font-semibold text-sm">Asset Type</th>
                        <th class="p-3 font-semibold text-sm">Description</th>
                        <th class="p-3 font-semibold text-sm">Assigned On</th>
                        <th class="p-3 font-semibold text-sm">Return By</th>
                        <th class="p-3 font-semibold text-sm">Status</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Loop through the real $requests variable from the controller --}}
                    @forelse($requests as $request)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3 text-sm font-medium text-gray-900">
                            {{-- asset_name is used as the 'type' --}}
                            {{ $request->asset->asset_name ?? 'N/A' }}
                        </td>
                        <td class="p-3 text-sm">
                            {{ $request->asset->description ?? 'N/A' }}
                        </td>
                        <td class="p-3 text-sm">
                            {{-- The date the admin approved the request --}}
                            {{ \Carbon\Carbon::parse($request->approved_at)->format('M d, Y') }}
                        </td>
                        <td class="p-3 text-sm">
                            {{-- The proposed return date --}}
                            {{ \Carbon\Carbon::parse($request->pickup_date)->format('M d, Y') }}
                        </td>
                        <td class="p-3 text-sm">
                            <span class="font-bold text-green-600">{{ $request->asset->status ?? 'N/A' }}</span>
                        </td>
                    </tr>
                    @empty
                    {{-- This message will show if the officer has no assets assigned --}}
                    <tr>
                        <td colspan="5" class="p-4 text-center text-gray-500">
                            You have no assets currently assigned to you.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
