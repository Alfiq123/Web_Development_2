@extends('layouts.admin')

@section('title', 'Edit User — Admin SetupSpace')
@section('header', 'Edit User: ' . $user->name)

@section('content')
    @php
        $hasAvatar = $user->photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->photo);
    @endphp

    <div class="max-w-3xl rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70 p-6 sm:p-8">
        <form action="{{ route('admin.users.update', $user) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-5" novalidate>
            @csrf
            @method('PUT')

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                           class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white outline-none {{ $errors->has('name') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-amber-500' }}">
                    @error('name')
                        <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="npm" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">NPM / Member ID</label>
                    <input type="text" id="npm" name="npm" value="{{ old('npm', $user->npm) }}"
                           class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white outline-none {{ $errors->has('npm') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-amber-500' }}">
                    @error('npm')
                        <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Telepon</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                           maxlength="14" inputmode="numeric" placeholder="xxxx-xxxx-xxxx"
                           class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white outline-none {{ $errors->has('phone') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-amber-500' }}">
                    <p class="mt-1 text-[11px] text-slate-500">Format 12 digit (xxxx-xxxx-xxxx).</p>
                    @error('phone')
                        <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                           class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white outline-none {{ $errors->has('email') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-amber-500' }}">
                    @error('email')
                        <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="role" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Role</label>
                    <select id="role" name="role"
                            class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white outline-none {{ $errors->has('role') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-amber-500' }}">
                        <option value="user" @selected(old('role', $user->role) === 'user')>User (Member)</option>
                        <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                    </select>
                    @if ($user->id === auth()->id())
                        <p class="mt-1 text-[11px] text-amber-700 dark:text-amber-400/90">Role akun sendiri tidak bisa diturunkan ke User.</p>
                    @endif
                    @error('role')
                        <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="photo" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Ganti Foto (Opsional)</label>
                    <div class="flex items-center gap-3">
                        @if ($hasAvatar)
                            <img id="photo-preview" src="{{ asset('storage/'.$user->photo) }}" alt="{{ $user->name }}"
                                 class="size-12 shrink-0 rounded-full border border-slate-300 dark:border-slate-700 object-cover">
                        @else
                            <img id="photo-preview" src="#" alt="Preview"
                                 class="hidden size-12 shrink-0 rounded-full border border-slate-300 dark:border-slate-700 object-cover">
                        @endif
                        <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png,.webp"
                               class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-3 py-2 text-xs text-slate-700 dark:text-slate-300 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 dark:file:bg-slate-800 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-amber-700 dark:file:text-amber-300 {{ $errors->has('photo') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700' }}">
                    </div>
                    @error('photo')
                        <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Password Baru (Opsional)</label>
                    <input type="password" id="password" name="password"
                           placeholder="Kosongkan jika tidak diubah"
                           class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white outline-none {{ $errors->has('password') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-amber-500' }}">
                    @error('password')
                        <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Konfirmasi Password Baru</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white outline-none focus:border-amber-500">
                </div>
            </div>

            <div>
                <label for="address" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Alamat</label>
                <textarea id="address" name="address" rows="3"
                          class="w-full rounded-xl border bg-white dark:bg-slate-950/70 px-4 py-2.5 text-sm text-slate-900 dark:text-white outline-none {{ $errors->has('address') ? 'border-rose-500' : 'border-slate-300 dark:border-slate-700 focus:border-amber-500' }}">{{ old('address', $user->address) }}</textarea>
                @error('address')
                    <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit" class="rounded-xl bg-amber-500 px-6 py-2.5 text-sm font-semibold text-slate-950 hover:bg-amber-400">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.users.index') }}" class="rounded-xl border border-slate-300 dark:border-slate-700 px-5 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                    Batal
                </a>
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

        document.getElementById('photo')?.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (!file) {
                return;
            }
            const reader = new FileReader();
            reader.onload = (evt) => {
                const preview = document.getElementById('photo-preview');
                preview.src = evt.target.result;
                preview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        });
    </script>
@endpush