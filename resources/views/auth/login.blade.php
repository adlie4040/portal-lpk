@extends('layouts.guest')

@section('content')
<div class="w-full min-h-screen flex items-start justify-center py-16">
    <div class="w-full max-w-3xl mx-auto px-6">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start">

            {{-- LEFT: big centered box (form) --}}
            <div class="order-2 md:order-1 md:col-span-2">

                <div class="flex flex-col items-center mb-6">
                    {{-- LOGO --}}
                    <img src="{{ asset('assets/logo.png') }}" alt="Logo" class="aicc-logo mb-4" />

                    {{-- TITLE --}}
                    <h1 class="text-2xl md:text-3xl font-extrabold text-gray-800 tracking-wider">
                        LPK/SO JEA SERVICE INDONESIA
                    </h1>

                    <p class="text-sm text-gray-500 mt-2">
                        Sign in to start your session.
                    </p>
                </div>

                {{-- CARD --}}
                <div class="aicc-card bg-white aicc-card p-8 md:p-10 mx-auto max-w-2xl">

                    {{-- Show validation errors --}}
                    @if ($errors->any())
                        <div class="mb-4">
                            <ul class="text-sm text-red-600">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-5">
                        @csrf

                        {{-- EMAIL --}}
                        <div class="relative">
                            <label for="email" class="sr-only">Email</label>

                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <svg class="aicc-input-icon w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0z" />
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2 20a10 10 0 0120 0" />
                                </svg>
                            </div>

                            <input id="email" type="email" name="email" value="{{ old('email') }}"
                                   required autofocus autocomplete="username"
                                   placeholder="Username or email"
                                   class="block w-full aicc-input pl-12 text-sm text-gray-800 focus:ring-2 focus:ring-indigo-200">
                        </div>

                        {{-- PASSWORD --}}
                        <div class="relative">
                            <label for="password" class="sr-only">Password</label>

                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <svg class="aicc-input-icon w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c.324 0 .646.023.964.068M17 11V9a5 5 0 10-10 0v2" />
                                  <rect width="14" height="8" x="5" y="11" rx="2" ry="2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>

                            <input id="password" type="password" name="password" required autocomplete="current-password"
                                   placeholder="Password"
                                   class="block w-full aicc-input pl-12 text-sm text-gray-800 focus:ring-2 focus:ring-indigo-200">
                        </div>

                        {{-- ROW: remember + forgot --}}
                        <div class="flex items-center justify-between">
                            <label class="flex items-center gap-2 text-sm text-gray-600">
                                <input type="checkbox" name="remember" class="h-4 w-4 rounded border-gray-300">
                                Remember me
                            </label>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-700">
                                    Forgot password?
                                </a>
                            @endif
                        </div>

                        {{-- SUBMIT --}}
                        <div>
                            <button type="submit" class="w-full aicc-btn text-white font-semibold py-3 rounded-lg aicc-btn transition transform hover:translate-y-0.5">
                                Log In
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- ensure lucide SVG icons are rendered if used --}}
<script>
  if (window.lucide) window.lucide.createIcons();
</script>
@endsection
