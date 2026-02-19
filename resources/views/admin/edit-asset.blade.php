@extends('layouts.app')

@section('content')
<div class="grid grid-cols-4 gap-8">
    <aside class="col-span-1">
        <h3 class="font-bold text-lg mb-4">Asset Menu</h3>
        <ul class="space-y-2">
            <li><a href="{{ route('admin.assets.index') }}" class="block px-4 py-2 bg-green-200 text-green-800 font-bold rounded-lg">Asset Management</a></li>
            <li><a href="{{ route('admin.inventory') }}" class="block px-4 py-2 hover:bg-gray-100 rounded-lg">Asset Inventory (Placeholder)</a></li>
            <li><a href="{{ route('admin.maintenance') }}" class="block px-4 py-2 hover:bg-gray-100 rounded-lg">Maintenance History (Placeholder)</a></li>
        </ul>
    </aside>

    <div class="col-span-3">
        <div class="bg-white p-8 rounded-lg shadow-md">
            <h2 class="text-2xl font-bold mb-6">Edit Asset: {{ $asset->asset_name }} (ID: {{ $asset->asset_id }})</h2>

            {{-- Success and Error Messages --}}
            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                    <p class="font-bold">Success!</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                    <p class="font-bold">Oops! Please fix the following errors:</p>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Use PATCH method for update requests --}}
            <form action="{{ route('admin.assets.update', $asset->asset_id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PATCH') {{-- Or @method('PUT') --}}

                <div>
                    <label for="asset_name" class="block text-sm font-medium text-gray-700">Asset Name</label>
                    <input type="text" name="asset_name" id="asset_name" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" value="{{ old('asset_name', $asset->asset_name) }}" required>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" id="description" rows="3" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">{{ old('description', $asset->description) }}</textarea>
                </div>

                <div>
                    <label for="category_id" class="block text-sm font-medium text-gray-700">Category</label>
                    <select name="category_id" id="category_id" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="">Select a category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->category_id }}" {{ old('category_id', $asset->category_id) == $category->category_id ? 'selected' : '' }}>
                                {{ $category->category_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                    <select name="status" id="status" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="">Select status</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status }}" {{ old('status', $asset->status) == $status ? 'selected' : '' }}>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="buy_at" class="block text-sm font-medium text-gray-700">Purchase Date (Optional)</label>
                    <input type="date" name="buy_at" id="buy_at" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" value="{{ old('buy_at', $asset->buy_at ? \Carbon\Carbon::parse($asset->buy_at)->format('Y-m-d') : '') }}">
                </div>

                <div class="flex space-x-4">
                    <button type="submit" class="w-full py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Update Asset
                    </button>
                    <a href="{{ route('admin.assets.index') }}" class="w-full py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 text-center">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection