@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white p-8 rounded-2xl shadow-lg">
    {{-- Profile Picture Section - COMMENTED OUT --}}
    {{--
    <div class="relative">
        <!-- Using a different, more generic profile picture for the admin -->
        <img class="w-32 h-32 rounded-full mx-auto border-4 border-white shadow-md" src="{{ asset ('images/profile1.jpg') }}" alt="Admin Profile Picture">
    </div>
    --}}
    <div class="text-center mt-4">
        <h1 class="text-3xl font-bold">{{ $user->full_name ?? 'Admin User' }}</h1>
        <p class="text-gray-500">@ {{ $user->username ?? 'admin_user' }}</p>
    </div>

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

    <form action="{{ route('admin.profile.update') }}" method="POST" class="text-left mt-8 space-y-4">
        @csrf
        @method('PATCH') {{-- Use PATCH method for updates --}}

        <div>
            <label for="full_name" class="block text-sm font-medium text-gray-700">Full Name</label>
            <input type="text" name="full_name" id="full_name" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" value="{{ old('full_name', $user->full_name) }}" required>
        </div>

        <div>
            <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
            <input type="text" name="username" id="username" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" value="{{ old('username', $user->username) }}" required>
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input type="email" name="email" id="email" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-100 cursor-not-allowed" value="{{ $user->email }}" readonly>
            <p class="mt-1 text-xs text-gray-500">Email cannot be changed.</p>
        </div>

        <div>
            <label for="phone_number" class="block text-sm font-medium text-gray-700">Phone Number</label>
            <input type="text" name="phone_number" id="phone_number" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" value="{{ old('phone_number', $user->phone_number) }}">
        </div>

        <div>
            <label for="department" class="block text-sm font-medium text-gray-700">Department</label>
            <input type="text" name="department" id="department" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-100 cursor-not-allowed" value="{{ $user->department ?? 'N/A' }}" readonly>
            <p class="mt-1 text-xs text-gray-500">Department can only be changed by system administrators.</p>
        </div>

        <div>
            <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
            <input type="text" name="role" id="role" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-100 cursor-not-allowed" value="{{ ucfirst($user->role) ?? 'N/A' }}" readonly>
            <p class="mt-1 text-xs text-gray-500">Role cannot be changed.</p>
        </div>

        <h3 class="text-lg font-bold mt-6 mb-2">Change Password</h3>
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">New Password</label>
            <input type="password" name="password" id="password" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm New Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
        </div>

        <button type="submit" class="w-full py-3 text-center text-white bg-blue-600 rounded-lg font-semibold hover:bg-blue-700">Update Profile</button>
    </form>

    {{-- Logout Button --}}
    <form action="{{ route('logout') }}" method="POST" class="mt-8">
        @csrf
        <button type="submit" class="w-full py-3 text-center text-red-600 bg-red-100 rounded-lg hover:bg-red-200 font-semibold">Logout</button>
    </form>
</div>
@endsection
