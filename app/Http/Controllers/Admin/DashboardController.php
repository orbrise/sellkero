<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Show admin dashboard
     */
    public function index(): Response
    {
        $stats = [
            'total_users' => User::count(),
            'total_listings' => Listing::count(),
            'total_categories' => Category::count(),
            'active_listings' => Listing::where('status', 'approved')->where('is_active', true)->count(),
            'pending_listings' => Listing::where('status', 'pending')->count(),
            'recent_users' => User::latest()->take(5)->get(['id', 'name', 'email', 'created_at']),
            'recent_listings' => Listing::with('user:id,name', 'category:id,name')
                ->latest()
                ->take(5)
                ->get(['id', 'title', 'price', 'status', 'user_id', 'category_id', 'created_at']),
        ];

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
        ]);
    }
}
