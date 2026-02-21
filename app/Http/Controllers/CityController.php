<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\CostCategory;
use App\Models\State;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CityController extends Controller
{
    public function index(Request $request)
    {
        $query = City::with('state');

        if ($request->has('state')) {
            $query->whereHas('state', fn($q) => $q->where('slug', $request->state));
        }

        if ($request->has('tier')) {
            $query->where('tier', $request->tier);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('state', fn($sq) => $sq->where('name', 'like', "%{$search}%"));
            });
        }

        $sort = $request->get('sort', 'name');
        $direction = $request->get('direction', 'asc');

        if ($sort === 'index') {
            $query->orderBy('overall_index', $direction);
        } else {
            $query->orderBy('name', $direction);
        }

        $cities = $query->get();
        $states = State::orderBy('name')->get();

        return Inertia::render('Cities/Index', [
            'cities' => $cities,
            'states' => $states,
            'filters' => $request->only(['state', 'tier', 'search', 'sort', 'direction']),
        ]);
    }

    public function show(City $city)
    {
        $city->load(['state', 'costItems.category', 'costItems.sources']);

        $categories = CostCategory::orderBy('sort_order')->get();

        // Group items by category
        $costsByCategory = $city->costItems->groupBy('cost_category_id');

        // Calculate monthly budget estimates
        $budgetEstimate = $this->calculateBudget($city);

        // Get nearby cities from same state
        $nearbyCities = City::with('state')
            ->where('state_id', $city->state_id)
            ->where('id', '!=', $city->id)
            ->limit(3)
            ->get();

        // Community contributions
        $contributions = $city->contributions()
            ->with('prices')
            ->where('status', 'published')
            ->latest()
            ->get();

        return Inertia::render('Cities/Show', [
            'city' => $city,
            'categories' => $categories,
            'costsByCategory' => $costsByCategory,
            'budgetEstimate' => $budgetEstimate,
            'nearbyCities' => $nearbyCities,
            'contributions' => $contributions,
        ]);
    }

    private function calculateBudget(City $city): array
    {
        $items = $city->costItems;

        $housingAvg = $items->where('cost_category_id', 1)->where('unit', 'per month')->avg('price_avg') ?? 0;
        $foodAvg = $items->where('cost_category_id', 2)->where('unit', 'per month')->avg('price_avg') ?? 0;
        $transportAvg = $items->where('cost_category_id', 3)->where('unit', 'per month')->avg('price_avg') ?? 0;
        $utilitiesAvg = $items->where('cost_category_id', 4)->where('unit', 'per month')->avg('price_avg') ?? 0;
        $internetAvg = $items->where('cost_category_id', 9)->where('unit', 'per month')->avg('price_avg') ?? 0;

        // Estimate dining at 30 meals out per month
        $diningPerMeal = $items->where('cost_category_id', 10)->avg('price_avg') ?? 0;

        $totalMonthly = $housingAvg + $foodAvg + $transportAvg + $utilitiesAvg + $internetAvg + ($diningPerMeal * 15);

        return [
            'housing' => round($housingAvg),
            'food' => round($foodAvg),
            'transport' => round($transportAvg),
            'utilities' => round($utilitiesAvg),
            'internet' => round($internetAvg),
            'dining' => round($diningPerMeal * 15),
            'total' => round($totalMonthly),
        ];
    }
}
