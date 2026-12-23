<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Gallery;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_users' => User::query()->count(),
            'total_members' => User::query()->where('role', 'user')->count(),
            'total_galleries' => Gallery::query()->count(),
            'total_articles' => Article::query()->count(),
            'published_articles' => Article::query()->where('status', 'published')->count(),
            'draft_articles' => Article::query()->where('status', 'draft')->count(),
            'total_categories' => Category::query()->count(),
            'total_views' => (int) Article::query()->sum('views'),
            'unread_contacts' => Contact::query()->where('is_read', false)->count(),
        ];

        // Data Grafik 1: Aktivitas konten 6 bulan terakhir (aman di MySQL & SQLite)
        $months = collect(range(5, 0))
            ->map(fn (int $i) => now()->subMonthsNoOverflow($i)->startOfMonth());

        $startDate = $months->first();

        $galleriesByMonth = Gallery::query()
            ->where('created_at', '>=', $startDate)
            ->get(['created_at'])
            ->groupBy(fn (Gallery $item): string => $item->created_at->format('Y-m'))
            ->map->count();

        $articlesByMonth = Article::query()
            ->where('created_at', '>=', $startDate)
            ->get(['created_at'])
            ->groupBy(fn (Article $item): string => $item->created_at->format('Y-m'))
            ->map->count();

        $monthlyChart = [
            'labels' => $months->map(fn ($date): string => $date->format('M Y'))->values()->all(),
            'galleries' => $months->map(fn ($date): int => (int) ($galleriesByMonth[$date->format('Y-m')] ?? 0))->values()->all(),
            'articles' => $months->map(fn ($date): int => (int) ($articlesByMonth[$date->format('Y-m')] ?? 0))->values()->all(),
        ];

        // Data Grafik 2: Distribusi konten per kategori
        $categoryRows = Category::query()
            ->withCount(['galleries', 'articles'])
            ->orderBy('name')
            ->get();

        $categoryChart = [
            'labels' => $categoryRows->pluck('name')->values()->all(),
            'totals' => $categoryRows
                ->map(fn (Category $cat): int => $cat->galleries_count + $cat->articles_count)
                ->values()
                ->all(),
        ];

        // Tabel Laporan Ringkas
        $recentUsers = User::query()
            ->withCount(['galleries', 'articles'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $topArticles = Article::query()
            ->with(['user:id,name', 'category:id,name'])
            ->orderByDesc('views')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $recentContacts = Contact::query()
            ->orderBy('is_read')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'monthlyChart',
            'categoryChart',
            'recentUsers',
            'topArticles',
            'recentContacts',
        ));
    }
}