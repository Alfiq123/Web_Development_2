<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $articles = $request->user()
            ->articles()
            ->with('category:id,name,slug')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10);

        return view('user.articles.index', compact('articles'));
    }

    public function create(): View
    {
        $categories = Category::query()
            ->whereIn('type', ['article', 'all'])
            ->orderBy('name')
            ->get();

        return view('user.articles.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:180'],
            'category_id' => ['required', Rule::exists('categories', 'id')->whereIn('type', ['article', 'all'])],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'content' => ['required', 'string', 'min:30'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'title.required' => 'Judul artikel wajib diisi.',
            'title.min' => 'Judul minimal 5 karakter.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak valid untuk artikel.',
            'status.required' => 'Status publikasi wajib dipilih.',
            'content.required' => 'Isi artikel wajib ditulis.',
            'content.min' => 'Isi artikel minimal 30 karakter.',
            'thumbnail.image' => 'File thumbnail harus berupa gambar yang valid.',
            'thumbnail.mimes' => 'Format thumbnail harus JPG, JPEG, PNG, atau WEBP.',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 2 MB.',
        ]);

        $thumbnailPath = $request->hasFile('thumbnail')
            ? $request->file('thumbnail')->store('articles', 'public')
            : null;

        $request->user()->articles()->create([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $this->generateUniqueSlug($validated['title']),
            'thumbnail' => $thumbnailPath,
            'content' => $validated['content'],
            'status' => $validated['status'],
            'views' => 0,
        ]);

        return redirect()->route('user.articles.index')
            ->with('success', 'Artikel berhasil disimpan.');
    }

    public function edit(Article $article): View
    {
        Gate::authorize('update', $article);

        $categories = Category::query()
            ->whereIn('type', ['article', 'all'])
            ->orderBy('name')
            ->get();

        return view('user.articles.edit', compact('article', 'categories'));
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        Gate::authorize('update', $article);

        $validated = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:180'],
            'category_id' => ['required', Rule::exists('categories', 'id')->whereIn('type', ['article', 'all'])],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'content' => ['required', 'string', 'min:30'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'title.required' => 'Judul artikel wajib diisi.',
            'title.min' => 'Judul minimal 5 karakter.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak valid untuk artikel.',
            'status.required' => 'Status publikasi wajib dipilih.',
            'content.required' => 'Isi artikel wajib ditulis.',
            'content.min' => 'Isi artikel minimal 30 karakter.',
            'thumbnail.image' => 'File thumbnail harus berupa gambar yang valid.',
            'thumbnail.mimes' => 'Format thumbnail harus JPG, JPEG, PNG, atau WEBP.',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 2 MB.',
        ]);

        $data = [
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

        return redirect()->route('user.articles.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        Gate::authorize('delete', $article);

        if ($article->thumbnail && Storage::disk('public')->exists($article->thumbnail)) {
            Storage::disk('public')->delete($article->thumbnail);
        }

        $article->delete();

        return redirect()->route('user.articles.index')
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
