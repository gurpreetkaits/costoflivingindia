<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\CostCategory;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CompareController extends Controller
{
    public function index(Request $request)
    {
        $allCities = City::with('state')->orderBy('name')->get();
        $categories = CostCategory::orderBy('sort_order')->get();

        $city1 = null;
        $city2 = null;
        $comparison = null;

        if ($request->has('city1') && $request->has('city2')) {
            $city1 = City::with(['state', 'costItems.category', 'costItems.sources'])
                ->where('slug', $request->city1)
                ->first();

            $city2 = City::with(['state', 'costItems.category', 'costItems.sources'])
                ->where('slug', $request->city2)
                ->first();

            if ($city1 && $city2) {
                $comparison = $this->buildComparison($city1, $city2, $categories);
            }
        }

        return Inertia::render('Compare', [
            'allCities' => $allCities,
            'categories' => $categories,
            'city1' => $city1,
            'city2' => $city2,
            'comparison' => $comparison,
            'selectedCity1' => $request->city1,
            'selectedCity2' => $request->city2,
        ]);
    }

    private function buildComparison(City $city1, City $city2, $categories): array
    {
        $result = [];

        foreach ($categories as $category) {
            $items1 = $city1->costItems->where('cost_category_id', $category->id);
            $items2 = $city2->costItems->where('cost_category_id', $category->id);

            $categoryComparison = [];

            // Find matching items
            foreach ($items1 as $item1) {
                $item2 = $items2->firstWhere('item_name', $item1->item_name);

                if ($item2) {
                    $diff = $item1->price_avg > 0
                        ? round((($item2->price_avg - $item1->price_avg) / $item1->price_avg) * 100, 1)
                        : 0;

                    $categoryComparison[] = [
                        'name' => $item1->item_name,
                        'unit' => $item1->unit,
                        'city1_avg' => $item1->price_avg,
                        'city1_min' => $item1->price_min,
                        'city1_max' => $item1->price_max,
                        'city2_avg' => $item2->price_avg,
                        'city2_min' => $item2->price_min,
                        'city2_max' => $item2->price_max,
                        'diff_percent' => $diff,
                    ];
                }
            }

            if (!empty($categoryComparison)) {
                $result[] = [
                    'category' => $category,
                    'items' => $categoryComparison,
                ];
            }
        }

        return $result;
    }
}
