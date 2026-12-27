<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\TourPackage;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'packages' => TourPackage::query()
                ->where('is_published', true)
                ->latest('published_at')
                ->take(3)
                ->get(),
            'news' => News::query()
                ->whereNotNull('published_at')
                ->latest('published_at')
                ->take(3)
                ->get(),
            'announcements' => Announcement::query()
                ->whereNotNull('published_at')
                ->where(function ($query): void {
                    $query->whereNull('expires_at')->orWhereDate('expires_at', '>=', today());
                })
                ->latest('published_at')
                ->take(3)
                ->get(),
            'programs' => StudyProgram::query()->orderBy('sort_order')->take(4)->get(),
            'facilities' => Facility::query()->orderBy('sort_order')->take(3)->get(),
        ]);
    }
}
