@extends('layouts.admin')

@section('title', 'Dashboard & Laporan — Admin SetupSpace')
@section('header', 'Dashboard & Laporan Website')

@section('header_actions')
    <button type="button" onclick="window.print()"
            class="rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-1.5 text-xs font-semibold text-slate-700 dark:text-slate-200 transition hover:border-amber-500/60 hover:text-amber-700 dark:hover:text-amber-300">
        Cetak Laporan
    </button>
@endsection

@section('content')
    <div class="flex flex-col gap-6">
        {{-- Judul Khusus Print --}}
        <div class="hidden border-b border-slate-300 pb-3 print:block">
            <h1 class="text-xl font-bold text-slate-900">Laporan Website SetupSpace</h1>
            <p class="text-xs text-slate-600">Dicetak pada {{ now()->format('d M Y, H:i') }}</p>
        </div>

        {{-- Kartu Statistik Laporan --}}
        <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70 p-5 print:border-slate-300 print:bg-white">
                <div class="text-xs font-medium text-slate-600 dark:text-slate-400 print:text-slate-600">Total User ({{ $stats['total_members'] }} Member)</div>
                <div class="mt-2 text-3xl font-bold text-slate-900 dark:text-white print:text-slate-900">{{ number_format($stats['total_users']) }}</div>
            </div>
            <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70 p-5 print:border-slate-300 print:bg-white">
                <div class="text-xs font-medium text-slate-600 dark:text-slate-400 print:text-slate-600">Total Galeri Setup</div>
                <div class="mt-2 text-3xl font-bold text-sky-600 dark:text-sky-400 print:text-slate-900">{{ number_format($stats['total_galleries']) }}</div>
            </div>
            <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70 p-5 print:border-slate-300 print:bg-white">
                <div class="text-xs font-medium text-slate-600 dark:text-slate-400 print:text-slate-600">Artikel ({{ $stats['published_articles'] }} Terbit / {{ $stats['draft_articles'] }} Draft)</div>
                <div class="mt-2 text-3xl font-bold text-cyan-600 dark:text-cyan-400 print:text-slate-900">{{ number_format($stats['total_articles']) }}</div>
            </div>
            <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70 p-5 print:border-slate-300 print:bg-white">
                <div class="text-xs font-medium text-slate-600 dark:text-slate-400 print:text-slate-600">Total Pembaca / {{ $stats['unread_contacts'] }} Pesan Baru</div>
                <div class="mt-2 text-3xl font-bold text-amber-600 dark:text-amber-400 print:text-slate-900">{{ number_format($stats['total_views']) }}</div>
            </div>
        </section>

        {{-- Grafik --}}
        <section class="grid gap-6 lg:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70 p-6 lg:col-span-2 print:border-slate-300 print:bg-white">
                <h2 class="text-sm font-semibold text-slate-900 dark:text-white print:text-slate-900">Konten Baru 6 Bulan Terakhir</h2>
                <p class="mt-0.5 text-xs text-slate-500">Perbandingan unggahan Galeri &amp; Artikel per bulan.</p>
                <div class="relative mt-4 h-72">
                    <canvas id="monthlyChart"></canvas>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70 p-6 print:border-slate-300 print:bg-white">
                <h2 class="text-sm font-semibold text-slate-900 dark:text-white print:text-slate-900">Distribusi per Kategori</h2>
                <p class="mt-0.5 text-xs text-slate-500">Gabungan jumlah Galeri &amp; Artikel.</p>
                <div class="relative mt-4 h-72">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </section>

        {{-- Tabel Artikel Populer & User Terbaru --}}
        <section class="grid gap-6 xl:grid-cols-2">
            <div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70 print:border-slate-300 print:bg-white">
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 px-5 py-4 print:border-slate-300">
                    <h2 class="text-sm font-semibold text-slate-900 dark:text-white print:text-slate-900">5 Artikel Terpopuler</h2>
                    <a href="{{ route('admin.articles.index') }}" class="text-xs font-medium text-amber-600 dark:text-amber-400 hover:underline print:hidden">Lihat semua &rarr;</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 dark:bg-slate-900 text-slate-600 dark:text-slate-400 uppercase print:bg-slate-100 print:text-slate-700">
                            <tr>
                                <th class="px-5 py-3">Judul</th>
                                <th class="px-5 py-3">Penulis</th>
                                <th class="px-5 py-3 text-right">Dibaca</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-800/80 print:divide-slate-200">
                            @forelse ($topArticles as $article)
                                <tr>
                                    <td class="max-w-[220px] truncate px-5 py-3 font-medium text-slate-900 dark:text-slate-100 print:text-slate-900">{{ $article->title }}</td>
                                    <td class="whitespace-nowrap px-5 py-3 text-slate-600 dark:text-slate-400 print:text-slate-700">{{ $article->user->name }}</td>
                                    <td class="whitespace-nowrap px-5 py-3 text-right font-semibold text-cyan-600 dark:text-cyan-400 print:text-slate-900">{{ number_format($article->views) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-5 py-6 text-center text-slate-500">Belum ada artikel.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70 print:border-slate-300 print:bg-white">
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 px-5 py-4 print:border-slate-300">
                    <h2 class="text-sm font-semibold text-slate-900 dark:text-white print:text-slate-900">5 User Terbaru</h2>
                    <a href="{{ route('admin.users.index') }}" class="text-xs font-medium text-amber-600 dark:text-amber-400 hover:underline print:hidden">Kelola user &rarr;</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 dark:bg-slate-900 text-slate-600 dark:text-slate-400 uppercase print:bg-slate-100 print:text-slate-700">
                            <tr>
                                <th class="px-5 py-3">Nama / NPM</th>
                                <th class="px-5 py-3">Role</th>
                                <th class="px-5 py-3 text-right">Karya</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-800/80 print:divide-slate-200">
                            @forelse ($recentUsers as $user)
                                <tr>
                                    <td class="px-5 py-3">
                                        <div class="font-medium text-slate-900 dark:text-slate-100 print:text-slate-900">{{ $user->name }}</div>
                                        <div class="text-[11px] text-slate-500">{{ $user->npm }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3">
                                        <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold uppercase {{ $user->isAdmin() ? 'bg-amber-100/80 dark:bg-amber-500/15 text-amber-700 dark:text-amber-300' : 'bg-sky-100/80 dark:bg-sky-500/15 text-sky-700 dark:text-sky-300' }}">
                                            {{ $user->role }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3 text-right text-slate-700 dark:text-slate-300 print:text-slate-700">
                                        {{ $user->galleries_count }} Setup / {{ $user->articles_count }} Artikel
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-5 py-6 text-center text-slate-500">Belum ada user.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        {{-- Pesan Contact Terbaru --}}
        <section class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70 print:hidden">
            <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 px-5 py-4">
                <h2 class="text-sm font-semibold text-slate-900 dark:text-white">Pesan Contact Us Terbaru</h2>
                <a href="{{ route('admin.contacts.index') }}" class="text-xs font-medium text-amber-600 dark:text-amber-400 hover:underline">Buka kotak masuk &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 dark:bg-slate-900 text-slate-600 dark:text-slate-400 uppercase">
                        <tr>
                            <th class="px-5 py-3">Pengirim</th>
                            <th class="px-5 py-3">Subjek</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800/80">
                        @forelse ($recentContacts as $contact)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                                <td class="px-5 py-3 font-medium text-slate-900 dark:text-slate-100">{{ $contact->name }}</td>
                                <td class="max-w-sm truncate px-5 py-3">
                                    <a href="{{ route('admin.contacts.show', $contact) }}" class="text-slate-700 dark:text-slate-300 hover:text-amber-700 dark:hover:text-amber-300">
                                        {{ $contact->subject }}
                                    </a>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3">
                                    <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $contact->is_read ? 'bg-slate-200 dark:bg-slate-700/60 text-slate-700 dark:text-slate-300' : 'bg-rose-100/80 dark:bg-rose-500/15 text-rose-700 dark:text-rose-300' }}">
                                        {{ $contact->is_read ? 'Sudah Dibaca' : 'Baru' }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3 text-right text-slate-500">{{ $contact->created_at->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-6 text-center text-slate-500">Belum ada pesan masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    {{-- Tips demo offline: unduh file ini ke public/js/chart.umd.min.js lalu ganti src ke asset('js/chart.umd.min.js') --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        const monthlyData = {{ Illuminate\Support\Js::from($monthlyChart) }};
        const categoryData = {{ Illuminate\Support\Js::from($categoryChart) }};

        const getChartColors = (isDark = document.documentElement.classList.contains('dark')) => ({
            tick: isDark ? '#94a3b8' : '#475569',
            grid: isDark ? 'rgba(148, 163, 184, 0.12)' : 'rgba(148, 163, 184, 0.28)',
            legend: isDark ? '#cbd5e1' : '#334155',
        });

        const initialColors = getChartColors();

        const monthlyChart = new Chart(document.getElementById('monthlyChart'), {
            type: 'bar',
            data: {
                labels: monthlyData.labels,
                datasets: [
                    {
                        label: 'Galeri Setup',
                        data: monthlyData.galleries,
                        backgroundColor: 'rgba(56, 189, 248, 0.85)',
                        borderRadius: 6,
                    },
                    {
                        label: 'Artikel',
                        data: monthlyData.articles,
                        backgroundColor: 'rgba(245, 158, 11, 0.85)',
                        borderRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, color: initialColors.tick },
                        grid: { color: initialColors.grid }
                    },
                    x: {
                        ticks: { color: initialColors.tick },
                        grid: { display: false }
                    }
                },
                plugins: {
                    legend: { labels: { color: initialColors.legend } }
                }
            }
        });

        const categoryChart = new Chart(document.getElementById('categoryChart'), {
            type: 'doughnut',
            data: {
                labels: categoryData.labels,
                datasets: [{
                    data: categoryData.totals,
                    backgroundColor: [
                        'rgba(56, 189, 248, 0.85)',
                        'rgba(34, 211, 238, 0.85)',
                        'rgba(245, 158, 11, 0.85)',
                        'rgba(16, 185, 129, 0.85)',
                        'rgba(168, 85, 247, 0.85)',
                        'rgba(244, 63, 94, 0.85)',
                    ],
                    borderWidth: 0,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { color: initialColors.legend, padding: 14 } }
                }
            }
        });

        const syncChartTheme = (isDark) => {
            const colors = getChartColors(isDark);
            monthlyChart.options.scales.y.ticks.color = colors.tick;
            monthlyChart.options.scales.y.grid.color = colors.grid;
            monthlyChart.options.scales.x.ticks.color = colors.tick;
            monthlyChart.options.plugins.legend.labels.color = colors.legend;
            monthlyChart.update();

            categoryChart.options.plugins.legend.labels.color = colors.legend;
            categoryChart.update();
        };

        window.addEventListener('theme-changed', (e) => {
            syncChartTheme(e.detail.theme === 'dark');
        });

        // Pastikan teks grafik tetap terbaca jelas saat dicetak
        window.addEventListener('beforeprint', () => syncChartTheme(false));
        window.addEventListener('afterprint', () => syncChartTheme(document.documentElement.classList.contains('dark')));
    </script>
@endpush