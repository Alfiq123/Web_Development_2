@extends('layouts.admin')

@section('title', 'Tambah Kategori — Admin SetupSpace')
@section('header', 'Tambah Kategori Baru')

@section('content')
    <div class="max-w-xl rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70 p-6 sm:p-8">
        <form action="{{ route('admin.categories.store') }}" method="POST" class="flex flex-col gap-5" novalidate>
            @csrf

            <div>
                <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Nama Kategori</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                       placeholder="Contoh: Minimalist Setup"
                       class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white outline-none {{ $errors->has('name') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-amber-500' }}">
                @error('name')
                    <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="type" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Tipe Penggunaan</label>
                <select id="type" name="type"
                        class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white outline-none {{ $errors->has('type') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-amber-500' }}">
                    <option value="all" @selected(old('type', 'all') === 'all')>Galeri &amp; Artikel</option>
                    <option value="gallery" @selected(old('type') === 'gallery')>Khusus Galeri</option>
                    <option value="article" @selected(old('type') === 'article')>Khusus Artikel</option>
                </select>
                @error('type')
                    <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit" class="rounded-xl bg-amber-500 px-6 py-2.5 text-sm font-semibold text-slate-950 hover:bg-amber-400">
                    Simpan Kategori
                </button>
                <a href="{{ route('admin.categories.index') }}" class="rounded-xl border border-slate-300 dark:border-slate-700 px-5 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection