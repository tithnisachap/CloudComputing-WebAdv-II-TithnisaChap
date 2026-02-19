@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-3xl text-center font-bold mb-8">My Profile</h1>

    {{-- Display Success or Error Messages --}}
    @if (session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg" role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif
    @if ($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg" role="alert">
            <p class="font-bold">Please fix the following errors:</p>
            <ul class="mt-2 list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white p-8 rounded-2xl shadow-lg">
        <div class="text-center mb-8">
            {{-- Profile Picture Section - COMMENTED OUT --}}
            {{--
            <img class="w-32 h-32 rounded-full mx-auto border-4 border-white shadow-md" src="{{ asset('images/profile.jpg') }}" alt="Profile Picture">
            --}}
            <h2 class="text-3xl font-bold mt-4">{{ $user->full_name }}</h2>
            <p class="text-gray-500">{{ $user->email }}</p>
        </div>

        {{-- The Profile Update Form --}}
        <form method="POST" action="{{ route('officer.profile.update') }}" class="space-y-6">
            @csrf
            @method('PATCH') {{-- Use PATCH method for updates --}}

            <div>
                <label for="full_name" class="text-sm font-medium text-gray-700">Full Name</label>
                <input type="text" id="full_name" name="full_name" value="{{ old('full_name', $user->full_name) }}" class="w-full px-4 py-3 mt-1 bg-gray-50 border border-gray-300 rounded-lg" required>
            </div>

            <div>
                <label for="username" class="text-sm font-medium text-gray-700">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}" class="w-full px-4 py-3 mt-1 bg-gray-50 border border-gray-300 rounded-lg" required>
            </div>

            <div>
                <label for="phone_number" class="text-sm font-medium text-gray-700">Phone Number</label>
                <input type="text" id="phone_number" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}" class="w-full px-4 py-3 mt-1 bg-gray-50 border border-gray-300 rounded-lg">
            </div>

            <hr class="my-6">

            <p class="text-lg font-semibold">Change Password</p>
            <p class="text-sm text-gray-500 -mt-4 mb-4">Leave these fields blank to keep your current password.</p>

            <div>
                <label for="password" class="text-sm font-medium text-gray-700">New Password</label>
                <input type="password" id="password" name="password" class="w-full px-4 py-3 mt-1 bg-gray-50 border border-gray-300 rounded-lg">
            </div>

            <div>
                <label for="password_confirmation" class="text-sm font-medium text-gray-700">Confirm New Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="w-full px-4 py-3 mt-1 bg-gray-50 border border-gray-300 rounded-lg">
            </div>

            <button type="submit" class="w-full py-3 text-center text-white bg-blue-600 rounded-lg font-semibold hover:bg-blue-700">Update Profile</button>
        </form>

        {{-- Secure Logout Form --}}
        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf
            <button type="submit" class="w-full py-3 text-center text-red-600 bg-red-100 rounded-lg hover:bg-red-200 font-semibold">Logout</button>
        </form>
    </div>
</div>
@endsection
