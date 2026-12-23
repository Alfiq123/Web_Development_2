@extends('layouts.public')

@section('title', 'Register — ' . ($site?->site_name ?? 'SetupSpace'))

@section('content')
    <section class="mx-auto max-w-3xl px-4 py-12 sm:px-6">
        <div class="rounded-3xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/75 p-7 shadow-2xl shadow-slate-200/80 dark:shadow-slate-950/60 sm:p-10">
            <div class="mb-7">
                <span class="inline-block rounded-full bg-sky-50 dark:bg-sky-500/10 px-3 py-1 text-xs font-medium text-sky-700 dark:text-sky-300">
                    Registrasi Member
                </span>
                <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-3xl">Buat Akun {{ $site?->site_name ?? 'SetupSpace' }}</h1>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Lengkapi seluruh data berikut untuk bergabung ke komunitas.</p>
            </div>

            <form action="{{ route('register.post') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-5" novalidate>
                @csrf

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Nama Lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                               placeholder="Contoh: Raka Pratama"
                               class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 outline-none transition {{ $errors->has('name') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-sky-500' }}">
                        @error('name')
                            <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="npm" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">NPM / Member ID</label>
                        <input type="text" id="npm" name="npm" value="{{ old('npm') }}"
                               placeholder="Contoh: DEV-2026-010"
                               class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 outline-none transition {{ $errors->has('npm') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-sky-500' }}">
                        @error('npm')
                            <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="address" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Alamat</label>
                    <textarea id="address" name="address" rows="2"
                              placeholder="Alamat lengkap Anda"
                              class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 outline-none transition {{ $errors->has('address') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-sky-500' }}">{{ old('address') }}</textarea>
                    @error('address')
                        <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="phone" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Telepon</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                               maxlength="14" inputmode="numeric" placeholder="xxxx-xxxx-xxxx"
                               class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 outline-none transition {{ $errors->has('phone') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-sky-500' }}">
                        <p class="mt-1 text-[11px] text-slate-500">Otomatis terformat 12 digit (xxxx-xxxx-xxxx).</p>
                        @error('phone')
                            <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               placeholder="xxx@xxx.xxx"
                               class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 outline-none transition {{ $errors->has('email') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-sky-500' }}">
                        @error('email')
                            <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Password</label>
                        <input type="password" id="password" name="password"
                               placeholder="Minimal 8 karakter"
                               class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 outline-none transition {{ $errors->has('password') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-sky-500' }}">
                        @error('password')
                            <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Konfirmasi Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               placeholder="Ulangi password"
                               class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 outline-none transition focus:border-sky-500">
                    </div>

                    <div>
                        <label for="photo" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Upload Foto Profil</label>
                        <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png,.webp"
                               class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-3 py-2 text-xs text-slate-700 dark:text-slate-300 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 dark:file:bg-slate-800 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-sky-700 dark:file:text-sky-300 hover:file:bg-slate-200 dark:hover:file:bg-slate-700 {{ $errors->has('photo') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700' }}">
                        <p class="mt-1 text-[11px] text-slate-500">Format: JPG/JPEG/PNG/WEBP, maks. 2 MB, min. 100x100 px.</p>
                        @error('photo')
                            <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                        @enderror
                        <img id="photo-preview" src="#" alt="Preview Foto"
                             class="mt-3 hidden size-16 rounded-full border border-slate-300 dark:border-slate-700 object-cover">
                    </div>

                    <div>
                        <label for="captcha" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Captcha</label>
                        <div class="mb-2 flex items-center gap-2">
                            <img id="captcha-img" src="{{ route('captcha.image') }}" alt="Captcha"
                                 class="rounded-lg border border-slate-300 dark:border-slate-700">
                            <button type="button" id="refresh-captcha"
                                    class="rounded-lg border border-slate-300 dark:border-slate-700 bg-slate-100 dark:bg-slate-800 px-3 py-2 text-xs font-medium text-slate-700 dark:text-slate-200 transition hover:bg-slate-200 dark:hover:bg-slate-700">
                                Refresh
                            </button>
                        </div>
                        <input type="text" id="captcha" name="captcha" autocomplete="off"
                               placeholder="Masukkan 5 karakter di atas"
                               class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white uppercase placeholder-slate-400 dark:placeholder-slate-500 outline-none transition {{ $errors->has('captcha') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-sky-500' }}">
                        @error('captcha')
                            <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <button type="submit"
                        class="mt-2 w-full rounded-xl bg-sky-500 px-5 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-sky-500/20 transition hover:bg-sky-400">
                    Daftar
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600 dark:text-slate-400">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-medium text-sky-600 dark:text-sky-400 hover:text-sky-700 dark:hover:text-sky-300 hover:underline">Login di sini</a>
            </p>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.getElementById('phone')?.addEventListener('input', (e) => {
            const digits = e.target.value.replace(/\D/g, '').slice(0, 12);
            e.target.value = digits.match(/.{1,4}/g)?.join('-') ?? '';
        });

        document.getElementById('refresh-captcha')?.addEventListener('click', () => {
            document.getElementById('captcha-img').src = '{{ route('captcha.image') }}?t=' + Date.now();
        });

        document.getElementById('photo')?.addEventListener('change', (e) => {
            const file = e.target.files[0];
            const preview = document.getElementById('photo-preview');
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