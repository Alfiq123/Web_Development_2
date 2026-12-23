@props(['gallery'])

@php
    $hasImage = $gallery->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($gallery->image);
@endphp

<article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs transition hover:-translate-y-1 hover:border-sky-500/60 hover:shadow-xl hover:shadow-sky-500/5 dark:border-slate-800 dark:bg-slate-900/60 dark:shadow-none dark:hover:border-sky-500/50">
    <a href="{{ route('gallery.show', $gallery) }}" class="relative block aspect-video overflow-hidden bg-slate-100 dark:bg-slate-900">
        @if ($hasImage)
            <img src="{{ asset('storage/'.$gallery->image) }}"
                 alt="{{ $gallery->title }}"
                 loading="lazy"
                 class="size-full object-cover transition duration-500 group-hover:scale-105">
        @else
            <div class="flex size-full flex-col items-center justify-center gap-2 bg-gradient-to-br from-slate-100 via-slate-50 to-sky-100/70 text-slate-500 dark:from-slate-800 dark:via-slate-900 dark:to-sky-950/60 dark:text-slate-400">
                <svg class="size-9 text-sky-600/70 dark:text-sky-400/70" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25m18 0V12a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 12V5.25"/>
                </svg>
                <span class="text-xs font-medium tracking-wide text-slate-500 uppercase">{{ $gallery->category->name }}</span>
            </div>
        @endif

        <span class="absolute top-3 left-3 rounded-full border border-white/10 bg-slate-950/75 px-2.5 py-1 text-xs font-medium text-sky-200 backdrop-blur-sm">
            {{ $gallery->category->name }}
        </span>
    </a>

    <div class="flex grow flex-col gap-3 p-5">
        <a href="{{ route('gallery.show', $gallery) }}" class="line-clamp-1 text-base font-semibold text-slate-900 transition group-hover:text-sky-600 dark:text-white dark:group-hover:text-sky-400">
            {{ $gallery->title }}
        </a>
        <p class="line-clamp-2 grow text-sm leading-relaxed text-slate-600 dark:text-slate-400">
            {{ $gallery->description }}
        </p>
        <div class="flex items-center justify-between gap-2 border-t border-slate-200 pt-3.5 text-xs text-slate-600 dark:border-slate-800/80 dark:text-slate-400">
            <div class="flex items-center gap-2 truncate">
                <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-sky-100 font-semibold text-sky-700 dark:bg-sky-500/15 dark:text-sky-300">
                    {{ strtoupper(substr($gallery->user->name, 0, 1)) }}
                </span>
                <span class="truncate">{{ $gallery->user->name }}</span>
            </div>
            <span class="shrink-0 text-slate-500">{{ $gallery->created_at->format('d M Y') }}</span>
        </div>
    </div>
</article>