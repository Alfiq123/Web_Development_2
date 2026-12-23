@extends('layouts.admin')

@section('title', 'Pesan Contact Us — Admin SetupSpace')
@section('header', 'Kotak Masuk Contact Us')

@section('content')
    <form action="{{ route('admin.contacts.index') }}" method="GET" class="mb-6 flex flex-wrap gap-3">
        <input type="search" name="q" value="{{ $search }}"
               placeholder="Cari pengirim, email, atau subjek..."
               class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2 text-sm text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 outline-none focus:border-amber-500 sm:w-72">
        <select name="status"
                class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2 text-sm text-slate-900 dark:text-white outline-none focus:border-amber-500">
            <option value="">Semua Status</option>
            <option value="unread" @selected($status === 'unread')>Belum Dibaca</option>
            <option value="read" @selected($status === 'read')>Sudah Dibaca</option>
        </select>
        <button type="submit" class="rounded-xl bg-slate-100 dark:bg-slate-800 px-4 py-2 text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-200 dark:hover:bg-slate-700">
            Filter
        </button>
        @if ($search !== '' || $status !== '')
            <a href="{{ route('admin.contacts.index') }}" class="rounded-xl px-3 py-2 text-sm text-amber-600 dark:text-amber-400 hover:underline">Reset</a>
        @endif
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900 text-xs font-semibold tracking-wider text-slate-600 dark:text-slate-400 uppercase">
                    <tr>
                        <th class="px-5 py-3.5">Pengirim</th>
                        <th class="px-5 py-3.5">Subjek</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800/80">
                    @forelse ($contacts as $contact)
                        <tr class="transition hover:bg-slate-50 dark:hover:bg-slate-800/40 {{ $contact->is_read ? '' : 'bg-amber-50/70 dark:bg-amber-500/5' }}">
                            <td class="px-5 py-3.5">
                                <div class="{{ $contact->is_read ? 'font-normal text-slate-700 dark:text-slate-200' : 'font-semibold text-slate-900 dark:text-white' }}">
                                    {{ $contact->name }}
                                </div>
                                <div class="text-xs text-slate-500">{{ $contact->email }}</div>
                            </td>
                            <td class="max-w-sm truncate px-5 py-3.5">
                                <a href="{{ route('admin.contacts.show', $contact) }}"
                                   class="{{ $contact->is_read ? 'text-slate-700 dark:text-slate-300' : 'font-semibold text-amber-700 dark:text-amber-300' }} hover:underline">
                                    {{ $contact->subject }}
                                </a>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $contact->is_read ? 'bg-slate-200 dark:bg-slate-700/60 text-slate-700 dark:text-slate-300' : 'bg-rose-100/80 dark:bg-rose-500/15 text-rose-700 dark:text-rose-300' }}">
                                    {{ $contact->is_read ? 'Dibaca' : 'Baru' }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-xs text-slate-500">{{ $contact->created_at->format('d M Y') }}</td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2 text-xs font-medium">
                                    <a href="{{ route('admin.contacts.show', $contact) }}"
                                       class="rounded-lg bg-amber-100/80 dark:bg-amber-500/15 px-2.5 py-1 text-amber-700 dark:text-amber-300 hover:bg-amber-200/80 dark:hover:bg-amber-500/25">
                                        Baca
                                    </a>
                                    <form action="{{ route('admin.contacts.toggle', $contact) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-lg border border-slate-300 dark:border-slate-700 px-2.5 py-1 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                                            {{ $contact->is_read ? 'Tandai Baru' : 'Tandai Dibaca' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST"
                                          onsubmit="return confirm('Hapus pesan ini?')">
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
                            <td colspan="5" class="px-5 py-12 text-center text-slate-500">Tidak ada pesan masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $contacts->links() }}
    </div>
@endsection