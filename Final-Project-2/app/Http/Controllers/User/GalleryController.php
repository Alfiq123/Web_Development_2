<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Gallery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $galleries = $request->user()
            ->galleries()
            ->with('category:id,name,slug')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(9);

        return view('user.galleries.index', compact('galleries'));
    }

    public function create(): View
    {
        $categories = Category::query()
            ->whereIn('type', ['gallery', 'all'])
            ->orderBy('name')
            ->get();

        return view('user.galleries.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:150'],
            'category_id' => ['required', Rule::exists('categories', 'id')->whereIn('type', ['gallery', 'all'])],
            'specs' => ['nullable', 'string', 'max:2000'],
            'description' => ['required', 'string', 'min:10', 'max:3000'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'title.required' => 'Judul setup wajib diisi.',
            'title.min' => 'Judul minimal 3 karakter.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak valid untuk galeri.',
            'description.required' => 'Deskripsi setup wajib diisi.',
            'description.min' => 'Deskripsi minimal 10 karakter.',
            'image.required' => 'Foto setup wajib diunggah.',
            'image.image' => 'File harus berupa gambar yang valid.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $imagePath = $request->file('image')->store('galleries', 'public');

        $request->user()->galleries()->create([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $this->generateUniqueSlug($validated['title']),
            'image' => $imagePath,
            'specs' => $validated['specs'] ?? null,
            'description' => $validated['description'],
        ]);

        return redirect()->route('user.galleries.index')
            ->with('success', 'Setup baru berhasil ditambahkan ke galeri!');
    }

    public function edit(Gallery $gallery): View
    {
        Gate::authorize('update', $gallery);

        $categories = Category::query()
            ->whereIn('type', ['gallery', 'all'])
            ->orderBy('name')
            ->get();

        return view('user.galleries.edit', compact('gallery', 'categories'));
    }

    public function update(Request $request, Gallery $gallery): RedirectResponse
    {
        Gate::authorize('update', $gallery);

        $validated = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:150'],
            'category_id' => ['required', Rule::exists('categories', 'id')->whereIn('type', ['gallery', 'all'])],
            'specs' => ['nullable', 'string', 'max:2000'],
            'description' => ['required', 'string', 'min:10', 'max:3000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'title.required' => 'Judul setup wajib diisi.',
            'title.min' => 'Judul minimal 3 karakter.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak valid untuk galeri.',
            'description.required' => 'Deskripsi setup wajib diisi.',
            'description.min' => 'Deskripsi minimal 10 karakter.',
            'image.image' => 'File harus berupa gambar yang valid.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $data = [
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

        return redirect()->route('user.galleries.index')
            ->with('success', 'Data setup berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        Gate::authorize('delete', $gallery);

        if ($gallery->image && Storage::disk('public')->exists($gallery->image)) {
            Storage::disk('public')->delete($gallery->image);
        }

        $gallery->delete();

        return redirect()->route('user.galleries.index')
            ->with('success', 'Setup berhasil dihapus.');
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
