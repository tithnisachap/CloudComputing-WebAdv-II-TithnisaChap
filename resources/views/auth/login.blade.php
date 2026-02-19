<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Officer Login</title>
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
            <h1 class="text-2xl font-bold text-gray-800">Hi, Welcome Back! 👋</h1>
        </div>

        {{-- Display validation errors if they exist --}}
        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4" role="alert">
                <p class="font-bold">Error</p>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- THIS IS THE CORRECTED FORM --}}
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="text-sm font-medium text-gray-700">Email</label>
                <input type="email" id="email" name="email" required class="w-full px-4 py-3 mt-1 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" value="{{ old('email') }}">
            </div>
            <div>
                <label for="password" class="text-sm font-medium text-gray-700">Password</label>
                <input type="password" id="password" name="password" required class="w-full px-4 py-3 mt-1 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input id="remember-me" name="remember" type="checkbox" class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    <label for="remember-me" class="ml-2 block text-sm text-gray-700">Remember Me</label>
                </div>
                <a href="#" class="text-sm text-blue-600 hover:underline">Forgot Password?</a>
            </div>
            
            {{-- This is now a real submit button --}}
            <button type="submit" class="w-full block text-center py-3 text-white bg-blue-600 rounded-lg hover:bg-blue-700 font-semibold text-md">Login</button>
        </form>

         <div class="relative flex py-2 items-center">
            <div class="flex-grow border-t border-gray-300"></div>
            <span class="flex-shrink mx-4 text-gray-400 text-sm">Or With</span>
            <div class="flex-grow border-t border-gray-300"></div>
        </div>

        <a href="#" class="w-full block text-center py-3 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 font-semibold text-md flex items-center justify-center space-x-2">
            <img src="https://upload.wikimedia.org/wikipedia/commons/c/c1/Google_%22G%22_logo.svg" class="h-5 w-5" alt="Google">
            <span>Login with Google</span>
        </a>

        <div class="text-center text-sm">
            <p class="text-gray-600">Don't have an account? <a href="{{ route('signup') }}" class="font-medium text-blue-600 hover:underline">Sign Up</a></p>
        </div>
    </div>
</body>
</html>