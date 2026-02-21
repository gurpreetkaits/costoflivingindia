<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\CostCategory;
use App\Models\CostItem;
use App\Models\CostSource;
use App\Models\State;
use Illuminate\Database\Seeder;

class CostOfLivingSeeder extends Seeder
{
    public function run(): void
    {
        // Create categories
        $categories = [
            ['name' => 'Housing & Rent', 'slug' => 'housing', 'icon' => 'home', 'color' => '#6366f1', 'sort_order' => 1],
            ['name' => 'Food & Groceries', 'slug' => 'food', 'icon' => 'utensils', 'color' => '#f97316', 'sort_order' => 2],
            ['name' => 'Transportation', 'slug' => 'transport', 'icon' => 'car', 'color' => '#22c55e', 'sort_order' => 3],
            ['name' => 'Utilities', 'slug' => 'utilities', 'icon' => 'zap', 'color' => '#eab308', 'sort_order' => 4],
            ['name' => 'Healthcare', 'slug' => 'healthcare', 'icon' => 'heart-pulse', 'color' => '#ef4444', 'sort_order' => 5],
            ['name' => 'Education', 'slug' => 'education', 'icon' => 'graduation-cap', 'color' => '#8b5cf6', 'sort_order' => 6],
            ['name' => 'Entertainment', 'slug' => 'entertainment', 'icon' => 'film', 'color' => '#ec4899', 'sort_order' => 7],
            ['name' => 'Clothing', 'slug' => 'clothing', 'icon' => 'shirt', 'color' => '#14b8a6', 'sort_order' => 8],
            ['name' => 'Internet & Phone', 'slug' => 'internet-phone', 'icon' => 'wifi', 'color' => '#0ea5e9', 'sort_order' => 9],
            ['name' => 'Dining Out', 'slug' => 'dining', 'icon' => 'coffee', 'color' => '#a855f7', 'sort_order' => 10],
        ];

        foreach ($categories as $cat) {
            CostCategory::create($cat);
        }

        // Create states and cities
        $statesData = $this->getStatesAndCities();

        foreach ($statesData as $stateData) {
            $state = State::create([
                'name' => $stateData['name'],
                'slug' => $stateData['slug'],
                'code' => $stateData['code'],
            ]);

            foreach ($stateData['cities'] as $cityData) {
                $city = City::create([
                    'name' => $cityData['name'],
                    'slug' => $cityData['slug'],
                    'state_id' => $state->id,
                    'tier' => $cityData['tier'],
                    'latitude' => $cityData['lat'],
                    'longitude' => $cityData['lng'],
                    'population' => $cityData['population'],
                    'description' => $cityData['description'],
                    'overall_index' => $cityData['index'],
                ]);

                $this->seedCostItems($city, $cityData['costs']);
            }
        }
    }

    private function seedCostItems(City $city, array $costs): void
    {
        foreach ($costs as $categorySlug => $items) {
            $category = CostCategory::where('slug', $categorySlug)->first();
            if (!$category) continue;

            foreach ($items as $item) {
                $costItem = CostItem::create([
                    'city_id' => $city->id,
                    'cost_category_id' => $category->id,
                    'item_name' => $item['name'],
                    'description' => $item['desc'] ?? null,
                    'price_min' => $item['min'],
                    'price_max' => $item['max'],
                    'price_avg' => $item['avg'],
                    'unit' => $item['unit'],
                ]);

                // Add source
                CostSource::create([
                    'cost_item_id' => $costItem->id,
                    'source_name' => $item['source'] ?? 'Numbeo, MagicBricks, Local Market Survey',
                    'source_url' => $item['source_url'] ?? null,
                    'source_type' => $item['source_type'] ?? 'aggregator',
                    'collected_at' => now()->subDays(rand(1, 30)),
                ]);
            }
        }
    }

    private function getStatesAndCities(): array
    {
        return [
            // Maharashtra
            [
                'name' => 'Maharashtra', 'slug' => 'maharashtra', 'code' => 'MH',
                'cities' => [
                    [
                        'name' => 'Mumbai', 'slug' => 'mumbai', 'tier' => 'tier_1',
                        'lat' => 19.0760, 'lng' => 72.8777, 'population' => 20411000,
                        'description' => 'India\'s financial capital and most expensive city. Home to Bollywood, the BSE, and a vibrant street food culture.',
                        'index' => 92,
                        'costs' => $this->mumbaiCosts(),
                    ],
                    [
                        'name' => 'Pune', 'slug' => 'pune', 'tier' => 'tier_1',
                        'lat' => 18.5204, 'lng' => 73.8567, 'population' => 7400000,
                        'description' => 'Known as the Oxford of the East. Major IT hub with a pleasant climate and rich cultural heritage.',
                        'index' => 65,
                        'costs' => $this->puneCosts(),
                    ],
                ],
            ],
            // Delhi NCR
            [
                'name' => 'Delhi', 'slug' => 'delhi', 'code' => 'DL',
                'cities' => [
                    [
                        'name' => 'New Delhi', 'slug' => 'new-delhi', 'tier' => 'tier_1',
                        'lat' => 28.6139, 'lng' => 77.2090, 'population' => 16787941,
                        'description' => 'India\'s capital city. A blend of historic monuments, government institutions, and modern infrastructure.',
                        'index' => 82,
                        'costs' => $this->delhiCosts(),
                    ],
                ],
            ],
            // Karnataka
            [
                'name' => 'Karnataka', 'slug' => 'karnataka', 'code' => 'KA',
                'cities' => [
                    [
                        'name' => 'Bangalore', 'slug' => 'bangalore', 'tier' => 'tier_1',
                        'lat' => 12.9716, 'lng' => 77.5946, 'population' => 12765000,
                        'description' => 'India\'s Silicon Valley and IT capital. Known for pleasant weather, parks, and a thriving startup ecosystem.',
                        'index' => 78,
                        'costs' => $this->bangaloreCosts(),
                    ],
                ],
            ],
            // Tamil Nadu
            [
                'name' => 'Tamil Nadu', 'slug' => 'tamil-nadu', 'code' => 'TN',
                'cities' => [
                    [
                        'name' => 'Chennai', 'slug' => 'chennai', 'tier' => 'tier_1',
                        'lat' => 13.0827, 'lng' => 80.2707, 'population' => 10900000,
                        'description' => 'Gateway to South India. Major automobile and IT hub with rich Dravidian culture and Marina Beach.',
                        'index' => 68,
                        'costs' => $this->chennaiCosts(),
                    ],
                ],
            ],
            // Telangana
            [
                'name' => 'Telangana', 'slug' => 'telangana', 'code' => 'TS',
                'cities' => [
                    [
                        'name' => 'Hyderabad', 'slug' => 'hyderabad', 'tier' => 'tier_1',
                        'lat' => 17.3850, 'lng' => 78.4867, 'population' => 10000000,
                        'description' => 'City of Pearls and Biryani. Major IT hub with HITEC City, Charminar, and affordable living.',
                        'index' => 62,
                        'costs' => $this->hyderabadCosts(),
                    ],
                ],
            ],
            // West Bengal
            [
                'name' => 'West Bengal', 'slug' => 'west-bengal', 'code' => 'WB',
                'cities' => [
                    [
                        'name' => 'Kolkata', 'slug' => 'kolkata', 'tier' => 'tier_1',
                        'lat' => 22.5726, 'lng' => 88.3639, 'population' => 14850000,
                        'description' => 'City of Joy. Known for its literary heritage, street food, colonial architecture, and affordable cost of living.',
                        'index' => 52,
                        'costs' => $this->kolkataCosts(),
                    ],
                ],
            ],
            // Gujarat
            [
                'name' => 'Gujarat', 'slug' => 'gujarat', 'code' => 'GJ',
                'cities' => [
                    [
                        'name' => 'Ahmedabad', 'slug' => 'ahmedabad', 'tier' => 'tier_1',
                        'lat' => 23.0225, 'lng' => 72.5714, 'population' => 8000000,
                        'description' => 'India\'s first UNESCO World Heritage City. A major textile and industrial hub with vibrant street food culture.',
                        'index' => 55,
                        'costs' => $this->ahmedabadCosts(),
                    ],
                ],
            ],
            // Rajasthan
            [
                'name' => 'Rajasthan', 'slug' => 'rajasthan', 'code' => 'RJ',
                'cities' => [
                    [
                        'name' => 'Jaipur', 'slug' => 'jaipur', 'tier' => 'tier_2',
                        'lat' => 26.9124, 'lng' => 75.7873, 'population' => 3900000,
                        'description' => 'The Pink City. Known for palaces, forts, and a growing IT sector. Popular tourist destination with affordable living.',
                        'index' => 48,
                        'costs' => $this->jaipurCosts(),
                    ],
                ],
            ],
            // Uttar Pradesh
            [
                'name' => 'Uttar Pradesh', 'slug' => 'uttar-pradesh', 'code' => 'UP',
                'cities' => [
                    [
                        'name' => 'Lucknow', 'slug' => 'lucknow', 'tier' => 'tier_2',
                        'lat' => 26.8467, 'lng' => 80.9462, 'population' => 3600000,
                        'description' => 'City of Nawabs. Famous for Awadhi cuisine, historical monuments, and an emerging IT sector with very affordable living.',
                        'index' => 42,
                        'costs' => $this->lucknowCosts(),
                    ],
                    [
                        'name' => 'Noida', 'slug' => 'noida', 'tier' => 'tier_1',
                        'lat' => 28.5355, 'lng' => 77.3910, 'population' => 6400000,
                        'description' => 'Part of Delhi NCR. A planned city that\'s a major IT and business hub with modern infrastructure.',
                        'index' => 70,
                        'costs' => $this->noidaCosts(),
                    ],
                ],
            ],
            // Haryana
            [
                'name' => 'Haryana', 'slug' => 'haryana', 'code' => 'HR',
                'cities' => [
                    [
                        'name' => 'Gurugram', 'slug' => 'gurugram', 'tier' => 'tier_1',
                        'lat' => 28.4595, 'lng' => 77.0266, 'population' => 1500000,
                        'description' => 'Millennium City. India\'s leading corporate hub with numerous Fortune 500 offices, malls, and upscale living.',
                        'index' => 80,
                        'costs' => $this->gurugramCosts(),
                    ],
                ],
            ],
            // Kerala
            [
                'name' => 'Kerala', 'slug' => 'kerala', 'code' => 'KL',
                'cities' => [
                    [
                        'name' => 'Kochi', 'slug' => 'kochi', 'tier' => 'tier_2',
                        'lat' => 9.9312, 'lng' => 76.2673, 'population' => 2100000,
                        'description' => 'Queen of the Arabian Sea. A port city with rich history, backwaters, and growing IT sector in Infopark.',
                        'index' => 58,
                        'costs' => $this->kochiCosts(),
                    ],
                ],
            ],
            // Madhya Pradesh
            [
                'name' => 'Madhya Pradesh', 'slug' => 'madhya-pradesh', 'code' => 'MP',
                'cities' => [
                    [
                        'name' => 'Indore', 'slug' => 'indore', 'tier' => 'tier_2',
                        'lat' => 22.7196, 'lng' => 75.8577, 'population' => 3200000,
                        'description' => 'India\'s cleanest city (multiple times). Famous for street food, especially poha and jalebi. Affordable cost of living.',
                        'index' => 40,
                        'costs' => $this->indoreCosts(),
                    ],
                ],
            ],
        ];
    }

