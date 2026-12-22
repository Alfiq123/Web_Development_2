<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Gallery;
use App\Models\SiteProfile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $siteProfile = SiteProfile::query()->first();

        $stats = [
            'members' => User::query()->where('role', 'user')->count(),
            'galleries' => Gallery::query()->count(),
            'articles' => Article::query()->where('status', 'published')->count(),
            'categories' => Category::query()->count(),
        ];

        $featuredGalleries = Gallery::query()
            ->with(['user:id,name,npm,photo', 'category:id,name,slug'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        $latestArticles = Article::query()
            ->with(['user:id,name,npm,photo', 'category:id,name,slug'])
            ->where('status', 'published')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        $categories = Category::query()
            ->whereIn('type', ['gallery', 'all'])
            ->withCount('galleries')
            ->orderBy('name')
            ->get();

        return view('public.home', compact(
            'siteProfile',
            'stats',
            'featuredGalleries',
            'latestArticles',
            'categories',
        ));
    }

    public function profile(): View
    {
        $siteProfile = SiteProfile::query()->first();

        $stats = [
            'members' => User::query()->where('role', 'user')->count(),
            'galleries' => Gallery::query()->count(),
            'articles' => Article::query()->where('status', 'published')->count(),
            'total_views' => (int) Article::query()->where('status', 'published')->sum('views'),
        ];

        $topContributors = User::query()
            ->where('role', 'user')
            ->withCount([
                'galleries',
                'articles' => fn ($query) => $query->where('status', 'published'),
            ])
            ->orderByDesc('galleries_count')
            ->orderByDesc('articles_count')
            ->limit(3)
            ->get();

        return view('public.profile', compact('siteProfile', 'stats', 'topContributors'));
    }

    public function galleries(Request $request): View
    {
        $search = trim((string) $request->string('q'));
        $categorySlug = trim((string) $request->string('kategori'));

        $galleries = Gallery::query()
            ->with(['user:id,name,npm,photo', 'category:id,name,slug'])
            ->when($categorySlug !== '', function ($query) use ($categorySlug): void {
                $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
            })
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('specs', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        $categories = Category::query()
            ->whereIn('type', ['gallery', 'all'])
            ->withCount('galleries')
            ->orderBy('name')
            ->get();

        return view('public.gallery.index', compact(
            'galleries',
            'categories',
            'search',
            'categorySlug',
        ));
    }

    public function showGallery(Gallery $gallery): View
    {
        $gallery->load(['user:id,name,npm,photo', 'category:id,name,slug']);

        $relatedGalleries = Gallery::query()
            ->with(['user:id,name,npm,photo', 'category:id,name,slug'])
            ->where('category_id', $gallery->category_id)
            ->whereKeyNot($gallery->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        $specLines = collect(preg_split('/\r\n|\r|\n/', (string) $gallery->specs))
            ->map(fn (string $line): string => trim($line))
            ->filter()
            ->map(function (string $line): array {
                if (str_contains($line, ':')) {
                    [$label, $value] = explode(':', $line, 2);

                    return ['label' => trim($label), 'value' => trim($value)];
                }

                return ['label' => null, 'value' => $line];
            })
            ->values();

        return view('public.gallery.show', compact('gallery', 'relatedGalleries', 'specLines'));
    }

    public function articles(Request $request): View
    {
        $search = trim((string) $request->string('q'));
        $categorySlug = trim((string) $request->string('kategori'));

        $articles = Article::query()
            ->with(['user:id,name,npm,photo', 'category:id,name,slug'])
            ->where('status', 'published')
            ->when($categorySlug !== '', function ($query) use ($categorySlug): void {
                $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
            })
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        $categories = Category::query()
            ->whereIn('type', ['article', 'all'])
            ->withCount(['articles' => fn ($query) => $query->where('status', 'published')])
            ->orderBy('name')
            ->get();

        return view('public.article.index', compact(
            'articles',
            'categories',
            'search',
            'categorySlug',
        ));
    }

    public function showArticle(Article $article): View
    {
        abort_if($article->status !== 'published', 404);

        Article::withoutTimestamps(fn () => $article->increment('views'));

        $article->load(['user:id,name,npm,photo', 'category:id,name,slug']);

        $relatedArticles = Article::query()
            ->with(['user:id,name,npm,photo', 'category:id,name,slug'])
            ->where('status', 'published')
            ->whereKeyNot($article->id)
            ->orderByRaw('CASE WHEN category_id = ? THEN 0 ELSE 1 END', [$article->category_id])
            ->orderByDesc('created_at')
            ->limit(3)
            ->get();

        return view('public.article.show', compact('article', 'relatedArticles'));
    }

    public function contact(): View
    {
        $siteProfile = SiteProfile::query()->first();

        return view('public.contact', compact('siteProfile'));
    }

    public function storeContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => [
                'required',
                'string',
                'email',
                'regex:/^[^@\s]+@[^@\s]+\.[^@\s]+$/',
                'max:150',
            ],
            'subject' => ['required', 'string', 'min:3', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.min' => 'Nama minimal 3 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.regex' => 'Format email wajib seperti xxx@xxx.xxx.',
            'subject.required' => 'Subjek pesan wajib diisi.',
            'subject.min' => 'Subjek minimal 3 karakter.',
            'message.required' => 'Isi pesan wajib diisi.',
            'message.min' => 'Pesan minimal 10 karakter.',
        ]);

        Contact::query()->create([
            ...$validated,
            'is_read' => false,
        ]);

        return redirect()->route('contact')
            ->with('success', 'Terima kasih! Pesan kamu sudah masuk dan akan segera ditinjau oleh admin.');
    }
}
