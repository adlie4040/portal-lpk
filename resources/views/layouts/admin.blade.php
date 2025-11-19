<!DOCTYPE html>
<html lang="en">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Lucide Icons --}}
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        document.addEventListener("alpine:initialized", () => lucide.createIcons());
        document.addEventListener("DOMContentLoaded", () => lucide.createIcons());
    </script>
    <script>
    document.addEventListener('alpine:init', () => {
        Alpine.store('sidebar', {
            expanded: JSON.parse(localStorage.getItem('sidebarExpanded') ?? 'true'),

            toggle() {
                this.expanded = !this.expanded;
                localStorage.setItem('sidebarExpanded', JSON.stringify(this.expanded));

                // Beritahu layout
                window.dispatchEvent(new CustomEvent('sidebar-toggled'));
            }
        });
    });
    </script>
</head>

<body
    x-data="{
        sidebarExpanded: JSON.parse(localStorage.getItem('sidebarExpanded') ?? 'true'),
        darkMode: JSON.parse(localStorage.getItem('darkMode') ?? 'false')
    }"

    x-init="
        $watch('sidebarExpanded', v => {
            localStorage.setItem('sidebarExpanded', JSON.stringify(v));
        });

        $watch('darkMode', v => {
            localStorage.setItem('darkMode', JSON.stringify(v));
            document.documentElement.classList.toggle('dark', v);
        });
    "

    class="bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-gray-100"
>

    {{-- SIDEBAR --}}
    <x-admin.sidebar />

    {{-- MAIN CONTENT --}}
    <div 
        class="transition-all duration-300"
        :style="$store.sidebar.expanded ? 'margin-left:320px;' : 'margin-left:100px;'"
    >
        @include('components.admin.navbar')

        <main class="p-6">
            @yield('content')
        </main>
    </div>

</body>
</html>