    private function mumbaiCosts(): array
    {
        return [
            'housing' => [
                ['name' => '1 BHK Apartment (City Centre)', 'desc' => 'One bedroom apartment in areas like Andheri, Bandra, Lower Parel', 'min' => 25000, 'max' => 55000, 'avg' => 35000, 'unit' => 'per month', 'source' => 'MagicBricks, 99acres', 'source_url' => 'https://www.magicbricks.com', 'source_type' => 'website'],
                ['name' => '1 BHK Apartment (Suburbs)', 'desc' => 'One bedroom in Thane, Navi Mumbai, Mira Road', 'min' => 10000, 'max' => 22000, 'avg' => 15000, 'unit' => 'per month', 'source' => 'MagicBricks, 99acres', 'source_url' => 'https://www.magicbricks.com', 'source_type' => 'website'],
                ['name' => '2 BHK Apartment (City Centre)', 'desc' => 'Two bedroom in prime areas', 'min' => 40000, 'max' => 90000, 'avg' => 55000, 'unit' => 'per month', 'source' => 'MagicBricks, Housing.com', 'source_url' => 'https://www.housing.com', 'source_type' => 'website'],
                ['name' => '2 BHK Apartment (Suburbs)', 'desc' => 'Two bedroom in suburban areas', 'min' => 15000, 'max' => 35000, 'avg' => 22000, 'unit' => 'per month', 'source' => 'MagicBricks, NoBroker', 'source_url' => 'https://www.nobroker.in', 'source_type' => 'website'],
                ['name' => 'PG / Hostel (Shared Room)', 'desc' => 'Paying guest with shared room, meals included', 'min' => 7000, 'max' => 18000, 'avg' => 12000, 'unit' => 'per month', 'source' => 'NestAway, Zolo', 'source_type' => 'website'],
                ['name' => 'Hotel Budget (per night)', 'desc' => 'Budget hotel/OYO room', 'min' => 800, 'max' => 2500, 'avg' => 1500, 'unit' => 'per night', 'source' => 'OYO, MakeMyTrip', 'source_type' => 'website'],
            ],
            'food' => [
                ['name' => 'Rice (1 kg)', 'min' => 40, 'max' => 80, 'avg' => 55, 'unit' => 'per kg', 'source' => 'BigBasket, Local Markets', 'source_type' => 'survey'],
                ['name' => 'Milk (1 liter)', 'min' => 54, 'max' => 68, 'avg' => 60, 'unit' => 'per liter', 'source' => 'Amul, Local Dairy', 'source_type' => 'survey'],
                ['name' => 'Eggs (12)', 'min' => 70, 'max' => 96, 'avg' => 84, 'unit' => 'per dozen', 'source' => 'BigBasket, Local Markets', 'source_type' => 'survey'],
                ['name' => 'Bread (loaf)', 'min' => 35, 'max' => 55, 'avg' => 42, 'unit' => 'per loaf', 'source' => 'BigBasket, DMart', 'source_type' => 'survey'],
                ['name' => 'Chicken (1 kg)', 'min' => 180, 'max' => 300, 'avg' => 240, 'unit' => 'per kg', 'source' => 'Local Meat Shops, Licious', 'source_type' => 'survey'],
                ['name' => 'Vegetables (monthly)', 'desc' => 'Mixed vegetables for a month (single person)', 'min' => 1500, 'max' => 3000, 'avg' => 2000, 'unit' => 'per month', 'source' => 'Local Sabzi Mandi', 'source_type' => 'survey'],
                ['name' => 'Cooking Oil (1 liter)', 'min' => 120, 'max' => 200, 'avg' => 160, 'unit' => 'per liter', 'source' => 'BigBasket, DMart', 'source_type' => 'survey'],
            ],
            'transport' => [
                ['name' => 'Local Train (Monthly Pass)', 'desc' => 'Mumbai suburban railway monthly pass', 'min' => 170, 'max' => 500, 'avg' => 300, 'unit' => 'per month', 'source' => 'Indian Railways', 'source_url' => 'https://www.indianrailways.gov.in', 'source_type' => 'government'],
                ['name' => 'Bus Pass (BEST Monthly)', 'min' => 800, 'max' => 1200, 'avg' => 1050, 'unit' => 'per month', 'source' => 'BEST Mumbai', 'source_type' => 'government'],
                ['name' => 'Auto Rickshaw (per km)', 'min' => 14, 'max' => 18, 'avg' => 16, 'unit' => 'per km', 'source' => 'Mumbai RTO', 'source_type' => 'government'],
                ['name' => 'Ola/Uber (per km)', 'min' => 12, 'max' => 25, 'avg' => 18, 'unit' => 'per km', 'source' => 'Ola, Uber Apps', 'source_type' => 'aggregator'],
                ['name' => 'Petrol (1 liter)', 'min' => 103, 'max' => 107, 'avg' => 105, 'unit' => 'per liter', 'source' => 'IOCL', 'source_url' => 'https://www.iocl.com', 'source_type' => 'government'],
                ['name' => 'Metro (single trip)', 'min' => 10, 'max' => 50, 'avg' => 30, 'unit' => 'per trip', 'source' => 'Mumbai Metro', 'source_type' => 'government'],
            ],
            'utilities' => [
                ['name' => 'Electricity Bill', 'desc' => 'Monthly electricity for 1 BHK', 'min' => 800, 'max' => 2500, 'avg' => 1500, 'unit' => 'per month', 'source' => 'Adani Electricity, MSEDCL', 'source_type' => 'government'],
                ['name' => 'Water Bill', 'min' => 200, 'max' => 600, 'avg' => 350, 'unit' => 'per month', 'source' => 'BMC Mumbai', 'source_type' => 'government'],
                ['name' => 'Cooking Gas (LPG Cylinder)', 'min' => 800, 'max' => 900, 'avg' => 850, 'unit' => 'per cylinder', 'source' => 'IOCL, BPCL', 'source_type' => 'government'],
                ['name' => 'Municipal Taxes', 'desc' => 'Property/maintenance charges', 'min' => 1000, 'max' => 3000, 'avg' => 2000, 'unit' => 'per month', 'source' => 'BMC Mumbai', 'source_type' => 'government'],
            ],
            'healthcare' => [
                ['name' => 'Doctor Visit (General)', 'min' => 500, 'max' => 1500, 'avg' => 800, 'unit' => 'per visit', 'source' => 'Practo', 'source_url' => 'https://www.practo.com', 'source_type' => 'website'],
                ['name' => 'Doctor Visit (Specialist)', 'min' => 1000, 'max' => 3000, 'avg' => 1500, 'unit' => 'per visit', 'source' => 'Practo', 'source_type' => 'website'],
                ['name' => 'Health Insurance (Annual)', 'desc' => 'Individual plan, 5 lakh cover', 'min' => 5000, 'max' => 15000, 'avg' => 8000, 'unit' => 'per year', 'source' => 'PolicyBazaar', 'source_type' => 'website'],
                ['name' => 'Medicines (Monthly)', 'desc' => 'Common monthly medicines', 'min' => 200, 'max' => 1000, 'avg' => 500, 'unit' => 'per month', 'source' => 'PharmEasy, 1mg', 'source_type' => 'website'],
            ],
            'education' => [
                ['name' => 'School Fees (Private)', 'desc' => 'Annual fees for reputed private school', 'min' => 60000, 'max' => 300000, 'avg' => 150000, 'unit' => 'per year', 'source' => 'SchoolMyKids', 'source_type' => 'website'],
                ['name' => 'Coaching Classes', 'desc' => 'Monthly tuition/coaching fees', 'min' => 2000, 'max' => 8000, 'avg' => 4000, 'unit' => 'per month', 'source' => 'Local Survey', 'source_type' => 'survey'],
                ['name' => 'College Tuition (Engineering)', 'min' => 80000, 'max' => 400000, 'avg' => 200000, 'unit' => 'per year', 'source' => 'AICTE, College Websites', 'source_type' => 'government'],
            ],
            'entertainment' => [
                ['name' => 'Movie Ticket (Multiplex)', 'min' => 200, 'max' => 600, 'avg' => 350, 'unit' => 'per ticket', 'source' => 'BookMyShow', 'source_type' => 'website'],
                ['name' => 'Gym Membership', 'min' => 1500, 'max' => 5000, 'avg' => 2500, 'unit' => 'per month', 'source' => 'Cult.fit, Local Gyms', 'source_type' => 'website'],
                ['name' => 'Netflix Subscription', 'min' => 149, 'max' => 649, 'avg' => 499, 'unit' => 'per month', 'source' => 'Netflix India', 'source_type' => 'website'],
            ],
            'clothing' => [
                ['name' => 'Jeans (Branded)', 'min' => 1500, 'max' => 4000, 'avg' => 2500, 'unit' => 'per piece', 'source' => 'Myntra, Amazon', 'source_type' => 'website'],
                ['name' => 'T-Shirt (Branded)', 'min' => 500, 'max' => 2000, 'avg' => 1000, 'unit' => 'per piece', 'source' => 'Myntra, Flipkart', 'source_type' => 'website'],
                ['name' => 'Formal Shoes', 'min' => 1500, 'max' => 5000, 'avg' => 2500, 'unit' => 'per pair', 'source' => 'Myntra, Bata', 'source_type' => 'website'],
            ],
            'internet-phone' => [
                ['name' => 'Broadband (50 Mbps)', 'min' => 599, 'max' => 999, 'avg' => 799, 'unit' => 'per month', 'source' => 'Jio Fiber, Airtel', 'source_type' => 'website'],
                ['name' => 'Mobile Recharge (Unlimited)', 'min' => 199, 'max' => 599, 'avg' => 349, 'unit' => 'per month', 'source' => 'Jio, Airtel, Vi', 'source_type' => 'website'],
            ],
            'dining' => [
                ['name' => 'Meal at Street Stall', 'desc' => 'Vada Pav, Pav Bhaji, etc.', 'min' => 30, 'max' => 100, 'avg' => 60, 'unit' => 'per meal', 'source' => 'Local Survey', 'source_type' => 'survey'],
                ['name' => 'Meal at Casual Restaurant', 'min' => 200, 'max' => 500, 'avg' => 300, 'unit' => 'per meal', 'source' => 'Zomato, Swiggy', 'source_type' => 'website'],
                ['name' => 'Meal at Fine Dining', 'min' => 1000, 'max' => 3000, 'avg' => 1800, 'unit' => 'per meal', 'source' => 'Zomato', 'source_type' => 'website'],
                ['name' => 'Coffee (Café)', 'min' => 150, 'max' => 400, 'avg' => 250, 'unit' => 'per cup', 'source' => 'Starbucks, CCD', 'source_type' => 'website'],
                ['name' => 'Chai (Tea Stall)', 'min' => 10, 'max' => 30, 'avg' => 15, 'unit' => 'per cup', 'source' => 'Local Tea Stalls', 'source_type' => 'survey'],
            ],
        ];
    }

