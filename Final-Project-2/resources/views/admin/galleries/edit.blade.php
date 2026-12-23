@extends('layouts.admin')

@section('title', 'Edit Galeri — Admin SetupSpace')
@section('header', 'Edit Galeri')

@section('content')
    @php
        $hasImage = $gallery->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($gallery->image);
    @endphp

    <div class="max-w-3xl rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70 p-6 sm:p-8">
        <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-5" novalidate>
            @csrf
            @method('PUT')

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="user_id" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Pemilik Setup</label>
                    <select id="user_id" name="user_id"
                            class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white outline-none {{ $errors->has('user_id') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-amber-500' }}">
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected(old('user_id', $gallery->user_id) == $user->id)>
                                {{ $user->name }} ({{ $user->npm }})
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="category_id" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Kategori</label>
                    <select id="category_id" name="category_id"
                            class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white outline-none {{ $errors->has('category_id') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-amber-500' }}">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $gallery->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="title" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Judul Setup</label>
                <input type="text" id="title" name="title" value="{{ old('title', $gallery->title) }}"
                       class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white outline-none {{ $errors->has('title') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-amber-500' }}">
                @error('title')
                    <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="image" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Ganti Foto Setup (Opsional)</label>
                @if ($hasImage)
                    <img id="image-preview" src="{{ asset('storage/'.$gallery->image) }}" alt="{{ $gallery->title }}"
                         class="mb-3 aspect-video max-h-56 w-auto rounded-xl border border-slate-300 dark:border-slate-700 object-cover">
                @else
                    <img id="image-preview" src="#" alt="Preview"
                         class="mb-3 hidden aspect-video max-h-56 w-auto rounded-xl border border-slate-300 dark:border-slate-700 object-cover">
                @endif
                <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp"
                       class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-3 py-2 text-sm text-slate-700 dark:text-slate-300 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 dark:file:bg-slate-800 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-amber-700 dark:file:text-amber-300 {{ $errors->has('image') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700' }}">
                @error('image')
                    <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="specs" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Daftar Spesifikasi (Opsional)</label>
                <textarea id="specs" name="specs" rows="4"
                          class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white outline-none focus:border-amber-500">{{ old('specs', $gallery->specs) }}</textarea>
                @error('specs')
                    <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Deskripsi</label>
                <textarea id="description" name="description" rows="4"
                          class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white outline-none {{ $errors->has('description') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-amber-500' }}">{{ old('description', $gallery->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit" class="rounded-xl bg-amber-500 px-6 py-2.5 text-sm font-semibold text-slate-950 hover:bg-amber-400">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.galleries.index') }}" class="rounded-xl border border-slate-300 dark:border-slate-700 px-5 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('image')?.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (!file) {
                return;
            }
            const reader = new FileReader();
            reader.onload = (evt) => {
                const preview = document.getElementById('image-preview');
                preview.src = evt.target.result;
                preview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        });
    </script>
@endpush