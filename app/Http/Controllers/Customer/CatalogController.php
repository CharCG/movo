<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Court;
use App\Models\SportCategory;
use App\Models\Venue;
use App\Services\SlotAvailabilityService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function home(): View
    {
        $sportCategories = SportCategory::query()
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'icon']);

        $cities = Venue::query()
            ->publiclyVisible()
            ->select('city')
            ->distinct()
            ->orderBy('city')
            ->pluck('city');

        $venues = Venue::query()
            ->publiclyVisible()
            ->with('sportCategory')
            ->withMin(['courts' => fn (Builder $q) => $q->where('is_active', true)], 'price_per_hour')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->latest('id')
            ->take(6)
            ->get();

        return view('customer.home', [
            'sportCategories' => $sportCategories,
            'cities' => $cities,
            'venues' => $venues,
        ]);
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $sport = trim((string) $request->query('sport', ''));
        $city = trim((string) $request->query('city', ''));
        $date = trim((string) $request->query('date', ''));
        $sort = (string) $request->query('sort', 'newest');

        $query = Venue::query()
            ->publiclyVisible()
            ->with('sportCategory')
            ->withMin(['courts' => fn (Builder $q) => $q->where('is_active', true)], 'price_per_hour')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        if ($search !== '') {
            $needle = '%'.Str::lower($search).'%';
            $query->where(function (Builder $q) use ($needle): void {
                $q->whereRaw('LOWER(name) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(city) LIKE ?', [$needle]);
            });
        }

        if ($sport !== '') {
            $query->whereHas('sportCategory', fn (Builder $q) => $q->where('slug', $sport));
        }

        if ($city !== '') {
            $query->where('city', $city);
        }

        match ($sort) {
            'rating_desc' => $query->orderByDesc('reviews_avg_rating')->orderByDesc('id'),
            'price_asc' => $query->orderBy('courts_min_price_per_hour')->orderByDesc('id'),
            default => $query->latest('id'),
        };

        $venues = $query->paginate(9)->withQueryString();

        $sportCategories = SportCategory::query()
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'icon']);

        $cities = Venue::query()
            ->publiclyVisible()
            ->select('city')
            ->distinct()
            ->orderBy('city')
            ->pluck('city');

        return view('customer.venues.index', [
            'venues' => $venues,
            'sportCategories' => $sportCategories,
            'cities' => $cities,
            'filters' => [
                'q' => $search,
                'sport' => $sport,
                'city' => $city,
                'date' => $date,
                'sort' => $sort,
            ],
        ]);
    }

    public function show(Request $request, Venue $venue, SlotAvailabilityService $slotService): View
    {
        abort_unless($venue->is_active, 404);

        $venue->load([
            'sportCategory',
            'courts' => fn ($q) => $q->where('is_active', true)->orderBy('price_per_hour')->orderBy('id'),
            'reviews' => fn ($q) => $q->with('user')->latest('id'),
        ]);
        $venue->loadAvg('reviews', 'rating')->loadCount('reviews');

        $selectedCourt = $venue->courts->firstWhere('id', $request->integer('court'))
            ?? $venue->courts->first();

        $today = now()->startOfDay();
        $rawDate = (string) $request->query('date', '');

        try {
            $parsedDate = $rawDate !== '' ? Carbon::createFromFormat('Y-m-d', $rawDate)->startOfDay() : $today;
            $selectedDate = $parsedDate->lt($today) ? $today->toDateString() : $parsedDate->toDateString();
        } catch (\Throwable) {
            $selectedDate = $today->toDateString();
        }

        $quickDates = collect(range(0, 4))->map(function (int $offset) use ($today): array {
            $day = $today->copy()->addDays($offset);

            return [
                'value' => $day->toDateString(),
                'day' => $offset === 0 ? 'Today' : $day->format('D'),
                'date' => $day->format('d'),
            ];
        })->all();

        $initialSlots = $selectedCourt
            ? $slotService->forCourtOnDate($selectedCourt, $selectedDate)
            : [];

        return view('customer.venues.show', [
            'venue' => $venue,
            'selectedCourt' => $selectedCourt,
            'selectedDate' => $selectedDate,
            'quickDates' => $quickDates,
            'initialSlots' => $initialSlots,
        ]);
    }

    public function slots(Request $request, Venue $venue, Court $court, SlotAvailabilityService $slotService): JsonResponse
    {
        abort_unless($venue->is_active && $court->is_active, 404);

        $validated = $request->validate([
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
        ]);

        return response()->json([
            'date' => $validated['date'],
            'court_id' => $court->id,
            'price_per_hour' => $court->price_per_hour,
            'slots' => $slotService->forCourtOnDate($court, $validated['date']),
        ]);
    }
}