    private function puneCosts(): array
    {
        return [
            'housing' => [
                ['name' => '1 BHK Apartment (City Centre)', 'desc' => 'Koregaon Park, Viman Nagar, Kalyani Nagar', 'min' => 14000, 'max' => 28000, 'avg' => 18000, 'unit' => 'per month', 'source' => 'MagicBricks, 99acres', 'source_type' => 'website'],
                ['name' => '1 BHK Apartment (Suburbs)', 'desc' => 'Hinjewadi, Wakad, Kharadi', 'min' => 8000, 'max' => 16000, 'avg' => 12000, 'unit' => 'per month', 'source' => 'NoBroker, MagicBricks', 'source_type' => 'website'],
                ['name' => '2 BHK Apartment (City Centre)', 'min' => 22000, 'max' => 45000, 'avg' => 30000, 'unit' => 'per month', 'source' => 'Housing.com', 'source_type' => 'website'],
                ['name' => 'PG / Hostel (Shared Room)', 'min' => 5000, 'max' => 12000, 'avg' => 8000, 'unit' => 'per month', 'source' => 'Zolo, NestAway', 'source_type' => 'website'],
            ],
            'food' => [
                ['name' => 'Rice (1 kg)', 'min' => 35, 'max' => 70, 'avg' => 48, 'unit' => 'per kg', 'source' => 'Local Markets, BigBasket', 'source_type' => 'survey'],
                ['name' => 'Milk (1 liter)', 'min' => 50, 'max' => 62, 'avg' => 56, 'unit' => 'per liter', 'source' => 'Chitale, Amul', 'source_type' => 'survey'],
                ['name' => 'Eggs (12)', 'min' => 65, 'max' => 90, 'avg' => 78, 'unit' => 'per dozen', 'source' => 'Local Markets', 'source_type' => 'survey'],
                ['name' => 'Chicken (1 kg)', 'min' => 160, 'max' => 260, 'avg' => 200, 'unit' => 'per kg', 'source' => 'Local Meat Shops', 'source_type' => 'survey'],
                ['name' => 'Vegetables (monthly)', 'min' => 1200, 'max' => 2500, 'avg' => 1800, 'unit' => 'per month', 'source' => 'Mandai, Local Markets', 'source_type' => 'survey'],
            ],
            'transport' => [
                ['name' => 'PMPML Bus Pass (Monthly)', 'min' => 600, 'max' => 1000, 'avg' => 800, 'unit' => 'per month', 'source' => 'PMPML Pune', 'source_type' => 'government'],
                ['name' => 'Auto Rickshaw (per km)', 'min' => 14, 'max' => 18, 'avg' => 16, 'unit' => 'per km', 'source' => 'Pune RTO', 'source_type' => 'government'],
                ['name' => 'Ola/Uber (per km)', 'min' => 10, 'max' => 20, 'avg' => 14, 'unit' => 'per km', 'source' => 'Ola, Uber', 'source_type' => 'aggregator'],
                ['name' => 'Petrol (1 liter)', 'min' => 101, 'max' => 105, 'avg' => 103, 'unit' => 'per liter', 'source' => 'IOCL', 'source_type' => 'government'],
            ],
            'utilities' => [
                ['name' => 'Electricity Bill', 'min' => 600, 'max' => 2000, 'avg' => 1200, 'unit' => 'per month', 'source' => 'MSEDCL', 'source_type' => 'government'],
                ['name' => 'Water Bill', 'min' => 150, 'max' => 400, 'avg' => 250, 'unit' => 'per month', 'source' => 'PMC Pune', 'source_type' => 'government'],
                ['name' => 'Cooking Gas (LPG)', 'min' => 800, 'max' => 900, 'avg' => 850, 'unit' => 'per cylinder', 'source' => 'IOCL', 'source_type' => 'government'],
            ],
            'healthcare' => [
                ['name' => 'Doctor Visit (General)', 'min' => 300, 'max' => 1000, 'avg' => 600, 'unit' => 'per visit', 'source' => 'Practo', 'source_type' => 'website'],
                ['name' => 'Doctor Visit (Specialist)', 'min' => 700, 'max' => 2000, 'avg' => 1200, 'unit' => 'per visit', 'source' => 'Practo', 'source_type' => 'website'],
            ],
            'entertainment' => [
                ['name' => 'Movie Ticket (Multiplex)', 'min' => 150, 'max' => 400, 'avg' => 250, 'unit' => 'per ticket', 'source' => 'BookMyShow', 'source_type' => 'website'],
                ['name' => 'Gym Membership', 'min' => 1000, 'max' => 3500, 'avg' => 2000, 'unit' => 'per month', 'source' => 'Local Gyms', 'source_type' => 'survey'],
            ],
            'internet-phone' => [
                ['name' => 'Broadband (50 Mbps)', 'min' => 499, 'max' => 899, 'avg' => 699, 'unit' => 'per month', 'source' => 'Jio Fiber, Airtel', 'source_type' => 'website'],
                ['name' => 'Mobile Recharge', 'min' => 199, 'max' => 599, 'avg' => 349, 'unit' => 'per month', 'source' => 'Jio, Airtel', 'source_type' => 'website'],
            ],
            'dining' => [
                ['name' => 'Meal at Street Stall', 'desc' => 'Misal Pav, Vada Pav', 'min' => 25, 'max' => 80, 'avg' => 50, 'unit' => 'per meal', 'source' => 'Local Survey', 'source_type' => 'survey'],
                ['name' => 'Meal at Casual Restaurant', 'min' => 150, 'max' => 400, 'avg' => 250, 'unit' => 'per meal', 'source' => 'Zomato', 'source_type' => 'website'],
                ['name' => 'Coffee (Café)', 'min' => 120, 'max' => 350, 'avg' => 200, 'unit' => 'per cup', 'source' => 'CCD, Starbucks', 'source_type' => 'website'],
            ],
        ];
    }

    private function delhiCosts(): array
    {
        return [
            'housing' => [
                ['name' => '1 BHK Apartment (City Centre)', 'desc' => 'South Delhi, CP, Dwarka', 'min' => 18000, 'max' => 40000, 'avg' => 25000, 'unit' => 'per month', 'source' => 'MagicBricks, 99acres', 'source_type' => 'website'],
                ['name' => '1 BHK Apartment (Outskirts)', 'desc' => 'Rohini, Dwarka Expressway', 'min' => 8000, 'max' => 18000, 'avg' => 12000, 'unit' => 'per month', 'source' => 'NoBroker', 'source_type' => 'website'],
                ['name' => '2 BHK Apartment (City Centre)', 'min' => 30000, 'max' => 70000, 'avg' => 42000, 'unit' => 'per month', 'source' => 'Housing.com', 'source_type' => 'website'],
                ['name' => 'PG / Hostel (Shared Room)', 'min' => 6000, 'max' => 15000, 'avg' => 10000, 'unit' => 'per month', 'source' => 'Zolo, NestAway', 'source_type' => 'website'],
            ],
            'food' => [
                ['name' => 'Rice (1 kg)', 'min' => 38, 'max' => 75, 'avg' => 50, 'unit' => 'per kg', 'source' => 'Local Markets', 'source_type' => 'survey'],
                ['name' => 'Milk (1 liter)', 'min' => 54, 'max' => 66, 'avg' => 58, 'unit' => 'per liter', 'source' => 'Mother Dairy, Amul', 'source_type' => 'survey'],
                ['name' => 'Eggs (12)', 'min' => 60, 'max' => 84, 'avg' => 72, 'unit' => 'per dozen', 'source' => 'Local Markets', 'source_type' => 'survey'],
                ['name' => 'Chicken (1 kg)', 'min' => 160, 'max' => 280, 'avg' => 220, 'unit' => 'per kg', 'source' => 'Local Shops', 'source_type' => 'survey'],
                ['name' => 'Vegetables (monthly)', 'min' => 1200, 'max' => 2800, 'avg' => 1800, 'unit' => 'per month', 'source' => 'Azadpur Mandi Rates', 'source_type' => 'survey'],
            ],
            'transport' => [
                ['name' => 'Delhi Metro (Monthly Pass)', 'min' => 1250, 'max' => 2500, 'avg' => 1800, 'unit' => 'per month', 'source' => 'DMRC', 'source_url' => 'https://www.delhimetrorail.com', 'source_type' => 'government'],
                ['name' => 'DTC Bus Pass (Monthly)', 'min' => 800, 'max' => 1200, 'avg' => 1000, 'unit' => 'per month', 'source' => 'DTC Delhi', 'source_type' => 'government'],
                ['name' => 'Auto Rickshaw (per km)', 'min' => 10, 'max' => 14, 'avg' => 11, 'unit' => 'per km', 'source' => 'Delhi Transport Dept', 'source_type' => 'government'],
                ['name' => 'Ola/Uber (per km)', 'min' => 10, 'max' => 22, 'avg' => 15, 'unit' => 'per km', 'source' => 'Ola, Uber', 'source_type' => 'aggregator'],
                ['name' => 'Petrol (1 liter)', 'min' => 94, 'max' => 98, 'avg' => 96, 'unit' => 'per liter', 'source' => 'IOCL', 'source_type' => 'government'],
            ],
            'utilities' => [
                ['name' => 'Electricity Bill', 'min' => 800, 'max' => 3000, 'avg' => 1800, 'unit' => 'per month', 'source' => 'BSES, Tata Power', 'source_type' => 'government'],
                ['name' => 'Water Bill', 'min' => 100, 'max' => 500, 'avg' => 250, 'unit' => 'per month', 'source' => 'DJB Delhi', 'source_type' => 'government'],
                ['name' => 'Cooking Gas (LPG)', 'min' => 800, 'max' => 900, 'avg' => 830, 'unit' => 'per cylinder', 'source' => 'IOCL', 'source_type' => 'government'],
            ],
            'healthcare' => [
                ['name' => 'Doctor Visit (General)', 'min' => 400, 'max' => 1200, 'avg' => 700, 'unit' => 'per visit', 'source' => 'Practo', 'source_type' => 'website'],
                ['name' => 'Doctor Visit (Specialist)', 'min' => 800, 'max' => 2500, 'avg' => 1500, 'unit' => 'per visit', 'source' => 'Practo', 'source_type' => 'website'],
            ],
            'entertainment' => [
                ['name' => 'Movie Ticket (Multiplex)', 'min' => 200, 'max' => 500, 'avg' => 300, 'unit' => 'per ticket', 'source' => 'BookMyShow', 'source_type' => 'website'],
                ['name' => 'Gym Membership', 'min' => 1200, 'max' => 4000, 'avg' => 2500, 'unit' => 'per month', 'source' => 'Cult.fit', 'source_type' => 'website'],
            ],
            'internet-phone' => [
                ['name' => 'Broadband (50 Mbps)', 'min' => 499, 'max' => 999, 'avg' => 699, 'unit' => 'per month', 'source' => 'Jio Fiber, Airtel', 'source_type' => 'website'],
                ['name' => 'Mobile Recharge', 'min' => 199, 'max' => 599, 'avg' => 349, 'unit' => 'per month', 'source' => 'Jio, Airtel', 'source_type' => 'website'],
            ],
            'dining' => [
                ['name' => 'Meal at Street Stall', 'desc' => 'Chole Bhature, Paranthas at Paranthe Wali Gali', 'min' => 30, 'max' => 100, 'avg' => 60, 'unit' => 'per meal', 'source' => 'Local Survey', 'source_type' => 'survey'],
                ['name' => 'Meal at Casual Restaurant', 'min' => 200, 'max' => 500, 'avg' => 300, 'unit' => 'per meal', 'source' => 'Zomato', 'source_type' => 'website'],
                ['name' => 'Coffee (Café)', 'min' => 150, 'max' => 400, 'avg' => 250, 'unit' => 'per cup', 'source' => 'Starbucks, Blue Tokai', 'source_type' => 'website'],
            ],
        ];
    }

