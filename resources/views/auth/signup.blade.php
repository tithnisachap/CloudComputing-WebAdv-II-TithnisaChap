<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - GAVNR Asset Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-[#F9F5F0] flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md p-10 space-y-6 bg-white rounded-xl shadow-lg">
        <div class="text-center">
            <img src="{{ asset('images/logo.png') }}" alt="GAVNR Logo" class="h-16 mx-auto mb-2">
            <h1 class="text-2xl font-bold text-gray-800">Create Your Officer Account</h1>
            <p class="text-sm text-gray-500">Register directly to manage government assets.</p>
        </div>

        {{-- Success/Error Messages --}}
        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4" role="alert">
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4" role="alert">
                <p class="font-bold">Please fix the following errors:</p>
                <ul class="mt-2 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('signup') }}" class="space-y-4">
            @csrf

            {{-- Hidden field for the invitation token is removed for direct signup --}}
            {{-- <input type="hidden" name="token" value="{{ request()->query('token') }}"> --}}

            <div>
                <label for="full_name" class="block text-sm font-medium text-gray-700">Full Name</label>
                <input type="text" id="full_name" name="full_name" value="{{ old('full_name') }}"
                       placeholder="John Doe" required autofocus
                       class="w-full px-4 py-3 mt-1 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                @error('full_name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}"
                       placeholder="john_doe" required
                       class="w-full px-4 py-3 mt-1 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                @error('username')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" {{-- Removed request()->query('email') --}}
                       placeholder="john.doe@example.com" required
                       class="w-full px-4 py-3 mt-1 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" id="password" name="password"
                       placeholder="••••••••" required
                       class="w-full px-4 py-3 mt-1 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       placeholder="••••••••" required
                       class="w-full px-4 py-3 mt-1 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>

            <button type="submit" class="w-full block text-center py-3 text-white bg-blue-600 rounded-lg hover:bg-blue-700 font-semibold text-md">
                Sign Up
            </button>
        </form>

        <div class="text-center text-sm">
            <p class="text-gray-600">Already have an account? <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:underline">Login</a></p>
        </div>
    </div>
</body>
</html>
