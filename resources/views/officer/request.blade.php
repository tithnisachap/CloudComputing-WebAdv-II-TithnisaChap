@extends('layouts.app')
@section('content')
<div class="grid grid-cols-4 gap-8">
    <aside class="col-span-1">
        <h3 class="font-bold text-lg mb-4">Officer Menu</h3>
        <ul class="space-y-2">
            <li><a href="{{ route('officer.request') }}" class="block px-4 py-2 bg-green-200 text-green-800 font-bold rounded-lg">Request Form</a></li>
            <li><a href="{{ route('officer.request-history') }}" class="block px-4 py-2 hover:bg-gray-100 rounded-lg">My Request</a></li>
            <li><a href="{{ route('officer.return') }}" class="block px-4 py-2 hover:bg-gray-100 rounded-lg">Return Form</a></li>
            <li><a href="{{ route('officer.assigned-assets') }}" class="block px-4 py-2 hover:bg-gray-100 rounded-lg">Inventory</a></li>
        </ul>
    </aside>
    <div class="col-span-3 bg-white p-8 rounded-lg shadow-md">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <div>
                <h2 class="text-2xl font-bold mb-2">Form for requesting assets:</h2>
                <p class="text-sm text-gray-600">Use this form to request an item you need. Please select the asset type, choose the borrowing dates, and provide a reason for your request.</p>
            </div>
            <form class="space-y-4">
                <div><input type="text" class="w-full px-4 py-3 bg-gray-50 border rounded-lg" placeholder="Name"></div>
                <div><input type="email" class="w-full px-4 py-3 bg-gray-50 border rounded-lg" placeholder="Email"></div>
                <div><input type="text" class="w-full px-4 py-3 bg-gray-50 border rounded-lg" placeholder="Asset Type"></div>
                <div class="grid grid-cols-2 gap-4">
                    <div><input type="date" class="w-full px-4 py-3 bg-gray-50 border rounded-lg"></div>
                    <div><input type="date" class="w-full px-4 py-3 bg-gray-50 border rounded-lg"></div>
                </div>
                <div><textarea rows="4" class="w-full px-4 py-3 bg-gray-50 border rounded-lg" placeholder="Type your reason here"></textarea></div>
                <button type="submit" class="w-full py-3 text-center text-white bg-gray-800 rounded-lg font-semibold">Submit</button>
            </form>
        </div>
    </div>
</div>
@endsection