    private function bangaloreCosts(): array
    {
        return [
            'housing' => [
                ['name' => '1 BHK Apartment (City Centre)', 'desc' => 'Indiranagar, Koramangala, HSR Layout', 'min' => 18000, 'max' => 35000, 'avg' => 25000, 'unit' => 'per month', 'source' => 'MagicBricks, NoBroker', 'source_type' => 'website'],
                ['name' => '1 BHK Apartment (Suburbs)', 'desc' => 'Whitefield, Electronic City, Yelahanka', 'min' => 10000, 'max' => 18000, 'avg' => 14000, 'unit' => 'per month', 'source' => 'NoBroker, 99acres', 'source_type' => 'website'],
                ['name' => '2 BHK Apartment (City Centre)', 'min' => 28000, 'max' => 55000, 'avg' => 38000, 'unit' => 'per month', 'source' => 'Housing.com', 'source_type' => 'website'],
                ['name' => 'PG / Hostel (Shared Room)', 'min' => 6000, 'max' => 14000, 'avg' => 10000, 'unit' => 'per month', 'source' => 'Zolo, Stanza Living', 'source_type' => 'website'],
            ],
            'food' => [
                ['name' => 'Rice (1 kg)', 'min' => 38, 'max' => 70, 'avg' => 50, 'unit' => 'per kg', 'source' => 'BigBasket, Local Markets', 'source_type' => 'survey'],
                ['name' => 'Milk (1 liter)', 'min' => 48, 'max' => 60, 'avg' => 54, 'unit' => 'per liter', 'source' => 'Nandini, Amul', 'source_type' => 'survey'],
                ['name' => 'Eggs (12)', 'min' => 60, 'max' => 84, 'avg' => 72, 'unit' => 'per dozen', 'source' => 'Local Markets', 'source_type' => 'survey'],
                ['name' => 'Chicken (1 kg)', 'min' => 150, 'max' => 250, 'avg' => 200, 'unit' => 'per kg', 'source' => 'Licious, Local Shops', 'source_type' => 'survey'],
                ['name' => 'Vegetables (monthly)', 'min' => 1200, 'max' => 2500, 'avg' => 1700, 'unit' => 'per month', 'source' => 'KR Market, Local Markets', 'source_type' => 'survey'],
            ],
            'transport' => [
                ['name' => 'BMTC Bus Pass (Monthly)', 'min' => 1050, 'max' => 1500, 'avg' => 1200, 'unit' => 'per month', 'source' => 'BMTC Bangalore', 'source_type' => 'government'],
                ['name' => 'Namma Metro (single trip)', 'min' => 10, 'max' => 60, 'avg' => 35, 'unit' => 'per trip', 'source' => 'BMRCL', 'source_type' => 'government'],
                ['name' => 'Auto Rickshaw (per km)', 'min' => 15, 'max' => 20, 'avg' => 17, 'unit' => 'per km', 'source' => 'Karnataka RTO', 'source_type' => 'government'],
                ['name' => 'Ola/Uber (per km)', 'min' => 12, 'max' => 25, 'avg' => 17, 'unit' => 'per km', 'source' => 'Ola, Uber', 'source_type' => 'aggregator'],
                ['name' => 'Petrol (1 liter)', 'min' => 100, 'max' => 105, 'avg' => 102, 'unit' => 'per liter', 'source' => 'IOCL', 'source_type' => 'government'],
            ],
            'utilities' => [
                ['name' => 'Electricity Bill', 'min' => 600, 'max' => 2200, 'avg' => 1400, 'unit' => 'per month', 'source' => 'BESCOM', 'source_type' => 'government'],
                ['name' => 'Water Bill', 'min' => 150, 'max' => 400, 'avg' => 250, 'unit' => 'per month', 'source' => 'BWSSB', 'source_type' => 'government'],
                ['name' => 'Cooking Gas (LPG)', 'min' => 800, 'max' => 900, 'avg' => 850, 'unit' => 'per cylinder', 'source' => 'IOCL', 'source_type' => 'government'],
            ],
            'healthcare' => [
                ['name' => 'Doctor Visit (General)', 'min' => 400, 'max' => 1200, 'avg' => 700, 'unit' => 'per visit', 'source' => 'Practo', 'source_type' => 'website'],
                ['name' => 'Doctor Visit (Specialist)', 'min' => 800, 'max' => 2500, 'avg' => 1400, 'unit' => 'per visit', 'source' => 'Practo', 'source_type' => 'website'],
            ],
            'entertainment' => [
                ['name' => 'Movie Ticket (Multiplex)', 'min' => 180, 'max' => 450, 'avg' => 280, 'unit' => 'per ticket', 'source' => 'BookMyShow', 'source_type' => 'website'],
                ['name' => 'Gym Membership', 'min' => 1200, 'max' => 4000, 'avg' => 2200, 'unit' => 'per month', 'source' => 'Cult.fit, Local Gyms', 'source_type' => 'website'],
            ],
            'internet-phone' => [
                ['name' => 'Broadband (50 Mbps)', 'min' => 499, 'max' => 999, 'avg' => 699, 'unit' => 'per month', 'source' => 'ACT Fibernet, Jio', 'source_type' => 'website'],
                ['name' => 'Mobile Recharge', 'min' => 199, 'max' => 599, 'avg' => 349, 'unit' => 'per month', 'source' => 'Jio, Airtel', 'source_type' => 'website'],
            ],
            'dining' => [
                ['name' => 'Meal at Street Stall', 'desc' => 'Dosa, Idli at VV Puram Food Street', 'min' => 30, 'max' => 80, 'avg' => 50, 'unit' => 'per meal', 'source' => 'Local Survey', 'source_type' => 'survey'],
                ['name' => 'Meal at Casual Restaurant', 'min' => 180, 'max' => 450, 'avg' => 280, 'unit' => 'per meal', 'source' => 'Zomato', 'source_type' => 'website'],
                ['name' => 'Coffee (Café)', 'min' => 120, 'max' => 350, 'avg' => 220, 'unit' => 'per cup', 'source' => 'Third Wave, Starbucks', 'source_type' => 'website'],
                ['name' => 'Filter Coffee', 'min' => 15, 'max' => 40, 'avg' => 25, 'unit' => 'per cup', 'source' => 'Darshini, Local Shops', 'source_type' => 'survey'],
            ],
        ];
    }

