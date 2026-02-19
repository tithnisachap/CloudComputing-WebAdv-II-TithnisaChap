@extends('layouts.app')

@section('content')
<div class="grid grid-cols-4 gap-8"> {{-- Main grid container for sidebar and content --}}
    <!-- Admin Sidebar Menu -->
    <aside class="col-span-1">
        <h3 class="font-bold text-lg mb-4">Asset Menu</h3> {{-- Changed title to "Admin Menu" for consistency --}}
        <ul class="space-y-2">
            <li><a href="{{ route('admin.assets.index') }}" class="block px-4 py-2 hover:bg-gray-100 rounded-lg">Asset Management</a></li>
            <li><a href="{{ route('admin.inventory') }}" class="block px-4 py-2 bg-green-200 text-green-800 font-bold rounded-lg">Asset Inventory</a></li>
            <li><a href="{{ route('admin.maintenance') }}" class="block px-4 py-2 hover:bg-gray-100 rounded-lg">Maintenance History </a></li>
    </aside>

    <!-- Main Content Area -->
    <div class="col-span-3"> {{-- Adjusted to col-span-3 to fit next to sidebar --}}
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold">Asset Inventory Summary</h1>
                <p class="text-gray-500">An overview of available assets grouped by category.</p>
            </div>
            <a href="{{ route('admin.assets.create') }}" class="bg-blue-600 text-white font-semibold py-2 px-5 rounded-lg hover:bg-blue-700 transition-colors flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                <span>Add New Asset</span>
            </a>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md">
            <div class="mb-4">
                {{-- This search input is currently static; functionality would need to be added --}}
                <input type="text" placeholder="Search inventory by category name..." class="w-full px-4 py-2 border rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-50 border-b-2 border-gray-200">
                            <th class="p-3 font-semibold text-sm">Category</th>
                            <th class="p-3 font-semibold text-sm">Available Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($inventoryItems as $item)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3 text-sm font-medium">{{ $item->category_name }}</td>
                            <td class="p-3 text-sm font-bold">{{ $item->available_stock }} units</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" class="p-3 text-center text-gray-500">No available inventory items found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
