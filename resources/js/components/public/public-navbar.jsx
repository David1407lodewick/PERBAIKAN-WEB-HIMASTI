import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from "@/components/ui/dropdown-menu";
import { Sheet, SheetContent, SheetHeader, SheetTitle, SheetTrigger } from "@/components/ui/sheet";
import BrandLogo from "@/components/public/brand-logo";
import { Button } from "@/components/ui/button";
import { cn } from "@/lib/utils";
import { Link, usePage } from "@inertiajs/react";
import { ChevronDown, Menu } from "lucide-react";
import { useEffect, useMemo, useState } from "react";
import { route } from "ziggy-js";

const navItems = [
    { label: "Beranda", href: () => route("public.home"), match: "/" },
    { label: "Berita", href: () => route("public.news.index"), match: "/berita" },
    { label: "Kegiatan", href: () => route("public.event.index"), match: "/kegiatan" },
    { label: "Program Kerja", href: () => route("work-programs.index"), match: "/program-kerja" },
    { label: "Dokumentasi", href: () => route("public.documentation.index"), match: "/dokumentasi" },
    { label: "Instagram", href: () => route("public.instagram.index"), match: "/instagram" },
];

function NavLink({ href, active, children, inverted = false, onClick }) {
    return (
        <Link
            href={href}
            onClick={onClick}
            data-active={active ? "true" : "false"}
            className={cn(
                "link-underline text-sm font-semibold transition focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:outline-none",
                inverted
                    ? active
                        ? "text-white"
                        : "text-white/80 hover:text-white"
                    : active
                      ? "text-ink"
                      : "text-ink-muted hover:text-ink"
            )}
        >
            {children}
        </Link>
    );
}