    private function chennaiCosts(): array
    {
        return [
            'housing' => [
                ['name' => '1 BHK Apartment (City Centre)', 'desc' => 'T. Nagar, Adyar, Anna Nagar', 'min' => 12000, 'max' => 25000, 'avg' => 17000, 'unit' => 'per month', 'source' => 'MagicBricks', 'source_type' => 'website'],
                ['name' => '1 BHK Apartment (Suburbs)', 'desc' => 'OMR, Porur, Tambaram', 'min' => 7000, 'max' => 15000, 'avg' => 10000, 'unit' => 'per month', 'source' => 'NoBroker', 'source_type' => 'website'],
                ['name' => '2 BHK Apartment (City Centre)', 'min' => 20000, 'max' => 40000, 'avg' => 28000, 'unit' => 'per month', 'source' => 'Housing.com', 'source_type' => 'website'],
                ['name' => 'PG / Hostel (Shared Room)', 'min' => 5000, 'max' => 11000, 'avg' => 7500, 'unit' => 'per month', 'source' => 'Zolo', 'source_type' => 'website'],
            ],
            'food' => [
                ['name' => 'Rice (1 kg)', 'min' => 35, 'max' => 65, 'avg' => 45, 'unit' => 'per kg', 'source' => 'Local Markets', 'source_type' => 'survey'],
                ['name' => 'Milk (1 liter)', 'min' => 46, 'max' => 58, 'avg' => 52, 'unit' => 'per liter', 'source' => 'Aavin, Amul', 'source_type' => 'survey'],
                ['name' => 'Eggs (12)', 'min' => 55, 'max' => 78, 'avg' => 66, 'unit' => 'per dozen', 'source' => 'Local Markets', 'source_type' => 'survey'],
                ['name' => 'Chicken (1 kg)', 'min' => 140, 'max' => 240, 'avg' => 180, 'unit' => 'per kg', 'source' => 'Local Shops', 'source_type' => 'survey'],
                ['name' => 'Vegetables (monthly)', 'min' => 1000, 'max' => 2200, 'avg' => 1500, 'unit' => 'per month', 'source' => 'Koyambedu Market', 'source_type' => 'survey'],
            ],
            'transport' => [
                ['name' => 'MTC Bus Pass (Monthly)', 'min' => 500, 'max' => 1000, 'avg' => 750, 'unit' => 'per month', 'source' => 'MTC Chennai', 'source_type' => 'government'],
                ['name' => 'Chennai Metro (single trip)', 'min' => 10, 'max' => 50, 'avg' => 30, 'unit' => 'per trip', 'source' => 'CMRL', 'source_type' => 'government'],
                ['name' => 'Auto Rickshaw (per km)', 'min' => 15, 'max' => 25, 'avg' => 18, 'unit' => 'per km', 'source' => 'TN Transport Dept', 'source_type' => 'government'],
                ['name' => 'Petrol (1 liter)', 'min' => 100, 'max' => 105, 'avg' => 102, 'unit' => 'per liter', 'source' => 'IOCL', 'source_type' => 'government'],
            ],
            'utilities' => [
                ['name' => 'Electricity Bill', 'min' => 500, 'max' => 2000, 'avg' => 1200, 'unit' => 'per month', 'source' => 'TANGEDCO', 'source_type' => 'government'],
                ['name' => 'Water Bill', 'min' => 100, 'max' => 350, 'avg' => 200, 'unit' => 'per month', 'source' => 'Chennai Metro Water', 'source_type' => 'government'],
                ['name' => 'Cooking Gas (LPG)', 'min' => 800, 'max' => 900, 'avg' => 850, 'unit' => 'per cylinder', 'source' => 'IOCL', 'source_type' => 'government'],
            ],
            'healthcare' => [
                ['name' => 'Doctor Visit (General)', 'min' => 300, 'max' => 1000, 'avg' => 600, 'unit' => 'per visit', 'source' => 'Practo', 'source_type' => 'website'],
                ['name' => 'Doctor Visit (Specialist)', 'min' => 700, 'max' => 2000, 'avg' => 1200, 'unit' => 'per visit', 'source' => 'Practo', 'source_type' => 'website'],
            ],
            'entertainment' => [
                ['name' => 'Movie Ticket (Multiplex)', 'min' => 120, 'max' => 300, 'avg' => 200, 'unit' => 'per ticket', 'source' => 'BookMyShow', 'source_type' => 'website'],
                ['name' => 'Gym Membership', 'min' => 1000, 'max' => 3500, 'avg' => 2000, 'unit' => 'per month', 'source' => 'Local Gyms', 'source_type' => 'survey'],
            ],
            'internet-phone' => [
                ['name' => 'Broadband (50 Mbps)', 'min' => 499, 'max' => 899, 'avg' => 699, 'unit' => 'per month', 'source' => 'ACT, Jio Fiber', 'source_type' => 'website'],
                ['name' => 'Mobile Recharge', 'min' => 199, 'max' => 599, 'avg' => 349, 'unit' => 'per month', 'source' => 'Jio, Airtel', 'source_type' => 'website'],
            ],
            'dining' => [
                ['name' => 'Meals (Thali at Local Restaurant)', 'desc' => 'South Indian meals - unlimited rice, sambar', 'min' => 60, 'max' => 150, 'avg' => 100, 'unit' => 'per meal', 'source' => 'Local Restaurants', 'source_type' => 'survey'],
                ['name' => 'Meal at Casual Restaurant', 'min' => 150, 'max' => 400, 'avg' => 250, 'unit' => 'per meal', 'source' => 'Zomato', 'source_type' => 'website'],
                ['name' => 'Filter Coffee', 'min' => 15, 'max' => 40, 'avg' => 25, 'unit' => 'per cup', 'source' => 'Local Shops', 'source_type' => 'survey'],
            ],
        ];
    }

    private function hyderabadCosts(): array
    {
        return [
            'housing' => [
                ['name' => '1 BHK Apartment (City Centre)', 'desc' => 'Banjara Hills, Jubilee Hills, Madhapur', 'min' => 12000, 'max' => 25000, 'avg' => 16000, 'unit' => 'per month', 'source' => 'MagicBricks', 'source_type' => 'website'],
                ['name' => '1 BHK Apartment (Suburbs)', 'desc' => 'Kukatpally, Miyapur, Kompally', 'min' => 7000, 'max' => 14000, 'avg' => 10000, 'unit' => 'per month', 'source' => 'NoBroker', 'source_type' => 'website'],
                ['name' => '2 BHK Apartment (City Centre)', 'min' => 18000, 'max' => 40000, 'avg' => 26000, 'unit' => 'per month', 'source' => 'Housing.com', 'source_type' => 'website'],
                ['name' => 'PG / Hostel (Shared Room)', 'min' => 4500, 'max' => 10000, 'avg' => 7000, 'unit' => 'per month', 'source' => 'Zolo', 'source_type' => 'website'],
            ],
            'food' => [
                ['name' => 'Rice (1 kg)', 'min' => 35, 'max' => 65, 'avg' => 45, 'unit' => 'per kg', 'source' => 'Local Markets', 'source_type' => 'survey'],
                ['name' => 'Milk (1 liter)', 'min' => 48, 'max' => 60, 'avg' => 54, 'unit' => 'per liter', 'source' => 'Heritage, Amul', 'source_type' => 'survey'],
                ['name' => 'Chicken (1 kg)', 'min' => 140, 'max' => 240, 'avg' => 180, 'unit' => 'per kg', 'source' => 'Local Shops', 'source_type' => 'survey'],
                ['name' => 'Vegetables (monthly)', 'min' => 1000, 'max' => 2200, 'avg' => 1500, 'unit' => 'per month', 'source' => 'Rythu Bazaar', 'source_type' => 'survey'],
            ],
            'transport' => [
                ['name' => 'TSRTC Bus Pass (Monthly)', 'min' => 600, 'max' => 1200, 'avg' => 900, 'unit' => 'per month', 'source' => 'TSRTC', 'source_type' => 'government'],
                ['name' => 'Hyderabad Metro (single trip)', 'min' => 10, 'max' => 60, 'avg' => 35, 'unit' => 'per trip', 'source' => 'HMRL', 'source_type' => 'government'],
                ['name' => 'Auto Rickshaw (per km)', 'min' => 12, 'max' => 16, 'avg' => 14, 'unit' => 'per km', 'source' => 'Telangana RTO', 'source_type' => 'government'],
                ['name' => 'Petrol (1 liter)', 'min' => 105, 'max' => 110, 'avg' => 107, 'unit' => 'per liter', 'source' => 'IOCL', 'source_type' => 'government'],
            ],
            'utilities' => [
                ['name' => 'Electricity Bill', 'min' => 500, 'max' => 1800, 'avg' => 1100, 'unit' => 'per month', 'source' => 'TSSPDCL', 'source_type' => 'government'],
                ['name' => 'Water Bill', 'min' => 100, 'max' => 300, 'avg' => 200, 'unit' => 'per month', 'source' => 'HMWSSB', 'source_type' => 'government'],
                ['name' => 'Cooking Gas (LPG)', 'min' => 800, 'max' => 900, 'avg' => 850, 'unit' => 'per cylinder', 'source' => 'IOCL', 'source_type' => 'government'],
            ],
            'healthcare' => [
                ['name' => 'Doctor Visit (General)', 'min' => 300, 'max' => 800, 'avg' => 500, 'unit' => 'per visit', 'source' => 'Practo', 'source_type' => 'website'],
                ['name' => 'Doctor Visit (Specialist)', 'min' => 600, 'max' => 2000, 'avg' => 1100, 'unit' => 'per visit', 'source' => 'Practo', 'source_type' => 'website'],
            ],
            'entertainment' => [
                ['name' => 'Movie Ticket (Multiplex)', 'min' => 150, 'max' => 350, 'avg' => 230, 'unit' => 'per ticket', 'source' => 'BookMyShow', 'source_type' => 'website'],
                ['name' => 'Gym Membership', 'min' => 1000, 'max' => 3000, 'avg' => 1800, 'unit' => 'per month', 'source' => 'Local Gyms', 'source_type' => 'survey'],
            ],
            'internet-phone' => [
                ['name' => 'Broadband (50 Mbps)', 'min' => 499, 'max' => 899, 'avg' => 699, 'unit' => 'per month', 'source' => 'ACT, Jio Fiber', 'source_type' => 'website'],
                ['name' => 'Mobile Recharge', 'min' => 199, 'max' => 599, 'avg' => 349, 'unit' => 'per month', 'source' => 'Jio, Airtel', 'source_type' => 'website'],
            ],
            'dining' => [
                ['name' => 'Biryani (Restaurant)', 'desc' => 'Famous Hyderabadi Biryani per plate', 'min' => 150, 'max' => 400, 'avg' => 250, 'unit' => 'per plate', 'source' => 'Paradise, Bawarchi', 'source_type' => 'survey'],
                ['name' => 'Meal at Street Stall', 'min' => 30, 'max' => 80, 'avg' => 50, 'unit' => 'per meal', 'source' => 'Local Survey', 'source_type' => 'survey'],
                ['name' => 'Irani Chai', 'min' => 15, 'max' => 30, 'avg' => 20, 'unit' => 'per cup', 'source' => 'Irani Cafés', 'source_type' => 'survey'],
            ],
        ];
    }

