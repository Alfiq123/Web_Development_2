@extends('layouts.admin')

@section('title', 'Kelola User — Admin SetupSpace')
@section('header', 'Kelola User')

@section('header_actions')
    <a href="{{ route('admin.users.create') }}"
       class="rounded-lg bg-amber-500 px-3.5 py-1.5 text-xs font-semibold text-slate-950 transition hover:bg-amber-400">
        + Tambah User
    </a>
@endsection

@section('content')
    <form action="{{ route('admin.users.index') }}" method="GET" class="mb-6 flex flex-wrap gap-3">
        <input type="search" name="q" value="{{ $search }}"
               placeholder="Cari nama, NPM, atau email..."
               class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2 text-sm text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 outline-none focus:border-amber-500 sm:w-72">
        <select name="role"
                class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2 text-sm text-slate-900 dark:text-white outline-none focus:border-amber-500">
            <option value="">Semua Role</option>
            <option value="admin" @selected($role === 'admin')>Admin</option>
            <option value="user" @selected($role === 'user')>User (Member)</option>
        </select>
        <button type="submit"
                class="rounded-xl bg-slate-100 dark:bg-slate-800 px-4 py-2 text-sm font-medium text-slate-700 dark:text-slate-200 transition hover:bg-slate-200 dark:hover:bg-slate-700">
            Filter
        </button>
        @if ($search !== '' || $role !== '')
            <a href="{{ route('admin.users.index') }}"
               class="rounded-xl px-3 py-2 text-sm text-amber-600 dark:text-amber-400 hover:underline">
                Reset
            </a>
        @endif
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900 text-xs font-semibold tracking-wider text-slate-600 dark:text-slate-400 uppercase">
                    <tr>
                        <th class="px-5 py-3.5">User</th>
                        <th class="px-5 py-3.5">Kontak</th>
                        <th class="px-5 py-3.5">Role</th>
                        <th class="px-5 py-3.5">Karya</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800/80">
                    @forelse ($users as $user)
                        @php
                            $hasAvatar = $user->photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->photo);
                        @endphp
                        <tr class="transition hover:bg-slate-50 dark:hover:bg-slate-800/40">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    @if ($hasAvatar)
                                        <img src="{{ asset('storage/'.$user->photo) }}" alt="{{ $user->name }}"
                                             class="size-9 shrink-0 rounded-full border border-slate-300 dark:border-slate-700 object-cover">
                                    @else
                                        <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-amber-100/80 dark:bg-amber-500/15 text-xs font-bold text-amber-700 dark:text-amber-300">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </span>
                                    @endif
                                    <div class="min-w-0">
                                        <div class="truncate font-medium text-slate-900 dark:text-white">{{ $user->name }}</div>
                                        <div class="text-xs text-slate-500">{{ $user->npm }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-xs">
                                <div class="text-slate-700 dark:text-slate-200">{{ $user->email }}</div>
                                <div class="text-slate-500">{{ $user->phone }}</div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold uppercase {{ $user->isAdmin() ? 'bg-amber-100/80 dark:bg-amber-500/15 text-amber-700 dark:text-amber-300' : 'bg-sky-100/80 dark:bg-sky-500/15 text-sky-700 dark:text-sky-300' }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-xs text-slate-700 dark:text-slate-300">
                                {{ $user->galleries_count }} Setup &middot; {{ $user->articles_count }} Artikel
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2 text-xs font-medium">
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                       class="rounded-lg bg-amber-100/80 dark:bg-amber-500/15 px-2.5 py-1 text-amber-700 dark:text-amber-300 hover:bg-amber-200/80 dark:hover:bg-amber-500/25">
                                        Edit
                                    </a>
                                    @if ($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                              onsubmit="return confirm('Hapus user ini beserta seluruh galeri dan artikel miliknya?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="rounded-lg bg-rose-50 dark:bg-rose-500/10 px-2.5 py-1 text-rose-600 dark:text-rose-400 hover:bg-rose-200/80 dark:hover:bg-rose-500/20">
                                                Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="rounded-lg bg-slate-100 dark:bg-slate-800 px-2.5 py-1 text-slate-500">Anda</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-slate-500">Tidak ada user yang ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $users->links() }}
    </div>
@endsection