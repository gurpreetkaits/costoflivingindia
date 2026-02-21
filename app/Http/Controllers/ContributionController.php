<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Contribution;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ContributionController extends Controller
{
    public function create(Request $request)
    {
        $states = State::orderBy('name')->get(['id', 'name']);
        $cities = City::with('state:id,name')
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'state_id']);

        $priceCategories = [
            ['label' => 'Rent (1BHK)', 'unit' => 'per month', 'group' => 'Housing'],
            ['label' => 'Rent (2BHK)', 'unit' => 'per month', 'group' => 'Housing'],
            ['label' => 'Meal at restaurant', 'unit' => 'per meal', 'group' => 'Food'],
            ['label' => 'Monthly groceries', 'unit' => 'per month', 'group' => 'Food'],
            ['label' => 'Auto/rickshaw', 'unit' => 'per km', 'group' => 'Transport'],
            ['label' => 'Monthly bus pass', 'unit' => 'per month', 'group' => 'Transport'],
            ['label' => 'Electricity', 'unit' => 'per month', 'group' => 'Utilities'],
            ['label' => 'Internet (WiFi)', 'unit' => 'per month', 'group' => 'Utilities'],
            ['label' => 'Mobile recharge', 'unit' => 'per month', 'group' => 'Utilities'],
            ['label' => 'School fees', 'unit' => 'per month', 'group' => 'Other'],
            ['label' => 'Doctor visit', 'unit' => 'per visit', 'group' => 'Other'],
        ];

        return Inertia::render('Contribute', [
            'states' => $states,
            'cities' => $cities,
            'priceCategories' => $priceCategories,
            'preselectedCity' => $request->get('city'),
        ]);
    }

    public function store(Request $request)
    {
        // Honeypot check — if the hidden "website" field is filled, silently reject
        if ($request->filled('website')) {
            // Fake success to fool bots
            return redirect('/')->with('success', 'Thanks! Your contribution is live.');
        }

        $request->validate([
            'city_id' => 'nullable|exists:cities,id',
            'new_place' => 'boolean',
            'place_name' => 'required_if:new_place,true|nullable|string|max:100',
            'state_id' => 'required_if:new_place,true|nullable|exists:states,id',
            'place_type' => 'nullable|in:city,town,village',
            'description' => 'nullable|string|max:2000',
            'tips' => 'nullable|string|max:2000',
            'contributor_name' => 'nullable|string|max:100',
            'contributor_email' => 'nullable|email|max:255',
            'prices' => 'nullable|array',
            'prices.*.category_label' => 'required_with:prices.*.amount|string',
            'prices.*.amount' => 'nullable|numeric|min:0|max:9999999',
            'prices.*.unit' => 'nullable|string',
        ]);

        // Must have at least description or one price
        $prices = collect($request->input('prices', []))->filter(fn($p) => !empty($p['amount']) && $p['amount'] > 0);
        if (empty($request->description) && $prices->isEmpty()) {
            return back()->withErrors(['description' => 'Please add a description or at least one price.']);
        }

        // Resolve city
        if ($request->boolean('new_place')) {
            $slug = Str::slug($request->place_name);
            // Ensure unique slug
            $originalSlug = $slug;
            $counter = 1;
            while (City::where('slug', $slug)->exists()) {
                $slug = $originalSlug . '-' . $counter++;
            }

            $tier = match ($request->place_type) {
                'city' => 'tier_2',
                'town' => 'tier_3',
                'village' => 'tier_3',
                default => 'tier_3',
            };

            $city = City::create([
                'name' => $request->place_name,
                'slug' => $slug,
                'state_id' => $request->state_id,
                'tier' => $tier,
                'is_contributed' => true,
            ]);
        } else {
            $city = City::findOrFail($request->city_id);
        }

        // Create contribution
        $contribution = Contribution::create([
            'city_id' => $city->id,
            'contributor_name' => $request->contributor_name,
            'contributor_email' => $request->contributor_email,
            'description' => $request->description,
            'tips' => $request->tips,
            'ip_address' => $request->ip(),
        ]);

        // Create prices
        foreach ($prices as $price) {
            $contribution->prices()->create([
                'category_label' => $price['category_label'],
                'amount' => $price['amount'],
                'unit' => $price['unit'] ?? 'per month',
            ]);
        }

        return redirect("/cities/{$city->slug}")->with('success', 'Thanks! Your contribution is live.');
    }

    public function flag(Contribution $contribution, Request $request)
    {
        $contribution->increment('flag_count');

        if ($contribution->flag_count >= 3) {
            $contribution->update(['status' => 'flagged']);
        }

        return back()->with('success', 'Thanks for flagging. We\'ll review this contribution.');
    }
}
