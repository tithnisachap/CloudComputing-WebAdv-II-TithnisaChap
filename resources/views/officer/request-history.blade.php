@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-8">
    {{-- Sidebar Navigation --}}
    <aside class="col-span-1">
        <h3 class="font-bold text-lg mb-4">Request Menu</h3>
        <ul class="space-y-2">
            <li><a href="{{ route('officer.request-history') }}" class="block px-4 py-2 bg-blue-100 text-blue-700 font-bold rounded-lg">My Request History</a></li>
            <li><a href="{{ route('officer.assigned-assets') }}" class="block px-4 py-2 hover:bg-gray-100 rounded-lg">My Assigned Assets</a></li>
            <li><a href="{{ route('officer.return') }}" class="block px-4 py-2 hover:bg-gray-100 rounded-lg">Return an Asset</a></li>
        </ul>
    </aside>

    {{-- Main Content Area --}}
    <div class="col-span-1 md:col-span-3 bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold mb-6">My Request History</h2>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 border-b-2 border-gray-200">
                        <th class="p-3 font-semibold text-sm">Asset Name</th>
                        <th class="p-3 font-semibold text-sm">Request Date</th>
                        <th class="p-3 font-semibold text-sm">Proposed Return</th>
                        <th class="p-3 font-semibold text-sm">Status</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Loop through the real $requests variable from the controller --}}
                    @forelse($requests as $request)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3 text-sm font-medium text-gray-900">
                            {{-- Access the related asset's name --}}
                            {{ $request->asset->asset_name ?? 'Asset Not Found' }}
                        </td>
                        <td class="p-3 text-sm">
                            {{-- Format the date for readability --}}
                            {{ \Carbon\Carbon::parse($request->request_date)->format('M d, Y') }}
                        </td>
                         <td class="p-3 text-sm">
                            {{-- The 'pickup_date' column holds the proposed return date --}}
                            {{ \Carbon\Carbon::parse($request->pickup_date)->format('M d, Y') }}
                        </td>
                        <td class="p-3 text-sm">
                            {{-- Dynamically set the status color --}}
                            <span class="text-xs font-bold inline-block py-1 px-3 uppercase rounded-full 
                                @if(strtolower($request->status) == 'approved') bg-green-100 text-green-800 @endif
                                @if(strtolower($request->status) == 'pending') bg-yellow-100 text-yellow-800 @endif
                                @if(strtolower($request->status) == 'denied') bg-red-100 text-red-800 @endif
                                @if(strtolower($request->status) == 'returned') bg-blue-100 text-blue-800 @endif">
                                {{ ucfirst($request->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    {{-- This message will show if the officer has no requests --}}
                    <tr>
                        <td colspan="4" class="p-4 text-center text-gray-500">
                            You have not made any asset requests yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection