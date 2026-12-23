<?php

use App\Models\Article;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Gallery;
use App\Models\SiteProfile;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->withoutVite();
});

it('renders home page and hides draft articles from guests', function () {
    SiteProfile::query()->create([
        'site_name' => 'SetupSpace',
        'about_text' => 'Platform komunitas desk setup.',
    ]);
    $user = User::factory()->create();
    $category = Category::query()->create([
        'name' => 'Desk Setup',
        'slug' => 'desk-setup',
        'type' => 'all',
    ]);
    $published = Article::query()->create([
        'user_id' => $user->id,
        'category_id' => $category->id,
        'title' => 'Artikel Terbit Publik',
        'slug' => 'artikel-terbit-publik',
        'content' => 'Konten artikel yang sudah siap dibaca semua orang.',
        'status' => 'published',
        'views' => 0,
    ]);
    $draft = Article::query()->create([
        'user_id' => $user->id,
        'category_id' => $category->id,
        'title' => 'Artikel Draft Rahasia',
        'slug' => 'artikel-draft-rahasia',
        'content' => 'Konten masih dalam tahap penulisan.',
        'status' => 'draft',
        'views' => 0,
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee($published->title)
        ->assertDontSee($draft->title);

    $this->get(route('article.show', $draft))->assertNotFound();

    $this->get(route('article.show', $published))->assertOk();
    expect($published->fresh()->views)->toBe(1);
});

it('escapes html in gallery titles rendered on public gallery page', function () {
    $user = User::factory()->create();
    $category = Category::query()->create([
        'name' => 'Desk Setup',
        'slug' => 'desk-setup',
        'type' => 'all',
    ]);
    Gallery::query()->create([
        'user_id' => $user->id,
        'category_id' => $category->id,
        'title' => "Setup <script>alert('xss')</script>",
        'slug' => 'setup-xss-test',
        'image' => 'galleries/missing.jpg',
        'description' => 'Deskripsi aman untuk pengujian escaping.',
    ]);

    $response = $this->get(route('gallery.index'))->assertOk();

    expect($response->getContent())
        ->toContain('&lt;script&gt;')
        ->not->toContain("<script>alert('xss')</script>");
});

it('registers a new member with valid indonesian phone, captcha, and photo', function () {
    Storage::fake('public');

    $photo = UploadedFile::fake()->image('avatar.jpg', 200, 200);

    $response = $this->withSession(['captcha_code' => 'AB12C'])
        ->post(route('register.post'), [
            'name' => 'Bima Sakti',
            'npm' => 'DEV-2026-099',
            'address' => 'Jl. Merdeka No. 10, Bandung',
            'phone' => '0812-3456-7890',
            'email' => 'bima@setupspace.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'captcha' => 'ab12c',
            'photo' => $photo,
        ]);

    $response->assertRedirectToRoute('login');

    $user = User::query()->where('email', 'bima@setupspace.test')->first();
    expect($user)->not->toBeNull();
    expect($user->role)->toBe('user');
    Storage::disk('public')->assertExists($user->photo);
});

it('rejects registration with old 16-digit phone format or invalid captcha', function () {
    Storage::fake('public');

    $response = $this->withSession(['captcha_code' => 'ZX98Y'])
        ->post(route('register.post'), [
            'name' => 'Bima Sakti',
            'npm' => 'DEV-2026-100',
            'address' => 'Jl. Merdeka No. 10, Bandung',
            'phone' => '0812-3456-7890-1234',
            'email' => 'bima2@setupspace.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'captcha' => 'SALAH',
            'photo' => UploadedFile::fake()->image('avatar.jpg', 200, 200),
        ]);

    $response->assertSessionHasErrors(['phone', 'captcha']);
    $this->assertDatabaseMissing('users', ['email' => 'bima2@setupspace.test']);
});

it('forbids members from editing another members gallery or opening admin panel', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $category = Category::query()->create([
        'name' => 'PC Build',
        'slug' => 'pc-build',
        'type' => 'all',
    ]);
    $gallery = Gallery::query()->create([
        'user_id' => $owner->id,
        'category_id' => $category->id,
        'title' => 'PC Milik Owner',
        'slug' => 'pc-milik-owner',
        'image' => 'galleries/pc.jpg',
        'description' => 'Rakit PC pribadi milik user lain.',
    ]);

    $this->actingAs($otherUser)
        ->get(route('user.galleries.edit', $gallery))
        ->assertForbidden();

    $this->actingAs($otherUser)
        ->get(route('admin.dashboard'))
        ->assertForbidden();
});

it('redirects guests to login when visiting protected dashboards', function () {
    $this->get(route('user.dashboard'))->assertRedirectToRoute('login');
    $this->get(route('admin.dashboard'))->assertRedirectToRoute('login');
});

it('marks contact message as read when opened by admin and blocks deleting used category', function () {
    $admin = User::factory()->admin()->create();
    $category = Category::query()->create([
        'name' => 'Custom Keyboard',
        'slug' => 'custom-keyboard',
        'type' => 'all',
    ]);
    Gallery::query()->create([
        'user_id' => $admin->id,
        'category_id' => $category->id,
        'title' => 'Keyboard Uji',
        'slug' => 'keyboard-uji',
        'image' => 'galleries/kb.jpg',
        'description' => 'Deskripsi keyboard untuk uji relasi kategori.',
    ]);
    $contact = Contact::query()->create([
        'name' => 'Pengunjung',
        'email' => 'pengunjung@example.com',
        'subject' => 'Pertanyaan',
        'message' => 'Halo admin, ini pesan uji coba.',
        'is_read' => false,
    ]);

    $this->actingAs($admin)
        ->get(route('admin.contacts.show', $contact))
        ->assertOk();
    expect($contact->fresh()->is_read)->toBeTrue();

    $this->actingAs($admin)
        ->delete(route('admin.categories.destroy', $category))
        ->assertRedirectToRoute('admin.categories.index')
        ->assertSessionHas('error');
    $this->assertModelExists($category);
});
