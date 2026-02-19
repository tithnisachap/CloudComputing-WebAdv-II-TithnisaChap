@extends('layouts.app')

@section('content')
<h1 class="text-3xl text-center font-bold mb-8">Table showing all Asset</h1>

{{-- Success Message --}}
@if (session('success'))
    <div class="max-w-4xl mx-auto bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
        <p class="font-bold">Success</p>
        <p>{{ session('success') }}</p>
    </div>
@endif

{{-- Error Messages --}}
@if ($errors->any())
    <div class="max-w-4xl mx-auto bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
        <p class="font-bold">Please fix the following errors:</p>
        <ul class="mt-2 list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="space-y-4 max-w-4xl mx-auto" x-data="{}">
    
    {{-- Check if the $assets variable exists and is not empty --}}
    @forelse ($assets as $asset)
        @php
            // Logic to determine the image based on the asset's name
            $image = match(strtolower($asset->asset_name)) {
                'computer' => asset('images/laptop.png'),
                'car' => asset('images/car.png'),
                'phone' => asset('images/phone.png'),
                'printer' => asset('images/printer.png'),
                'motorcycle' => asset('images/moto.png'),
                default => asset('images/default.png'), // A fallback image
            };

            // Defines the button color based on the asset's status from the database
            $statusColor = match(strtolower($asset->status)) {
                'available' => 'bg-green-500',
                'pending', 'repairing' => 'bg-yellow-500',
                'in use', 'not available', 'borrowed' => 'bg-red-500',
                default => 'bg-gray-400',
            };
        @endphp

        <div class="bg-white p-4 rounded-lg shadow-md space-y-2">
            <div class="flex items-center space-x-6">
                <img src="{{ $image }}" alt="{{ $asset->asset_name }}" class="w-32 h-20 object-contain rounded-md bg-gray-100 p-2">
                <div class="flex-grow">
                    <h2 class="font-bold text-xl">{{ $asset->asset_name }}</h2>
                    <p class="text-gray-600 text-sm">{{ $asset->description }}</p>
                </div>
                <div class="flex flex-wrap gap-2 justify-end items-center min-w-[200px]">
                    <button 
                        @click="$store.dropdown.toggle('{{ $asset->asset_id }}')" 
                        class="text-xs font-semibold py-1 px-3 uppercase rounded-full text-white {{ $statusColor }}"
                        type="button"
                    >
                        {{ $asset->status }}
                    </button>
                </div>
            </div>

            {{-- Show the request form only if the asset is 'available' --}}
            @if(strtolower($asset->status) == 'available')
                <div 
                    x-show="$store.dropdown.isOpen('{{ $asset->asset_id }}')" 
                    x-transition 
                    class="mt-4 bg-gray-50 border border-gray-200 rounded-lg p-4"
                    style="display: none;"
                >
                    <h3 class="text-sm font-semibold text-gray-700 mb-2">Request {{ $asset->asset_name }}</h3>
                    
                    {{-- THIS IS THE CORRECTED FORM ACTION --}}
                    <form method="POST" action="{{ route('officer.request.store') }}" class="space-y-3">
                        @csrf
                        <input type="hidden" name="asset_id" value="{{ $asset->asset_id }}">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="borrow_from-{{ $asset->asset_id }}" class="text-xs font-medium text-gray-600">Borrow From</label>
                                <input type="date" id="borrow_from-{{ $asset->asset_id }}" name="borrow_from" class="w-full mt-1 px-3 py-2 rounded border border-gray-300 text-sm" required>
                            </div>
                            <div>
                                <label for="return_date-{{ $asset->asset_id }}" class="text-xs font-medium text-gray-600">Return Date</label>
                                <input type="date" id="return_date-{{ $asset->asset_id }}" name="return_date" class="w-full mt-1 px-3 py-2 rounded border border-gray-300 text-sm" required>
                            </div>
                        </div>
                        <div>
                            <label for="reason-{{ $asset->asset_id }}" class="text-xs font-medium text-gray-600">Reason</label>
                            <textarea id="reason-{{ $asset->asset_id }}" name="reason" rows="2" class="w-full mt-1 px-3 py-2 rounded border border-gray-300 text-sm" placeholder="Why do you need it?" required></textarea>
                        </div>
                        <div class="text-right">
                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700">Submit Request</button>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    @empty
        {{-- This message will show if the $assets variable is empty or doesn't exist --}}
        <div class="bg-white p-6 rounded-lg shadow-md text-center">
            <p class="text-gray-600">No assets are currently available.</p>
            <p class="text-sm text-gray-400 mt-2">(If you are an admin, please add assets to the inventory.)</p>
        </div>
    @endforelse
</div>

<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.store('dropdown', {
            openKeys: {},
            toggle(key) {
                const wasOpen = this.openKeys[key];
                // Close all other dropdowns
                for (const k in this.openKeys) {
                    this.openKeys[k] = false;
                }
                // If it wasn't open, open it
                if (!wasOpen) {
                    this.openKeys[key] = true;
                }
            },
            isOpen(key) {
                return !!this.openKeys[key]
            }
        });
    });
</script>
@endsection