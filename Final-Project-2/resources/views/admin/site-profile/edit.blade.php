@extends('layouts.admin')

@section('title', 'Profil Website — Admin SetupSpace')
@section('header', 'Pengaturan Profil Website')

@section('content')
    @php
        $hasLogo = $siteProfile?->logo && \Illuminate\Support\Facades\Storage::disk('public')->exists($siteProfile->logo);
    @endphp

    <div class="max-w-3xl rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70 p-6 sm:p-8">
        <p class="mb-6 text-xs text-slate-600 dark:text-slate-400">
            Data di halaman ini langsung ditampilkan pada halaman <strong>Home</strong>, <strong>Profil Platform</strong>, <strong>Contact Us</strong>, dan <strong>Footer</strong> di sisi publik.
        </p>

        <form action="{{ route('admin.site-profile.update') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-5" novalidate>
            @csrf
            @method('PUT')

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="site_name" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Nama Website</label>
                    <input type="text" id="site_name" name="site_name" value="{{ old('site_name', $siteProfile?->site_name) }}"
                           class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white outline-none {{ $errors->has('site_name') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-amber-500' }}">
                    @error('site_name')
                        <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Email Resmi (Opsional)</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $siteProfile?->email) }}"
                           placeholder="hello@setupspace.local"
                           class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white outline-none {{ $errors->has('email') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-amber-500' }}">
                    @error('email')
                        <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="tagline" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Tagline</label>
                <input type="text" id="tagline" name="tagline" value="{{ old('tagline', $siteProfile?->tagline) }}"
                       class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white outline-none focus:border-amber-500">
                @error('tagline')
                    <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="about_text" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Tentang Platform</label>
                <textarea id="about_text" name="about_text" rows="5"
                          class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm leading-relaxed text-slate-900 dark:text-white outline-none {{ $errors->has('about_text') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-amber-500' }}">{{ old('about_text', $siteProfile?->about_text) }}</textarea>
                @error('about_text')
                    <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="phone" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Telepon (Opsional)</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $siteProfile?->phone) }}"
                           maxlength="14" inputmode="numeric" placeholder="xxxx-xxxx-xxxx"
                           class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white outline-none {{ $errors->has('phone') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-amber-500' }}">
                    <p class="mt-1 text-[11px] text-slate-500">Format 12 digit (xxxx-xxxx-xxxx).</p>
                    @error('phone')
                        <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="logo" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Logo Website (Opsional)</label>
                    <div class="flex items-center gap-3">
                        @if ($hasLogo)
                            <img id="logo-preview" src="{{ asset('storage/'.$siteProfile->logo) }}" alt="Logo"
                                 class="size-12 shrink-0 rounded-xl border border-slate-300 dark:border-slate-700 object-cover">
                        @else
                            <img id="logo-preview" src="#" alt="Preview Logo"
                                 class="hidden size-12 shrink-0 rounded-xl border border-slate-300 dark:border-slate-700 object-cover">
                        @endif
                        <input type="file" id="logo" name="logo" accept=".jpg,.jpeg,.png,.webp"
                               class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-3 py-2 text-xs text-slate-700 dark:text-slate-300 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 dark:file:bg-slate-800 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-amber-700 dark:file:text-amber-300 {{ $errors->has('logo') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700' }}">
                    </div>
                    @error('logo')
                        <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="address" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Alamat (Opsional)</label>
                <textarea id="address" name="address" rows="2"
                          class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white outline-none focus:border-amber-500">{{ old('address', $siteProfile?->address) }}</textarea>
                @error('address')
                    <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-2">
                <button type="submit" class="rounded-xl bg-amber-500 px-6 py-2.5 text-sm font-semibold text-slate-950 hover:bg-amber-400">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('phone')?.addEventListener('input', (e) => {
            const digits = e.target.value.replace(/\D/g, '').slice(0, 12);
            e.target.value = digits.match(/.{1,4}/g)?.join('-') ?? '';
        });

        document.getElementById('logo')?.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (!file) {
                return;
            }
            const reader = new FileReader();
            reader.onload = (evt) => {
                const preview = document.getElementById('logo-preview');
                preview.src = evt.target.result;
                preview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        });
    </script>
@endpush