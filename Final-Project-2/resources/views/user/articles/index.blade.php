@extends('layouts.user')

@section('title', 'Artikel Saya — SetupSpace')
@section('header', 'Artikel Saya')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-slate-600 dark:text-slate-400">Tulis, simpan sebagai draft, atau publikasikan artikel dan panduan milikmu.</p>
        <a href="{{ route('user.articles.create') }}"
           class="rounded-xl bg-cyan-500 px-4 py-2.5 text-sm font-semibold text-slate-950 transition hover:bg-cyan-400">
            + Tulis Artikel
        </a>
    </div>

    @if ($articles->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-200 dark:border-slate-800 bg-slate-100/70 dark:bg-slate-900/40 p-16 text-center">
            <p class="text-base font-medium text-slate-700 dark:text-slate-300">Kamu belum menulis artikel apa pun.</p>
            <a href="{{ route('user.articles.create') }}" class="mt-4 inline-block rounded-xl bg-cyan-500 px-5 py-2.5 text-sm font-semibold text-slate-950 hover:bg-cyan-400">
                Tulis Artikel Pertama
            </a>
        </div>
    @else
        <div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900 text-xs font-semibold tracking-wider text-slate-600 dark:text-slate-400 uppercase">
                        <tr>
                            <th class="px-5 py-3.5">Judul</th>
                            <th class="px-5 py-3.5">Kategori</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Dibaca</th>
                            <th class="px-5 py-3.5">Tanggal</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800/80">
                        @foreach ($articles as $article)
                            <tr class="transition hover:bg-slate-50 dark:hover:bg-slate-800/40">
                                <td class="max-w-xs truncate px-5 py-4 font-medium text-slate-900 dark:text-white">{{ $article->title }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-slate-700 dark:text-slate-300">{{ $article->category->name }}</td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $article->status === 'published' ? 'bg-emerald-100/80 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-300' : 'bg-amber-100/80 dark:bg-amber-500/15 text-amber-700 dark:text-amber-300' }}">
                                        {{ $article->status === 'published' ? 'Terbit' : 'Draft' }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-slate-600 dark:text-slate-400">{{ number_format($article->views) }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-xs text-slate-500">{{ $article->created_at->format('d M Y') }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    <div class="inline-flex items-center gap-2 text-xs font-medium">
                                        @if ($article->status === 'published')
                                            <a href="{{ route('article.show', $article) }}"
                                               class="rounded-lg border border-slate-300 dark:border-slate-700 px-2.5 py-1 text-slate-700 dark:text-slate-300 hover:border-slate-400 dark:hover:border-slate-500 hover:text-slate-900 dark:hover:text-white">
                                                Lihat
                                            </a>
                                        @endif
                                        <a href="{{ route('user.articles.edit', $article) }}"
                                           class="rounded-lg bg-cyan-100/80 dark:bg-cyan-500/15 px-2.5 py-1 text-cyan-700 dark:text-cyan-300 hover:bg-cyan-200/80 dark:hover:bg-cyan-500/25">
                                            Edit
                                        </a>
                                        <form action="{{ route('user.articles.destroy', $article) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="rounded-lg bg-rose-50 dark:bg-rose-500/10 px-2.5 py-1 text-rose-600 dark:text-rose-400 hover:bg-rose-200/80 dark:hover:bg-rose-500/20">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            {{ $articles->links() }}
        </div>
    @endif
@endsection