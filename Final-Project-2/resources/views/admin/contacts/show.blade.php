@extends('layouts.admin')

@section('title', 'Detail Pesan — Admin SetupSpace')
@section('header', 'Detail Pesan Contact Us')

@section('content')
    <div class="max-w-3xl">
        <a href="{{ route('admin.contacts.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-600 dark:text-slate-400 transition hover:text-amber-600 dark:hover:text-amber-400">
            &larr; Kembali ke Kotak Masuk
        </a>

        <article class="mt-5 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/70 p-6 sm:p-8">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-200 dark:border-slate-800 pb-5">
                <div>
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white">{{ $contact->subject }}</h2>
                    <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                        Dari <strong class="text-slate-700 dark:text-slate-200">{{ $contact->name }}</strong>
                        &lt;{{ $contact->email }}&gt;
                    </p>
                    <p class="mt-1 text-xs text-slate-500">Diterima pada {{ $contact->created_at->format('d M Y, H:i') }}</p>
                </div>

                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $contact->is_read ? 'bg-slate-200 dark:bg-slate-700/60 text-slate-700 dark:text-slate-300' : 'bg-rose-100/80 dark:bg-rose-500/15 text-rose-700 dark:text-rose-300' }}">
                    {{ $contact->is_read ? 'Sudah Dibaca' : 'Belum Dibaca' }}
                </span>
            </div>

            <div class="py-6 whitespace-pre-line text-sm leading-7 text-slate-700 dark:text-slate-200">
                {{ $contact->message }}
            </div>

            <div class="flex flex-wrap items-center gap-3 border-t border-slate-200 dark:border-slate-800 pt-5 text-xs font-semibold">
                <a href="mailto:{{ $contact->email }}?subject={{ rawurlencode('Re: ' . $contact->subject) }}"
                   class="rounded-xl bg-amber-500 px-4 py-2.5 text-slate-950 transition hover:bg-amber-400">
                    Balas via Email
                </a>

                <form action="{{ route('admin.contacts.toggle', $contact) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="rounded-xl border border-slate-300 dark:border-slate-700 px-4 py-2.5 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">
                        {{ $contact->is_read ? 'Tandai Belum Dibaca' : 'Tandai Sudah Dibaca' }}
                    </button>
                </form>

                <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus pesan ini?')" class="ml-auto">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-xl bg-rose-50 dark:bg-rose-500/10 px-4 py-2.5 text-rose-600 dark:text-rose-400 hover:bg-rose-200/80 dark:hover:bg-rose-500/20">
                        Hapus Pesan
                    </button>
                </form>
            </div>
        </article>
    </div>
@endsection