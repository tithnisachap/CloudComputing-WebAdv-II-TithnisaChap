@extends('layouts.app')

@section('content')
<div class="grid grid-cols-4 gap-8"> {{-- Changed to grid layout to accommodate sidebar --}}
    <!-- Admin Sidebar Menu -->
    <aside class="col-span-1">
        <h3 class="font-bold text-lg mb-4">Asset Menu</h3>
        <ul class="space-y-2">
            <li><a href="{{ route('admin.assets.index') }}" class="block px-4 py-2 hover:bg-gray-100 rounded-lg">Asset Management</a></li>
            <li><a href="{{ route('admin.inventory') }}" class="block px-4 py-2 hover:bg-gray-100 rounded-lg">Asset Inventory</a></li>
            <li><a href="{{ route('admin.maintenance') }}" class="block px-4 py-2 bg-green-200 text-green-800 font-bold rounded-lg">Maintenance History </a></li>
        </ul>
    </aside>

    <!-- Main Content Area -->
    <div class="col-span-3"> {{-- Adjusted to col-span-3 to fit next to sidebar --}}
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-2xl font-bold mb-1">Maintenance History</h2>
            <p class="text-gray-500 mb-6">This page will eventually display a log of all repairs and checkups for system assets.</p>

            <div class="text-center p-10 bg-gray-50 rounded-lg border-2 border-dashed border-gray-200">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.525.322 1.017.093 1.348-.684l.22-.441zM12 10.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"></path>
                </svg>
                <h3 class="mt-2 text-sm font-semibold text-gray-900">Feature Under Development</h3>
                <p class="mt-1 text-sm text-gray-500">Maintenance logging and history will be available in a future update.</p>
            </div>
        </div>
    </div>
</div>
@endsection
