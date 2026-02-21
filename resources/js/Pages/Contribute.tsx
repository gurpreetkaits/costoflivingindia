import AppLayout from '@/Layouts/AppLayout';
import { Head, useForm, Link } from '@inertiajs/react';
import { Input } from '@/components/ui/input';
import { Textarea } from '@/components/ui/textarea';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { MapPin, Search, Home as HomeIcon, Utensils, Car, Zap, BookOpen, Send } from 'lucide-react';
import { useState, useEffect, useRef } from 'react';

interface State {
    id: number;
    name: string;
}

interface CityOption {
    id: number;
    name: string;
    slug: string;
    state_id: number;
    state: { id: number; name: string } | null;
}

interface PriceCategory {
    label: string;
    unit: string;
    group: string;
}

interface Props {
    states: State[];
    cities: CityOption[];
    priceCategories: PriceCategory[];
    preselectedCity: string | null;
}

export default function Contribute({ states, cities, priceCategories, preselectedCity }: Props) {
    const [isNewPlace, setIsNewPlace] = useState(false);
    const [citySearch, setCitySearch] = useState('');
    const [showCityResults, setShowCityResults] = useState(false);
    const [selectedCity, setSelectedCity] = useState<CityOption | null>(null);
    const searchRef = useRef<HTMLDivElement>(null);

    const { data, setData, post, processing, errors } = useForm({
        city_id: null as number | null,
        new_place: false,
        place_name: '',
        state_id: '' as string | number,
        place_type: 'city' as string,
        description: '',
        tips: '',
        contributor_name: '',
        contributor_email: '',
        website: '', // honeypot
        prices: priceCategories.map((cat) => ({
            category_label: cat.label,
            amount: '' as string,
            unit: cat.unit,
        })),
    });

    // Handle preselected city
    useEffect(() => {
        if (preselectedCity) {
            const city = cities.find((c) => c.slug === preselectedCity);
            if (city) {
                setSelectedCity(city);
                setCitySearch(city.name);
                setData('city_id', city.id);
            }
        }
    }, [preselectedCity]);

    // Click outside to close dropdown
    useEffect(() => {
        const handleClickOutside = (e: MouseEvent) => {
            if (searchRef.current && !searchRef.current.contains(e.target as Node)) {
                setShowCityResults(false);
            }
        };
        document.addEventListener('mousedown', handleClickOutside);
        return () => document.removeEventListener('mousedown', handleClickOutside);
    }, []);

    const filteredCities = citySearch.length >= 1
        ? cities.filter((c) => c.name.toLowerCase().includes(citySearch.toLowerCase())).slice(0, 8)
        : [];

    const handleCitySelect = (city: CityOption) => {
        setSelectedCity(city);
        setCitySearch(city.name);
        setData('city_id', city.id);
        setShowCityResults(false);
    };

    const handleToggleNewPlace = (checked: boolean) => {
        setIsNewPlace(checked);
        setData('new_place', checked);
        if (checked) {
            setSelectedCity(null);
            setData('city_id', null);
        }
    };

    const handlePriceChange = (index: number, value: string) => {
        const updated = [...data.prices];
        updated[index] = { ...updated[index], amount: value };
        setData('prices', updated);
    };

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        post('/contribute');
    };

    const groupedCategories = priceCategories.reduce<Record<string, { cat: PriceCategory; index: number }[]>>(
        (acc, cat, i) => {
            if (!acc[cat.group]) acc[cat.group] = [];
            acc[cat.group].push({ cat, index: i });
            return acc;
        },
        {}
    );

    const groupIcons: Record<string, React.ReactNode> = {
        Housing: <HomeIcon className="h-4 w-4" />,
        Food: <Utensils className="h-4 w-4" />,
        Transport: <Car className="h-4 w-4" />,
        Utilities: <Zap className="h-4 w-4" />,
        Other: <BookOpen className="h-4 w-4" />,
    };

    return (
        <AppLayout>
            <Head title="Contribute - Share Your City's Cost of Living" />

            <section className="container mx-auto px-4 py-10 max-w-2xl">
                <div className="text-center mb-8">
                    <h1 className="text-2xl md:text-3xl font-bold text-neutral-900 mb-2">
                        Share what life costs where you live
                    </h1>
                    <p className="text-neutral-500">
                        Help others plan their move to your area. No login needed — goes live immediately.
                    </p>
                </div>

                <form onSubmit={handleSubmit} className="space-y-8">
                    {/* Honeypot - hidden from humans */}
                    <div className="absolute -left-[9999px]" aria-hidden="true">
                        <label htmlFor="website">Website</label>
                        <input
                            type="text"
                            id="website"
                            name="website"
                            tabIndex={-1}
                            autoComplete="off"
                            value={data.website}
                            onChange={(e) => setData('website', e.target.value)}
                        />
                    </div>

                    {/* ── YOUR PLACE ── */}
                    <Card>
                        <CardHeader>
                            <CardTitle className="text-base flex items-center gap-2">
                                <MapPin className="h-4 w-4 text-orange-500" />
                                Your Place
                            </CardTitle>
                        </CardHeader>
                        <CardContent className="space-y-4">
                            {!isNewPlace && (
                                <div ref={searchRef} className="relative">
                                    <div className="relative">
                                        <Search className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-neutral-400" />
                                        <Input
                                            placeholder="Search for your city..."
                                            className="pl-9"
                                            value={citySearch}
                                            onChange={(e) => {
                                                setCitySearch(e.target.value);
                                                setShowCityResults(true);
                                                if (!e.target.value) {
                                                    setSelectedCity(null);
                                                    setData('city_id', null);
                                                }
                                            }}
                                            onFocus={() => citySearch.length >= 1 && setShowCityResults(true)}
                                        />
                                    </div>
                                    {showCityResults && filteredCities.length > 0 && (
                                        <div className="absolute w-full mt-1 bg-white rounded-lg shadow-lg border border-neutral-200 z-50 overflow-hidden max-h-60 overflow-y-auto">
                                            {filteredCities.map((city) => (
                                                <button
                                                    key={city.id}
                                                    type="button"
                                                    className="w-full flex items-center gap-3 px-4 py-2.5 hover:bg-neutral-50 transition-colors text-left"
                                                    onClick={() => handleCitySelect(city)}
                                                >
                                                    <MapPin className="h-3.5 w-3.5 text-orange-500 shrink-0" />
                                                    <div>
                                                        <div className="text-sm font-medium">{city.name}</div>
                                                        {city.state && (
                                                            <div className="text-xs text-neutral-400">{city.state.name}</div>
                                                        )}
                                                    </div>
                                                </button>
                                            ))}
                                        </div>
                                    )}
                                    {selectedCity && (
                                        <div className="mt-2 flex items-center gap-2">
                                            <Badge variant="secondary" className="text-xs">
                                                <MapPin className="h-3 w-3 mr-1" />
                                                {selectedCity.name}
                                                {selectedCity.state && `, ${selectedCity.state.name}`}
                                            </Badge>
                                        </div>
                                    )}
                                    {errors.city_id && <p className="text-sm text-red-500 mt-1">{errors.city_id}</p>}
                                </div>
                            )}

                            <label className="flex items-center gap-2 cursor-pointer">
                                <input
                                    type="checkbox"
                                    className="rounded border-neutral-300 text-orange-500 focus:ring-orange-500"
                                    checked={isNewPlace}
                                    onChange={(e) => handleToggleNewPlace(e.target.checked)}
                                />
                                <span className="text-sm text-neutral-600">My place isn't listed — add a new one</span>
                            </label>

                            {isNewPlace && (
                                <div className="space-y-3 pl-6 border-l-2 border-orange-200">
                                    <div>
                                        <label className="block text-sm font-medium text-neutral-700 mb-1">Place name</label>
                                        <Input
                                            placeholder="e.g. Shimla, Alleppey, Hampi..."
                                            value={data.place_name}
                                            onChange={(e) => setData('place_name', e.target.value)}
                                        />
                                        {errors.place_name && <p className="text-sm text-red-500 mt-1">{errors.place_name}</p>}
                                    </div>
                                    <div>
                                        <label className="block text-sm font-medium text-neutral-700 mb-1">State</label>
                                        <select
                                            className="w-full h-9 rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-xs focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] outline-none"
                                            value={data.state_id}
                                            onChange={(e) => setData('state_id', parseInt(e.target.value))}
                                        >
                                            <option value="">Select state...</option>
                                            {states.map((state) => (
                                                <option key={state.id} value={state.id}>{state.name}</option>
                                            ))}
                                        </select>
                                        {errors.state_id && <p className="text-sm text-red-500 mt-1">{errors.state_id}</p>}
                                    </div>
                                    <div>
                                        <label className="block text-sm font-medium text-neutral-700 mb-1">Type</label>
                                        <div className="flex gap-4">
                                            {['city', 'town', 'village'].map((type) => (
                                                <label key={type} className="flex items-center gap-1.5 cursor-pointer">
                                                    <input
                                                        type="radio"
                                                        name="place_type"
                                                        value={type}
                                                        checked={data.place_type === type}
                                                        onChange={(e) => setData('place_type', e.target.value)}
                                                        className="text-orange-500 focus:ring-orange-500"
                                                    />
                                                    <span className="text-sm capitalize">{type}</span>
                                                </label>
                                            ))}
                                        </div>
                                    </div>
                                </div>
                            )}
                        </CardContent>
                    </Card>

                    {/* ── ABOUT THIS PLACE ── */}
                    <Card>
                        <CardHeader>
                            <CardTitle className="text-base">About this place</CardTitle>
                        </CardHeader>
                        <CardContent className="space-y-4">
                            <div>
                                <label className="block text-sm font-medium text-neutral-700 mb-1">
                                    What's it like living here?
                                </label>
                                <Textarea
                                    rows={3}
                                    placeholder="The vibe, the people, the weather... anything that helps someone understand this place."
                                    value={data.description}
                                    onChange={(e) => setData('description', e.target.value)}
                                />
                                {errors.description && <p className="text-sm text-red-500 mt-1">{errors.description}</p>}
                            </div>
                            <div>
                                <label className="block text-sm font-medium text-neutral-700 mb-1">
                                    Any tips for newcomers?
                                </label>
                                <Textarea
                                    rows={2}
                                    placeholder="Best neighborhoods, things to watch out for, local hacks..."
                                    value={data.tips}
                                    onChange={(e) => setData('tips', e.target.value)}
                                />
                            </div>
                        </CardContent>
                    </Card>

                    {/* ── PRICES ── */}
                    <Card>
                        <CardHeader>
                            <CardTitle className="text-base">Prices (fill what you know)</CardTitle>
                        </CardHeader>
                        <CardContent className="space-y-6">
                            {Object.entries(groupedCategories).map(([group, items]) => (
                                <div key={group}>
                                    <div className="flex items-center gap-2 mb-3">
                                        <span className="text-orange-500">{groupIcons[group]}</span>
                                        <h3 className="text-sm font-semibold text-neutral-700">{group}</h3>
                                    </div>
                                    <div className="space-y-2">
                                        {items.map(({ cat, index }) => (
                                            <div key={cat.label} className="flex items-center gap-3">
                                                <label className="text-sm text-neutral-600 w-40 shrink-0">
                                                    {cat.label}
                                                </label>
                                                <div className="relative flex-1 max-w-[180px]">
                                                    <span className="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-neutral-400">
                                                        ₹
                                                    </span>
                                                    <Input
                                                        type="number"
                                                        min="0"
                                                        step="any"
                                                        placeholder="0"
                                                        className="pl-7 pr-3"
                                                        value={data.prices[index].amount}
                                                        onChange={(e) => handlePriceChange(index, e.target.value)}
                                                    />
                                                </div>
                                                <span className="text-xs text-neutral-400 hidden sm:inline">
                                                    /{cat.unit.replace('per ', '')}
                                                </span>
                                            </div>
                                        ))}
                                    </div>
                                </div>
                            ))}
                        </CardContent>
                    </Card>

                    {/* ── YOU (optional) ── */}
                    <Card>
                        <CardHeader>
                            <CardTitle className="text-base">You (optional)</CardTitle>
                        </CardHeader>
                        <CardContent className="space-y-3">
                            <div>
                                <label className="block text-sm font-medium text-neutral-700 mb-1">Name</label>
                                <Input
                                    placeholder="Your name (shown publicly)"
                                    value={data.contributor_name}
                                    onChange={(e) => setData('contributor_name', e.target.value)}
                                />
                            </div>
                            <div>
                                <label className="block text-sm font-medium text-neutral-700 mb-1">Email</label>
                                <Input
                                    type="email"
                                    placeholder="your@email.com (never shown publicly)"
                                    value={data.contributor_email}
                                    onChange={(e) => setData('contributor_email', e.target.value)}
                                />
                                {errors.contributor_email && <p className="text-sm text-red-500 mt-1">{errors.contributor_email}</p>}
                            </div>
                        </CardContent>
                    </Card>

                    {/* Submit */}
                    <Button
                        type="submit"
                        disabled={processing}
                        className="w-full h-12 bg-orange-500 hover:bg-orange-600 text-white text-base font-medium"
                    >
                        <Send className="h-4 w-4 mr-2" />
                        {processing ? 'Submitting...' : 'Submit your contribution'}
                    </Button>
                </form>
            </section>
        </AppLayout>
    );
}
