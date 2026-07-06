<?php
// app/Http/Controllers/PublicController.php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Category;
use App\Models\Review;
use App\Models\Content;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PublicController extends Controller
{
    /**
     * Display the home page
     */
    public function home()
    {
        // Get featured menus
        $featuredMenus = Menu::with('category')
            ->where('is_available', true)
            ->where('is_featured', true)
            ->limit(8)
            ->get();

        // Get popular menus
        $popularMenus = Menu::with('category')
            ->where('is_available', true)
            ->where('is_popular', true)
            ->limit(4)
            ->get();

        // Get categories
        $categories = Category::where('is_active', true)
            ->orderBy('order', 'asc')
            ->get();

        // Get testimonials
        $testimonials = Review::with(['customer.user'])
            ->where('approved', true)
            ->where('rating', '>=', 4)
            ->latest()
            ->limit(6)
            ->get();

        // Get promotions
        $promotions = Content::where('type', 'promo')
            ->where('status', 'published')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->limit(3)
            ->get();

        // Get statistics
        $stats = [
            'total_customers' => \App\Models\User::where('role', 'customer')->count(),
            'total_orders' => \App\Models\Order::where('status', 'completed')->count(),
            'total_menus' => Menu::where('is_available', true)->count(),
            'total_reviews' => Review::where('approved', true)->count(),
        ];

        return Inertia::render('Public/Home', [
            'featuredMenus' => $featuredMenus,
            'popularMenus' => $popularMenus,
            'categories' => $categories,
            'testimonials' => $testimonials,
            'promotions' => $promotions,
            'stats' => $stats,
        ]);
    }

    /**
     * Display the menu page
     */
    public function menu(Request $request)
    {
        $query = Menu::with('category')
            ->where('is_available', true);

        // Filter by category
        if ($request->category) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Search
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'LIKE', "%{$request->search}%")
                  ->orWhere('description', 'LIKE', "%{$request->search}%");
            });
        }

        // Sort
        $sort = $request->sort ?? 'popular';
        switch ($sort) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            default:
                $query->orderBy('is_popular', 'desc')
                      ->orderBy('created_at', 'desc');
                break;
        }

        $menus = $query->paginate(12)->withQueryString();
        $categories = Category::where('is_active', true)
            ->orderBy('order', 'asc')
            ->get();

        return Inertia::render('Public/Menu', [
            'menus' => $menus,
            'categories' => $categories,
            'filters' => $request->only(['category', 'search', 'sort']),
        ]);
    }

    /**
     * Display menu detail
     */
    public function menuDetail($slug)
    {
        $menu = Menu::with(['category'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Get related menus
        $relatedMenus = Menu::where('category_id', $menu->category_id)
            ->where('id', '!=', $menu->id)
            ->where('is_available', true)
            ->limit(4)
            ->get();

        // Get reviews for this menu
        $reviews = Review::with(['customer.user'])
            ->where('menu_id', $menu->id)
            ->where('approved', true)
            ->latest()
            ->limit(5)
            ->get();

        // Calculate average rating
        $avgRating = $menu->reviews()->where('approved', true)->avg('rating') ?? 0;

        return Inertia::render('Public/MenuDetail', [
            'menu' => $menu,
            'relatedMenus' => $relatedMenus,
            'reviews' => $reviews,
            'avgRating' => round($avgRating, 1),
            'reviewCount' => $menu->reviews()->where('approved', true)->count(),
        ]);
    }

    /**
     * Display about page
     */
    public function about()
    {
        return Inertia::render('Public/About', [
            'content' => Content::where('type', 'page')
                ->where('slug', 'about')
                ->where('status', 'published')
                ->first(),
        ]);
    }

    /**
     * Display contact page
     */
    public function contact()
    {
        return Inertia::render('Public/Contact');
    }

    /**
     * Submit contact form
     */
    public function submitContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:1000',
        ]);

        // TODO: Send email or save to database

        return back()->with('success', 'Pesan Anda telah dikirim. Kami akan segera merespons.');
    }
}