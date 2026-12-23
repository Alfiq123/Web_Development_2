@extends('layouts.user')

@section('title', 'Edit Profil — SetupSpace')
@section('header', 'Edit Profil')

@section('content')
    @php
        $hasAvatar = $user->photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->photo);
    @endphp

    <div class="grid max-w-5xl gap-6 lg:grid-cols-3">
        {{-- Form Edit Biodata --}}
        <section class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70 p-6 lg:col-span-2">
            <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Informasi Profil</h2>
            <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">Perbarui data diri dan foto profil akun kamu.</p>

            <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data" class="mt-6 flex flex-col gap-5" novalidate>
                @csrf
                @method('PUT')

                <div class="flex flex-wrap items-center gap-4">
                    @if ($hasAvatar)
                        <img id="avatar-preview" src="{{ asset('storage/'.$user->photo) }}" alt="{{ $user->name }}"
                             class="size-16 rounded-full border border-slate-300 dark:border-slate-700 object-cover">
                    @else
                        <span id="avatar-fallback" class="flex size-16 items-center justify-center rounded-full bg-sky-100 dark:bg-sky-500/20 text-xl font-bold text-sky-700 dark:text-sky-300">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </span>
                        <img id="avatar-preview" src="#" alt="Preview"
                             class="hidden size-16 rounded-full border border-slate-300 dark:border-slate-700 object-cover">
                    @endif
                    <div class="grow">
                        <label for="photo" class="mb-1 block text-xs font-medium text-slate-700 dark:text-slate-300">Ganti Foto Profil (Opsional)</label>
                        <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png,.webp"
                               class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950/70 px-3 py-2 text-xs text-slate-700 dark:text-slate-300 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 dark:file:bg-slate-800 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-sky-700 dark:file:text-sky-300 hover:file:bg-slate-200 dark:hover:file:bg-slate-700">
                        <p class="mt-1 text-[11px] text-slate-500">JPG/JPEG/PNG/WEBP, maks. 2 MB.</p>
                        @error('photo')
                            <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Nama Lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                               class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white outline-none {{ $errors->has('name') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-sky-500' }}">
                        @error('name')
                            <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="npm" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">NPM / Member ID</label>
                        <input type="text" id="npm" name="npm" value="{{ old('npm', $user->npm) }}"
                               class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white outline-none {{ $errors->has('npm') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-sky-500' }}">
                        @error('npm')
                            <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Telepon</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                               maxlength="14" inputmode="numeric" placeholder="xxxx-xxxx-xxxx"
                               class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white outline-none {{ $errors->has('phone') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-sky-500' }}">
                        <p class="mt-1 text-[11px] text-slate-500">Format 12 digit (xxxx-xxxx-xxxx).</p>
                        @error('phone')
                            <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                               class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white outline-none {{ $errors->has('email') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-sky-500' }}">
                        @error('email')
                            <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="address" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Alamat</label>
                    <textarea id="address" name="address" rows="3"
                              class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white outline-none {{ $errors->has('address') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-sky-500' }}">{{ old('address', $user->address) }}</textarea>
                    @error('address')
                        <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        class="w-full rounded-xl bg-sky-500 px-5 py-2.5 text-sm font-semibold text-slate-950 transition hover:bg-sky-400 sm:w-fit">
                    Simpan Perubahan
                </button>
            </form>
        </section>

        {{-- Form Ganti Password --}}
        <section class="h-fit rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70 p-6">
            <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Ganti Password</h2>
            <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">Kosongkan form ini jika tidak ingin mengganti password.</p>

            <form action="{{ route('user.profile.password') }}" method="POST" class="mt-6 flex flex-col gap-4" novalidate>
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Password Saat Ini</label>
                    <input type="password" id="current_password" name="current_password"
                           class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white outline-none {{ $errors->has('current_password') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-sky-500' }}">
                    @error('current_password')
                        <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Password Baru</label>
                    <input type="password" id="password" name="password"
                           class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white outline-none {{ $errors->has('password') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-sky-500' }}">
                    @error('password')
                        <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Konfirmasi Password Baru</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white outline-none focus:border-sky-500">
                </div>

                <button type="submit"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-100 dark:bg-slate-800 px-5 py-2.5 text-sm font-semibold text-slate-900 dark:text-white transition hover:border-sky-500/60 hover:bg-slate-200 dark:hover:bg-slate-700">
                    Perbarui Password
                </button>
            </form>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('phone')?.addEventListener('input', function (e) {
            const digits = e.target.value.replace(/\D/g, '').slice(0, 12);
            e.target.value = digits.match(/.{1,4}/g)?.join('-') ?? '';
        });

        document.getElementById('photo')?.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) {
                return;
            }
            const reader = new FileReader();
            reader.onload = function (evt) {
                const preview = document.getElementById('avatar-preview');
                const fallback = document.getElementById('avatar-fallback');
                if (preview) {
                    preview.src = evt.target.result;
                    preview.classList.remove('hidden');
                }
                fallback?.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        });
    </script>
@endpush