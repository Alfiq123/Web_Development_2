<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));
        $categoryId = $request->integer('category_id');

        $galleries = Gallery::query()
            ->with(['user:id,name,npm', 'category:id,name'])
            ->when($categoryId > 0, fn ($query) => $query->where('category_id', $categoryId))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::query()
            ->whereIn('type', ['gallery', 'all'])
            ->orderBy('name')
            ->get();

        return view('admin.galleries.index', compact('galleries', 'categories', 'search', 'categoryId'));
    }

    public function create(): View
    {
        $categories = Category::query()->whereIn('type', ['gallery', 'all'])->orderBy('name')->get();
        $users = User::query()->orderBy('name')->get(['id', 'name', 'npm']);

        return view('admin.galleries.create', compact('categories', 'users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'category_id' => ['required', Rule::exists('categories', 'id')->whereIn('type', ['gallery', 'all'])],
            'title' => ['required', 'string', 'min:3', 'max:150'],
            'specs' => ['nullable', 'string', 'max:2000'],
            'description' => ['required', 'string', 'min:10', 'max:3000'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'user_id.required' => 'Pemilik setup wajib dipilih.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak valid untuk galeri.',
            'title.required' => 'Judul setup wajib diisi.',
            'description.required' => 'Deskripsi wajib diisi.',
            'image.required' => 'Foto setup wajib diunggah.',
            'image.image' => 'File harus berupa gambar yang valid.',
            'image.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        Gallery::query()->create([
            'user_id' => $validated['user_id'],
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $this->generateUniqueSlug($validated['title']),
            'image' => $request->file('image')->store('galleries', 'public'),
            'specs' => $validated['specs'] ?? null,
            'description' => $validated['description'],
        ]);

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Data galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery): View
    {
        $categories = Category::query()->whereIn('type', ['gallery', 'all'])->orderBy('name')->get();
        $users = User::query()->orderBy('name')->get(['id', 'name', 'npm']);

        return view('admin.galleries.edit', compact('gallery', 'categories', 'users'));
    }

    public function update(Request $request, Gallery $gallery): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'category_id' => ['required', Rule::exists('categories', 'id')->whereIn('type', ['gallery', 'all'])],
            'title' => ['required', 'string', 'min:3', 'max:150'],
            'specs' => ['nullable', 'string', 'max:2000'],
            'description' => ['required', 'string', 'min:10', 'max:3000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'user_id.required' => 'Pemilik setup wajib dipilih.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak valid untuk galeri.',
            'title.required' => 'Judul setup wajib diisi.',
            'description.required' => 'Deskripsi wajib diisi.',
            'image.image' => 'File harus berupa gambar yang valid.',
            'image.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $data = [
            'user_id' => $validated['user_id'],
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'specs' => $validated['specs'] ?? null,
            'description' => $validated['description'],
        ];

        if ($gallery->title !== $validated['title']) {
            $data['slug'] = $this->generateUniqueSlug($validated['title'], $gallery->id);
        }

        if ($request->hasFile('image')) {
            if ($gallery->image && Storage::disk('public')->exists($gallery->image)) {
                Storage::disk('public')->delete($gallery->image);
            }

            $data['image'] = $request->file('image')->store('galleries', 'public');
        }

        $gallery->update($data);

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Data galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        if ($gallery->image && Storage::disk('public')->exists($gallery->image)) {
            Storage::disk('public')->delete($gallery->image);
        }

        $gallery->delete();

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Data galeri berhasil dihapus.');
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'setup';
        $slug = $base;
        $counter = 2;

        while (
            Gallery::query()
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