<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - GAVNR Asset Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-[#F9F5F0]">
    <div class="flex min-h-screen">
        <!-- Decorative Side Panel -->
        <div class="w-1/2 bg-cover bg-center hidden md:block" style="background-image: url('https://i.imgur.com/gKEMnqu.png');">
            <div class="bg-black/50 w-full h-full flex flex-col justify-between p-10">
                <div>
                    <img src="{{ asset('images/logo.png') }}" alt="GAVNR Logo" class="h-16 brightness-0 invert">
                </div>
                <div>
                    <h1 class="text-4xl font-bold text-white">GAVNR</h1>
                    <p class="text-white/80">Government Asset Management Portal</p>
                </div>
            </div>
        </div>

        <!-- Login Form Panel -->
        <div class="w-full md:w-1/2 flex items-center justify-center p-8">
            <div class="w-full max-w-md space-y-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Admin Login</h1>
                    <p class="text-gray-500 mt-2">Welcome back, please sign in to your account.</p>
                </div>

                {{-- Success/Error Messages from session --}}
                @if (session('status'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4" role="alert">
                        {{ session('status') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4" role="alert">
                        {{ session('error') }}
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

                <form class="space-y-6" method="POST" action="{{ route('admin.login') }}">
                    @csrf

                    <div>
                        <label for="email" class="text-sm font-medium text-gray-700">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="w-full px-4 py-3 mt-1 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition"
                               required autofocus>
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="text-sm font-medium text-gray-700">Password</label>
                        <input type="password" id="password" name="password"
                               class="w-full px-4 py-3 mt-1 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition"
                               required>
                        @error('password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember-me" name="remember" type="checkbox" class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <label for="remember-me" class="ml-2 block text-sm text-gray-700">Remember Me</label>
                        </div>
                        <a href="#" class="text-sm text-blue-600 hover:underline">Forgot Password?</a>
                    </div>

                    <div>
                        <button type="submit" class="w-full block text-center py-3 text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors font-semibold text-md">
                            Login
                        </button>
                    </div>
                </form>

                <div class="text-center text-sm">
                    <a href="{{ route('main') }}" class="text-gray-500 hover:text-blue-600">&larr; Back to Role Selection</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
