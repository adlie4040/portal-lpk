@extends('layouts.guest')

@section('content')
<div class="w-full min-h-screen flex items-start justify-center py-16">
    <div class="w-full max-w-lg mx-auto px-6">

        {{-- TITLE + LOGO --}}
        <div class="flex flex-col items-center mb-6">
            <img src="{{ asset('assets/logo.png') }}" class="aicc-logo mb-4" alt="Logo">

            <h1 class="text-2xl md:text-3xl font-extrabold text-gray-800 tracking-wider text-center">
                Create New Password
            </h1>

            <p class="text-sm text-gray-500 mt-1 text-center">
                Enter your new password to complete reset.
            </p>
        </div>

        {{-- CARD --}}
        <div class="aicc-card bg-white p-8 md:p-10 rounded-xl">

            <form method="POST" action="{{ route('password.store') }}" class="space-y-6">
                @csrf

                {{-- TOKEN --}}
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                {{-- EMAIL --}}
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg class="aicc-input-icon w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M16 12a4 4 0 10-8 0 4 4 0 008 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M2 20a10 10 0 0120 0" />
                        </svg>
                    </div>

                    <input type="email" name="email" value="{{ old('email', $request->email) }}"
                           required autocomplete="username"
                           class="block w-full aicc-input pl-12 text-sm text-gray-800 focus:ring-2 focus:ring-indigo-200">
                </div>

                @error('email')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror

                {{-- PASSWORD --}}
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg class="aicc-input-icon w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <rect x="5" y="11" width="14" height="8" rx="2" stroke-width="2"></rect>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 11c.3 0 .65.02.96.07M17 11V9a5 5 0 10-10 0v2"></path>
                        </svg>
                    </div>

                    <input type="password" name="password" required autocomplete="new-password"
                           placeholder="New password"
                           class="block w-full aicc-input pl-12 text-sm text-gray-800 focus:ring-2 focus:ring-indigo-200">
                </div>

                @error('password')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror

                {{-- CONFIRM PASSWORD --}}
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg class="aicc-input-icon w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <rect x="5" y="11" width="14" height="8" rx="2" stroke-width="2"></rect>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 11c.3 0 .65.02.96.07M17 11V9a5 5 0 10-10 0v2"></path>
                        </svg>
                    </div>

                    <input type="password" name="password_confirmation" required autocomplete="new-password"
                           placeholder="Confirm new password"
                           class="block w-full aicc-input pl-12 text-sm text-gray-800 focus:ring-2 focus:ring-indigo-200">
                </div>

                {{-- BUTTON --}}
                <button type="submit"
                    class="w-full py-3 rounded-lg aicc-btn text-white font-semibold text-sm transition">
                    Reset Password
                </button>

                <div class="text-center text-sm mt-4">
                    <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-700">
                        Back to Login
                    </a>
                </div>

            </form>

        </div
