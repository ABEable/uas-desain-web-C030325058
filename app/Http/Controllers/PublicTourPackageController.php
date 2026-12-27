<?php

namespace App\Http\Controllers;

use App\Models\TourPackage;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicTourPackageController extends Controller
{
    public function index(Request $request): View
    {
        $packages = TourPackage::query()
            ->where('is_published', true)
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->input('category')))
            ->when($request->filled('q'), function ($query) use ($request): void {
                $term = '%'.$request->string('q').'%';
                $query->where(fn ($search) => $search->where('title', 'like', $term)
                    ->orWhere('location', 'like', $term)
                    ->orWhere('summary', 'like', $term));
            })
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('packages.index', [
            'packages' => $packages,
            'categories' => TourPackage::query()->where('is_published', true)->distinct()->orderBy('category')->pluck('category'),
        ]);
    }

    public function show(TourPackage $tourPackage): View
    {
        abort_unless($tourPackage->is_published, 404);

        return view('packages.show', [
            'package' => $tourPackage,
            'relatedPackages' => TourPackage::query()
                ->where('is_published', true)
                ->where('id', '!=', $tourPackage->id)
                ->latest('published_at')
                ->take(3)
                ->get(),
        ]);
    }
}
