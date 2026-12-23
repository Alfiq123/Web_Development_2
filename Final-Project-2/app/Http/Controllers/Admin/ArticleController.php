<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));
        $status = trim((string) $request->string('status'));
        $categoryId = $request->integer('category_id');

        $articles = Article::query()
            ->with(['user:id,name', 'category:id,name'])
            ->when(in_array($status, ['draft', 'published'], true), fn ($query) => $query->where('status', $status))
            ->when($categoryId > 0, fn ($query) => $query->where('category_id', $categoryId))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::query()->whereIn('type', ['article', 'all'])->orderBy('name')->get();

        return view('admin.articles.index', compact('articles', 'categories', 'search', 'status', 'categoryId'));
    }

    public function create(): View
    {
        $categories = Category::query()->whereIn('type', ['article', 'all'])->orderBy('name')->get();
        $users = User::query()->orderBy('name')->get(['id', 'name', 'npm']);

        return view('admin.articles.create', compact('categories', 'users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'category_id' => ['required', Rule::exists('categories', 'id')->whereIn('type', ['article', 'all'])],
            'title' => ['required', 'string', 'min:5', 'max:180'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'content' => ['required', 'string', 'min:30'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'user_id.required' => 'Penulis wajib dipilih.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak valid untuk artikel.',
            'title.required' => 'Judul artikel wajib diisi.',
            'content.required' => 'Isi artikel wajib ditulis.',
            'thumbnail.image' => 'Thumbnail harus berupa gambar yang valid.',
            'thumbnail.mimes' => 'Format thumbnail harus JPG, JPEG, PNG, atau WEBP.',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 2 MB.',
        ]);

        $thumbnailPath = $request->hasFile('thumbnail')
            ? $request->file('thumbnail')->store('articles', 'public')
            : null;

        Article::query()->create([
            'user_id' => $validated['user_id'],
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $this->generateUniqueSlug($validated['title']),
            'thumbnail' => $thumbnailPath,
            'content' => $validated['content'],
            'status' => $validated['status'],
            'views' => 0,
        ]);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel baru berhasil ditambahkan.');
    }

    public function edit(Article $article): View
    {
        $categories = Category::query()->whereIn('type', ['article', 'all'])->orderBy('name')->get();
        $users = User::query()->orderBy('name')->get(['id', 'name', 'npm']);

        return view('admin.articles.edit', compact('article', 'categories', 'users'));
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'category_id' => ['required', Rule::exists('categories', 'id')->whereIn('type', ['article', 'all'])],
            'title' => ['required', 'string', 'min:5', 'max:180'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'content' => ['required', 'string', 'min:30'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'user_id.required' => 'Penulis wajib dipilih.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak valid untuk artikel.',
            'title.required' => 'Judul artikel wajib diisi.',
            'content.required' => 'Isi artikel wajib ditulis.',
            'thumbnail.image' => 'Thumbnail harus berupa gambar yang valid.',
            'thumbnail.mimes' => 'Format thumbnail harus JPG, JPEG, PNG, atau WEBP.',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 2 MB.',
        ]);

        $data = [
            'user_id' => $validated['user_id'],
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'content' => $validated['content'],
            'status' => $validated['status'],
        ];

        if ($article->title !== $validated['title']) {
            $data['slug'] = $this->generateUniqueSlug($validated['title'], $article->id);
        }

        if ($request->hasFile('thumbnail')) {
            if ($article->thumbnail && Storage::disk('public')->exists($article->thumbnail)) {
                Storage::disk('public')->delete($article->thumbnail);
            }

            $data['thumbnail'] = $request->file('thumbnail')->store('articles', 'public');
        }

        $article->update($data);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        if ($article->thumbnail && Storage::disk('public')->exists($article->thumbnail)) {
            Storage::disk('public')->delete($article->thumbnail);
        }

        $article->delete();

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'artikel';
        $slug = $base;
        $counter = 2;

        while (
            Article::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($query) => $query->whereKeyNot($ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}