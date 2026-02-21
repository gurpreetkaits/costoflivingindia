import AppLayout from '@/Layouts/AppLayout';
import { Head, Link, router } from '@inertiajs/react';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Input } from '@/components/ui/input';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { MapPin, TrendingUp, ArrowRight, Search, ArrowUpDown, Users } from 'lucide-react';
import { useState } from 'react';

interface City {
    id: number;
    name: string;
    slug: string;
    tier: string;
    overall_index: number;
    population: number;
    description: string;
    state: { name: string; slug: string };
}

interface State {
    id: number;
    name: string;
    slug: string;
}

interface Props {
    cities: City[];
    states: State[];
    filters: {
        state?: string;
        tier?: string;
        search?: string;
        sort?: string;
        direction?: string;
    };
}

export default function CitiesIndex({ cities, states, filters }: Props) {
    const [search, setSearch] = useState(filters.search || '');

    const applyFilters = (newFilters: Record<string, string>) => {
        const params = { ...filters, ...newFilters };
        // Remove empty filters
        Object.keys(params).forEach(key => {
            if (!params[key] || params[key] === 'all') delete params[key];
        });
        router.get('/cities', params, { preserveState: true });
    };

    const handleSearch = (e: React.FormEvent) => {
        e.preventDefault();
        applyFilters({ search });
    };

    const tierLabel = (tier: string) => {
        switch (tier) {
            case 'tier_1': return 'Metro';
            case 'tier_2': return 'Tier 2';
            case 'tier_3': return 'Tier 3';
            default: return tier;
        }
    };

    const tierColor = (tier: string) => {
        switch (tier) {
            case 'tier_1': return 'bg-blue-50 text-blue-700 border-blue-200';
            case 'tier_2': return 'bg-purple-50 text-purple-700 border-purple-200';
            case 'tier_3': return 'bg-green-50 text-green-700 border-green-200';
            default: return '';
        }
    };

    const indexColor = (index: number) => {
        if (index >= 80) return 'text-red-600 bg-red-50';
        if (index >= 60) return 'text-orange-600 bg-orange-50';
        if (index >= 40) return 'text-yellow-600 bg-yellow-50';
        return 'text-green-600 bg-green-50';
    };

    const formatPopulation = (pop: number) => {
        if (pop >= 10000000) return `${(pop / 10000000).toFixed(1)} Cr`;
        if (pop >= 100000) return `${(pop / 100000).toFixed(1)} L`;
        return pop.toLocaleString('en-IN');
    };

    return (
        <AppLayout>
            <Head title="Explore Cities" />

            <div className="container mx-auto px-4 py-8">
                {/* Header */}
                <div className="mb-8">
                    <h1 className="text-3xl font-bold mb-2">Explore Cities</h1>
                    <p className="text-muted-foreground">
                        Browse and filter cities to find cost of living information.
                        {filters.state && (
                            <span> Showing cities in <strong>{states.find(s => s.slug === filters.state)?.name}</strong></span>
                        )}
                    </p>
                </div>

                {/* Filters */}
                <div className="flex flex-col md:flex-row gap-4 mb-8">
                    <form onSubmit={handleSearch} className="flex-1 relative">
                        <Search className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                        <Input
                            placeholder="Search cities..."
                            className="pl-10"
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                        />
                    </form>

                    <Select
                        value={filters.state || 'all'}
                        onValueChange={(val) => applyFilters({ state: val })}
                    >
                        <SelectTrigger className="w-full md:w-48">
                            <SelectValue placeholder="All States" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="all">All States</SelectItem>
                            {states.map((state) => (
                                <SelectItem key={state.id} value={state.slug}>
                                    {state.name}
                                </SelectItem>
                            ))}
                        </SelectContent>
                    </Select>

                    <Select
                        value={filters.tier || 'all'}
                        onValueChange={(val) => applyFilters({ tier: val })}
                    >
                        <SelectTrigger className="w-full md:w-40">
                            <SelectValue placeholder="All Tiers" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="all">All Tiers</SelectItem>
                            <SelectItem value="tier_1">Metro (Tier 1)</SelectItem>
                            <SelectItem value="tier_2">Tier 2</SelectItem>
                            <SelectItem value="tier_3">Tier 3</SelectItem>
                        </SelectContent>
                    </Select>

                    <Button
                        variant="outline"
                        onClick={() => applyFilters({
                            sort: 'index',
                            direction: filters.direction === 'desc' ? 'asc' : 'desc'
                        })}
                        className="flex items-center gap-2"
                    >
                        <ArrowUpDown className="h-4 w-4" />
                        Sort by Cost
                    </Button>
                </div>

                {/* Results Count */}
                <div className="mb-4 text-sm text-muted-foreground">
                    Showing {cities.length} {cities.length === 1 ? 'city' : 'cities'}
                </div>

                {/* Cities Grid */}
                {cities.length === 0 ? (
                    <div className="text-center py-16">
                        <MapPin className="h-12 w-12 text-muted-foreground/30 mx-auto mb-4" />
                        <h3 className="text-lg font-medium mb-2">No cities found</h3>
                        <p className="text-muted-foreground mb-4">Try adjusting your filters or search query.</p>
                        <Button variant="outline" onClick={() => router.get('/cities')}>
                            Clear Filters
                        </Button>
                    </div>
                ) : (
                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        {cities.map((city) => (
                            <Link key={city.id} href={`/cities/${city.slug}`}>
                                <Card className="hover:shadow-lg transition-all hover:-translate-y-1 h-full">
                                    <CardHeader className="pb-3">
                                        <div className="flex items-start justify-between">
                                            <div>
                                                <CardTitle className="text-xl mb-1">{city.name}</CardTitle>
                                                <div className="flex items-center gap-2 text-sm text-muted-foreground">
                                                    <MapPin className="h-3.5 w-3.5" />
                                                    {city.state.name}
                                                </div>
                                            </div>
                                            <div className={`flex items-center gap-1 px-3 py-1.5 rounded-lg text-sm font-bold ${indexColor(city.overall_index)}`}>
                                                <TrendingUp className="h-3.5 w-3.5" />
                                                {city.overall_index}
                                            </div>
                                        </div>
                                    </CardHeader>
                                    <CardContent>
                                        <p className="text-sm text-muted-foreground mb-4 line-clamp-2">
                                            {city.description}
                                        </p>
                                        <div className="flex items-center justify-between">
                                            <div className="flex items-center gap-3">
                                                <Badge variant="outline" className={tierColor(city.tier)}>
                                                    {tierLabel(city.tier)}
                                                </Badge>
                                                {city.population && (
                                                    <span className="text-xs text-muted-foreground flex items-center gap-1">
                                                        <Users className="h-3 w-3" />
                                                        {formatPopulation(city.population)}
                                                    </span>
                                                )}
                                            </div>
                                            <span className="text-xs text-orange-500 font-medium flex items-center gap-1">
                                                Details <ArrowRight className="h-3 w-3" />
                                            </span>
                                        </div>

                                        {/* Cost Index Bar */}
                                        <div className="mt-4">
                                            <div className="h-2 bg-muted rounded-full overflow-hidden">
                                                <div
                                                    className="h-full rounded-full"
                                                    style={{
                                                        width: `${city.overall_index}%`,
                                                        backgroundColor: city.overall_index >= 80 ? '#dc2626' :
                                                            city.overall_index >= 60 ? '#f97316' :
                                                            city.overall_index >= 40 ? '#eab308' : '#22c55e'
                                                    }}
                                                />
                                            </div>
                                        </div>
                                    </CardContent>
                                </Card>
                            </Link>
                        ))}
                    </div>
                )}
            </div>
        </AppLayout>
    );
}
