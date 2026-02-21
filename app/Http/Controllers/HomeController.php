<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\State;
use Illuminate\Http\Request;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function index()
    {
        $featuredCities = City::with('state')
            ->orderByDesc('overall_index')
            ->limit(3)
            ->get();

        $states = State::withCount('cities')->orderBy('name')->get();
        $totalCities = City::count();

        return Inertia::render('Home', [
            'featuredCities' => $featuredCities,
            'states' => $states,
            'totalCities' => $totalCities,
        ]);
    }

    public function search(Request $request)
    {
        $query = $request->get('q', '');

        $cities = City::with('state')
            ->where('name', 'like', "%{$query}%")
            ->orWhereHas('state', fn($q) => $q->where('name', 'like', "%{$query}%"))
            ->limit(10)
            ->get();

        return response()->json($cities);
    }
}