export default function PublicNavbar({ overlay = false }) {
    const { publicNavigation, publicAuth, publicIdentity, publicProfileMeta } = usePage().props;
    const currentUrl = usePage().url ?? "/";
    const [isScrolled, setIsScrolled] = useState(false);
    const [mobileOpen, setMobileOpen] = useState(false);
    const divisionItems = publicNavigation?.items ?? [];

    useEffect(() => {
        const onScroll = () => setIsScrolled(window.scrollY > 24);

        onScroll();
        window.addEventListener("scroll", onScroll, { passive: true });

        return () => window.removeEventListener("scroll", onScroll);
    }, []);

    const isOverlay = overlay && !isScrolled;
    const navClassName = useMemo(
        () => cn(
            "fixed inset-x-0 top-0 z-50 transition duration-300",
            isOverlay ? "bg-transparent" : "border-b border-line bg-white/95 shadow-[0_1px_0_0_rgba(10,26,60,0.06)] backdrop-blur"
        ),
        [isOverlay]
    );

    const brandTextClass = isOverlay ? "text-white" : "text-ink";

    // "HIMASTI · Himpunan Mahasiswa Sarjana Informatika" dipecah jadi dua baris
    // agar tidak terpotong di tengah kata seperti sebelumnya.
    const [brandPrimary, brandSecondary] = useMemo(() => {
        const title = (publicIdentity?.site_title ?? "").trim();

        if (!title) {
            return [publicProfileMeta?.short_name ?? "HIMASTI", null];
        }

        const parts = title.split(/\s*[·•|–—]\s*/).filter(Boolean);

        return parts.length > 1
            ? [parts[0], parts.slice(1).join(" · ")]
            : [title, null];
    }, [publicIdentity?.site_title, publicProfileMeta?.short_name]);

    return (
        <nav aria-label="Navigasi publik" className={navClassName}>
            <div className="public-container flex h-20 items-center justify-between gap-6">
                <Link
                    href={route("public.home")}
                    aria-label={publicIdentity?.site_title ?? "HIMASTI"}
                    className="group flex min-w-0 shrink-0 items-center gap-3 rounded-sm focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:outline-none"
                >
                    <BrandLogo
                        variant="mark"
                        tone={isOverlay ? "light" : "dark"}
                        crossfade
                        imgClassName="h-9 w-auto md:h-11"
                        className="transition-transform duration-300 group-hover:-translate-y-0.5"
                    />
                    <span className="min-w-0">
                        <span className={cn("block font-editorial text-xl leading-none font-semibold transition md:text-2xl", brandTextClass)}>
                            {brandPrimary}
                        </span>
                        {brandSecondary ? (
                            <span
                                className={cn(
                                    "mt-1.5 hidden truncate text-[0.6rem] font-semibold tracking-[0.2em] uppercase transition md:block",
                                    isOverlay ? "text-white/70" : "text-ink-muted"
                                )}
                            >
                                {brandSecondary}
                            </span>
                        ) : null}
                    </span>
                </Link>

                <div className="hidden items-center gap-6 xl:flex">
                    {navItems.slice(0, 3).map((item) => (
                        <NavLink
                            key={item.label}
                            href={item.href()}
                            active={currentUrl === item.match || currentUrl.startsWith(`${item.match}/`)}
                            inverted={isOverlay}
                        >
                            {item.label}
                        </NavLink>
                    ))}

                    <DropdownMenu>
                        <DropdownMenuTrigger className={cn(
                            "link-underline group inline-flex items-center gap-2 text-sm font-semibold transition focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:outline-none",
                            isOverlay ? "text-white/80 hover:text-white" : "text-ink-muted hover:text-ink"
                        )}>
                            Divisi
                            <ChevronDown className="size-4 transition duration-300 group-data-[state=open]:rotate-180" />
                        </DropdownMenuTrigger>
                        <DropdownMenuContent align="center" className="w-64 rounded-sm border-line p-2">
                            {divisionItems.map((item) => (
                                item.href ? (
                                    <DropdownMenuItem key={item.label} asChild>
                                        <Link href={item.href} className="cursor-pointer rounded-sm px-3 py-2 font-medium transition focus:bg-mist focus:text-volt-deep">
                                            {item.label}
                                        </Link>
                                    </DropdownMenuItem>
                                ) : (
                                    <DropdownMenuItem key={item.label} disabled className="rounded-sm px-3 py-2">
                                        {item.label}
                                    </DropdownMenuItem>
                                )
                            ))}
                        </DropdownMenuContent>
                    </DropdownMenu>

                    {navItems.slice(3).map((item) => (
                        <NavLink
                            key={item.label}
                            href={item.href()}
                            active={currentUrl === item.match || currentUrl.startsWith(`${item.match}/`)}
                            inverted={isOverlay}
                        >
                            {item.label}
                        </NavLink>
                    ))}
                </div>

                <div className="hidden items-center gap-3 xl:flex">
                    {publicAuth?.canAccessAdmin ? (
                        <Button
                            asChild
                            variant={isOverlay ? "secondary" : "default"}
                            className={cn(isOverlay ? "bg-white font-semibold text-ink hover:bg-white/90" : "btn-volt font-semibold")}
                        >
                            <Link href={route("home")}>Masuk Admin</Link>
                        </Button>
                    ) : null}
                </div>

                <Sheet open={mobileOpen} onOpenChange={setMobileOpen}>
                    <SheetTrigger asChild className="xl:hidden">
                        <Button
                            type="button"
                            variant="ghost"
                            size="icon"
                            className={cn(isOverlay ? "text-white hover:bg-white/10 hover:text-white" : "text-ink")}
                            aria-label="Buka menu"
                        >
                            <Menu className="size-5" />
                        </Button>
                    </SheetTrigger>
                    <SheetContent side="right" className="w-full max-w-sm border-l-line bg-white">
                        <SheetHeader className="border-b border-line pb-6">
                            <SheetTitle className="flex items-center gap-3 text-left">
                                <BrandLogo variant="mark" tone="dark" imgClassName="h-10 w-auto" />
                                <span className="min-w-0">
                                    <span className="block font-editorial text-2xl font-semibold text-ink">
                                        {brandPrimary}
                                    </span>
                                    {brandSecondary ? (
                                        <span className="mt-1 block text-[0.6rem] font-semibold tracking-[0.2em] text-ink-muted uppercase">
                                            {brandSecondary}
                                        </span>
                                    ) : null}
                                </span>
                            </SheetTitle>
                        </SheetHeader>
                        <div className="flex flex-col gap-8 px-4 py-6">
                            {/* `grid` (bukan space-y) karena NavLink me-render elemen inline,
                                yang mengabaikan margin vertikal sehingga link berdempetan. */}
                            <div className="grid justify-items-start gap-4">
                                {navItems.map((item) => (
                                    <NavLink
                                        key={item.label}
                                        href={item.href()}
                                        active={currentUrl === item.match || currentUrl.startsWith(`${item.match}/`)}
                                        onClick={() => setMobileOpen(false)}
                                    >
                                        {item.label}
                                    </NavLink>
                                ))}
                            </div>
                            <div className="space-y-4">
                                <p className="public-kicker">Divisi</p>
                                <div className="grid justify-items-start gap-3">
                                    {divisionItems.map((item) => (
                                        item.href ? (
                                            <NavLink key={item.label} href={item.href} onClick={() => setMobileOpen(false)}>
                                                {item.label}
                                            </NavLink>
                                        ) : (
                                            <span key={item.label} className="text-sm text-ink-muted/60">
                                                {item.label}
                                            </span>
                                        )
                                    ))}
                                </div>
                            </div>
                            {publicAuth?.canAccessAdmin ? (
                                <Button asChild className="btn-volt w-full font-semibold">
                                    <Link href={route("home")} onClick={() => setMobileOpen(false)}>
                                        Masuk Admin
                                    </Link>
                                </Button>
                            ) : null}
                        </div>
                    </SheetContent>
                </Sheet>
            </div>
            <div aria-hidden="true" className="scroll-progress h-0.5 w-full" />
        </nav>
    );
}
