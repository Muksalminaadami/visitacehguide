<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminDestinationRequest;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Regency;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminDestinationController extends Controller
{
    /**
     * Display the admin dashboard summary for VisitAceh Guide.
     */
    public function dashboard(): View
    {
        $totalDestinations = Destination::query()->count();
        $totalRegencies = Regency::query()->count();
        $totalCategories = Category::query()->count();

        $regencies = Regency::query()
            ->withCount('destinations')
            ->orderByDesc('destinations_count')
            ->orderBy('name')
            ->get();

        $categories = Category::query()
            ->withCount('destinations')
            ->orderByDesc('destinations_count')
            ->orderBy('name')
            ->get();

        $recentDestinations = Destination::query()
            ->with(['regency', 'category'])
            ->latest('updated_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'totalDestinations' => $totalDestinations,
            'totalRegencies' => $totalRegencies,
            'totalCategories' => $totalCategories,
            'regencies' => $regencies,
            'categories' => $categories,
            'recentDestinations' => $recentDestinations,
        ]);
    }

    /**
     * Display a manageable list of tourism destinations.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));
        $selectedRegency = trim((string) $request->string('regency'));

        $destinations = Destination::query()
            ->with(['regency', 'category'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);

                $query->where(function (Builder $subQuery) use ($escaped): void {
                    $subQuery->where('name', 'like', "%{$escaped}%")
                        ->orWhere('address', 'like', "%{$escaped}%");
                });
            })
            ->when($selectedRegency !== '', function (Builder $query) use ($selectedRegency): void {
                $query->whereHas('regency', function (Builder $regencyQuery) use ($selectedRegency): void {
                    $regencyQuery->where('slug', $selectedRegency);
                });
            })
            ->orderByDesc('updated_at')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $regencies = Regency::query()->orderBy('name')->get();

        return view('admin.destinations.index', [
            'destinations' => $destinations,
            'regencies' => $regencies,
            'facilityLabels' => Destination::FACILITY_LABELS,
            'filters' => [
                'q' => $search,
                'regency' => $selectedRegency,
            ],
        ]);
    }

    /**
     * Show the form for creating a new destination.
     */
    public function create(): View
    {
        return view('admin.destinations.create', [
            'destination' => new Destination,
            'regencies' => Regency::query()->orderBy('name')->get(),
            'categories' => Category::query()->orderBy('name')->get(),
            'facilityLabels' => Destination::FACILITY_LABELS,
        ]);
    }

    /**
     * Store a newly created destination in storage.
     */
    public function store(AdminDestinationRequest $request): RedirectResponse
    {
        $attributes = $request->toDestinationAttributes();
        $attributes['image'] = $this->resolveUploadedImage($request);

        $destination = Destination::query()->create($attributes);

        return redirect()
            ->route('admin.destinations.index')
            ->with('status', "Destinasi \"{$destination->name}\" berhasil ditambahkan.");
    }

    /**
     * Show the form for editing the specified destination.
     */
    public function edit(Destination $destination): View
    {
        return view('admin.destinations.edit', [
            'destination' => $destination,
            'regencies' => Regency::query()->orderBy('name')->get(),
            'categories' => Category::query()->orderBy('name')->get(),
            'facilityLabels' => Destination::FACILITY_LABELS,
        ]);
    }

    /**
     * Update the specified destination in storage.
     */
    public function update(AdminDestinationRequest $request, Destination $destination): RedirectResponse
    {
        $attributes = $request->toDestinationAttributes();
        $attributes['image'] = $this->resolveUploadedImage($request, $destination);

        $destination->update($attributes);

        return redirect()
            ->route('admin.destinations.index')
            ->with('status', "Data destinasi \"{$destination->name}\" berhasil diperbarui.");
    }

    /**
     * Remove the specified destination from storage.
     */
    public function destroy(Destination $destination): RedirectResponse
    {
        $name = $destination->name;
        $this->deleteStoredImage($destination->image);
        $destination->delete();

        return redirect()
            ->route('admin.destinations.index')
            ->with('status', "Destinasi \"{$name}\" berhasil dihapus.");
    }

    /**
     * Handle storing, replacing, or removing an uploaded destination image.
     */
    private function resolveUploadedImage(AdminDestinationRequest $request, ?Destination $destination = null): ?string
    {
        if ($request->hasFile('image')) {
            $this->deleteStoredImage($destination?->image);

            return $request->file('image')->store('destinations', 'public');
        }

        if ($destination !== null && $request->boolean('remove_image')) {
            $this->deleteStoredImage($destination->image);

            return null;
        }

        return $destination?->image;
    }

    /**
     * Delete an existing image file from the public storage disk.
     */
    private function deleteStoredImage(?string $path): void
    {
        if ($path !== null && $path !== '' && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
