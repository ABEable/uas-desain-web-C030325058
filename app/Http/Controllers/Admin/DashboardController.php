<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\TourPackage;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'packageCount' => TourPackage::count(),
            'publishedCount' => TourPackage::where('is_published', true)->count(),
            'newsCount' => News::count(),
            'userCount' => auth()->user()->isAdmin() ? User::count() : null,
            'latestPackages' => TourPackage::latest()->take(5)->get(),
        ]);
    }
}
