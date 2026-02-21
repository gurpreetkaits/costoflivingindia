import AppLayout from '@/Layouts/AppLayout';
import { Head, Link } from '@inertiajs/react';
import { Badge } from '@/components/ui/badge';
import { Input } from '@/components/ui/input';
import { MapPin, TrendingUp, ArrowRight, Search } from 'lucide-react';
import { useState, useEffect, useRef } from 'react';
import TravelerAnimation from '@/components/TravelerAnimation';

interface City {
    id: number;
    name: string;
    slug: string;
    tier: string;
    overall_index: number;
    state: { name: string; slug: string };
}

interface State {
    id: number;
    name: string;
    slug: string;
    cities_count: number;
}

interface Props {
    featuredCities: City[];
    states: State[];
    totalCities: number;
}

export default function Home({ featuredCities, states, totalCities }: Props) {
    const [searchQuery, setSearchQuery] = useState('');
    const [searchResults, setSearchResults] = useState<City[]>([]);
    const [showResults, setShowResults] = useState(false);
    const searchRef = useRef<HTMLDivElement>(null);

    useEffect(() => {
        const handleClickOutside = (e: MouseEvent) => {
            if (searchRef.current && !searchRef.current.contains(e.target as Node)) {
                setShowResults(false);
            }
        };
        document.addEventListener('mousedown', handleClickOutside);
        return () => document.removeEventListener('mousedown', handleClickOutside);
    }, []);

    useEffect(() => {
        if (searchQuery.length < 2) {
            setSearchResults([]);
            setShowResults(false);
            return;
        }

        const timer = setTimeout(async () => {
            const res = await fetch(`/api/search?q=${encodeURIComponent(searchQuery)}`);
            const data = await res.json();
            setSearchResults(data);
            setShowResults(true);
        }, 300);

        return () => clearTimeout(timer);
    }, [searchQuery]);

    const indexColor = (index: number) => {
        if (index >= 80) return 'text-red-600 bg-red-50';
        if (index >= 60) return 'text-orange-600 bg-orange-50';
        if (index >= 40) return 'text-yellow-600 bg-yellow-50';
        return 'text-green-600 bg-green-50';
    };

    const tierLabel = (tier: string) => {
        switch (tier) {
            case 'tier_1': return 'Metro';
            case 'tier_2': return 'Tier 2';
            case 'tier_3': return 'Tier 3';
            default: return tier;
        }
    };

    return (
        <AppLayout>
            <Head title="India's Cost of Living Guide" />

            {/* ── Hero ── */}
            <section className="relative overflow-hidden bg-white">
                <div className="container mx-auto px-4 pt-20 pb-4 md:pt-28 md:pb-6">
                    <div className="max-w-2xl mx-auto text-center">
                        <h1 className="text-3xl md:text-5xl font-extrabold tracking-tight text-neutral-900 mb-4">
                            Cost of living across{' '}
                            <span className="text-orange-500">{totalCities} Indian cities</span>
                        </h1>
                        <p className="text-base md:text-lg text-neutral-500 mb-8 max-w-lg mx-auto">
                            Real prices for housing, food, transport, and more — so you can plan before you move.
                        </p>

                        {/* Search */}
                        <div className="max-w-md mx-auto relative" ref={searchRef}>
                            <div className="relative">
                                <Search className="absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-neutral-400" />
                                <Input
                                    placeholder="Search a city..."
                                    className="h-12 pl-10 pr-4 text-base rounded-lg border border-neutral-200 shadow-sm focus-visible:border-orange-400 focus-visible:ring-orange-400/20"
                                    value={searchQuery}
                                    onChange={(e) => setSearchQuery(e.target.value)}
                                />
                            </div>
                            {showResults && searchResults.length > 0 && (
                                <div className="absolute w-full mt-1.5 bg-white rounded-lg shadow-lg border border-neutral-200 z-50 overflow-hidden">
                                    {searchResults.map((city) => (
                                        <Link
                                            key={city.id}
                                            href={`/cities/${city.slug}`}
                                            className="flex items-center gap-3 px-4 py-2.5 hover:bg-neutral-50 transition-colors"
                                            onClick={() => setShowResults(false)}
                                        >
                                            <MapPin className="h-3.5 w-3.5 text-orange-500 shrink-0" />
                                            <div className="text-left">
                                                <div className="text-sm font-medium">{city.name}</div>
                                                <div className="text-xs text-neutral-400">{city.state.name}</div>
                                            </div>
                                            <Badge variant="outline" className="ml-auto text-xs">
                                                {city.overall_index}
                                            </Badge>
                                        </Link>
                                    ))}
                                </div>
                            )}
                        </div>

                        <div className="flex items-center justify-center gap-4 mt-4 text-sm">
                            <Link href="/cities" className="text-neutral-500 hover:text-orange-500 transition-colors">
                                Browse all cities
                            </Link>
                            <span className="text-neutral-300">·</span>
                            <Link href="/compare" className="text-neutral-500 hover:text-orange-500 transition-colors">
                                Compare two cities
                            </Link>
                            <span className="text-neutral-300">·</span>
                            <Link href="/contribute" className="text-orange-500 font-medium hover:text-orange-600 transition-colors">
                                Share your city's costs
                            </Link>
                        </div>

                        <TravelerAnimation />
                    </div>
                </div>
            </section>

            {/* ── Featured Cities ── */}
            <section className="border-t border-neutral-100">
                <div className="container mx-auto px-4 py-14">
                    <div className="flex items-center justify-between mb-8">
                        <h2 className="text-lg font-semibold text-neutral-900">Most expensive cities</h2>
                        <Link
                            href="/cities"
                            className="text-sm text-neutral-500 hover:text-orange-500 transition-colors flex items-center gap-1"
                        >
                            View all <ArrowRight className="h-3.5 w-3.5" />
                        </Link>
                    </div>
                    <div className="grid grid-cols-1 sm:grid-cols-3 gap-5">
                        {featuredCities.map((city) => (
                            <Link key={city.id} href={`/cities/${city.slug}`} className="group">
                                <div className="rounded-lg border border-neutral-200 p-5 hover:border-orange-300 hover:shadow-sm transition-all">
                                    <div className="flex items-start justify-between mb-3">
                                        <div>
                                            <h3 className="font-semibold text-neutral-900 group-hover:text-orange-500 transition-colors">
                                                {city.name}
                                            </h3>
                                            <span className="text-xs text-neutral-400">{city.state.name}</span>
                                        </div>
                                        <span className={`text-xs font-bold px-2 py-1 rounded ${indexColor(city.overall_index)}`}>
                                            <TrendingUp className="h-3 w-3 inline mr-0.5 -mt-px" />
                                            {city.overall_index}
                                        </span>
                                    </div>
                                    <Badge variant="secondary" className="text-xs">
                                        {tierLabel(city.tier)}
                                    </Badge>
                                </div>
                            </Link>
                        ))}
                    </div>
                </div>
            </section>

            {/* ── Browse by State ── */}
            <section className="border-t border-neutral-100">
                <div className="container mx-auto px-4 py-14">
                    <h2 className="text-lg font-semibold text-neutral-900 mb-6">Browse by state</h2>
                    <div className="flex flex-wrap gap-2">
                        {states.map((state) => (
                            <Link key={state.id} href={`/cities?state=${state.slug}`}>
                                <span className="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full border border-neutral-200 text-sm text-neutral-600 hover:border-orange-300 hover:text-orange-600 hover:bg-orange-50 transition-all cursor-pointer">
                                    {state.name}
                                    <span className="text-xs text-neutral-400">{state.cities_count}</span>
                                </span>
                            </Link>
                        ))}
                    </div>

                    {/* Inline CTA */}
                    <p className="mt-10 text-sm text-neutral-400">
                        Planning to relocate?{' '}
                        <Link href="/compare" className="text-orange-500 hover:underline">
                            Compare two cities side by side
                        </Link>{' '}
                        to see exactly how costs differ.
                    </p>
                </div>
            </section>
        </AppLayout>
    );
}
