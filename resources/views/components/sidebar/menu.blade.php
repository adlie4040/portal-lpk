<div x-data="{ open: false }" data-sidebar-submenu>

    {{-- BUTTON MENU --}}
    <button 
        @click="open = !open; setTimeout(()=>lucide.createIcons(),0)"
        class="w-full flex items-center justify-between px-3 py-2 rounded-lg transition-all
               hover:bg-gray-200 dark:hover:bg-gray-800
               text-gray-700 dark:text-gray-300"
    >
        <div class="flex items-center gap-3">
            @if(!empty($icon))
                <i x-ignore data-lucide="{{ $icon }}" class="w-5 h-5"></i>
            @else
                <span class="w-5 h-5"></span>
            @endif

            <span 
                x-show="$store.sidebar.expanded" 
                x-transition.opacity
                class="font-medium"
            >
                {{ $label }}
            </span>
        </div>

        <i 
            x-ignore
            data-lucide="chevron-down"
            x-show="$store.sidebar.expanded"
            :class="{ 'rotate-180': open }"
            class="w-4 h-4 transition-transform"
        ></i>
    </button>

    {{-- SUBMENU --}}
    <div 
        x-show="open && $store.sidebar.expanded" 
        x-transition
        class="pl-10 pr-3 py-1 space-y-1"
    >
        {{ $slot }}
    </div>

</div>
