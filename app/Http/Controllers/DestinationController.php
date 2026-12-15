<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Regency;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DestinationController extends Controller
{
    /**
     * Session key used to store bookmarked destination IDs.
     */
    public const string BOOKMARK_SESSION_KEY = 'visitaceh.bookmarks';

    /**
     * Display the interactive VisitAceh Guide explorer with filters and map pins.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));
        $selectedRegency = trim((string) $request->string('regency'));
        $selectedCategory = trim((string) $request->string('category'));
        $selectedFacilities = array_values(array_intersect(
            array_map('strval', (array) $request->input('facilities', [])),
            Destination::FACILITY_KEYS
        ));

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
            ->when($selectedCategory !== '', function (Builder $query) use ($selectedCategory): void {
                $query->whereHas('category', function (Builder $categoryQuery) use ($selectedCategory): void {
                    $categoryQuery->where('slug', $selectedCategory);
                });
            })
            ->when($selectedFacilities !== [], function (Builder $query) use ($selectedFacilities): void {
                foreach ($selectedFacilities as $facility) {
                    $query->withFacility($facility);
                }
            })
            ->orderBy('name')
            ->get();

        $regencies = Regency::query()
            ->withCount('destinations')
            ->orderBy('name')
            ->get();

        $categories = Category::query()
            ->withCount('destinations')
            ->orderBy('name')
            ->get();

        $mapMarkers = $destinations
            ->filter(static fn (Destination $destination): bool => $destination->latitude !== null && $destination->longitude !== null)
            ->map(static fn (Destination $destination): array => [
                'name' => $destination->name,
                'slug' => $destination->slug,
                'regency' => $destination->regency?->name ?? '-',
                'category' => $destination->category?->name ?? '-',
                'ticket_price' => $destination->ticket_price,
                'estimated_ticket' => $destination->formattedEstimatedTicket(),
                'latitude' => $destination->latitude,
                'longitude' => $destination->longitude,
                'url' => route('destinations.show', $destination),
            ])
            ->values()
            ->all();

        $bookmarkSummary = self::buildBookmarkSummary();

        return view('destinations.index', [
            'destinations' => $destinations,
            'regencies' => $regencies,
            'categories' => $categories,
            'facilityLabels' => Destination::FACILITY_LABELS,
            'mapMarkers' => $mapMarkers,
            'filters' => [
                'q' => $search,
                'regency' => $selectedRegency,
                'category' => $selectedCategory,
                'facilities' => $selectedFacilities,
            ],
            'bookmarkIds' => $bookmarkSummary['bookmarkIds'],
        ]);
    }

    /**
     * Display detailed practical field guide information for a destination.
     */
    public function show(Destination $destination): View
    {
        $destination->load(['regency', 'category']);

        $relatedDestinations = Destination::query()
            ->with(['regency', 'category'])
            ->where('id', '!=', $destination->id)
            ->where(function (Builder $query) use ($destination): void {
                $query->where('regency_id', $destination->regency_id)
                    ->orWhere('category_id', $destination->category_id);
            })
            ->orderBy('name')
            ->limit(3)
            ->get();

        $bookmarkSummary = self::buildBookmarkSummary();

        return view('destinations.show', [
            'destination' => $destination,
            'relatedDestinations' => $relatedDestinations,
            'facilityLabels' => Destination::FACILITY_LABELS,
            'isBookmarked' => in_array($destination->id, $bookmarkSummary['bookmarkIds'], true),
            'bookmarkIds' => $bookmarkSummary['bookmarkIds'],
        ]);
    }

    /**
     * Display the visitor's session-backed pocket guide / visit list.
     */
    public function bookmarks(): View
    {
        return view('destinations.bookmarks', self::buildBookmarkSummary());
    }

    /**
     * Toggle a destination in the visitor's session visit list.
     */
    public function toggleBookmark(Request $request, Destination $destination): RedirectResponse|JsonResponse
    {
        $summary = self::buildBookmarkSummary();
        $bookmarkIds = $summary['bookmarkIds'];
        $existingIndex = array_search($destination->id, $bookmarkIds, true);

        if ($existingIndex !== false) {
            unset($bookmarkIds[$existingIndex]);
            $bookmarkIds = array_values($bookmarkIds);
            $bookmarked = false;
            $message = "{$destination->name} dihapus dari Daftar Kunjungan Saya.";
        } else {
            $bookmarkIds[] = $destination->id;
            $bookmarked = true;
            $message = "{$destination->name} ditambahkan ke Daftar Kunjungan Saya.";
        }

        $request->session()->put(self::BOOKMARK_SESSION_KEY, $bookmarkIds);

        $updatedSummary = self::buildBookmarkSummary();

        if ($request->expectsJson()) {
            $items = $updatedSummary['bookmarkedDestinations']->map(static fn (Destination $item): array => [
                'id' => $item->id,
                'name' => $item->name,
                'slug' => $item->slug,
                'regency' => $item->regency?->name ?? '-',
                'ticket_price' => $item->ticket_price,
                'estimated_ticket' => $item->formattedEstimatedTicket(),
                'url' => route('destinations.show', $item),
                'toggle_url' => route('destinations.bookmark.toggle', $item),
            ])->values()->all();

            return response()->json([
                'bookmarked' => $bookmarked,
                'destination_id' => $destination->id,
                'message' => $message,
                'count' => count($updatedSummary['bookmarkIds']),
                'total_estimated_ticket' => $updatedSummary['totalEstimatedTicket'],
                'formatted_total_estimated_ticket' => $updatedSummary['formattedTotalEstimatedTicket'],
                'items' => $items,
            ]);
        }

        return back()->with('status', $message);
    }

    /**
     * Clear all destinations from the visitor's session visit list.
     */
    public function clearBookmarks(Request $request): RedirectResponse|JsonResponse
    {
        $request->session()->forget(self::BOOKMARK_SESSION_KEY);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Daftar Kunjungan Saya telah dikosongkan.',
                'count' => 0,
                'total_estimated_ticket' => 0,
                'formatted_total_estimated_ticket' => 'Rp 0',
                'items' => [],
            ]);
        }

        return back()->with('status', 'Daftar Kunjungan Saya telah dikosongkan.');
    }

    /**
     * Build the current session bookmark summary including total ticket estimate.
     *
     * @return array{
     *     bookmarkIds: array<int, int>,
     *     bookmarkedDestinations: Collection<int, Destination>,
     *     totalEstimatedTicket: int,
     *     formattedTotalEstimatedTicket: string
     * }
     */
    public static function buildBookmarkSummary(): array
    {
        $rawIds = session()->get(self::BOOKMARK_SESSION_KEY, []);
        $bookmarkIds = array_values(array_unique(array_map('intval', is_array($rawIds) ? $rawIds : [])));

        if ($bookmarkIds === []) {
            return [
                'bookmarkIds' => [],
                'bookmarkedDestinations' => new Collection,
                'totalEstimatedTicket' => 0,
                'formattedTotalEstimatedTicket' => 'Rp 0',
            ];
        }

        $bookmarkedDestinations = Destination::query()
            ->with(['regency', 'category'])
            ->whereIn('id', $bookmarkIds)
            ->get()
            ->sortBy(static fn (Destination $destination): int => (int) array_search($destination->id, $bookmarkIds, true))
            ->values();

        $validIds = $bookmarkedDestinations
            ->pluck('id')
            ->map(static fn (mixed $id): int => (int) $id)
            ->all();

        if ($validIds !== $bookmarkIds) {
            session()->put(self::BOOKMARK_SESSION_KEY, $validIds);
        }

        $totalEstimatedTicket = (int) $bookmarkedDestinations->sum(
            static fn (Destination $destination): int => $destination->estimatedTicketPrice()
        );

        return [
            'bookmarkIds' => $validIds,
            'bookmarkedDestinations' => $bookmarkedDestinations,
            'totalEstimatedTicket' => $totalEstimatedTicket,
            'formattedTotalEstimatedTicket' => 'Rp '.number_format($totalEstimatedTicket, 0, ',', '.'),
        ];
    }
}
