<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GAVNR Asset Management</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#F9F5F0] text-gray-800 antialiased">

    <!-- Header -->
    <header class="bg-[#F9F5F0] sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
             <!-- Logo -->
            <a href="#" class="flex items-center space-x-2">
                <img src="{{ asset('images/logo.png') }}" alt="GAVNR Logo" class="h-12">
            </a>

            <!-- Main Navigation Links -->
            <div class="hidden md:flex items-center space-x-10 text-gray-700 font-medium">
                @if(request()->is('admin*'))
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-600">Home</a>
                    <a href="{{ route('admin.requests') }}" class="hover:text-blue-600">Request</a>
                    <a href="{{ route('admin.assets.index') }}" class="hover:text-blue-600">Assets</a>
                    <a href="{{ route('admin.invite') }}" class="hover:text-blue-600">Invite</a>
                    <a href="{{ route('admin.profile') }}" class="hover:text-blue-600">Profile</a>
                @else
                    <a href="{{ route('officer.dashboard') }}" class="hover:text-blue-600">Home</a>
                    <a href="{{ route('officer.assets') }}" class="hover:text-blue-600">Assets</a>
                    <a href="{{ route('officer.request-history') }}" class="hover:text-blue-600">Request</a>
                    <a href="{{ route('officer.profile') }}" class="hover:text-blue-600">Profile</a>
                        
                @endif
            </div>


        </div>
    </header>

    <!-- Page Content -->
    <main class="container mx-auto px-6 py-8 min-h-[calc(100vh-280px)]">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[#3D2C24] text-gray-300">
        <div class="container mx-auto px-6 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- About Section -->
                <div class="col-span-1 md:col-span-2">
                    <img src="{{ asset('images/logo.png') }}" alt="GAVNR Logo" class="h-16 mb-4 brightness-0 invert">
                    <p class="text-sm text-gray-400 max-w-sm">
                        The GAVNR system is a web platform designed to help ministries efficiently manage and track public assets, replacing paperwork and improving accountability.
                    </p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-white text-lg font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2 text-sm">
                        
                        <li><a href="#" class="hover:text-white">Help Center</a></li>
                        <li><a href="#" class="hover:text-white">Privacy Policy</a></li>
                    </ul>
                </div>

                <!-- Contact & Social -->
                <div>
                    <h3 class="text-white text-lg font-semibold mb-4">Contact Us</h3>
                    <ul class="space-y-2 text-sm">
                        <li><p>Phnom Penh, Cambodia</p></li>
                        <li><p>info@gavnr.gov.kh</p></li>
                        <li><p>(+855) 12 345 678</p></li>
                    </ul>
                    <div class="flex space-x-4 mt-6">
                        <a href="#" class="text-gray-400 hover:text-white">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" /></svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.71v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84" /></svg>
                        </a>
                    </div>
                </div>
            </div>
            <div class="mt-12 border-t border-gray-700 pt-8 text-center text-sm">
                <p>&copy; {{ date('Y') }} GAVNR Asset Management. Created by Phalborith, Vichera & Tithnisa.</p>
            </div>
        </div>
    </footer>
</body>
</html>
