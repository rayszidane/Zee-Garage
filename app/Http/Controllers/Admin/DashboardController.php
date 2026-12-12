<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\ContactMessage;
use App\Models\Gallery;
use App\Models\Garage;
use App\Models\Service;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'garages' => Garage::count(),
            'articles' => Article::count(),
            'services' => Service::count(),
            'galleries' => Gallery::count(),
            'messages' => ContactMessage::count(),
        ];

        $profile = CompanyProfile::first();
        $recentGarages = Garage::latest()->take(5)->get();
        $recentArticles = Article::latest()->take(4)->get();

        return view('admin.dashboard', compact('stats', 'profile', 'recentGarages', 'recentArticles'));
    }
}
