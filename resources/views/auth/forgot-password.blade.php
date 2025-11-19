@extends('layouts.guest')

@section('content')
<div class="w-full min-h-screen flex items-start justify-center py-16">
    <div class="w-full max-w-lg mx-auto px-6">

        {{-- TITLE + LOGO --}}
        <div class="flex flex-col items-center mb-6">
            <img src="{{ asset('assets/logo.png') }}" class="aicc-logo mb-4" alt="Logo">

            <h1 class="text-2xl md:text-3xl font-extrabold text-gray-800 tracking-wider text-center">
                Reset Your Password
            </h1>

            <p class="text-sm text-gray-500 mt-1 text-center">
                Enter your email to receive a password reset link.
            </p>
        </div>

        {{-- CARD --}}
        <div class="aicc-card bg-white p-8 md:p-10 rounded-xl">

            {{-- SUCCESS MESSAGE --}}
            @if (session('status'))
                <div class="mb-4 text-green-600 text-sm font-medium">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                @csrf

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

                    <input id="email" type="email" name="email" required autofocus
                        value="{{ old('email') }}"
                        placeholder="Enter your registered email"
                        class="block w-full aicc-input pl-12 text-sm text-gray-800 focus:ring-2 focus:ring-indigo-200">
                </div>

                {{-- ERRORS --}}
                @error('email')
                    <p class="text-red-600 text-sm">{{ $message }}</p>
                @enderror

                {{-- BUTTON --}}
                <button type="submit"
                    class="w-full py-3 rounded-lg aicc-btn text-white font-semibold text-sm transition">
                    Send Reset Link
                </button>

                <div class="text-center text-sm mt-4">
                    <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-700">
                        Back to Login
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
