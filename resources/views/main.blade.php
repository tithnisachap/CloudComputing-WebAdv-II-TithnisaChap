<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - GAVNR Asset Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-[#3D2C24] flex items-center justify-center min-h-screen">
    <div class="text-center p-12 bg-white/90 rounded-2xl shadow-2xl max-w-lg">
        <img src="{{ asset('images/logo.png') }}" alt="GAVNR Logo" class="h-20 mx-auto mb-4">
        <h1 class="text-3xl font-bold text-gray-800 mb-4">Welcome to GAVNR Asset Management</h1>
        <div class="flex justify-center space-x-6 mt-8">
            <a href="{{ route('admin.login') }}" class="px-12 py-4 bg-white text-gray-800 font-bold rounded-lg text-lg border-2 border-gray-300 hover:bg-gray-100 transition-colors">Admin</a>
            <a href="{{ route('login') }}" class="px-12 py-4 bg-white text-gray-800 font-bold rounded-lg text-lg border-2 border-gray-300 hover:bg-gray-100 transition-colors">Officer</a>
        </div>
    </div>
</body>
</html>