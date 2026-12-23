@extends('layouts.public')

@section('title', 'Profil — ' . ($siteProfile?->site_name ?? 'SetupSpace'))

@section('content')
    <section class="mx-auto max-w-5xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-10">
            {{-- Header --}}
            <div class="rounded-3xl border border-slate-200 dark:border-slate-800 bg-gradient-to-br from-white dark:from-slate-900 to-slate-50 dark:to-slate-950 p-8 sm:p-12">
                <span class="inline-block rounded-full bg-sky-50 dark:bg-sky-500/10 px-3 py-1 text-xs font-medium text-sky-700 dark:text-sky-300">
                    Tentang Platform
                </span>
                <h1 class="mt-4 text-3xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-4xl">
                    {{ $siteProfile?->site_name ?? 'SetupSpace' }}
                </h1>
                <p class="mt-2 text-base text-sky-700 dark:text-sky-300/90">
                    {{ $siteProfile?->tagline ?? 'Ruang Inspirasi Desk Setup, Custom Keyboard & PC Build' }}
                </p>
                <p class="mt-6 whitespace-pre-line text-sm leading-7 text-slate-700 dark:text-slate-300 sm:text-base">
                    {{ $siteProfile?->about_text ?? 'Platform komunitas untuk berbagi inspirasi meja kerja, spesifikasi hardware, dan artikel edukasi seputar produktivitas.' }}
                </p>
            </div>

            {{-- Highlight Metrics --}}
            <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/60 p-5">
                    <div class="text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($stats['members']) }}</div>
                    <div class="mt-1 text-xs text-slate-600 dark:text-slate-400">Member Terdaftar</div>
                </div>
                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/60 p-5">
                    <div class="text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($stats['galleries']) }}</div>
                    <div class="mt-1 text-xs text-slate-600 dark:text-slate-400">Galeri Setup</div>
                </div>
                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/60 p-5">
                    <div class="text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($stats['articles']) }}</div>
                    <div class="mt-1 text-xs text-slate-600 dark:text-slate-400">Artikel Terbit</div>
                </div>
                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/60 p-5">
                    <div class="text-2xl font-bold text-slate-900 dark:text-white">{{ number_format($stats['total_views']) }}</div>
                    <div class="mt-1 text-xs text-slate-600 dark:text-slate-400">Total Pembaca Artikel</div>
                </div>
            </div>

            {{-- Top Contributors --}}
            <div>
                <h2 class="text-xl font-bold text-slate-900 dark:text-white">Kontributor Teraktif</h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Member yang paling aktif berbagi setup dan artikel di komunitas.</p>

                @if ($topContributors->isEmpty())
                    <p class="mt-4 text-sm text-slate-500">Belum ada kontributor.</p>
                @else
                    <div class="mt-6 grid gap-5 md:grid-cols-3">
                        @foreach ($topContributors as $contributor)
                            @php
                                $hasAvatar = $contributor->photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($contributor->photo);
                            @endphp
                            <div class="flex flex-col items-center gap-3 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/60 p-6 text-center">
                                @if ($hasAvatar)
                                    <img src="{{ asset('storage/'.$contributor->photo) }}"
                                         alt="{{ $contributor->name }}"
                                         class="size-16 rounded-full border border-slate-300 dark:border-slate-700 object-cover">
                                @else
                                    <span class="flex size-16 items-center justify-center rounded-full bg-gradient-to-br from-sky-100 dark:from-sky-500/30 to-cyan-100 dark:to-cyan-500/20 text-xl font-bold text-sky-700 dark:text-sky-300">
                                        {{ strtoupper(substr($contributor->name, 0, 1)) }}
                                    </span>
                                @endif

                                <div>
                                    <h3 class="font-semibold text-slate-900 dark:text-white">{{ $contributor->name }}</h3>
                                    <p class="text-xs text-slate-500">{{ $contributor->npm }}</p>
                                </div>

                                <div class="mt-2 flex w-full justify-center gap-6 border-t border-slate-200 dark:border-slate-800 pt-3 text-xs">
                                    <div>
                                        <span class="block text-base font-bold text-sky-600 dark:text-sky-400">{{ $contributor->galleries_count }}</span>
                                        <span class="text-slate-600 dark:text-slate-400">Setup</span>
                                    </div>
                                    <div>
                                        <span class="block text-base font-bold text-cyan-600 dark:text-cyan-400">{{ $contributor->articles_count }}</span>
                                        <span class="text-slate-600 dark:text-slate-400">Artikel</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Contact Info Strip --}}
            <div class="grid gap-4 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/50 p-6 sm:grid-cols-3">
                <div>
                    <span class="text-xs font-medium text-slate-500 uppercase">Email</span>
                    <p class="mt-1 text-sm text-slate-700 dark:text-slate-200">{{ $siteProfile?->email ?? 'hello@setupspace.local' }}</p>
                </div>
                <div>
                    <span class="text-xs font-medium text-slate-500 uppercase">Telepon</span>
                    <p class="mt-1 text-sm text-slate-700 dark:text-slate-200">{{ $siteProfile?->phone ?? '0812-0000-1111' }}</p>
                </div>
                <div>
                    <span class="text-xs font-medium text-slate-500 uppercase">Lokasi</span>
                    <p class="mt-1 text-sm text-slate-700 dark:text-slate-200">{{ $siteProfile?->address ?? 'Bandung, Indonesia' }}</p>
                </div>
            </div>
        </div>
    </section>
@endsection