@extends('layouts.app')

@section('content')
<div class="grid grid-cols-4 gap-8">
    <aside class="col-span-1">
        <h3 class="font-bold text-lg mb-4">Asset Menu</h3>
        <ul class="space-y-2">
            <li><a href="{{ route('admin.assets.index') }}" class="block px-4 py-2 bg-green-200 text-green-800 font-bold rounded-lg">Asset Management</a></li>
            <li><a href="{{ route('admin.inventory') }}" class="block px-4 py-2 hover:bg-gray-100 rounded-lg">Asset Inventory </a></li>
            <li><a href="{{ route('admin.maintenance') }}" class="block px-4 py-2 hover:bg-gray-100 rounded-lg">Maintenance History </a></li>
        </ul>
    </aside>

    <div class="col-span-3">
        <div class="bg-white p-6 rounded-lg shadow-md">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold">Assets Management</h2>
                {{-- Link to the asset creation page --}}
                <a href="{{ route('admin.assets.create') }}" class="bg-blue-600 text-white font-semibold py-2 px-4 rounded-lg hover:bg-blue-700 flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    <span>Create New Asset</span>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-50 border-b-2 border-gray-200">
                            <th class="p-3 font-semibold text-sm">ID</th>
                            <th class="p-3 font-semibold text-sm">Asset Name</th>
                            <th class="p-3 font-semibold text-sm">Category</th>
                            <th class="p-3 font-semibold text-sm">Status</th>
                            <th class="p-3 font-semibold text-sm">Buy Date</th>
                            <th class="p-3 font-semibold text-sm text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assets as $asset)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3 text-sm text-gray-500">{{ $asset->asset_id }}</td>
                            <td class="p-3 text-sm font-medium">{{ $asset->asset_name }}</td>
                            {{-- Check if category exists before accessing its name --}}
                            <td class="p-3 text-sm">{{ $asset->category->category_name ?? 'N/A' }}</td>
                            <td class="p-3 text-sm">
                                @php
                                    $statusColorClass = 'bg-gray-100 text-gray-800';
                                    if ($asset->status == 'available') $statusColorClass = 'bg-green-100 text-green-800';
                                    if ($asset->status == 'pending') $statusColorClass = 'bg-yellow-100 text-yellow-800';
                                    if ($asset->status == 'in use') $statusColorClass = 'bg-blue-100 text-blue-800';
                                    if ($asset->status == 'borrowed') $statusColorClass = 'bg-blue-100 text-blue-800'; // Assuming 'borrowed' is similar to 'in use' for coloring
                                    if ($asset->status == 'denied') $statusColorClass = 'bg-red-100 text-red-800';
                                    if ($asset->status == 'repairing') $statusColorClass = 'bg-purple-100 text-purple-800';
                                    if ($asset->status == 'returned') $statusColorClass = 'bg-gray-200 text-gray-800';
                                @endphp
                                <span class="text-xs font-bold inline-block py-1 px-3 uppercase rounded-full {{ $statusColorClass }}">{{ $asset->status }}</span>
                            </td>
                            <td class="p-3 text-sm">{{ $asset->buy_at ? \Carbon\Carbon::parse($asset->buy_at)->format('M d, Y') : 'N/A' }}</td>
                            <td class="p-3 text-sm text-center space-x-2">
                                {{-- Edit Button (will link to edit form) --}}
                                <a href="#" class="py-1 px-3 bg-yellow-400 text-white rounded text-xs font-bold hover:bg-yellow-500">Edit</a>
                                {{-- Delete Button (will be a form) --}}
                                <form action="#" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="py-1 px-3 bg-red-500 text-white rounded text-xs font-bold hover:bg-red-600" onclick="return confirm('Are you sure you want to delete this asset?');">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="p-3 text-center text-gray-500">No assets found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection