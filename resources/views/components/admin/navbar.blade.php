<header 
    class="
        h-[72px]
        sticky top-0
        flex items-center justify-between
        px-8
        bg-white/70 dark:bg-gray-900/60
        backdrop-blur-md
        border-b border-gray-200/70 dark:border-gray-700/60
        shadow-[0_1px_4px_rgba(0,0,0,0.06)]
        transition-all
        z-30
    "
>

    {{-- LEFT SECTION: TOGGLE SIDEBAR + PAGE TITLE --}}
    <div class="flex items-center gap-4">

        {{-- TOGGLE SIDEBAR --}}
        <button 
            @click="$dispatch('toggle-sidebar')"
            class="w-10 h-10 flex items-center justify-center 
                   rounded-xl hover:bg-gray-100 dark:hover:bg-gray-800 
                   transition"
        >
            <i x-ignore data-lucide="menu" class="w-6 h-6 text-gray-700 dark:text-gray-200"></i>
        </button>

        {{-- PAGE TITLE --}}
        <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
            @yield('page-title', '')
        </h2>

    </div>


    {{-- RIGHT SECTION: ACTION BUTTONS --}}
    <div class="flex items-center gap-4">

        {{-- DARK MODE --}}
        <button 
            @click="
                darkMode = !darkMode; 
                localStorage.setItem('darkMode', darkMode)
            "
            class="w-10 h-10 flex items-center justify-center 
                   rounded-xl hover:bg-gray-100 dark:hover:bg-gray-800 
                   transition"
        >
            <i x-ignore data-lucide="moon" class="w-5 h-5 text-gray-700 dark:hidden"></i>
            <i x-ignore data-lucide="sun" class="w-5 h-5 text-gray-300 hidden dark:block"></i>
        </button>

        {{-- FULLSCREEN --}}
        <button 
            onclick="document.documentElement.requestFullscreen()" 
            class="w-10 h-10 flex items-center justify-center 
                   rounded-xl hover:bg-gray-100 dark:hover:bg-gray-800 
                   transition"
        >
            <i x-ignore data-lucide="maximize" class="w-5 h-5 text-gray-700 dark:text-gray-300"></i>
        </button>

        {{-- PROFILE DROPDOWN --}}
        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" class="flex items-center gap-2">
                <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}" 
                     class="w-10 h-10 rounded-xl shadow-sm">
                <span class="text-sm font-medium text-gray-700 dark:text-gray-200">
                    {{ Auth::user()->name }}
                </span>
            </button>

            <div x-show="open"
                @click.outside="open = false"
                x-transition
                class="absolute right-0 mt-3 w-44 bg-white dark:bg-gray-800 
                       border dark:border-gray-700 rounded-xl shadow-lg 
                       py-2 text-sm"
            >
                <a class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">Profil</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full text-left px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">
                        Logout
                    </button>
                </form>

            </div>
        </div>

    </div>

</header>
