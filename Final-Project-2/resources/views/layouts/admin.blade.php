<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel — SetupSpace')</title>
    <x-theme-script />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100 print:bg-white print:text-slate-900">
    @php
        $admin = auth()->user();
        $adminLinks = [
            ['label' => 'Dashboard & Laporan', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard')],
            ['label' => 'Kelola User', 'route' => 'admin.users.index', 'active' => request()->routeIs('admin.users.*')],
            ['label' => 'Kelola Galeri', 'route' => 'admin.galleries.index', 'active' => request()->routeIs('admin.galleries.*')],
            ['label' => 'Kelola Artikel', 'route' => 'admin.articles.index', 'active' => request()->routeIs('admin.articles.*')],
            ['label' => 'Kategori / Menu', 'route' => 'admin.categories.index', 'active' => request()->routeIs('admin.categories.*')],
            ['label' => 'Pesan Contact', 'route' => 'admin.contacts.index', 'active' => request()->routeIs('admin.contacts.*'), 'badge' => $unreadContactsCount ?? 0],
            ['label' => 'Profil Website', 'route' => 'admin.site-profile.edit', 'active' => request()->routeIs('admin.site-profile.*')],
        ];
    @endphp

    <div class="flex min-h-screen">
        <div id="admin-sidebar-overlay" class="fixed inset-0 z-30 hidden bg-slate-950/60 backdrop-blur-xs lg:hidden dark:bg-slate-950/75 print:hidden"></div>

        {{-- Sidebar --}}
        <aside id="admin-sidebar"
               class="fixed inset-y-0 left-0 z-40 flex w-64 shrink-0 -translate-x-full flex-col border-r border-slate-200 bg-white transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0 dark:border-slate-800 dark:bg-slate-900 print:hidden">
            <div class="flex h-16 items-center gap-2.5 border-b border-slate-200 px-5 dark:border-slate-800">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 text-slate-900 dark:text-white">
                    <span class="flex size-8 items-center justify-center rounded-lg bg-gradient-to-br from-amber-400 to-orange-500 text-xs font-bold text-slate-950">
                        SS
                    </span>
                    <span class="text-base font-bold tracking-tight">SetupSpace</span>
                </a>
                <span class="ml-auto rounded-md bg-amber-100/80 px-2 py-0.5 text-[10px] font-semibold text-amber-700 uppercase dark:bg-amber-500/15 dark:text-amber-300">Admin</span>
            </div>

            <nav class="flex grow flex-col gap-1 overflow-y-auto p-4">
                @foreach ($adminLinks as $link)
                    <a href="{{ route($link['route']) }}"
                       class="flex items-center justify-between gap-2 rounded-xl px-3.5 py-2.5 text-sm font-medium transition {{ $link['active'] ? 'bg-amber-50 text-amber-700 ring-1 ring-amber-200 dark:bg-amber-500/15 dark:text-amber-300 dark:ring-amber-500/30' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800/80 dark:hover:text-white' }}">
                        <span>{{ $link['label'] }}</span>
                        @if (($link['badge'] ?? 0) > 0)
                            <span class="rounded-full bg-rose-500 px-2 py-0.5 text-[10px] font-bold text-white">{{ $link['badge'] }}</span>
                        @endif
                    </a>
                @endforeach

                <div class="my-3 border-t border-slate-200 dark:border-slate-800"></div>

                <a href="{{ route('user.dashboard') }}"
                   class="rounded-xl px-3.5 py-2.5 text-sm font-medium text-sky-700 transition hover:bg-sky-50 dark:text-sky-300 dark:hover:bg-sky-500/10">
                    Panel Member
                </a>
                <a href="{{ route('home') }}"
                   class="rounded-xl px-3.5 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-slate-800/80 dark:hover:text-white">
                    &larr; Website Publik
                </a>
            </nav>

            <div class="border-t border-slate-200 p-4 dark:border-slate-800">
                <div class="mb-3 flex items-center gap-3">
                    <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-amber-100 text-sm font-bold text-amber-700 dark:bg-amber-500/20 dark:text-amber-300">
                        {{ strtoupper(substr($admin->name, 0, 1)) }}
                    </span>
                    <div class="min-w-0">
                        <div class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $admin->name }}</div>
                        <div class="truncate text-xs text-slate-500">{{ $admin->email }}</div>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-xs font-semibold text-rose-600 transition hover:border-rose-300 hover:bg-rose-50 dark:border-slate-700 dark:bg-slate-950/60 dark:text-rose-400 dark:hover:border-rose-500/40 dark:hover:bg-rose-500/10">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex min-w-0 grow flex-col">
            <header class="sticky top-0 z-20 flex h-16 items-center justify-between gap-4 border-b border-slate-200/80 bg-white/85 px-4 backdrop-blur-md sm:px-6 lg:px-8 dark:border-slate-800/80 dark:bg-slate-950/85 print:hidden">
                <div class="flex items-center gap-3">
                    <button type="button" id="admin-sidebar-toggle" aria-label="Buka menu"
                            class="inline-flex size-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100 lg:hidden dark:border-slate-800 dark:text-slate-300 dark:hover:bg-slate-900">
                        <svg class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <h1 class="truncate text-base font-semibold text-slate-900 dark:text-white">@yield('header', 'Admin Dashboard')</h1>
                </div>

                <div class="flex items-center gap-2 print:hidden">
                    <x-theme-toggle />
                    @yield('header_actions')
                </div>
            </header>

            <main class="grow px-4 py-6 sm:px-6 lg:px-8 print:p-0">
                @if (session('success'))
                    <div class="mb-6 rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-300 print:hidden">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="mb-6 rounded-xl border border-rose-300 bg-rose-50 px-4 py-3 text-sm text-rose-700 dark:border-rose-500/30 dark:bg-rose-500/10 dark:text-rose-300 print:hidden">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        const adminSidebar = document.getElementById('admin-sidebar');
        const adminOverlay = document.getElementById('admin-sidebar-overlay');
        const adminToggle = document.getElementById('admin-sidebar-toggle');

        adminToggle?.addEventListener('click', () => {
            adminSidebar?.classList.remove('-translate-x-full');
            adminOverlay?.classList.remove('hidden');
        });
        adminOverlay?.addEventListener('click', () => {
            adminSidebar?.classList.add('-translate-x-full');
            adminOverlay?.classList.add('hidden');
        });
    </script>
    @stack('scripts')
</body>
</html>