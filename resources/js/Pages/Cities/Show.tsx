import AppLayout from '@/Layouts/AppLayout';
import { Head, Link } from '@inertiajs/react';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { Separator } from '@/components/ui/separator';
import { Tooltip, TooltipContent, TooltipProvider, TooltipTrigger } from '@/components/ui/tooltip';
import {
    MapPin, TrendingUp, ArrowRight, IndianRupee, Users, ExternalLink,
    Home as HomeIcon, Utensils, Car, Zap, HeartPulse,
    GraduationCap, Film, Shirt, Wifi, Coffee, Info, ArrowLeft, Scale, Flag, Plus
} from 'lucide-react';
import { router } from '@inertiajs/react';

const iconMap: Record<string, any> = {
    home: HomeIcon, utensils: Utensils, car: Car, zap: Zap,
    'heart-pulse': HeartPulse, 'graduation-cap': GraduationCap,
    film: Film, shirt: Shirt, wifi: Wifi, coffee: Coffee,
};

interface CostSource {
    id: number;
    source_name: string;
    source_url: string | null;
    source_type: string;
    collected_at: string;
}

interface CostItem {
    id: number;
    item_name: string;
    description: string | null;
    price_min: string;
    price_max: string;
    price_avg: string;
    unit: string;
    cost_category_id: number;
    category: { id: number; name: string; slug: string; icon: string; color: string };
    sources: CostSource[];
}

interface Category {
    id: number;
    name: string;
    slug: string;
    icon: string;
    color: string;
}

interface City {
    id: number;
    name: string;
    slug: string;
    tier: string;
    overall_index: number;
    population: number;
    description: string;
    latitude: string;
    longitude: string;
    state: { id: number; name: string; slug: string };
    cost_items: CostItem[];
}

interface BudgetEstimate {
    housing: number;
    food: number;
    transport: number;
    utilities: number;
    internet: number;
    dining: number;
    total: number;
}

interface ContributionPrice {
    id: number;
    category_label: string;
    amount: string;
    unit: string;
}

interface Contribution {
    id: number;
    contributor_name: string | null;
    description: string | null;
    tips: string | null;
    created_at: string;
    prices: ContributionPrice[];
}

interface Props {
    city: City;
    categories: Category[];
    costsByCategory: Record<number, CostItem[]>;
    budgetEstimate: BudgetEstimate;
    nearbyCities: City[];
    contributions: Contribution[];
}