    private function kolkataCosts(): array
    {
        return [
            'housing' => [
                ['name' => '1 BHK Apartment (City Centre)', 'desc' => 'Park Street, Salt Lake, New Town', 'min' => 8000, 'max' => 20000, 'avg' => 13000, 'unit' => 'per month', 'source' => 'MagicBricks', 'source_type' => 'website'],
                ['name' => '1 BHK Apartment (Suburbs)', 'desc' => 'Howrah, Behala, Jadavpur', 'min' => 5000, 'max' => 12000, 'avg' => 8000, 'unit' => 'per month', 'source' => 'NoBroker', 'source_type' => 'website'],
                ['name' => '2 BHK Apartment (City Centre)', 'min' => 14000, 'max' => 30000, 'avg' => 20000, 'unit' => 'per month', 'source' => 'Housing.com', 'source_type' => 'website'],
                ['name' => 'PG / Hostel (Shared Room)', 'min' => 3500, 'max' => 8000, 'avg' => 5500, 'unit' => 'per month', 'source' => 'Zolo', 'source_type' => 'website'],
            ],
            'food' => [
                ['name' => 'Rice (1 kg)', 'min' => 30, 'max' => 60, 'avg' => 40, 'unit' => 'per kg', 'source' => 'Local Markets', 'source_type' => 'survey'],
                ['name' => 'Milk (1 liter)', 'min' => 44, 'max' => 56, 'avg' => 50, 'unit' => 'per liter', 'source' => 'Mother Dairy, Amul', 'source_type' => 'survey'],
                ['name' => 'Fish (Rohu 1 kg)', 'desc' => 'Freshwater fish, a Kolkata staple', 'min' => 200, 'max' => 350, 'avg' => 260, 'unit' => 'per kg', 'source' => 'Local Fish Markets', 'source_type' => 'survey'],
                ['name' => 'Vegetables (monthly)', 'min' => 800, 'max' => 1800, 'avg' => 1200, 'unit' => 'per month', 'source' => 'Koley Market', 'source_type' => 'survey'],
            ],
            'transport' => [
                ['name' => 'Kolkata Metro (Monthly)', 'min' => 500, 'max' => 1200, 'avg' => 800, 'unit' => 'per month', 'source' => 'Kolkata Metro Rail', 'source_type' => 'government'],
                ['name' => 'Tram / Bus (single trip)', 'min' => 7, 'max' => 25, 'avg' => 15, 'unit' => 'per trip', 'source' => 'CTC Kolkata', 'source_type' => 'government'],
                ['name' => 'Yellow Taxi (per km)', 'min' => 12, 'max' => 14, 'avg' => 13, 'unit' => 'per km', 'source' => 'WB Transport', 'source_type' => 'government'],
                ['name' => 'Petrol (1 liter)', 'min' => 103, 'max' => 108, 'avg' => 105, 'unit' => 'per liter', 'source' => 'IOCL', 'source_type' => 'government'],
            ],
            'utilities' => [
                ['name' => 'Electricity Bill', 'min' => 400, 'max' => 1500, 'avg' => 900, 'unit' => 'per month', 'source' => 'CESC', 'source_type' => 'government'],
                ['name' => 'Water Bill', 'min' => 80, 'max' => 250, 'avg' => 150, 'unit' => 'per month', 'source' => 'KMC', 'source_type' => 'government'],
                ['name' => 'Cooking Gas (LPG)', 'min' => 800, 'max' => 900, 'avg' => 850, 'unit' => 'per cylinder', 'source' => 'IOCL', 'source_type' => 'government'],
            ],
            'healthcare' => [
                ['name' => 'Doctor Visit (General)', 'min' => 200, 'max' => 700, 'avg' => 400, 'unit' => 'per visit', 'source' => 'Practo', 'source_type' => 'website'],
                ['name' => 'Doctor Visit (Specialist)', 'min' => 500, 'max' => 1500, 'avg' => 900, 'unit' => 'per visit', 'source' => 'Practo', 'source_type' => 'website'],
            ],
            'entertainment' => [
                ['name' => 'Movie Ticket (Multiplex)', 'min' => 120, 'max' => 300, 'avg' => 200, 'unit' => 'per ticket', 'source' => 'BookMyShow', 'source_type' => 'website'],
                ['name' => 'Gym Membership', 'min' => 800, 'max' => 2500, 'avg' => 1500, 'unit' => 'per month', 'source' => 'Local Gyms', 'source_type' => 'survey'],
            ],
            'internet-phone' => [
                ['name' => 'Broadband (50 Mbps)', 'min' => 499, 'max' => 899, 'avg' => 649, 'unit' => 'per month', 'source' => 'Alliance, Jio', 'source_type' => 'website'],
                ['name' => 'Mobile Recharge', 'min' => 199, 'max' => 599, 'avg' => 349, 'unit' => 'per month', 'source' => 'Jio, Airtel', 'source_type' => 'website'],
            ],
            'dining' => [
                ['name' => 'Phuchka (Pani Puri)', 'desc' => 'Kolkata\'s famous street snack', 'min' => 20, 'max' => 40, 'avg' => 30, 'unit' => 'per plate', 'source' => 'Street Vendors', 'source_type' => 'survey'],
                ['name' => 'Meal at Casual Restaurant', 'min' => 120, 'max' => 350, 'avg' => 200, 'unit' => 'per meal', 'source' => 'Zomato', 'source_type' => 'website'],
                ['name' => 'Chai (Adda)', 'min' => 8, 'max' => 20, 'avg' => 12, 'unit' => 'per cup', 'source' => 'Local Tea Stalls', 'source_type' => 'survey'],
            ],
        ];
    }

    private function ahmedabadCosts(): array
    {
        return [
            'housing' => [
                ['name' => '1 BHK Apartment (City Centre)', 'desc' => 'SG Highway, Vastrapur, Prahlad Nagar', 'min' => 10000, 'max' => 20000, 'avg' => 14000, 'unit' => 'per month', 'source' => 'MagicBricks', 'source_type' => 'website'],
                ['name' => '1 BHK Apartment (Suburbs)', 'min' => 6000, 'max' => 12000, 'avg' => 8000, 'unit' => 'per month', 'source' => 'NoBroker', 'source_type' => 'website'],
                ['name' => 'PG / Hostel (Shared Room)', 'min' => 3500, 'max' => 8000, 'avg' => 5500, 'unit' => 'per month', 'source' => 'Zolo', 'source_type' => 'website'],
            ],
            'food' => [
                ['name' => 'Rice (1 kg)', 'min' => 35, 'max' => 60, 'avg' => 45, 'unit' => 'per kg', 'source' => 'Local Markets', 'source_type' => 'survey'],
                ['name' => 'Milk (1 liter)', 'min' => 50, 'max' => 60, 'avg' => 54, 'unit' => 'per liter', 'source' => 'Amul', 'source_type' => 'survey'],
                ['name' => 'Vegetables (monthly)', 'min' => 800, 'max' => 1800, 'avg' => 1200, 'unit' => 'per month', 'source' => 'Local Markets', 'source_type' => 'survey'],
            ],
            'transport' => [
                ['name' => 'AMTS/BRTS Bus Pass', 'min' => 500, 'max' => 1000, 'avg' => 750, 'unit' => 'per month', 'source' => 'AMTS/BRTS', 'source_type' => 'government'],
                ['name' => 'Auto Rickshaw (per km)', 'min' => 10, 'max' => 14, 'avg' => 12, 'unit' => 'per km', 'source' => 'Gujarat RTO', 'source_type' => 'government'],
                ['name' => 'Petrol (1 liter)', 'min' => 94, 'max' => 98, 'avg' => 96, 'unit' => 'per liter', 'source' => 'IOCL', 'source_type' => 'government'],
            ],
            'utilities' => [
                ['name' => 'Electricity Bill', 'min' => 500, 'max' => 1800, 'avg' => 1000, 'unit' => 'per month', 'source' => 'Torrent Power', 'source_type' => 'government'],
                ['name' => 'Water Bill', 'min' => 80, 'max' => 250, 'avg' => 150, 'unit' => 'per month', 'source' => 'AMC', 'source_type' => 'government'],
                ['name' => 'Cooking Gas (LPG)', 'min' => 800, 'max' => 900, 'avg' => 850, 'unit' => 'per cylinder', 'source' => 'IOCL', 'source_type' => 'government'],
            ],
            'healthcare' => [
                ['name' => 'Doctor Visit (General)', 'min' => 200, 'max' => 700, 'avg' => 400, 'unit' => 'per visit', 'source' => 'Practo', 'source_type' => 'website'],
            ],
            'entertainment' => [
                ['name' => 'Movie Ticket (Multiplex)', 'min' => 120, 'max' => 300, 'avg' => 200, 'unit' => 'per ticket', 'source' => 'BookMyShow', 'source_type' => 'website'],
                ['name' => 'Gym Membership', 'min' => 800, 'max' => 2500, 'avg' => 1500, 'unit' => 'per month', 'source' => 'Local Gyms', 'source_type' => 'survey'],
            ],
            'internet-phone' => [
                ['name' => 'Broadband (50 Mbps)', 'min' => 499, 'max' => 899, 'avg' => 649, 'unit' => 'per month', 'source' => 'Jio Fiber', 'source_type' => 'website'],
                ['name' => 'Mobile Recharge', 'min' => 199, 'max' => 599, 'avg' => 349, 'unit' => 'per month', 'source' => 'Jio, Airtel', 'source_type' => 'website'],
            ],
            'dining' => [
                ['name' => 'Thali (Gujarati)', 'desc' => 'Full Gujarati thali - unlimited', 'min' => 150, 'max' => 400, 'avg' => 250, 'unit' => 'per meal', 'source' => 'Local Restaurants', 'source_type' => 'survey'],
                ['name' => 'Street Food (Dhokla, Fafda)', 'min' => 20, 'max' => 60, 'avg' => 35, 'unit' => 'per serving', 'source' => 'Manek Chowk', 'source_type' => 'survey'],
            ],
        ];
    }

