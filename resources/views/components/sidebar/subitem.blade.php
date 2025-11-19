@props(['href' => '#', 'label' => '', 'active' => false, 'icon' => null])

<a href="{{ $href }}"
   class="flex items-center gap-3 px-3 py-2 rounded-lg transition-all
       hover:bg-gray-200 dark:hover:bg-gray-800
       {{ $active ? 'text-indigo-600 font-medium' : 'text-gray-700 dark:text-gray-300' }}"
>
    @if(!empty($icon))
        <i x-ignore data-lucide="{{ $icon }}" class="w-4 h-4"></i>
    @else
        <span class="w-4 h-4"></span>
    @endif

    <span 
        x-show="$store.sidebar.expanded"
        x-transition.opacity
        class="text-base"
    >
        {{ $label }}
    </span>
</a>
