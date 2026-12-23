<!DOCTYPE html>
<html lang="id" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($site?->site_name ?? 'SetupSpace') . ' — Inspirasi Desk Setup & PC Build')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-slate-950 font-sans text-slate-100 antialiased selection:bg-sky-500/30 selection:text-sky-200">
    {{-- Navbar --}}
    <header class="sticky top-0 z-40 border-b border-slate-800/80 bg-slate-950/85 backdrop-blur-md">
        @php
            $hasSiteLogo = $site?->logo && \Illuminate\Support\Facades\Storage::disk('public')->exists($site->logo);
        @endphp
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5 text-white">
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
                       class="rounded-lg px-3.5 py-2 text-sm font-medium transition {{ $link['active'] ? 'bg-slate-800/90 text-sky-400' : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="hidden items-center gap-2.5 md:flex">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard') }}"
                       class="rounded-lg border border-slate-700 bg-slate-900 px-3.5 py-2 text-sm font-medium text-slate-100 transition hover:border-sky-500/60 hover:text-sky-300">
                        Dashboard
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="rounded-lg px-3.5 py-2 text-sm font-medium text-slate-400 transition hover:bg-slate-900 hover:text-rose-400">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="rounded-lg px-3.5 py-2 text-sm font-medium text-slate-300 transition hover:bg-slate-900 hover:text-white">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="rounded-lg bg-sky-500 px-4 py-2 text-sm font-semibold text-slate-950 transition hover:bg-sky-400">
                        Daftar
                    </a>
                @endauth
            </div>

            <button type="button" id="mobile-menu-btn" aria-label="Buka navigasi"
                    class="inline-flex size-10 items-center justify-center rounded-lg border border-slate-800 text-slate-300 transition hover:bg-slate-900 hover:text-white md:hidden">
                <svg class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        {{-- Mobile Menu --}}
        <div id="mobile-menu" class="hidden border-t border-slate-800 bg-slate-950 px-4 py-4 md:hidden">
            <div class="flex flex-col gap-1">
                @foreach ($navLinks as $link)
                    <a href="{{ route($link['href'] ?? $link['route']) }}"
                       class="rounded-lg px-3.5 py-2.5 text-sm font-medium {{ $link['active'] ? 'bg-slate-800 text-sky-400' : 'text-slate-300 hover:bg-slate-900 hover:text-white' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </div>
            <div class="mt-4 flex flex-col gap-2 border-t border-slate-800 pt-4">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard') }}"
                       class="rounded-lg border border-slate-700 bg-slate-900 px-4 py-2.5 text-center text-sm font-medium text-white">
                        Dashboard
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="w-full rounded-lg bg-rose-500/10 px-4 py-2.5 text-sm font-medium text-rose-400">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="rounded-lg border border-slate-700 px-4 py-2.5 text-center text-sm font-medium text-slate-200">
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
    <footer class="mt-20 border-t border-slate-800/80 bg-slate-900/40">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:px-6 md:grid-cols-3 lg:px-8">
            <div class="flex flex-col gap-3">
                <div class="flex items-center gap-2.5 text-white">
                    @if ($hasSiteLogo)
                        <img src="{{ asset('storage/'.$site->logo) }}" alt="{{ $site->site_name }}" class="size-8 shrink-0 rounded-lg object-cover">
                    @else
                        <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-sky-500 to-cyan-400 text-xs font-bold text-slate-950">
                            SS
                        </span>
                    @endif
                    <span class="text-base font-bold">{{ $site?->site_name ?? 'SetupSpace' }}</span>
                </div>
                <p class="max-w-sm text-sm leading-relaxed text-slate-400">
                    {{ $site?->tagline ?? 'Ruang inspirasi Desk Setup, Custom Keyboard, dan PC Build komunitas.' }}
                </p>
            </div>

            <div class="flex flex-col gap-3">
                <h3 class="text-xs font-semibold tracking-wider text-slate-400 uppercase">Navigasi</h3>
                <div class="flex flex-col gap-2 text-sm text-slate-300">
                    <a href="{{ route('home') }}" class="w-fit transition hover:text-sky-400">Home</a>
                    <a href="{{ route('profile') }}" class="w-fit transition hover:text-sky-400">Profil Platform</a>
                    <a href="{{ route('gallery.index') }}" class="w-fit transition hover:text-sky-400">Galeri Setup</a>
                    <a href="{{ route('article.index') }}" class="w-fit transition hover:text-sky-400">Artikel & Panduan</a>
                    <a href="{{ route('contact') }}" class="w-fit transition hover:text-sky-400">Contact Us</a>
                </div>
            </div>

            <div class="flex flex-col gap-3">
                <h3 class="text-xs font-semibold tracking-wider text-slate-400 uppercase">Kontak</h3>
                <div class="flex flex-col gap-2 text-sm text-slate-400">
                    <span>{{ $site?->email ?? 'hello@setupspace.local' }}</span>
                    <span>{{ $site?->phone ?? '0812-0000-1111' }}</span>
                    <span>{{ $site?->address ?? 'Bandung, Indonesia' }}</span>
                </div>
            </div>
        </div>
        <div class="border-t border-slate-800/80 py-5 text-center text-xs text-slate-500">
            &copy; {{ now()->year }} {{ $site?->site_name ?? 'SetupSpace' }}. Proyek Akhir Pemrograman Web 2.
        </div>
    </footer>

    <script>
        const menuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        menuBtn?.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    </script>
    @stack('scripts')
</body>
</html>