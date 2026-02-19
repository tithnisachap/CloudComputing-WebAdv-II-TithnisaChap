@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4">
    <h1 class="text-3xl text-center font-bold mb-2">Manage Asset Requests</h1>
    <p class="text-center text-gray-500 mb-8">Approve or deny incoming requests from officers.</p>

    {{-- Display success messages --}}
    @if (session('success'))
        <div class="max-w-4xl mx-auto bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3">Asset Name</th>
                        <th scope="col" class="px-6 py-3">Requested By</th>
                        <th scope="col" class="px-6 py-3">Request Date</th>
                        <th scope="col" class="px-6 py-3">Proposed Return</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                        <th scope="col" class="px-6 py-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($requests as $request)
                        <tr class="bg-white border-b hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">{{ $request->asset->asset_name ?? 'N/A' }}</td>
                            <td class="px-6 py-4">{{ $request->user->full_name ?? 'N/A' }}</td>
                            <td class="px-6 py-4">{{ \Carbon\Carbon::parse($request->request_date)->format('M d, Y') }}</td>
                            <td class="px-6 py-4">{{ \Carbon\Carbon::parse($request->pickup_date)->format('M d, Y') }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if(strtolower($request->status) == 'pending') bg-yellow-100 text-yellow-800 @endif
                                    @if(strtolower($request->status) == 'approved') bg-green-100 text-green-800 @endif
                                    @if(strtolower($request->status) == 'denied') bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($request->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                {{-- Only show buttons if the request is pending --}}
                                @if(strtolower($request->status) == 'pending')
                                    <div class="flex justify-center space-x-2">
                                        {{-- APPROVE FORM --}}
                                        <form method="POST" action="{{ route('admin.requests.update', $request) }}">
                                            @csrf
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="font-medium text-green-600 hover:underline">Approve</button>
                                        </form>

                                        {{-- DENY FORM --}}
                                        <form method="POST" action="{{ route('admin.requests.update', $request) }}">
                                            @csrf
                                            <input type="hidden" name="status" value="denied">
                                            <button type="submit" class="font-medium text-red-600 hover:underline">Deny</button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">No asset requests found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection