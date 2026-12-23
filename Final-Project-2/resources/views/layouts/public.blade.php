<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($site?->site_name ?? 'SetupSpace') . ' — Inspirasi Desk Setup & PC Build')</title>
    <x-theme-script />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-slate-50 font-sans text-slate-900 antialiased selection:bg-sky-500/30 selection:text-sky-900 dark:bg-slate-950 dark:text-slate-100 dark:selection:text-sky-200">
    {{-- Navbar --}}
    <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/85 backdrop-blur-md dark:border-slate-800/80 dark:bg-slate-950/85">
        @php
            $hasSiteLogo = $site?->logo && \Illuminate\Support\Facades\Storage::disk('public')->exists($site->logo);
        @endphp
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5 text-slate-900 dark:text-white">
                @if ($hasSiteLogo)
                    <img src="{{ asset('storage/'.$site->logo) }}" alt="{{ $site->site_name }}" class="size-9 shrink-0 rounded-xl object-cover">
                @else
                    <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-sky-500 to-cyan-400 text-sm font-bold text-slate-950 shadow-lg shadow-sky-500/20">
                        SS
                    </span>
                @endif
                <span class="text-lg font-bold tracking-tight">{{ $site?->site_name ?? 'SetupSpace' }}</span>
            </a>

            <nav class="hidden items-center gap-1 md:flex">
                @php
                    $navLinks = [
                        ['label' => 'Home', 'route' => 'home', 'active' => request()->routeIs('home')],
                        ['label' => 'Profil', 'route' => 'profile', 'active' => request()->routeIs('profile')],
                        ['label' => 'Galeri', 'route' => 'gallery.*', 'href' => 'gallery.index', 'active' => request()->routeIs('gallery.*')],
                        ['label' => 'Artikel', 'route' => 'article.*', 'href' => 'article.index', 'active' => request()->routeIs('article.*')],
                        ['label' => 'Contact Us', 'route' => 'contact', 'active' => request()->routeIs('contact')],
                    ];
                @endphp

                @foreach ($navLinks as $link)
                    <a href="{{ route($link['href'] ?? $link['route']) }}"
                       class="rounded-lg px-3.5 py-2 text-sm font-medium transition {{ $link['active'] ? 'bg-sky-50 text-sky-700 dark:bg-slate-800/90 dark:text-sky-400' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-900 dark:hover:text-white' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="hidden items-center gap-2.5 md:flex">
                <x-theme-toggle />

                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard') }}"
                       class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-800 transition hover:border-sky-500/60 hover:text-sky-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:hover:border-sky-500/60 dark:hover:text-sky-300">
                        Dashboard
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="rounded-lg px-3.5 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-rose-600 dark:text-slate-400 dark:hover:bg-slate-900 dark:hover:text-rose-400">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="rounded-lg px-3.5 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-900 dark:hover:text-white">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="rounded-lg bg-sky-500 px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-sky-400">
                        Daftar
                    </a>
                @endauth
            </div>

            <div class="flex items-center gap-2 md:hidden">
                <x-theme-toggle size="md" />
                <button type="button" id="mobile-menu-btn" aria-label="Buka navigasi"
                        class="inline-flex size-10 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 dark:border-slate-800 dark:text-slate-300 dark:hover:bg-slate-900 dark:hover:text-white">
                    <svg class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div id="mobile-menu" class="hidden border-t border-slate-200 bg-white px-4 py-4 md:hidden dark:border-slate-800 dark:bg-slate-950">
            <div class="flex flex-col gap-1">
                @foreach ($navLinks as $link)
                    <a href="{{ route($link['href'] ?? $link['route']) }}"
                       class="rounded-lg px-3.5 py-2.5 text-sm font-medium {{ $link['active'] ? 'bg-sky-50 text-sky-700 dark:bg-slate-800 dark:text-sky-400' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-900 dark:hover:text-white' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </div>
            <div class="mt-4 flex flex-col gap-2 border-t border-slate-200 pt-4 dark:border-slate-800">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard') }}"
                       class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-center text-sm font-medium text-slate-900 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                        Dashboard
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="w-full rounded-lg bg-rose-50 px-4 py-2.5 text-sm font-medium text-rose-600 dark:bg-rose-500/10 dark:text-rose-400">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="rounded-lg border border-slate-300 px-4 py-2.5 text-center text-sm font-medium text-slate-700 dark:border-slate-700 dark:text-slate-200">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="rounded-lg bg-sky-500 px-4 py-2.5 text-center text-sm font-semibold text-slate-950">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="grow">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="mt-20 border-t border-slate-200/80 bg-slate-100/80 dark:border-slate-800/80 dark:bg-slate-900/40">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:px-6 md:grid-cols-3 lg:px-8">
            <div class="flex flex-col gap-3">
                <div class="flex items-center gap-2.5 text-slate-900 dark:text-white">
                    @if ($hasSiteLogo)
                        <img src="{{ asset('storage/'.$site->logo) }}" alt="{{ $site->site_name }}" class="size-8 shrink-0 rounded-lg object-cover">
                    @else
                        <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-sky-500 to-cyan-400 text-xs font-bold text-slate-950">
                            SS
                        </span>
                    @endif
                    <span class="text-base font-bold">{{ $site?->site_name ?? 'SetupSpace' }}</span>
                </div>
                <p class="max-w-sm text-sm leading-relaxed text-slate-600 dark:text-slate-400">
                    {{ $site?->tagline ?? 'Ruang inspirasi Desk Setup, Custom Keyboard, dan PC Build komunitas.' }}
                </p>
            </div>

            <div class="flex flex-col gap-3">
                <h3 class="text-xs font-semibold tracking-wider text-slate-500 uppercase dark:text-slate-400">Navigasi</h3>
                <div class="flex flex-col gap-2 text-sm text-slate-600 dark:text-slate-300">
                    <a href="{{ route('home') }}" class="w-fit transition hover:text-sky-600 dark:hover:text-sky-400">Home</a>
                    <a href="{{ route('profile') }}" class="w-fit transition hover:text-sky-600 dark:hover:text-sky-400">Profil Platform</a>
                    <a href="{{ route('gallery.index') }}" class="w-fit transition hover:text-sky-600 dark:hover:text-sky-400">Galeri Setup</a>
                    <a href="{{ route('article.index') }}" class="w-fit transition hover:text-sky-600 dark:hover:text-sky-400">Artikel & Panduan</a>
                    <a href="{{ route('contact') }}" class="w-fit transition hover:text-sky-600 dark:hover:text-sky-400">Contact Us</a>
                </div>
            </div>

            <div class="flex flex-col gap-3">
                <h3 class="text-xs font-semibold tracking-wider text-slate-500 uppercase dark:text-slate-400">Kontak</h3>
                <div class="flex flex-col gap-2 text-sm text-slate-600 dark:text-slate-400">
                    <span>{{ $site?->email ?? 'hello@setupspace.local' }}</span>
                    <span>{{ $site?->phone ?? '0812-0000-1111' }}</span>
                    <span>{{ $site?->address ?? 'Bandung, Indonesia' }}</span>
                </div>
            </div>
        </div>
        <div class="border-t border-slate-200/80 py-5 text-center text-xs text-slate-500 dark:border-slate-800/80">
            &copy; {{ now()->year }} {{ $site?->site_name ?? 'SetupSpace' }}. Proyek Akhir Pemrograman Web 2.
        </div>
    </footer>

    <script>
        const menuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        menuBtn?.addEventListener('click', () => {
            mobileMenu?.classList.toggle('hidden');
        });
    </script>
    @stack('scripts')
</body>
</html>