export default function CityShow({ city, categories, costsByCategory, budgetEstimate, nearbyCities, contributions }: Props) {
    const tierLabel = (tier: string) => {
        switch (tier) {
            case 'tier_1': return 'Metro City';
            case 'tier_2': return 'Tier 2 City';
            case 'tier_3': return 'Tier 3 City';
            default: return tier;
        }
    };

    const formatPrice = (price: string | number) => {
        const num = typeof price === 'string' ? parseFloat(price) : price;
        return new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR', maximumFractionDigits: 0 }).format(num);
    };

    const formatPopulation = (pop: number) => {
        if (pop >= 10000000) return `${(pop / 10000000).toFixed(1)} Crore`;
        if (pop >= 100000) return `${(pop / 100000).toFixed(1)} Lakh`;
        return pop.toLocaleString('en-IN');
    };

    const sourceTypeLabel = (type: string) => {
        switch (type) {
            case 'government': return 'Govt. Source';
            case 'website': return 'Website';
            case 'survey': return 'Market Survey';
            case 'aggregator': return 'Aggregator';
            default: return type;
        }
    };

    const sourceTypeBadgeColor = (type: string) => {
        switch (type) {
            case 'government': return 'bg-green-50 text-green-700 border-green-200';
            case 'website': return 'bg-blue-50 text-blue-700 border-blue-200';
            case 'survey': return 'bg-yellow-50 text-yellow-700 border-yellow-200';
            case 'aggregator': return 'bg-purple-50 text-purple-700 border-purple-200';
            default: return '';
        }
    };

    const budgetCategories = [
        { key: 'housing', label: 'Housing', color: '#6366f1' },
        { key: 'food', label: 'Food & Groceries', color: '#f97316' },
        { key: 'transport', label: 'Transport', color: '#22c55e' },
        { key: 'utilities', label: 'Utilities', color: '#eab308' },
        { key: 'internet', label: 'Internet & Phone', color: '#0ea5e9' },
        { key: 'dining', label: 'Dining Out', color: '#a855f7' },
    ];

    // Get categories that have data
    const categoriesWithData = categories.filter(cat => costsByCategory[cat.id]?.length > 0);

    return (
        <AppLayout>
            <Head title={`${city.name} - Cost of Living`} />

            <TooltipProvider>
                {/* Hero / City Header */}
                <section className="bg-gradient-to-br from-orange-50 via-white to-green-50 border-b">
                    <div className="container mx-auto px-4 py-8">
                        <Link href="/cities" className="inline-flex items-center gap-1 text-sm text-muted-foreground hover:text-foreground mb-4">
                            <ArrowLeft className="h-4 w-4" /> Back to Cities
                        </Link>

                        <div className="flex flex-col md:flex-row md:items-start md:justify-between gap-6">
                            <div>
                                <div className="flex items-center gap-3 mb-2">
                                    <h1 className="text-3xl md:text-4xl font-bold">{city.name}</h1>
                                    <Badge variant="secondary">{tierLabel(city.tier)}</Badge>
                                </div>
                                <div className="flex items-center gap-2 text-muted-foreground mb-4">
                                    <MapPin className="h-4 w-4" />
                                    <span>{city.state.name}, India</span>
                                    {city.population > 0 && (
                                        <>
                                            <span className="text-muted-foreground/30">|</span>
                                            <Users className="h-4 w-4" />
                                            <span>Population: {formatPopulation(city.population)}</span>
                                        </>
                                    )}
                                </div>
                                <p className="text-muted-foreground max-w-2xl">{city.description}</p>
                            </div>

                            {/* Cost Index Card */}
                            <Card className="md:min-w-[200px]">
                                <CardContent className="pt-6 text-center">
                                    <div className="text-sm text-muted-foreground mb-1">Cost Index</div>
                                    <div className="text-5xl font-bold mb-2" style={{
                                        color: city.overall_index >= 80 ? '#dc2626' :
                                            city.overall_index >= 60 ? '#f97316' :
                                            city.overall_index >= 40 ? '#eab308' : '#22c55e'
                                    }}>
                                        {city.overall_index}
                                    </div>
                                    <div className="text-sm text-muted-foreground">out of 100</div>
                                    <div className="mt-3 h-2 bg-muted rounded-full overflow-hidden">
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
                                    <div className="text-xs text-muted-foreground mt-2">
                                        {city.overall_index >= 80 ? 'Very Expensive' :
                                         city.overall_index >= 60 ? 'Expensive' :
                                         city.overall_index >= 40 ? 'Moderate' : 'Affordable'}
                                    </div>
                                </CardContent>
                            </Card>
                        </div>

                        {/* Quick Action */}
                        <div className="mt-6">
                            <Link href={`/compare?city1=${city.slug}`}>
                                <Button variant="outline" size="sm">
                                    <Scale className="h-4 w-4 mr-2" />
                                    Compare with another city
                                </Button>
                            </Link>
                        </div>
                    </div>
                </section>

                {/* Monthly Budget Estimate */}
                <section className="container mx-auto px-4 py-8">
                    <Card>
                        <CardHeader>
                            <CardTitle className="flex items-center gap-2">
                                <IndianRupee className="h-5 w-5 text-orange-500" />
                                Estimated Monthly Budget (Single Person)
                            </CardTitle>
                        </CardHeader>
                        <CardContent>
                            <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-7 gap-4 mb-6">
                                {budgetCategories.map((cat) => {
                                    const value = budgetEstimate[cat.key as keyof BudgetEstimate];
                                    return (
                                        <div key={cat.key} className="text-center p-3 rounded-lg bg-muted/50">
                                            <div className="text-xs text-muted-foreground mb-1">{cat.label}</div>
                                            <div className="text-lg font-bold" style={{ color: cat.color }}>
                                                {formatPrice(value)}
                                            </div>
                                        </div>
                                    );
                                })}
                                <div className="text-center p-3 rounded-lg bg-orange-50 border-2 border-orange-200">
                                    <div className="text-xs text-orange-600 mb-1 font-medium">Total</div>
                                    <div className="text-lg font-bold text-orange-600">
                                        {formatPrice(budgetEstimate.total)}
                                    </div>
                                </div>
                            </div>

                            {/* Visual Bar */}
                            <div className="h-8 rounded-lg overflow-hidden flex">
                                {budgetCategories.map((cat) => {
                                    const value = budgetEstimate[cat.key as keyof BudgetEstimate];
                                    const percent = budgetEstimate.total > 0 ? (value / budgetEstimate.total) * 100 : 0;
                                    if (percent === 0) return null;
                                    return (
                                        <Tooltip key={cat.key}>
                                            <TooltipTrigger asChild>
                                                <div
                                                    className="h-full transition-all hover:opacity-80 cursor-pointer"
                                                    style={{ width: `${percent}%`, backgroundColor: cat.color }}
                                                />
                                            </TooltipTrigger>
                                            <TooltipContent>
                                                <p>{cat.label}: {formatPrice(value)} ({percent.toFixed(0)}%)</p>
                                            </TooltipContent>
                                        </Tooltip>
                                    );
                                })}
                            </div>
                            <div className="flex flex-wrap gap-4 mt-3">
                                {budgetCategories.map((cat) => (
                                    <div key={cat.key} className="flex items-center gap-1.5 text-xs text-muted-foreground">
                                        <div className="w-3 h-3 rounded-sm" style={{ backgroundColor: cat.color }} />
                                        {cat.label}
                                    </div>
                                ))}
                            </div>

                            <p className="text-xs text-muted-foreground mt-4">
                                * This is an approximate estimate based on average prices. Actual costs may vary based on lifestyle and location within the city.
                            </p>
                        </CardContent>
                    </Card>
                </section>

                {/* Detailed Cost Breakdown */}
                <section className="container mx-auto px-4 py-8">
                    <h2 className="text-2xl font-bold mb-6">Detailed Cost Breakdown</h2>

                    <Tabs defaultValue={categoriesWithData[0]?.slug} className="w-full">
                        <TabsList className="flex flex-wrap h-auto gap-2 bg-transparent p-0 mb-6">
                            {categoriesWithData.map((category) => {
                                const Icon = iconMap[category.icon] || HomeIcon;
                                return (
                                    <TabsTrigger
                                        key={category.slug}
                                        value={category.slug}
                                        className="data-[state=active]:bg-orange-50 data-[state=active]:text-orange-600 data-[state=active]:border-orange-200 border rounded-lg px-4 py-2 gap-2"
                                    >
                                        <Icon className="h-4 w-4" />
                                        <span className="hidden sm:inline">{category.name}</span>
                                    </TabsTrigger>
                                );
                            })}
                        </TabsList>

                        {categoriesWithData.map((category) => {
                            const items = costsByCategory[category.id] || [];
                            return (
                                <TabsContent key={category.slug} value={category.slug}>
                                    <Card>
                                        <CardHeader>
                                            <CardTitle className="flex items-center gap-2">
                                                {(() => {
                                                    const Icon = iconMap[category.icon] || HomeIcon;
                                                    return <Icon className="h-5 w-5" style={{ color: category.color }} />;
                                                })()}
                                                {category.name} in {city.name}
                                            </CardTitle>
                                        </CardHeader>
                                        <CardContent>
                                            <div className="overflow-x-auto">
                                                <Table>
                                                    <TableHeader>
                                                        <TableRow>
                                                            <TableHead className="min-w-[200px]">Item</TableHead>
                                                            <TableHead className="text-right">Min</TableHead>
                                                            <TableHead className="text-right">Average</TableHead>
                                                            <TableHead className="text-right">Max</TableHead>
                                                            <TableHead>Unit</TableHead>
                                                            <TableHead>Source</TableHead>
                                                        </TableRow>
                                                    </TableHeader>
                                                    <TableBody>
                                                        {items.map((item: CostItem) => (
                                                            <TableRow key={item.id}>
                                                                <TableCell>
                                                                    <div>
                                                                        <div className="font-medium">{item.item_name}</div>
                                                                        {item.description && (
                                                                            <div className="text-xs text-muted-foreground mt-0.5">
                                                                                {item.description}
                                                                            </div>
                                                                        )}
                                                                    </div>
                                                                </TableCell>
                                                                <TableCell className="text-right text-green-600 font-medium">
                                                                    {formatPrice(item.price_min)}
                                                                </TableCell>
                                                                <TableCell className="text-right font-bold text-orange-600">
                                                                    {formatPrice(item.price_avg)}
                                                                </TableCell>
                                                                <TableCell className="text-right text-red-600 font-medium">
                                                                    {formatPrice(item.price_max)}
                                                                </TableCell>
                                                                <TableCell>
                                                                    <Badge variant="secondary" className="text-xs whitespace-nowrap">
                                                                        {item.unit}
                                                                    </Badge>
                                                                </TableCell>
                                                                <TableCell>
                                                                    {item.sources.map((source) => (
                                                                        <div key={source.id} className="flex items-center gap-1.5">
                                                                            <Badge
                                                                                variant="outline"
                                                                                className={`text-[10px] ${sourceTypeBadgeColor(source.source_type)}`}
                                                                            >
                                                                                {sourceTypeLabel(source.source_type)}
                                                                            </Badge>
                                                                            <span className="text-xs text-muted-foreground">
                                                                                {source.source_name}
                                                                            </span>
                                                                            {source.source_url && (
                                                                                <a
                                                                                    href={source.source_url}
                                                                                    target="_blank"
                                                                                    rel="noopener noreferrer"
                                                                                    className="text-blue-500 hover:text-blue-700"
                                                                                >
                                                                                    <ExternalLink className="h-3 w-3" />
                                                                                </a>
                                                                            )}
                                                                        </div>
                                                                    ))}
                                                                </TableCell>
                                                            </TableRow>
                                                        ))}
                                                    </TableBody>
                                                </Table>
                                            </div>
                                        </CardContent>
                                    </Card>
                                </TabsContent>
                            );
                        })}
                    </Tabs>
                </section>

                {/* Community Contributions */}
                <section className="container mx-auto px-4 py-8">
                    <div className="flex items-center justify-between mb-6">
                        <h2 className="text-2xl font-bold">Community Contributions</h2>
                        <Link href={`/contribute?city=${city.slug}`}>
                            <Button variant="outline" size="sm">
                                <Plus className="h-4 w-4 mr-2" />
                                Add yours
                            </Button>
                        </Link>
                    </div>

                    {contributions.length === 0 ? (
                        <Card>
                            <CardContent className="py-10 text-center">
                                <p className="text-muted-foreground mb-3">
                                    No community contributions yet for {city.name}.
                                </p>
                                <Link href={`/contribute?city=${city.slug}`}>
                                    <Button variant="outline" size="sm">
                                        Be the first to share what it costs to live here
                                    </Button>
                                </Link>
                            </CardContent>
                        </Card>
                    ) : (
                        <div className="space-y-4">
                            {contributions.map((contribution) => (
                                <Card key={contribution.id}>
                                    <CardContent className="pt-6">
                                        <div className="flex items-start justify-between mb-3">
                                            <div>
                                                <span className="font-medium text-sm">
                                                    {contribution.contributor_name || 'Anonymous'}
                                                </span>
                                                <span className="text-xs text-muted-foreground ml-2">
                                                    {new Date(contribution.created_at).toLocaleDateString('en-IN', {
                                                        year: 'numeric',
                                                        month: 'short',
                                                        day: 'numeric',
                                                    })}
                                                </span>
                                            </div>
                                            <button
                                                type="button"
                                                className="text-muted-foreground hover:text-red-500 transition-colors p-1"
                                                title="Flag this contribution"
                                                onClick={() => {
                                                    router.post(`/contributions/${contribution.id}/flag`, {}, {
                                                        preserveScroll: true,
                                                    });
                                                }}
                                            >
                                                <Flag className="h-3.5 w-3.5" />
                                            </button>
                                        </div>

                                        {contribution.description && (
                                            <p className="text-sm text-neutral-700 mb-2">{contribution.description}</p>
                                        )}
                                        {contribution.tips && (
                                            <p className="text-sm text-neutral-500 italic mb-3">
                                                Tip: {contribution.tips}
                                            </p>
                                        )}

                                        {contribution.prices.length > 0 && (
                                            <div className="flex flex-wrap gap-2 mt-2">
                                                {contribution.prices.map((price) => (
                                                    <Badge key={price.id} variant="secondary" className="text-xs">
                                                        {price.category_label}: ₹{parseFloat(price.amount).toLocaleString('en-IN')}/{price.unit.replace('per ', '')}
                                                    </Badge>
                                                ))}
                                            </div>
                                        )}
                                    </CardContent>
                                </Card>
                            ))}
                        </div>
                    )}
                </section>

                {/* Nearby Cities */}
                {nearbyCities.length > 0 && (
                    <section className="container mx-auto px-4 py-8">
                        <h2 className="text-2xl font-bold mb-6">Other Cities in {city.state.name}</h2>
                        <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                            {nearbyCities.map((nearbyCity) => (
                                <Link key={nearbyCity.id} href={`/cities/${nearbyCity.slug}`}>
                                    <Card className="hover:shadow-md transition-all hover:-translate-y-0.5">
                                        <CardContent className="pt-6">
                                            <div className="flex items-center justify-between">
                                                <div>
                                                    <div className="font-semibold">{nearbyCity.name}</div>
                                                    <div className="text-sm text-muted-foreground">
                                                        Cost Index: {nearbyCity.overall_index}
                                                    </div>
                                                </div>
                                                <ArrowRight className="h-4 w-4 text-muted-foreground" />
                                            </div>
                                        </CardContent>
                                    </Card>
                                </Link>
                            ))}
                        </div>
                    </section>
                )}
            </TooltipProvider>
        </AppLayout>
    );
}
