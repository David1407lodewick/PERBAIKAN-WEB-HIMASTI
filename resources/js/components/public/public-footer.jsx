import BrandLogo from "@/components/public/brand-logo";
import GorgaBand from "@/components/public/gorga-band";
import { SOCIAL_BRANDS } from "@/lib/social";
import { Link, usePage } from "@inertiajs/react";
import { route } from "ziggy-js";

const linkGroups = [
    {
        title: "Navigasi Cepat",
        items: [
            { label: "Beranda", href: () => route("public.home") },
            { label: "Berita", href: () => route("public.news.index") },
            { label: "Kegiatan", href: () => route("public.event.index") },
        ],
    },
    {
        title: "Jelajahi",
        items: [
            { label: "Divisi", href: () => route("public.division.index") },
            { label: "Program Kerja", href: () => route("work-programs.index") },
            { label: "Dokumentasi", href: () => route("public.documentation.index") },
            { label: "Instagram", href: () => route("public.instagram.index") },
            { label: "Layanan", href: () => route("public.service.index") },
        ],
    },
];

export default function PublicFooter() {
    const { publicIdentity, publicProfileMeta } = usePage().props;

    const socialLinks = Object.entries(SOCIAL_BRANDS)
        .map(([key, brand]) => ({ key, ...brand, url: publicIdentity?.[key] }))
        .filter((item) => Boolean(item.url));

    return (
        <footer className="relative overflow-hidden bg-aurora text-white">
            {/* Pita ornamen gorga sebagai transisi dari section terang di atasnya */}
            <GorgaBand
                className="absolute inset-x-0 top-0 text-white"
                size="h-12 md:h-20"
            />

            <div className="public-container relative grid gap-10 pt-16 pb-10 sm:gap-12 sm:pt-24 md:grid-cols-[1.4fr_0.8fr] md:pt-32">
                <div className="space-y-6" data-reveal>
                    <BrandLogo
                        variant="lockup"
                        tone="light"
                        imgClassName="h-20 w-auto shrink-0 md:h-24"
                    />
                    {publicIdentity?.site_description ? (
                        <p className="max-w-xl text-sm leading-7 text-slate-300">
                            {publicIdentity.site_description}
                        </p>
                    ) : null}

                    <div className="space-y-1 text-sm leading-7 text-slate-300">
                        {publicProfileMeta?.address ? <p>{publicProfileMeta.address}</p> : null}
                        {publicIdentity?.contact_email ? <p>Email: {publicIdentity.contact_email}</p> : null}
                        {publicIdentity?.contact_phone ? <p>Telepon: {publicIdentity.contact_phone}</p> : null}
                    </div>

                    {socialLinks.length ? (
                        <div className="flex flex-wrap items-center gap-3">
                            {socialLinks.map(({ key, label, url, Icon }) => (
                                <a
                                    key={key}
                                    href={url}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label={label}
                                    title={label}
                                    className="inline-flex size-11 items-center justify-center rounded-full border border-white/20 text-white/80 transition hover:border-aqua hover:bg-aqua/10 hover:text-white focus-visible:ring-2 focus-visible:ring-aqua focus-visible:ring-offset-2 focus-visible:ring-offset-ink-deep focus-visible:outline-none"
                                >
                                    <Icon className="size-5" aria-hidden="true" />
                                </a>
                            ))}
                        </div>
                    ) : null}
                </div>

                <div className="grid grid-cols-2 gap-6 sm:gap-8" data-reveal>
                    {linkGroups.map((group) => (
                        <div key={group.title}>
                            <p className="public-kicker text-aqua">{group.title}</p>
                            <ul className="mt-5 space-y-3">
                                {group.items.map((item) => (
                                    <li key={item.label}>
                                        <Link href={item.href()} className="link-underline text-sm text-slate-200 transition hover:text-white">
                                            {item.label}
                                        </Link>
                                    </li>
                                ))}
                            </ul>
                        </div>
                    ))}
                </div>
            </div>

            {/* Palang penutup: garis tipis + hak cipta, menutup halaman dengan rapi */}
            <div className="relative border-t border-white/10">
                <div className="public-container flex flex-col items-center justify-between gap-3 py-6 text-xs text-slate-400 md:flex-row">
                    <p>{publicIdentity?.footer_text ?? "(c) HIMASTI"}</p>
                    <p className="flex items-center gap-2">
                        <span aria-hidden="true" className="inline-block h-1.5 w-1.5 rounded-full bg-aqua" />
                        Institut Teknologi Del
                    </p>
                </div>
            </div>
        </footer>
    );
}
