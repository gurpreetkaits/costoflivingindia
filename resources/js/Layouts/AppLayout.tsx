import { Link, usePage } from '@inertiajs/react';
import { ReactNode, useState } from 'react';
import { Button } from '@/components/ui/button';
import { Sheet, SheetContent, SheetTrigger } from '@/components/ui/sheet';
import { Menu, MapPin, IndianRupee, Search } from 'lucide-react';

interface Props {
    children: ReactNode;
}

export default function AppLayout({ children }: Props) {
    const { url } = usePage();
    const [mobileOpen, setMobileOpen] = useState(false);

    const navLinks = [
        { href: '/', label: 'Home' },
        { href: '/cities', label: 'Explore Cities' },
        { href: '/compare', label: 'Compare' },
        { href: '/contribute', label: 'Contribute' },
    ];

    const isActive = (href: string) => {
        if (href === '/') return url === '/';
        return url.startsWith(href);
    };

    return (
        <div className="min-h-screen bg-background">
            {/* Navbar */}
            <header className="sticky top-0 z-50 w-full border-b bg-background/95 backdrop-blur supports-[backdrop-filter]:bg-background/60">
                <div className="container mx-auto flex h-16 items-center justify-between px-4">
                    <Link href="/" className="flex items-center gap-2">
                        <div className="flex h-9 w-9 items-center justify-center rounded-lg bg-orange-500 text-white">
                            <IndianRupee className="h-5 w-5" />
                        </div>
                        <div className="flex flex-col">
                            <span className="text-lg font-bold leading-tight">CostOfLiving</span>
                            <span className="text-xs text-muted-foreground leading-tight">.in</span>
                        </div>
                    </Link>

                    {/* Desktop Nav */}
                    <nav className="hidden md:flex items-center gap-1">
                        {navLinks.map((link) => (
                            <Link
                                key={link.href}
                                href={link.href}
                                className={`px-4 py-2 rounded-md text-sm font-medium transition-colors ${
                                    isActive(link.href)
                                        ? 'bg-orange-50 text-orange-600'
                                        : 'text-muted-foreground hover:text-foreground hover:bg-accent'
                                }`}
                            >
                                {link.label}
                            </Link>
                        ))}
                    </nav>

                    {/* Mobile Nav */}
                    <Sheet open={mobileOpen} onOpenChange={setMobileOpen}>
                        <SheetTrigger asChild className="md:hidden">
                            <Button variant="ghost" size="icon">
                                <Menu className="h-5 w-5" />
                            </Button>
                        </SheetTrigger>
                        <SheetContent side="right" className="w-72">
                            <div className="flex flex-col gap-2 mt-8">
                                {navLinks.map((link) => (
                                    <Link
                                        key={link.href}
                                        href={link.href}
                                        onClick={() => setMobileOpen(false)}
                                        className={`px-4 py-3 rounded-lg text-sm font-medium transition-colors ${
                                            isActive(link.href)
                                                ? 'bg-orange-50 text-orange-600'
                                                : 'text-muted-foreground hover:text-foreground hover:bg-accent'
                                        }`}
                                    >
                                        {link.label}
                                    </Link>
                                ))}
                            </div>
                        </SheetContent>
                    </Sheet>
                </div>
            </header>

            {/* Main Content */}
            <main>{children}</main>

            {/* Footer */}
            <footer className="border-t bg-muted/30 mt-16">
                <div className="container mx-auto px-4 py-12">
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div>
                            <div className="flex items-center gap-2 mb-3">
                                <div className="flex h-8 w-8 items-center justify-center rounded-lg bg-orange-500 text-white">
                                    <IndianRupee className="h-4 w-4" />
                                </div>
                                <span className="font-bold">CostOfLiving.in</span>
                            </div>
                            <p className="text-sm text-muted-foreground">
                                Helping travelers and movers understand the real cost of living across Indian cities with verified data and sources.
                            </p>
                        </div>
                        <div>
                            <h4 className="font-semibold mb-3">Quick Links</h4>
                            <div className="flex flex-col gap-2">
                                {navLinks.map((link) => (
                                    <Link key={link.href} href={link.href} className="text-sm text-muted-foreground hover:text-foreground">
                                        {link.label}
                                    </Link>
                                ))}
                            </div>
                        </div>
                        <div>
                            <h4 className="font-semibold mb-3">Data Sources</h4>
                            <p className="text-sm text-muted-foreground">
                                Our data is collected from Numbeo, MagicBricks, Government portals, Zomato, Practo, and local market surveys. All prices are verified and updated regularly.
                            </p>
                        </div>
                    </div>
                    <div className="mt-8 pt-6 border-t text-center text-sm text-muted-foreground">
                        &copy; {new Date().getFullYear()} CostOfLiving.in - All data is approximate and for reference purposes.
                    </div>
                </div>
            </footer>
        </div>
    );
}
