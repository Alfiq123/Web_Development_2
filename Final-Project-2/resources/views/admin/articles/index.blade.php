@extends('layouts.admin')

@section('title', 'Kelola Artikel — Admin SetupSpace')
@section('header', 'Kelola Artikel')

@section('header_actions')
    <a href="{{ route('admin.articles.create') }}"
       class="rounded-lg bg-amber-500 px-3.5 py-1.5 text-xs font-semibold text-slate-950 transition hover:bg-amber-400">
        + Tambah Artikel
    </a>
@endsection

@section('content')
    <form action="{{ route('admin.articles.index') }}" method="GET" class="mb-6 flex flex-wrap gap-3">
        <input type="search" name="q" value="{{ $search }}"
               placeholder="Cari judul atau penulis..."
               class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2 text-sm text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 outline-none focus:border-amber-500 sm:w-64">
        <select name="category_id"
                class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2 text-sm text-slate-900 dark:text-white outline-none focus:border-amber-500">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected($categoryId === $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <select name="status"
                class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2 text-sm text-slate-900 dark:text-white outline-none focus:border-amber-500">
            <option value="">Semua Status</option>
            <option value="published" @selected($status === 'published')>Terbit</option>
            <option value="draft" @selected($status === 'draft')>Draft</option>
        </select>
        <button type="submit" class="rounded-xl bg-slate-100 dark:bg-slate-800 px-4 py-2 text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-200 dark:hover:bg-slate-700">
            Filter
        </button>
        @if ($search !== '' || $status !== '' || $categoryId > 0)
            <a href="{{ route('admin.articles.index') }}" class="rounded-xl px-3 py-2 text-sm text-amber-600 dark:text-amber-400 hover:underline">Reset</a>
        @endif
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900 text-xs font-semibold tracking-wider text-slate-600 dark:text-slate-400 uppercase">
                    <tr>
                        <th class="px-5 py-3.5">Judul</th>
                        <th class="px-5 py-3.5">Penulis</th>
                        <th class="px-5 py-3.5">Kategori</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Dibaca</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800/80">
                    @forelse ($articles as $article)
                        <tr class="transition hover:bg-slate-50 dark:hover:bg-slate-800/40">
                            <td class="max-w-xs truncate px-5 py-4 font-medium text-slate-900 dark:text-white">{{ $article->title }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-xs text-slate-700 dark:text-slate-300">{{ $article->user->name }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-xs text-slate-700 dark:text-slate-300">{{ $article->category->name }}</td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $article->status === 'published' ? 'bg-emerald-100/80 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-300' : 'bg-amber-100/80 dark:bg-amber-500/15 text-amber-700 dark:text-amber-300' }}">
                                    {{ $article->status === 'published' ? 'Terbit' : 'Draft' }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-xs text-slate-600 dark:text-slate-400">{{ number_format($article->views) }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2 text-xs font-medium">
                                    @if ($article->status === 'published')
                                        <a href="{{ route('article.show', $article) }}"
                                           class="rounded-lg border border-slate-300 dark:border-slate-700 px-2.5 py-1 text-slate-700 dark:text-slate-300 hover:border-slate-400 dark:hover:border-slate-500 hover:text-slate-900 dark:hover:text-white">
                                            Lihat
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.articles.edit', $article) }}"
                                       class="rounded-lg bg-amber-100/80 dark:bg-amber-500/15 px-2.5 py-1 text-amber-700 dark:text-amber-300 hover:bg-amber-200/80 dark:hover:bg-amber-500/25">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.articles.destroy', $article) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg bg-rose-50 dark:bg-rose-500/10 px-2.5 py-1 text-rose-600 dark:text-rose-400 hover:bg-rose-200/80 dark:hover:bg-rose-500/20">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-slate-500">Belum ada data artikel.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $articles->links() }}
    </div>
@endsection