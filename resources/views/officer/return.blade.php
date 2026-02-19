@extends('layouts.app')

@section('content')
<div class="grid grid-cols-4 gap-8">
    {{-- Officer Sidebar Menu (Removed as per user's previous request for consistency) --}}
    {{-- If you want to keep a sidebar for officer, uncomment and adjust --}}
    {{-- <aside class="col-span-1">
        <h3 class="font-bold text-lg mb-4">Officer Menu</h3>
        <ul class="space-y-2">
            <li><a href="{{ route('officer.request-history') }}" class="block px-4 py-2 hover:bg-gray-100 rounded-lg">My Request</a></li>
            <li><a href="{{ route('officer.return') }}" class="block px-4 py-2 bg-green-200 text-green-800 font-bold rounded-lg">Return Form</a></li>
            <li><a href="{{ route('officer.assigned-assets') }}" class="block px-4 py-2 hover:bg-gray-100 rounded-lg">Inventory</a></li>
        </ul>
    </aside> --}}

    <div class="col-span-4"> {{-- Adjusted to col-span-4 to take full width --}}
        <div class="bg-white p-8 rounded-lg shadow-md">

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

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                <div>
                    <h2 class="text-2xl font-bold mb-2">Form for returning assets:</h2>
                    <p class="text-sm text-gray-600">Use this form to return a borrowed item. Please fill in the information and provide a reason or proof of damage if applicable.</p>
                </div>

                <form method="POST" action="{{ route('officer.return.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <label for="asset_request_id" class="block text-sm font-medium text-gray-700">Select Asset to Return</label>
                        <select name="asset_request_id" id="asset_request_id" class="w-full px-4 py-3 bg-gray-50 border rounded-lg" required>
                            <option value="">-- Select an assigned asset --</option>
                            @forelse($assignedRequests as $request) {{-- CORRECTED VARIABLE NAME HERE --}}
                                <option value="{{ $request->request_id }}" {{ old('asset_request_id') == $request->request_id ? 'selected' : '' }}>
                                    {{ $request->asset->asset_name ?? 'Unknown Asset' }} (Requested: {{ \Carbon\Carbon::parse($request->request_date)->format('M d, Y') }})
                                </option>
                            @empty
                                <option value="" disabled>No assets currently assigned to you for return.</option>
                            @endforelse
                        </select>
                        @error('asset_request_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="return_condition" class="block text-sm font-medium text-gray-700">Return Condition</label>
                        <select name="return_condition" id="return_condition" class="w-full px-4 py-3 bg-gray-50 border rounded-lg" required>
                            <option value="">-- Select condition --</option>
                            <option value="good" @selected(old('return_condition') == 'good')>Good</option>
                            <option value="fair" @selected(old('return_condition') == 'fair')>Fair</option>
                            <option value="damaged" @selected(old('return_condition') == 'damaged')>Damaged</option>
                        </select>
                        @error('return_condition')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="return_remarks" class="block text-sm font-medium text-gray-700">Remarks (Optional)</label>
                        <textarea name="return_remarks" id="return_remarks" rows="4" class="w-full px-4 py-3 bg-gray-50 border rounded-lg" placeholder="Any additional notes or details about the return...">{{ old('return_remarks') }}</textarea>
                        @error('return_remarks')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="return_photo" class="block text-sm font-medium text-gray-700">Upload Photo (Optional Proof)</label>
                        <input type="file" name="return_photo" id="return_photo" class="w-full mt-1 text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"/>
                        @error('return_photo')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="w-full py-3 text-center text-white bg-gray-800 rounded-lg font-semibold hover:bg-gray-900">Submit Return</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
