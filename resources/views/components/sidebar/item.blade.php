@props([
    'icon' => null,
    'label' => '',
    'href' => '#',
    'active' => false,
])

<a href="{{ $href }}"
    class="group flex items-center gap-3 px-3 py-2 rounded-lg transition-all
        hover:bg-gray-200 dark:hover:bg-gray-800
        {{ $active ? 'bg-indigo-600 text-white font-medium' : 'text-gray-700 dark:text-gray-300' }}"
>
    @if(!empty($icon))
        <i x-ignore data-lucide="{{ $icon }}" class="w-5 h-5"></i>
    @else
        <span class="w-5 h-5"></span>
    @endif

    <span 
        x-show="$store.sidebar.expanded"
        x-transition.opacity
        class="whitespace-nowrap"
    >
        {{ $label }}
    </span>
</a>
