@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
<div class="text-center py-16 space-y-8">
    <h1 class="text-4xl md:text-6xl font-extrabold text-gray-900 leading-tight">
        Welcome to <span class="text-blue-600">GAVNR</span> Asset Management
    </h1>

    <p class="text-gray-600 text-lg md:text-xl max-w-2xl mx-auto">
        Securely request, manage, and track ministry assets — all in one place.
    </p>

    <div class="flex justify-center space-x-4 mt-8">
        <a href="{{ route('login') }}" class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
            Login
        </a>
        <a href="{{ route('register') }}" class="px-6 py-3 bg-gray-100 text-gray-700 font-semibold rounded-lg hover:bg-gray-200 transition">
            Sign Up
        </a>
    </div>

    <div class="mt-16">
        <img src="https://i.imgur.com/3XQ12CB.png" alt="Asset Illustration" class="mx-auto w-full max-w-3xl rounded-lg shadow-lg">
    </div>
</div>
@endsection
