@props(['segments' => []])

{{-- Hide breadcrumb on dashboard --}}
@if (count($segments) > 0)
<nav class="flex items-center text-sm text-gray-500 dark:text-gray-300 gap-2 mb-5">

    <a href="{{ route('dashboard') }}" class="hover:text-red-600 dark:hover:text-red-400">
        Dashboard
    </a>

    @foreach ($segments as $index => $segment)
        <span>/</span>

        @if ($index === count($segments) - 1)
            <span class="font-semibold text-gray-700 dark:text-gray-100">
                {{ ucfirst(str_replace('-', ' ', $segment)) }}
            </span>
        @else
            <span class="hover:text-red-600 dark:hover:text-red-400">
                {{ ucfirst(str_replace('-', ' ', $segment)) }}
            </span>
        @endif
    @endforeach

</nav>
@endif