    private function jaipurCosts(): array
    {
        return [
            'housing' => [
                ['name' => '1 BHK Apartment (City Centre)', 'desc' => 'Malviya Nagar, C-Scheme, Vaishali Nagar', 'min' => 7000, 'max' => 15000, 'avg' => 10000, 'unit' => 'per month', 'source' => 'MagicBricks', 'source_type' => 'website'],
                ['name' => '1 BHK Apartment (Suburbs)', 'min' => 4000, 'max' => 9000, 'avg' => 6000, 'unit' => 'per month', 'source' => 'NoBroker', 'source_type' => 'website'],
                ['name' => 'PG / Hostel', 'min' => 3000, 'max' => 7000, 'avg' => 5000, 'unit' => 'per month', 'source' => 'Zolo', 'source_type' => 'website'],
            ],
            'food' => [
                ['name' => 'Rice (1 kg)', 'min' => 30, 'max' => 55, 'avg' => 40, 'unit' => 'per kg', 'source' => 'Local Markets', 'source_type' => 'survey'],
                ['name' => 'Milk (1 liter)', 'min' => 48, 'max' => 58, 'avg' => 52, 'unit' => 'per liter', 'source' => 'Saras, Amul', 'source_type' => 'survey'],
                ['name' => 'Vegetables (monthly)', 'min' => 700, 'max' => 1500, 'avg' => 1000, 'unit' => 'per month', 'source' => 'Local Markets', 'source_type' => 'survey'],
            ],
            'transport' => [
                ['name' => 'City Bus Pass (Monthly)', 'min' => 400, 'max' => 800, 'avg' => 600, 'unit' => 'per month', 'source' => 'JCTSL', 'source_type' => 'government'],
                ['name' => 'Auto Rickshaw (per km)', 'min' => 10, 'max' => 14, 'avg' => 12, 'unit' => 'per km', 'source' => 'Rajasthan RTO', 'source_type' => 'government'],
                ['name' => 'Petrol (1 liter)', 'min' => 101, 'max' => 106, 'avg' => 104, 'unit' => 'per liter', 'source' => 'IOCL', 'source_type' => 'government'],
            ],
            'utilities' => [
                ['name' => 'Electricity Bill', 'min' => 400, 'max' => 1500, 'avg' => 900, 'unit' => 'per month', 'source' => 'JVVNL', 'source_type' => 'government'],
                ['name' => 'Cooking Gas (LPG)', 'min' => 800, 'max' => 900, 'avg' => 850, 'unit' => 'per cylinder', 'source' => 'IOCL', 'source_type' => 'government'],
            ],
            'healthcare' => [
                ['name' => 'Doctor Visit (General)', 'min' => 200, 'max' => 600, 'avg' => 350, 'unit' => 'per visit', 'source' => 'Practo', 'source_type' => 'website'],
            ],
            'entertainment' => [
                ['name' => 'Movie Ticket', 'min' => 100, 'max' => 250, 'avg' => 170, 'unit' => 'per ticket', 'source' => 'BookMyShow', 'source_type' => 'website'],
            ],
            'internet-phone' => [
                ['name' => 'Broadband (50 Mbps)', 'min' => 499, 'max' => 799, 'avg' => 599, 'unit' => 'per month', 'source' => 'Jio Fiber', 'source_type' => 'website'],
            ],
            'dining' => [
                ['name' => 'Dal Baati Churma (Restaurant)', 'min' => 100, 'max' => 300, 'avg' => 180, 'unit' => 'per meal', 'source' => 'Local Restaurants', 'source_type' => 'survey'],
                ['name' => 'Street Food (Pyaaz Kachori)', 'min' => 15, 'max' => 40, 'avg' => 25, 'unit' => 'per piece', 'source' => 'Rawat Mishthan', 'source_type' => 'survey'],
            ],
        ];
    }

    private function lucknowCosts(): array
    {
        return [
            'housing' => [
                ['name' => '1 BHK Apartment (City Centre)', 'desc' => 'Gomti Nagar, Hazratganj, Aliganj', 'min' => 6000, 'max' => 14000, 'avg' => 9000, 'unit' => 'per month', 'source' => 'MagicBricks', 'source_type' => 'website'],
                ['name' => '1 BHK Apartment (Suburbs)', 'min' => 3500, 'max' => 8000, 'avg' => 5500, 'unit' => 'per month', 'source' => 'NoBroker', 'source_type' => 'website'],
                ['name' => 'PG / Hostel', 'min' => 2500, 'max' => 6000, 'avg' => 4000, 'unit' => 'per month', 'source' => 'Zolo', 'source_type' => 'website'],
            ],
            'food' => [
                ['name' => 'Rice (1 kg)', 'min' => 28, 'max' => 50, 'avg' => 38, 'unit' => 'per kg', 'source' => 'Local Markets', 'source_type' => 'survey'],
                ['name' => 'Milk (1 liter)', 'min' => 46, 'max' => 56, 'avg' => 50, 'unit' => 'per liter', 'source' => 'Parag, Amul', 'source_type' => 'survey'],
                ['name' => 'Vegetables (monthly)', 'min' => 600, 'max' => 1400, 'avg' => 900, 'unit' => 'per month', 'source' => 'Local Markets', 'source_type' => 'survey'],
            ],
            'transport' => [
                ['name' => 'Lucknow Metro (single trip)', 'min' => 10, 'max' => 50, 'avg' => 30, 'unit' => 'per trip', 'source' => 'UPMRC', 'source_type' => 'government'],
                ['name' => 'Auto Rickshaw (per km)', 'min' => 10, 'max' => 14, 'avg' => 12, 'unit' => 'per km', 'source' => 'UP RTO', 'source_type' => 'government'],
                ['name' => 'Petrol (1 liter)', 'min' => 94, 'max' => 98, 'avg' => 96, 'unit' => 'per liter', 'source' => 'IOCL', 'source_type' => 'government'],
            ],
            'utilities' => [
                ['name' => 'Electricity Bill', 'min' => 400, 'max' => 1500, 'avg' => 800, 'unit' => 'per month', 'source' => 'LESA', 'source_type' => 'government'],
                ['name' => 'Cooking Gas (LPG)', 'min' => 800, 'max' => 900, 'avg' => 850, 'unit' => 'per cylinder', 'source' => 'IOCL', 'source_type' => 'government'],
            ],
            'healthcare' => [
                ['name' => 'Doctor Visit (General)', 'min' => 200, 'max' => 500, 'avg' => 300, 'unit' => 'per visit', 'source' => 'Practo', 'source_type' => 'website'],
            ],
            'entertainment' => [
                ['name' => 'Movie Ticket', 'min' => 100, 'max' => 250, 'avg' => 160, 'unit' => 'per ticket', 'source' => 'BookMyShow', 'source_type' => 'website'],
            ],
            'internet-phone' => [
                ['name' => 'Broadband (50 Mbps)', 'min' => 499, 'max' => 799, 'avg' => 599, 'unit' => 'per month', 'source' => 'Jio Fiber', 'source_type' => 'website'],
            ],
            'dining' => [
                ['name' => 'Tunday Kababi (per plate)', 'desc' => 'Famous Lucknawi kebabs', 'min' => 100, 'max' => 300, 'avg' => 180, 'unit' => 'per plate', 'source' => 'Tunday Kababi', 'source_type' => 'survey'],
                ['name' => 'Biryani (per plate)', 'min' => 80, 'max' => 250, 'avg' => 150, 'unit' => 'per plate', 'source' => 'Local Restaurants', 'source_type' => 'survey'],
                ['name' => 'Chai & Samosa', 'min' => 15, 'max' => 30, 'avg' => 20, 'unit' => 'per serving', 'source' => 'Local Stalls', 'source_type' => 'survey'],
            ],
        ];
    }

    private function noidaCosts(): array
    {
        return [
            'housing' => [
                ['name' => '1 BHK Apartment (Sector 18, 62)', 'min' => 10000, 'max' => 22000, 'avg' => 15000, 'unit' => 'per month', 'source' => 'MagicBricks', 'source_type' => 'website'],
                ['name' => '1 BHK Apartment (Greater Noida)', 'min' => 6000, 'max' => 14000, 'avg' => 9000, 'unit' => 'per month', 'source' => 'NoBroker', 'source_type' => 'website'],
                ['name' => 'PG / Hostel', 'min' => 5000, 'max' => 12000, 'avg' => 8000, 'unit' => 'per month', 'source' => 'Zolo', 'source_type' => 'website'],
            ],
            'food' => [
                ['name' => 'Rice (1 kg)', 'min' => 38, 'max' => 70, 'avg' => 48, 'unit' => 'per kg', 'source' => 'Local Markets', 'source_type' => 'survey'],
                ['name' => 'Milk (1 liter)', 'min' => 52, 'max' => 64, 'avg' => 56, 'unit' => 'per liter', 'source' => 'Mother Dairy', 'source_type' => 'survey'],
                ['name' => 'Vegetables (monthly)', 'min' => 1000, 'max' => 2200, 'avg' => 1500, 'unit' => 'per month', 'source' => 'Local Markets', 'source_type' => 'survey'],
            ],
            'transport' => [
                ['name' => 'Noida Metro (single trip)', 'min' => 10, 'max' => 50, 'avg' => 30, 'unit' => 'per trip', 'source' => 'NMRC', 'source_type' => 'government'],
                ['name' => 'Ola/Uber (per km)', 'min' => 10, 'max' => 20, 'avg' => 14, 'unit' => 'per km', 'source' => 'Ola, Uber', 'source_type' => 'aggregator'],
                ['name' => 'Petrol (1 liter)', 'min' => 94, 'max' => 98, 'avg' => 96, 'unit' => 'per liter', 'source' => 'IOCL', 'source_type' => 'government'],
            ],
            'utilities' => [
                ['name' => 'Electricity Bill', 'min' => 600, 'max' => 2200, 'avg' => 1300, 'unit' => 'per month', 'source' => 'UPPCL', 'source_type' => 'government'],
                ['name' => 'Cooking Gas (LPG)', 'min' => 800, 'max' => 900, 'avg' => 850, 'unit' => 'per cylinder', 'source' => 'IOCL', 'source_type' => 'government'],
            ],
            'healthcare' => [
                ['name' => 'Doctor Visit (General)', 'min' => 300, 'max' => 800, 'avg' => 500, 'unit' => 'per visit', 'source' => 'Practo', 'source_type' => 'website'],
            ],
            'dining' => [
                ['name' => 'Meal at Casual Restaurant', 'min' => 150, 'max' => 400, 'avg' => 250, 'unit' => 'per meal', 'source' => 'Zomato', 'source_type' => 'website'],
                ['name' => 'Street Food', 'min' => 25, 'max' => 70, 'avg' => 45, 'unit' => 'per meal', 'source' => 'Local Survey', 'source_type' => 'survey'],
            ],
            'internet-phone' => [
                ['name' => 'Broadband (50 Mbps)', 'min' => 499, 'max' => 999, 'avg' => 699, 'unit' => 'per month', 'source' => 'Jio Fiber, Airtel', 'source_type' => 'website'],
            ],
        ];
    }

