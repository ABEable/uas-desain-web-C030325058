<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TourPackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TourPackageController extends Controller
{
    public function index(): View
    {
        return view('admin.packages.index', [
            'packages' => TourPackage::query()->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.packages.form', ['package' => new TourPackage]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedData($request);
        $validated = $this->storeImages($request, $validated);
        $validated['slug'] = $this->uniqueSlug($validated['slug'] ?? $validated['title']);
        $validated['user_id'] = $request->user()->id;
        $validated['published_at'] = $validated['is_published'] ? now() : null;

        TourPackage::create($validated);

        return redirect()->route('admin.packages.index')->with('status', 'Paket wisata berhasil ditambahkan.');
    }

    public function edit(TourPackage $tourPackage): View
    {
        return view('admin.packages.form', ['package' => $tourPackage]);
    }

    public function update(Request $request, TourPackage $tourPackage): RedirectResponse
    {
        $validated = $this->validatedData($request, $tourPackage);
        $validated = $this->storeImages($request, $validated, $tourPackage);
        $validated['slug'] = $this->uniqueSlug($validated['slug'] ?? $validated['title'], $tourPackage);
        $validated['published_at'] = $validated['is_published']
            ? ($tourPackage->published_at ?? now())
            : null;

        $tourPackage->update($validated);

        return redirect()->route('admin.packages.index')->with('status', 'Paket wisata berhasil diperbarui.');
    }

    public function destroy(TourPackage $tourPackage): RedirectResponse
    {
        $tourPackage->delete();

        return redirect()->route('admin.packages.index')->with('status', 'Paket wisata berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request, ?TourPackage $package = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:180', Rule::unique('tour_packages', 'slug')->ignore($package?->id)],
            'category' => ['required', 'string', 'max:80'],
            'duration_days' => ['required', 'integer', 'min:1', 'max:30'],
            'price' => ['required', 'integer', 'min:0', 'max:100000000'],
            'location' => ['required', 'string', 'max:160'],
            'summary' => ['required', 'string', 'max:500'],
            'description' => ['required', 'string', 'max:12000'],
            'highlights' => ['required', 'array', 'min:1', 'max:10'],
            'highlights.*' => ['required', 'string', 'max:160'],
            'cover_image' => ['nullable', 'image', 'max:5120'],
            'gallery_images' => ['nullable', 'array', 'max:8'],
            'gallery_images.*' => ['image', 'max:5120'],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ]) + [
            'is_featured' => $request->boolean('is_featured'),
            'is_published' => $request->boolean('is_published'),
        ];
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function storeImages(Request $request, array $validated, ?TourPackage $package = null): array
    {
        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('tour-packages', 'public');
        } elseif ($package) {
            unset($validated['cover_image']);
        }

        if ($request->hasFile('gallery_images')) {
            $validated['gallery_images'] = collect($request->file('gallery_images'))
                ->map(fn ($image) => $image->store('tour-packages/gallery', 'public'))
                ->all();
        } elseif ($package) {
            unset($validated['gallery_images']);
        } else {
            $validated['gallery_images'] = [];
        }

        return $validated;
    }

    private function uniqueSlug(string $value, ?TourPackage $package = null): string
    {
        $base = Str::slug($value);
        $slug = $base;
        $suffix = 2;

        while (TourPackage::query()->where('slug', $slug)->when($package, fn ($query) => $query->whereKeyNot($package->id))->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
