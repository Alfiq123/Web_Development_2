@extends('layouts.admin')

@section('title', 'Kategori / Menu — Admin SetupSpace')
@section('header', 'Kelola Kategori / Menu')

@section('header_actions')
    <a href="{{ route('admin.categories.create') }}"
       class="rounded-lg bg-amber-500 px-3.5 py-1.5 text-xs font-semibold text-slate-950 transition hover:bg-amber-400">
        + Tambah Kategori
    </a>
@endsection

@section('content')
    <div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900 text-xs font-semibold tracking-wider text-slate-600 dark:text-slate-400 uppercase">
                    <tr>
                        <th class="px-5 py-3.5">Nama</th>
                        <th class="px-5 py-3.5">Slug</th>
                        <th class="px-5 py-3.5">Tipe</th>
                        <th class="px-5 py-3.5">Digunakan</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800/80">
                    @forelse ($categories as $category)
                        @php
                            $typeClass = match ($category->type) {
                                'gallery' => 'bg-sky-100/80 dark:bg-sky-500/15 text-sky-700 dark:text-sky-300',
                                'article' => 'bg-cyan-100/80 dark:bg-cyan-500/15 text-cyan-700 dark:text-cyan-300',
                                default => 'bg-emerald-100/80 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-300',
                            };
                            $typeLabel = match ($category->type) {
                                'gallery' => 'Khusus Galeri',
                                'article' => 'Khusus Artikel',
                                default => 'Galeri & Artikel',
                            };
                        @endphp
                        <tr class="transition hover:bg-slate-50 dark:hover:bg-slate-800/40">
                            <td class="px-5 py-4 font-medium text-slate-900 dark:text-white">{{ $category->name }}</td>
                            <td class="px-5 py-4 font-mono text-xs text-slate-600 dark:text-slate-400">{{ $category->slug }}</td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $typeClass }}">{{ $typeLabel }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-xs text-slate-700 dark:text-slate-300">
                                {{ $category->galleries_count }} Setup &middot; {{ $category->articles_count }} Artikel
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2 text-xs font-medium">
                                    <a href="{{ route('admin.categories.edit', $category) }}"
                                       class="rounded-lg bg-amber-100/80 dark:bg-amber-500/15 px-2.5 py-1 text-amber-700 dark:text-amber-300 hover:bg-amber-200/80 dark:hover:bg-amber-500/25">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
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
                            <td colspan="5" class="px-5 py-12 text-center text-slate-500">Belum ada kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $categories->links() }}
    </div>
@endsection