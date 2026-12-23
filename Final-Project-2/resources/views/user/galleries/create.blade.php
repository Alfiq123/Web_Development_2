@extends('layouts.user')

@section('title', 'Tambah Setup — SetupSpace')
@section('header', 'Tambah Setup Baru')

@section('content')
    <div class="max-w-3xl rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70 p-6 sm:p-8">
        <form action="{{ route('user.galleries.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-5" novalidate>
            @csrf

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="title" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Judul Setup</label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}"
                           placeholder="Contoh: Minimalist Dual Monitor Coding Desk"
                           class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white outline-none {{ $errors->has('title') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-sky-500' }}">
                    @error('title')
                        <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="category_id" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Kategori</label>
                    <select id="category_id" name="category_id"
                            class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white outline-none {{ $errors->has('category_id') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-sky-500' }}">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="image" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Foto Setup</label>
                <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp"
                       class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-3 py-2 text-sm text-slate-700 dark:text-slate-300 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 dark:file:bg-slate-800 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-sky-700 dark:file:text-sky-300 {{ $errors->has('image') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700' }}">
                <p class="mt-1 text-xs text-slate-500">Format: JPG/JPEG/PNG/WEBP, maks. 2 MB. Disarankan rasio 16:9.</p>
                @error('image')
                    <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
                <img id="image-preview" src="#" alt="Preview" class="mt-3 hidden aspect-video max-h-60 w-auto rounded-xl border border-slate-300 dark:border-slate-700 object-cover">
            </div>

            <div>
                <label for="specs" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Daftar Spesifikasi (Opsional)</label>
                <textarea id="specs" name="specs" rows="4"
                          placeholder="Monitor: LG 27&quot; 4K&#10;Keyboard: Keychron Q1 Pro&#10;Mouse: Logitech MX Master 3S"
                          class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white outline-none focus:border-sky-500">{{ old('specs') }}</textarea>
                <p class="mt-1 text-xs text-slate-500">Tulis satu item per baris dengan format <code>Label: Nilai</code> agar otomatis tampil rapi di halaman detail.</p>
                @error('specs')
                    <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Deskripsi</label>
                <textarea id="description" name="description" rows="4"
                          placeholder="Ceritakan konsep, alasan memilih gear, dan tips penataan setup kamu..."
                          class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white outline-none {{ $errors->has('description') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-sky-500' }}">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit" class="rounded-xl bg-sky-500 px-6 py-2.5 text-sm font-semibold text-slate-950 transition hover:bg-sky-400">
                    Simpan Setup
                </button>
                <a href="{{ route('user.galleries.index') }}" class="rounded-xl border border-slate-300 dark:border-slate-700 px-5 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('image')?.addEventListener('change', function (e) {
            const file = e.target.files[0];
            const preview = document.getElementById('image-preview');
            if (!file) {
                preview?.classList.add('hidden');
                return;
            }
            const reader = new FileReader();
            reader.onload = (evt) => {
                preview.src = evt.target.result;
                preview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        });
    </script>
@endpush