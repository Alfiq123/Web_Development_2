@props(['article'])

@php
    $hasThumbnail = $article->thumbnail && \Illuminate\Support\Facades\Storage::disk('public')->exists($article->thumbnail);
@endphp

<article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs transition hover:-translate-y-1 hover:border-cyan-500/60 dark:border-slate-800 dark:bg-slate-900/60 dark:shadow-none dark:hover:border-cyan-500/50">
    <a href="{{ route('article.show', $article) }}" class="relative block aspect-video overflow-hidden bg-slate-100 dark:bg-slate-900">
        @if ($hasThumbnail)
            <img src="{{ asset('storage/'.$article->thumbnail) }}"
                 alt="{{ $article->title }}"
                 loading="lazy"
                 class="size-full object-cover transition duration-500 group-hover:scale-105">
        @else
            <div class="flex size-full flex-col items-center justify-center gap-2 bg-gradient-to-br from-slate-100 via-slate-50 to-cyan-100/70 text-slate-500 dark:from-slate-800 dark:via-slate-900 dark:to-cyan-950/60 dark:text-slate-400">
                <svg class="size-9 text-cyan-600/70 dark:text-cyan-400/70" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/>
                </svg>
                <span class="text-xs font-medium tracking-wide text-slate-500 uppercase">{{ $article->category->name }}</span>
            </div>
        @endif
    </a>

    <div class="flex grow flex-col gap-3 p-5">
        <div class="flex items-center justify-between gap-2 text-xs">
            <span class="rounded-full bg-cyan-50 px-2.5 py-0.5 font-medium text-cyan-700 dark:bg-cyan-500/10 dark:text-cyan-300">
                {{ $article->category->name }}
            </span>
            <span class="text-slate-500">{{ number_format($article->views) }} dibaca</span>
        </div>

        <a href="{{ route('article.show', $article) }}" class="line-clamp-2 text-base font-semibold leading-snug text-slate-900 transition group-hover:text-cyan-600 dark:text-white dark:group-hover:text-cyan-400">
            {{ $article->title }}
        </a>

        <p class="line-clamp-2 grow text-sm leading-relaxed text-slate-600 dark:text-slate-400">
            {{ \Illuminate\Support\Str::limit(strip_tags($article->content), 120) }}
        </p>

        <div class="flex items-center justify-between gap-2 border-t border-slate-200 pt-3.5 text-xs text-slate-600 dark:border-slate-800/80 dark:text-slate-400">
            <span class="truncate">{{ $article->user->name }}</span>
            <span class="shrink-0 text-slate-500">{{ $article->created_at->format('d M Y') }}</span>
        </div>
    </div>
</article>