import AppLayout from '@/Layouts/AppLayout';
import { Head, router } from '@inertiajs/react';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import {
    MapPin, ArrowRight, IndianRupee, Scale, TrendingDown, TrendingUp, Minus,
    Home as HomeIcon, Utensils, Car, Zap, HeartPulse,
    GraduationCap, Film, Shirt, Wifi, Coffee,
} from 'lucide-react';
import { useState } from 'react';

const iconMap: Record<string, any> = {
    home: HomeIcon, utensils: Utensils, car: Car, zap: Zap,
    'heart-pulse': HeartPulse, 'graduation-cap': GraduationCap,
    film: Film, shirt: Shirt, wifi: Wifi, coffee: Coffee,
};

interface City {
    id: number;
    name: string;
    slug: string;
    tier: string;
    overall_index: number;
    state: { name: string };
}

interface Category {
    id: number;
    name: string;
    slug: string;
    icon: string;
    color: string;
}

interface ComparisonItem {
    name: string;
    unit: string;
    city1_avg: string;
    city1_min: string;
    city1_max: string;
    city2_avg: string;
    city2_min: string;
    city2_max: string;
    diff_percent: number;
}

interface CategoryComparison {
    category: Category;
    items: ComparisonItem[];
}

interface Props {
    allCities: City[];
    categories: Category[];
    city1: City | null;
    city2: City | null;
    comparison: CategoryComparison[] | null;
    selectedCity1?: string;
    selectedCity2?: string;
}

