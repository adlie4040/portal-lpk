<aside 
    x-data="{
        // local helper to access store
        get expanded() { return Alpine.store('sidebar').expanded },
        set expanded(v) { Alpine.store('sidebar').expanded = v },

        toggle() {
            this.expanded = !this.expanded;

            // Auto-close submenu
            if (!this.expanded) {
                document.querySelectorAll('[data-sidebar-submenu]').forEach(el => {
                if (el.__x?.$data?.open !== undefined) {
                    el.__x.$data.open = false;
                }
            });
            }

            // Force re-render icons
            setTimeout(() => lucide.createIcons(), 0);

                // 🚀 NEW: Beritahu layout bahwa sidebar berubah
                window.dispatchEvent(new CustomEvent('sidebar-toggled'));
        }
    }"
    @toggle-sidebar.window="toggle()"
    class="fixed top-4 left-4 h-[calc(100%-2rem)] rounded-2xl border shadow-xl
           bg-white dark:bg-gray-900 border-gray-200 dark:border-gray-700
           overflow-hidden z-40 transition-all duration-300"
    :class="$store.sidebar.expanded ? 'w-[300px]' : 'w-[80px]'"
>

    {{-- LOGO --}}
    <div class="p-4 flex items-center gap-3 border-b border-gray-200 dark:border-gray-700">
        <img src="/assets/logo.png" class="w-10 h-10">

        <div x-show="$store.sidebar.expanded" x-transition>
            <h1 class="font-bold text-lg leading-tight">SO JSI</h1>
            <p class="text-xs text-gray-500 dark:text-gray-400 leading-none">
                LPK/SO JEA SERVICE INDONESIA
            </p>
        </div>
    </div>

    {{-- NAVIGATION --}}
    <nav class="px-3 py-4 space-y-2 overflow-y-auto h-[calc(100%-80px)]">

        {{-- DASHBOARD --}}
        <x-sidebar.item 
            icon="layout-dashboard"
            label="Dashboard"
            href="{{ route('dashboard') }}"
            :active="request()->routeIs('dashboard')"
        />

        @if(Auth::user()->hasRole('admin'))

            {{-- MASTER DATA --}}
            <x-sidebar.category label="MASTER DATA" />

            <x-sidebar.item icon="users" label="Data Siswa"
                href="{{ route('admin.siswa.index') }}" 
                :active="request()->routeIs('admin.siswa.*')" />

            <x-sidebar.item icon="school" label="Kelas"
                href="{{ route('admin.kelas.index') }}" 
                :active="request()->routeIs('admin.kelas.*')" />

            <x-sidebar.item icon="user" label="Pengajar"
                href="{{ route('admin.pengajar.index') }}" 
                :active="request()->routeIs('admin.pengajar.*')" />

            <x-sidebar.item icon="building-2" label="Perusahaan Jepang"
                href="{{ route('admin.perusahaan-jepang.index') }}" 
                :active="request()->routeIs('admin.perusahaan-jepang.*')" />

            {{-- REKRUTMEN --}}
            <x-sidebar.category label="REKRUTMEN" />

            <x-sidebar.menu label="Seleksi" icon="clipboard-list">
                <x-sidebar.subitem icon="briefcase" label="Lowongan Perusahaan" href="{{ route('admin.lowongan-perusahaan.index') }}" :active="request()->routeIs('admin.lowongan-perusahaan.*')" />
                <x-sidebar.subitem icon="list-checks" label="Seleksi Perusahaan" href="{{ route('admin.seleksi-perusahaan.index') }}" :active="request()->routeIs('admin.seleksi-perusahaan.*')" />
                <x-sidebar.subitem icon="user-check" label="Lamaran Siswa" href="{{ route('admin.lamaran-siswa.index') }}" :active="request()->routeIs('admin.lamaran-siswa.*')" />
                <x-sidebar.subitem icon="messages-square" label="Interview" href="{{ route('admin.interview-perusahaan.index') }}" :active="request()->routeIs('admin.interview-perusahaan.*')" />
                <x-sidebar.subitem icon="check-circle" label="Hasil Interview" href="{{ route('admin.hasil-interview.index') }}" :active="request()->routeIs('admin.hasil-interview.*')" />
            </x-sidebar.menu>

            {{-- TRANSAKSI --}}
            <x-sidebar.category label="TRANSAKSI" />

            <x-sidebar.menu label="Transaksi" icon="notebook">
                <x-sidebar.subitem icon="file-text" label="Tagihan" href="{{ route('admin.tagihan.index') }}" :active="request()->routeIs('admin.tagihan.*')" />
                <x-sidebar.subitem icon="credit-card" label="Pembayaran" href="{{ route('admin.pembayaran.index') }}" :active="request()->routeIs('admin.pembayaran.*')" />
            </x-sidebar.menu>

            {{-- SYSTEM --}}
            <x-sidebar.category label="SYSTEM" />

            <x-sidebar.item icon="shield" label="Roles" href="{{ route('admin.roles.index') }}" :active="request()->routeIs('admin.roles.*')" />
            <x-sidebar.item icon="users" label="User Role" href="{{ route('admin.user-role.index') }}" :active="request()->routeIs('admin.user-role.*')" />

        @endif

    </nav>

</aside>