    private function gurugramCosts(): array
    {
        return [
            'housing' => [
                ['name' => '1 BHK Apartment (City Centre)', 'desc' => 'DLF Phase 1-5, Golf Course Road, Sohna Road', 'min' => 15000, 'max' => 35000, 'avg' => 22000, 'unit' => 'per month', 'source' => 'MagicBricks', 'source_type' => 'website'],
                ['name' => '1 BHK Apartment (Outskirts)', 'desc' => 'Manesar, Dwarka Expressway', 'min' => 8000, 'max' => 16000, 'avg' => 11000, 'unit' => 'per month', 'source' => 'NoBroker', 'source_type' => 'website'],
                ['name' => 'PG / Hostel', 'min' => 6000, 'max' => 14000, 'avg' => 9000, 'unit' => 'per month', 'source' => 'Zolo, Stanza Living', 'source_type' => 'website'],
            ],
            'food' => [
                ['name' => 'Rice (1 kg)', 'min' => 40, 'max' => 75, 'avg' => 52, 'unit' => 'per kg', 'source' => 'Local Markets', 'source_type' => 'survey'],
                ['name' => 'Milk (1 liter)', 'min' => 54, 'max' => 66, 'avg' => 58, 'unit' => 'per liter', 'source' => 'Mother Dairy', 'source_type' => 'survey'],
                ['name' => 'Vegetables (monthly)', 'min' => 1200, 'max' => 2500, 'avg' => 1700, 'unit' => 'per month', 'source' => 'Local Markets', 'source_type' => 'survey'],
            ],
            'transport' => [
                ['name' => 'Rapid Metro (single trip)', 'min' => 15, 'max' => 40, 'avg' => 25, 'unit' => 'per trip', 'source' => 'Rapid Metro Gurgaon', 'source_type' => 'government'],
                ['name' => 'Ola/Uber (per km)', 'min' => 12, 'max' => 25, 'avg' => 16, 'unit' => 'per km', 'source' => 'Ola, Uber', 'source_type' => 'aggregator'],
                ['name' => 'Petrol (1 liter)', 'min' => 94, 'max' => 98, 'avg' => 96, 'unit' => 'per liter', 'source' => 'IOCL', 'source_type' => 'government'],
            ],
            'utilities' => [
                ['name' => 'Electricity Bill', 'min' => 800, 'max' => 3000, 'avg' => 1800, 'unit' => 'per month', 'source' => 'DHBVN', 'source_type' => 'government'],
                ['name' => 'Cooking Gas (LPG)', 'min' => 800, 'max' => 900, 'avg' => 850, 'unit' => 'per cylinder', 'source' => 'IOCL', 'source_type' => 'government'],
            ],
            'healthcare' => [
                ['name' => 'Doctor Visit (General)', 'min' => 500, 'max' => 1200, 'avg' => 700, 'unit' => 'per visit', 'source' => 'Practo', 'source_type' => 'website'],
            ],
            'dining' => [
                ['name' => 'Meal at Casual Restaurant', 'min' => 200, 'max' => 500, 'avg' => 350, 'unit' => 'per meal', 'source' => 'Zomato', 'source_type' => 'website'],
                ['name' => 'Coffee (Café)', 'min' => 180, 'max' => 450, 'avg' => 280, 'unit' => 'per cup', 'source' => 'Starbucks, CCD', 'source_type' => 'website'],
            ],
            'internet-phone' => [
                ['name' => 'Broadband (50 Mbps)', 'min' => 499, 'max' => 999, 'avg' => 699, 'unit' => 'per month', 'source' => 'Jio Fiber, Airtel', 'source_type' => 'website'],
            ],
        ];
    }

    private function kochiCosts(): array
    {
        return [
            'housing' => [
                ['name' => '1 BHK Apartment (City Centre)', 'desc' => 'MG Road, Edappally, Kakkanad', 'min' => 8000, 'max' => 18000, 'avg' => 12000, 'unit' => 'per month', 'source' => 'MagicBricks', 'source_type' => 'website'],
                ['name' => '1 BHK Apartment (Suburbs)', 'min' => 5000, 'max' => 10000, 'avg' => 7000, 'unit' => 'per month', 'source' => 'NoBroker', 'source_type' => 'website'],
                ['name' => 'PG / Hostel', 'min' => 4000, 'max' => 8000, 'avg' => 6000, 'unit' => 'per month', 'source' => 'Zolo', 'source_type' => 'website'],
            ],
            'food' => [
                ['name' => 'Rice (1 kg)', 'min' => 38, 'max' => 65, 'avg' => 48, 'unit' => 'per kg', 'source' => 'Local Markets', 'source_type' => 'survey'],
                ['name' => 'Milk (1 liter)', 'min' => 46, 'max' => 56, 'avg' => 50, 'unit' => 'per liter', 'source' => 'Milma', 'source_type' => 'survey'],
                ['name' => 'Fish (1 kg)', 'desc' => 'Fresh seafood - Kerala staple', 'min' => 250, 'max' => 600, 'avg' => 400, 'unit' => 'per kg', 'source' => 'Local Fish Markets', 'source_type' => 'survey'],
                ['name' => 'Vegetables (monthly)', 'min' => 1000, 'max' => 2000, 'avg' => 1400, 'unit' => 'per month', 'source' => 'Local Markets', 'source_type' => 'survey'],
            ],
            'transport' => [
                ['name' => 'Kochi Metro (single trip)', 'min' => 10, 'max' => 40, 'avg' => 25, 'unit' => 'per trip', 'source' => 'KMRL', 'source_type' => 'government'],
                ['name' => 'Auto Rickshaw (per km)', 'min' => 12, 'max' => 18, 'avg' => 15, 'unit' => 'per km', 'source' => 'Kerala Transport', 'source_type' => 'government'],
                ['name' => 'Petrol (1 liter)', 'min' => 103, 'max' => 108, 'avg' => 105, 'unit' => 'per liter', 'source' => 'IOCL', 'source_type' => 'government'],
            ],
            'utilities' => [
                ['name' => 'Electricity Bill', 'min' => 500, 'max' => 1800, 'avg' => 1000, 'unit' => 'per month', 'source' => 'KSEB', 'source_type' => 'government'],
                ['name' => 'Cooking Gas (LPG)', 'min' => 800, 'max' => 900, 'avg' => 850, 'unit' => 'per cylinder', 'source' => 'IOCL', 'source_type' => 'government'],
            ],
            'healthcare' => [
                ['name' => 'Doctor Visit (General)', 'min' => 200, 'max' => 600, 'avg' => 350, 'unit' => 'per visit', 'source' => 'Practo', 'source_type' => 'website'],
            ],
            'dining' => [
                ['name' => 'Kerala Meals (Sadhya)', 'desc' => 'Traditional Kerala meal on banana leaf', 'min' => 80, 'max' => 200, 'avg' => 120, 'unit' => 'per meal', 'source' => 'Local Restaurants', 'source_type' => 'survey'],
                ['name' => 'Porotta & Beef Fry', 'min' => 60, 'max' => 150, 'avg' => 100, 'unit' => 'per plate', 'source' => 'Local Restaurants', 'source_type' => 'survey'],
            ],
            'internet-phone' => [
                ['name' => 'Broadband (50 Mbps)', 'min' => 499, 'max' => 799, 'avg' => 599, 'unit' => 'per month', 'source' => 'Asianet, Jio', 'source_type' => 'website'],
            ],
        ];
    }

    private function indoreCosts(): array
    {
        return [
            'housing' => [
                ['name' => '1 BHK Apartment (City Centre)', 'desc' => 'Vijay Nagar, Palasia, Bhawarkuan', 'min' => 5000, 'max' => 12000, 'avg' => 8000, 'unit' => 'per month', 'source' => 'MagicBricks', 'source_type' => 'website'],
                ['name' => '1 BHK Apartment (Suburbs)', 'min' => 3000, 'max' => 7000, 'avg' => 5000, 'unit' => 'per month', 'source' => 'NoBroker', 'source_type' => 'website'],
                ['name' => 'PG / Hostel', 'min' => 2500, 'max' => 5500, 'avg' => 3500, 'unit' => 'per month', 'source' => 'Zolo', 'source_type' => 'website'],
            ],
            'food' => [
                ['name' => 'Rice (1 kg)', 'min' => 28, 'max' => 48, 'avg' => 35, 'unit' => 'per kg', 'source' => 'Local Markets', 'source_type' => 'survey'],
                ['name' => 'Milk (1 liter)', 'min' => 44, 'max' => 54, 'avg' => 48, 'unit' => 'per liter', 'source' => 'Sanchi, Amul', 'source_type' => 'survey'],
                ['name' => 'Vegetables (monthly)', 'min' => 600, 'max' => 1300, 'avg' => 900, 'unit' => 'per month', 'source' => 'Rajwada Market', 'source_type' => 'survey'],
            ],
            'transport' => [
                ['name' => 'City Bus (single trip)', 'min' => 10, 'max' => 25, 'avg' => 15, 'unit' => 'per trip', 'source' => 'AICTSL', 'source_type' => 'government'],
                ['name' => 'Auto Rickshaw (per km)', 'min' => 10, 'max' => 14, 'avg' => 12, 'unit' => 'per km', 'source' => 'MP RTO', 'source_type' => 'government'],
                ['name' => 'Petrol (1 liter)', 'min' => 98, 'max' => 103, 'avg' => 101, 'unit' => 'per liter', 'source' => 'IOCL', 'source_type' => 'government'],
            ],
            'utilities' => [
                ['name' => 'Electricity Bill', 'min' => 350, 'max' => 1200, 'avg' => 700, 'unit' => 'per month', 'source' => 'MPMKVVCL', 'source_type' => 'government'],
                ['name' => 'Cooking Gas (LPG)', 'min' => 800, 'max' => 900, 'avg' => 850, 'unit' => 'per cylinder', 'source' => 'IOCL', 'source_type' => 'government'],
            ],
            'healthcare' => [
                ['name' => 'Doctor Visit (General)', 'min' => 150, 'max' => 500, 'avg' => 300, 'unit' => 'per visit', 'source' => 'Practo', 'source_type' => 'website'],
            ],
            'dining' => [
                ['name' => 'Poha & Jalebi', 'desc' => 'Indore\'s famous breakfast', 'min' => 15, 'max' => 40, 'avg' => 25, 'unit' => 'per serving', 'source' => 'Sarafa Bazaar, Chappan Dukan', 'source_type' => 'survey'],
                ['name' => 'Street Food (Bhutte ka Kees)', 'min' => 20, 'max' => 50, 'avg' => 30, 'unit' => 'per plate', 'source' => 'Sarafa Bazaar', 'source_type' => 'survey'],
                ['name' => 'Meal at Restaurant', 'min' => 100, 'max' => 300, 'avg' => 180, 'unit' => 'per meal', 'source' => 'Zomato', 'source_type' => 'website'],
            ],
            'internet-phone' => [
                ['name' => 'Broadband (50 Mbps)', 'min' => 499, 'max' => 799, 'avg' => 599, 'unit' => 'per month', 'source' => 'Jio Fiber', 'source_type' => 'website'],
            ],
        ];
    }
}