export default function Compare({ allCities, categories, city1, city2, comparison, selectedCity1, selectedCity2 }: Props) {
    const [sel1, setSel1] = useState(selectedCity1 || '');
    const [sel2, setSel2] = useState(selectedCity2 || '');

    const handleCompare = () => {
        if (sel1 && sel2) {
            router.get('/compare', { city1: sel1, city2: sel2 });
        }
    };

    const formatPrice = (price: string | number) => {
        const num = typeof price === 'string' ? parseFloat(price) : price;
        return new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR', maximumFractionDigits: 0 }).format(num);
    };

    const DiffBadge = ({ diff }: { diff: number }) => {
        if (Math.abs(diff) < 1) {
            return (
                <Badge variant="outline" className="text-gray-500">
                    <Minus className="h-3 w-3 mr-1" /> Same
                </Badge>
            );
        }

        if (diff > 0) {
            return (
                <Badge variant="outline" className="text-red-600 bg-red-50 border-red-200">
                    <TrendingUp className="h-3 w-3 mr-1" /> +{diff}%
                </Badge>
            );
        }

        return (
            <Badge variant="outline" className="text-green-600 bg-green-50 border-green-200">
                <TrendingDown className="h-3 w-3 mr-1" /> {diff}%
            </Badge>
        );
    };

    return (
        <AppLayout>
            <Head title="Compare Cities" />

            <div className="container mx-auto px-4 py-8">
                {/* Header */}
                <div className="text-center mb-8">
                    <div className="flex items-center justify-center gap-2 mb-3">
                        <Scale className="h-8 w-8 text-orange-500" />
                    </div>
                    <h1 className="text-3xl font-bold mb-2">Compare Cities</h1>
                    <p className="text-muted-foreground max-w-xl mx-auto">
                        See a side-by-side comparison of cost of living between two cities. Find out how much more or less you'd spend.
                    </p>
                </div>

                {/* City Selectors */}
                <Card className="mb-8">
                    <CardContent className="pt-6">
                        <div className="flex flex-col md:flex-row items-center gap-4">
                            <div className="flex-1 w-full">
                                <label className="text-sm font-medium mb-2 block">City 1</label>
                                <Select value={sel1} onValueChange={setSel1}>
                                    <SelectTrigger>
                                        <SelectValue placeholder="Select first city" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        {allCities.map((city) => (
                                            <SelectItem key={city.slug} value={city.slug} disabled={city.slug === sel2}>
                                                {city.name}, {city.state.name}
                                            </SelectItem>
                                        ))}
                                    </SelectContent>
                                </Select>
                            </div>

                            <div className="flex items-center justify-center w-12 h-12 rounded-full bg-orange-100 text-orange-600 shrink-0 mt-4 md:mt-6">
                                VS
                            </div>

                            <div className="flex-1 w-full">
                                <label className="text-sm font-medium mb-2 block">City 2</label>
                                <Select value={sel2} onValueChange={setSel2}>
                                    <SelectTrigger>
                                        <SelectValue placeholder="Select second city" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        {allCities.map((city) => (
                                            <SelectItem key={city.slug} value={city.slug} disabled={city.slug === sel1}>
                                                {city.name}, {city.state.name}
                                            </SelectItem>
                                        ))}
                                    </SelectContent>
                                </Select>
                            </div>

                            <div className="shrink-0 mt-4 md:mt-6">
                                <Button
                                    onClick={handleCompare}
                                    disabled={!sel1 || !sel2}
                                    className="bg-orange-500 hover:bg-orange-600"
                                >
                                    Compare <ArrowRight className="ml-2 h-4 w-4" />
                                </Button>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                {/* Comparison Results */}
                {city1 && city2 && comparison && (
                    <>
                        {/* Overview Cards */}
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                            {[city1, city2].map((city, idx) => (
                                <Card key={city.id} className={idx === 0 ? 'border-blue-200' : 'border-purple-200'}>
                                    <CardContent className="pt-6">
                                        <div className="flex items-start justify-between">
                                            <div>
                                                <h3 className="text-xl font-bold">{city.name}</h3>
                                                <div className="flex items-center gap-1 text-sm text-muted-foreground">
                                                    <MapPin className="h-3.5 w-3.5" />
                                                    {city.state.name}
                                                </div>
                                            </div>
                                            <div className="text-center">
                                                <div className="text-3xl font-bold" style={{
                                                    color: city.overall_index >= 80 ? '#dc2626' :
                                                        city.overall_index >= 60 ? '#f97316' :
                                                        city.overall_index >= 40 ? '#eab308' : '#22c55e'
                                                }}>
                                                    {city.overall_index}
                                                </div>
                                                <div className="text-xs text-muted-foreground">Cost Index</div>
                                            </div>
                                        </div>
                                    </CardContent>
                                </Card>
                            ))}
                        </div>

                        {/* Index Comparison Summary */}
                        {(() => {
                            const diff = city2.overall_index - city1.overall_index;
                            const cheaper = diff > 0 ? city1.name : city2.name;
                            const pricier = diff > 0 ? city2.name : city1.name;
                            const absDiff = Math.abs(diff);

                            return (
                                <Card className="mb-8 bg-gradient-to-r from-orange-50 to-white border-orange-200">
                                    <CardContent className="pt-6 text-center">
                                        <IndianRupee className="h-8 w-8 text-orange-500 mx-auto mb-2" />
                                        <h3 className="text-lg font-bold mb-1">
                                            {absDiff === 0 ? (
                                                'Both cities have similar cost of living!'
                                            ) : (
                                                <>
                                                    <span className="text-green-600">{cheaper}</span> is{' '}
                                                    <span className="text-orange-600">{absDiff} points cheaper</span>{' '}
                                                    than <span className="text-red-600">{pricier}</span>
                                                </>
                                            )}
                                        </h3>
                                        <p className="text-sm text-muted-foreground">
                                            Based on the overall cost index (0 = cheapest, 100 = most expensive)
                                        </p>
                                    </CardContent>
                                </Card>
                            );
                        })()}

                        {/* Category-wise Comparison */}
                        {comparison.map((catComp) => {
                            const Icon = iconMap[catComp.category.icon] || HomeIcon;
                            return (
                                <Card key={catComp.category.id} className="mb-6">
                                    <CardHeader>
                                        <CardTitle className="flex items-center gap-2 text-lg">
                                            <Icon className="h-5 w-5" style={{ color: catComp.category.color }} />
                                            {catComp.category.name}
                                        </CardTitle>
                                    </CardHeader>
                                    <CardContent>
                                        <div className="overflow-x-auto">
                                            <Table>
                                                <TableHeader>
                                                    <TableRow>
                                                        <TableHead className="min-w-[180px]">Item</TableHead>
                                                        <TableHead className="text-right text-blue-600">{city1.name}</TableHead>
                                                        <TableHead className="text-right text-purple-600">{city2.name}</TableHead>
                                                        <TableHead className="text-center">Difference</TableHead>
                                                        <TableHead>Unit</TableHead>
                                                    </TableRow>
                                                </TableHeader>
                                                <TableBody>
                                                    {catComp.items.map((item, idx) => (
                                                        <TableRow key={idx}>
                                                            <TableCell className="font-medium">{item.name}</TableCell>
                                                            <TableCell className="text-right">
                                                                <div className="font-bold">{formatPrice(item.city1_avg)}</div>
                                                                <div className="text-xs text-muted-foreground">
                                                                    {formatPrice(item.city1_min)} - {formatPrice(item.city1_max)}
                                                                </div>
                                                            </TableCell>
                                                            <TableCell className="text-right">
                                                                <div className="font-bold">{formatPrice(item.city2_avg)}</div>
                                                                <div className="text-xs text-muted-foreground">
                                                                    {formatPrice(item.city2_min)} - {formatPrice(item.city2_max)}
                                                                </div>
                                                            </TableCell>
                                                            <TableCell className="text-center">
                                                                <DiffBadge diff={item.diff_percent} />
                                                            </TableCell>
                                                            <TableCell>
                                                                <Badge variant="secondary" className="text-xs">
                                                                    {item.unit}
                                                                </Badge>
                                                            </TableCell>
                                                        </TableRow>
                                                    ))}
                                                </TableBody>
                                            </Table>
                                        </div>
                                    </CardContent>
                                </Card>
                            );
                        })}
                    </>
                )}

                {/* No Comparison Yet */}
                {!comparison && (
                    <div className="text-center py-16">
                        <Scale className="h-16 w-16 text-muted-foreground/20 mx-auto mb-4" />
                        <h3 className="text-lg font-medium mb-2">Select two cities to compare</h3>
                        <p className="text-muted-foreground">
                            Choose cities from the dropdowns above to see a detailed cost comparison.
                        </p>
                    </div>
                )}
            </div>
        </AppLayout>
    );
}
