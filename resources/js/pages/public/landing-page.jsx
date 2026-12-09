import TechConstellation from "@/components/public/tech-constellation";
import EditorialCard from "@/components/public/editorial-card";
import EmptyPublicState from "@/components/public/empty-public-state";
import GorgaBand from "@/components/public/gorga-band";
import ImageFallback from "@/components/public/image-fallback";
import PublicLayout from "@/components/public/public-layout";
import SectionHeading from "@/components/public/section-heading";
import { MEDIA_RATIO } from "@/lib/media-ratio";
import { Link, usePage } from "@inertiajs/react";
import { ChevronLeft, ChevronRight, ExternalLink } from "lucide-react";
import { useEffect, useState } from "react";
import { route } from "ziggy-js";

const dateFormatter = new Intl.DateTimeFormat("id-ID", {
    day: "numeric",
    month: "long",
    year: "numeric",
});

function formatDate(value) {
    return value ? dateFormatter.format(new Date(value)) : null;
}

function formatMissionItems(mission) {
    if (!mission) {
        return [];
    }

    return mission
        .split(/\r?\n/)
        .map((item) => item.trim())
        .filter(Boolean);
}

export default function LandingPage() {
    const {
        organizationProfile,
        siteSettings,
        banners,
        latestNews,
        latestEvents,
        activeDivisions,
        latestWorkPrograms,
        latestDocumentations,
        instagramPosts,
        activeServices,
    } = usePage().props;

    const heroSlides = banners.length ? banners : [{ id: "fallback", image: null }];
    const [activeSlide, setActiveSlide] = useState(0);

    useEffect(() => {
        if (heroSlides.length <= 1) {
            return undefined;
        }

        const timer = window.setInterval(() => {
            setActiveSlide((current) => (current + 1) % heroSlides.length);
        }, 5000);

        return () => window.clearInterval(timer);
    }, [heroSlides.length, activeSlide]);

    const profileName = organizationProfile?.organization_name || "Himpunan Mahasiswa Informatika";
    const tagline = organizationProfile?.tagline || "Institut Teknologi Del";
    const missionItems = formatMissionItems(organizationProfile?.mission);
    const leadNews = latestNews[0] ?? null;
    const secondaryNews = latestNews.slice(1);
    const visibleInstagramPosts = instagramPosts ?? [];

    return (
        <PublicLayout overlayNavbar mainClassName="overflow-x-hidden">
            <section className="relative min-h-[31rem] overflow-hidden sm:min-h-screen bg-aurora text-white">
                <div
                    aria-hidden="true"
                    className="pointer-events-none absolute -top-24 -left-24 size-[28rem] rounded-full bg-volt/20 blur-3xl animate-[float-soft_7s_ease-in-out_infinite]"
                />
                <div
                    aria-hidden="true"
                    className="pointer-events-none absolute -right-32 bottom-0 size-[32rem] rounded-full bg-aqua/15 blur-3xl animate-[float-soft_9s_ease-in-out_infinite_reverse]"
                />
                {/* Grid teknis samar: memberi tekstur rekayasa pada hero */}
                <div aria-hidden="true" className="tech-grid-invert pointer-events-none absolute inset-0" />

                {heroSlides.map((slide, index) => (
                    <div
                        key={slide.id}
                        className={`absolute inset-0 transition-opacity duration-1000 ease-in-out ${index === activeSlide ? "opacity-100" : "opacity-0"}`}
                        aria-hidden={index !== activeSlide}
                    >
                        {slide.image ? (
                            <>
                                <ImageFallback
                                    src={`/storage/${slide.image}`}
                                    alt={slide.title || profileName}
                                    className="h-full w-full"
                                    imgClassName="h-full w-full object-cover transition-all duration-700"
                                    fallbackLabel={profileName}
                                />
                                <div className="absolute inset-0 bg-linear-to-r from-ink-deep/80 via-ink-deep/45 to-ink-deep/15" />
                                <div className="absolute inset-0 bg-linear-to-t from-ink-deep/85 via-transparent to-ink/35" />
                            </>
                        ) : null}
                    </div>
                ))}

                <div className="public-container relative flex min-h-[31rem] flex-col sm:min-h-screen justify-end pt-20 pb-16 sm:pt-28 sm:pb-28 md:pb-36">
                    <div className="max-w-4xl space-y-3 sm:space-y-6 drop-shadow-[0_6px_24px_rgba(0,0,0,0.55)]" data-reveal>
                        <span className="accent-rule" aria-hidden="true" />
                        <p className="public-kicker text-aqua">Himpunan Mahasiswa Informatika</p>
                        <h1 className="text-gradient-volt font-editorial text-4xl leading-[0.95] font-semibold sm:text-6xl sm:leading-[0.92] md:text-8xl lg:text-[7rem]">
                            {profileName}
                        </h1>
                        <p className="max-w-2xl text-base leading-8 text-white/95 md:text-lg">
                            {tagline}
                        </p>
                    </div>

                    <div className="mt-6 flex flex-wrap items-end justify-between gap-4 sm:mt-16 sm:gap-6" data-reveal>
                        <div className="max-w-xl rounded-2xl border border-white/15 bg-ink-deep/45 px-4 py-3 sm:px-5 sm:py-4 backdrop-blur-sm transition duration-500 hover:border-aqua/40 hover:bg-ink-deep/60">
                            <p className="text-sm leading-7 text-white/92">
                                {siteSettings?.site_description || organizationProfile?.description || "Ruang digital resmi HIMASTI untuk publikasi kegiatan, program kerja, dokumentasi, dan informasi organisasi."}
                            </p>
                        </div>
                        <div className="flex items-center gap-3">
                            <button
                                type="button"
                                onClick={() => setActiveSlide((activeSlide - 1 + heroSlides.length) % heroSlides.length)}
                                className="inline-flex size-9 sm:size-11 items-center justify-center rounded-full border border-white/25 bg-white/10 text-white transition duration-300 hover:-translate-x-0.5 hover:border-aqua hover:bg-volt/40 focus-visible:ring-2 focus-visible:ring-aqua focus-visible:ring-offset-2 focus-visible:ring-offset-ink-deep focus-visible:outline-none"
                                aria-label="Slide sebelumnya"
                            >
                                <ChevronLeft className="size-4" />
                            </button>
                            <button
                                type="button"
                                onClick={() => setActiveSlide((activeSlide + 1) % heroSlides.length)}
                                className="inline-flex size-9 sm:size-11 items-center justify-center rounded-full border border-white/25 bg-white/10 text-white transition duration-300 hover:translate-x-0.5 hover:border-aqua hover:bg-volt/40 focus-visible:ring-2 focus-visible:ring-aqua focus-visible:ring-offset-2 focus-visible:ring-offset-ink-deep focus-visible:outline-none"
                                aria-label="Slide berikutnya"
                            >
                                <ChevronRight className="size-4" />
                            </button>
                        </div>
                    </div>

                    <div className="mt-4 flex gap-2 sm:mt-6" data-reveal>
                        {heroSlides.map((slide, index) => (
                            <button
                                key={slide.id}
                                type="button"
                                aria-label={`Pilih slide ${index + 1}`}
                                onClick={() => setActiveSlide(index)}
                                className={`h-1.5 rounded-full transition-all duration-500 ${index === activeSlide ? "w-12 bg-linear-to-r from-volt to-aqua" : "w-4 bg-white/35 hover:bg-white/60"}`}
                            />
                        ))}
                    </div>
                </div>

                <GorgaBand
                    className="absolute inset-x-0 bottom-0 text-white"
                    size="h-14 md:h-24"
                />
            </section>

            <section className="public-section bg-white">
                <div className="public-container grid gap-14 lg:grid-cols-[0.92fr_1.08fr]">
                    <div data-reveal>
                        <span className="accent-rule" aria-hidden="true" />
                        <p className="public-kicker mt-4">Arah Organisasi</p>
                        <h2 className="mt-4 font-editorial text-3xl leading-none font-semibold text-ink sm:text-5xl md:text-7xl">
                            Visi &amp; Misi
                        </h2>

                        {/* Ruang kosong di kolom ini diisi diagram topologi,
                            bukan dibiarkan melompong. */}
                        <TechConstellation className="mt-12 hidden max-w-sm lg:block" />
                    </div>
                    <div className="grid gap-10">
                        <blockquote className="border-l-4 border-volt pl-4 sm:pl-6 font-editorial text-xl leading-snug text-ink sm:text-3xl sm:leading-tight md:text-5xl" data-reveal>
                            {organizationProfile?.vision || "Membangun ruang tumbuh yang relevan, kolaboratif, dan berdampak bagi mahasiswa Informatika."}
                        </blockquote>
                        <ol className="grid gap-5" data-reveal>
                            {(missionItems.length
                                ? missionItems
                                : [
                                      "Menguatkan budaya belajar, riset, dan kolaborasi antaranggota.",
                                      "Mendorong program kerja yang terukur, terbuka, dan relevan.",
                                      "Menghadirkan karya dan kegiatan yang berdampak bagi lingkungan sekitar.",
                                  ]).map((item, index) => (
                                <li key={`${item}-${index}`} className="group grid grid-cols-[2.5rem_1fr] gap-4 border-t border-line pt-4 transition duration-300 hover:border-volt">
                                    <span className="font-mono text-sm leading-6 tracking-[0.1em] text-volt-deep transition duration-300 group-hover:text-volt">
                                        {String(index + 1).padStart(2, "0")}
                                    </span>
                                    <p className="text-sm leading-7 text-slate-600 md:text-base">{item}</p>
                                </li>
                            ))}
                        </ol>
                    </div>
                </div>
            </section>

            <section className="public-section bg-mist">
                <div className="public-container space-y-10">
                    <div className="flex flex-wrap items-end justify-between gap-6">
                        <SectionHeading
                            kicker="Publikasi"
                            title="Berita Terbaru"
                            description="Sorotan terbaru dari aktivitas, gagasan, dan perkembangan HIMASTI."
                        />
                        <Link href={route("public.news.index")} className="public-link" data-reveal>
                            Lihat Semua Berita
                        </Link>
                    </div>

                    {leadNews ? (
                        <div className="grid gap-10 lg:grid-cols-[1.15fr_0.85fr]">
                            <EditorialCard
                                href={route("public.news.show", leadNews.slug)}
                                image={leadNews.cover_image ? `/storage/${leadNews.cover_image}` : null}
                                alt={leadNews.title}
                                eyebrow={formatDate(leadNews.published_at)}
                                title={leadNews.title}
                                description={leadNews.excerpt}
                                imageClassName={`${MEDIA_RATIO.news.aspect} w-full object-cover`}
                            />
                            <div className="grid grid-cols-2 gap-4 self-start sm:gap-6 lg:grid-cols-1 lg:gap-8">
                                {secondaryNews.length ? (
                                    secondaryNews.map((item) => (
                                        <div key={item.id} className="group border-t-2 border-line pt-3 transition duration-300 hover:border-volt sm:pt-6" data-reveal>
                                            <Link href={route("public.news.show", item.slug)} className="block space-y-1.5 focus-visible:ring-2 focus-visible:ring-volt focus-visible:ring-offset-2 focus-visible:outline-none sm:space-y-2">
                                                <p className="public-kicker">{formatDate(item.published_at)}</p>
                                                <h3 className="font-editorial text-lg leading-tight font-semibold text-ink transition duration-300 group-hover:text-volt-deep sm:text-2xl lg:text-3xl">
                                                    {item.title}
                                                </h3>
                                                <p className="line-clamp-3 text-xs leading-6 text-slate-600 sm:line-clamp-none sm:text-sm sm:leading-7">
                                                    {item.excerpt || "Publikasi terbaru dari HIMASTI."}
                                                </p>
                                            </Link>
                                        </div>
                                    ))
                                ) : (
                                    <EmptyPublicState
                                        title="Berita pendukung belum tersedia"
                                        description="Publikasi berikutnya akan tampil di area ini ketika ada berita tambahan yang sudah diterbitkan."
                                    />
                                )}
                            </div>
                        </div>
                    ) : (
                        <EmptyPublicState
                            title="Belum ada berita terbit"
                            description="Publikasi berita terbaru dari panel admin akan tampil di bagian ini."
                        />
                    )}
                </div>
            </section>

            <section className="public-section bg-white">
                <div className="public-container space-y-10">
                    <div className="flex flex-wrap items-end justify-between gap-6">
                        <SectionHeading
                            kicker="Agenda"
                            title="Kegiatan"
                            description="Rangkaian kegiatan terbaru dan mendatang yang sudah dipublikasikan."
                        />
                        <Link href={route("public.event.index")} className="public-link" data-reveal>
                            Lihat Semua Kegiatan
                        </Link>
                    </div>

                    {latestEvents.length ? (
                        <div className="grid grid-cols-2 gap-5 md:gap-10 xl:grid-cols-3">
                            {latestEvents.map((item) => (
                                <EditorialCard
                                    key={item.id}
                                    href={route("public.event.show", item.slug)}
                                    image={item.cover_image ? `/storage/${item.cover_image}` : null}
                                    alt={item.title}
                                    eyebrow={item.status ? `${item.status} · ${formatDate(item.start_date)}` : formatDate(item.start_date)}
                                    title={item.title}
                                    description={item.location || "Lokasi akan diumumkan lebih lanjut."}
                                    imageClassName={`${MEDIA_RATIO.event.aspect} w-full object-cover`}
                                />
                            ))}
                        </div>
                    ) : (
                        <EmptyPublicState
                            title="Belum ada kegiatan aktif"
                            description="Kegiatan yang dipublikasikan akan muncul di sini secara otomatis."
                        />
                    )}
                </div>
            </section>

            <section className="public-section bg-mist-deep">
                <div className="public-container space-y-10">
                    <SectionHeading
                        kicker="Struktur"
                        title="Divisi"
                        description="Identitas setiap divisi HIMASTI beserta ruang kerja dan fokus kontribusinya."
                    />
                    {activeDivisions.length ? (
                        <div className="grid grid-cols-2 gap-x-5 gap-y-8 md:gap-x-10 md:gap-y-12 xl:grid-cols-3">
                            {activeDivisions.map((division) => (
                                <EditorialCard
                                    key={division.id}
                                    href={route("public.division.show", division.slug)}
                                    image={
                                        division.cover_image
                                            ? `/storage/${division.cover_image}`
                                            : division.logo
                                              ? `/storage/${division.logo}`
                                              : null
                                    }
                                    alt={division.name}
                                    eyebrow={division.short_name || "Divisi HIMASTI"}
                                    title={division.name}
                                    description={division.description || "Ringkasan singkat divisi akan ditampilkan di sini."}
                                    imageClassName={`${MEDIA_RATIO.divisionCover.aspect} w-full object-cover`}
                                    containImage={!division.cover_image && Boolean(division.logo)}
                                />
                            ))}
                        </div>
                    ) : (
                        <EmptyPublicState
                            title="Belum ada divisi aktif"
                            description="Daftar divisi akan ditampilkan setelah diaktifkan melalui panel admin."
                        />
                    )}
                </div>
            </section>

            <section className="public-section tech-grid relative bg-white">
                <div className="public-container space-y-10">
                    <div className="flex flex-wrap items-end justify-between gap-6">
                        <SectionHeading
                            kicker="Inisiatif"
                            title="Program Kerja"
                            description="Program kerja terbaru yang sudah dipublikasikan dari setiap divisi."
                        />
                        <Link href={route("work-programs.index")} className="public-link" data-reveal>
                            Lihat Semua Program Kerja
                        </Link>
                    </div>

                    {latestWorkPrograms.length ? (
                        <div className="grid grid-cols-2 gap-5 md:gap-10 xl:grid-cols-3">
                            {latestWorkPrograms.map((item) => (
                                <EditorialCard
                                    key={item.id}
                                    href={route("work-programs.show", item.slug)}
                                    image={item.cover_image ? `/storage/${item.cover_image}` : null}
                                    alt={item.name}
                                    eyebrow={[item.division?.name, item.year].filter(Boolean).join(" · ")}
                                    title={item.name}
                                    description={item.description}
                                    imageClassName={`${MEDIA_RATIO.workProgram.aspect} w-full object-cover`}
                                />
                            ))}
                        </div>
                    ) : (
                        <EmptyPublicState
                            title="Program kerja belum tersedia"
                            description="Program kerja terbit akan muncul di sini setelah dipublikasikan."
                        />
                    )}
                </div>
            </section>

            <section className="public-section bg-mist">
                <div className="public-container space-y-10">
                    <div className="flex flex-wrap items-end justify-between gap-6">
                        <SectionHeading
                            kicker="Galeri"
                            title="Dokumentasi"
                            description="Cuplikan visual dari kegiatan dan program kerja terbaru HIMASTI."
                        />
                        <Link href={route("public.documentation.index")} className="public-link" data-reveal>
                            Lihat Semua Dokumentasi
                        </Link>
                    </div>

                    {latestDocumentations.length ? (
                        <div className="grid grid-cols-2 gap-4 md:gap-6 xl:grid-cols-3">
                            {latestDocumentations.map((item, index) => {
                                const coverImage = item.cover_image
                                    ? `/storage/${item.cover_image}`
                                    : item.images?.[0]?.image
                                      ? `/storage/${item.images[0].image}`
                                      : null;

                                return (
                                    <Link
                                        key={item.id}
                                        href={route("public.documentation.show", item.slug)}
                                        className={`group hover-lift block focus-visible:ring-2 focus-visible:ring-volt focus-visible:ring-offset-2 focus-visible:outline-none ${index === 0 ? "md:col-span-2 md:row-span-2" : ""}`}
                                        data-reveal
                                    >
                                        <ImageFallback
                                            src={coverImage}
                                            alt={item.title}
                                            className="overflow-hidden bg-mist-deep"
                                            imgClassName={`w-full object-cover transition duration-700 ease-out group-hover:scale-105 ${MEDIA_RATIO.documentation.aspect}`}
                                            fallbackLabel={item.title}
                                        />
                                        <div className="space-y-2 px-1 pt-4">
                                            <p className="public-kicker">
                                                {[formatDate(item.event_date), item.location].filter(Boolean).join(" · ")}
                                            </p>
                                            <h3 className="font-editorial text-3xl leading-tight font-semibold text-ink transition duration-300 group-hover:text-volt-deep">
                                                {item.title}
                                            </h3>
                                        </div>
                                    </Link>
                                );
                            })}
                        </div>
                    ) : (
                        <EmptyPublicState
                            title="Dokumentasi belum tersedia"
                            description="Galeri kegiatan terbaru akan tampil di sini setelah diunggah dari admin."
                        />
                    )}
                </div>
            </section>

            <section className="public-section bg-white">
                <div className="public-container space-y-10">
                    <SectionHeading
                        kicker="Instagram"
                        title="Postingan Terbaru"
                        description="Cuplikan visual dari akun Instagram HIMASTI yang dikelola manual melalui admin."
                    />
                    {visibleInstagramPosts.length ? (
                        <div className="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
                            {visibleInstagramPosts.map((item) => (
                                <a
                                    key={item.id}
                                    href={item.instagram_url}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    className="group hover-lift block focus-visible:ring-2 focus-visible:ring-volt focus-visible:ring-offset-2 focus-visible:outline-none"
                                    data-reveal
                                >
                                    <ImageFallback
                                        src={item.image ? `/storage/${item.image}` : null}
                                        alt={item.title || "Postingan Instagram HIMASTI"}
                                        className="overflow-hidden bg-mist"
                                        imgClassName={`${MEDIA_RATIO.instagramPost.aspect} w-full object-cover transition duration-500 group-hover:scale-105`}
                                        fallbackLabel="Instagram"
                                    />
                                </a>
                            ))}
                        </div>
                    ) : (
                        <EmptyPublicState
                            title="Belum ada postingan Instagram"
                            description="Postingan Instagram yang ditandai tampil akan muncul di sini."
                        />
                    )}
                </div>
            </section>

            {activeServices.length ? (
                <section className="border-t border-line bg-white">
                    <div className="public-container flex flex-wrap gap-x-8 gap-y-4 py-8">
                        <p className="public-kicker w-full">Layanan Terkait</p>
                        {activeServices.map((service) => (
                            <a
                                key={service.id}
                                href={service.url}
                                target="_blank"
                                rel="noopener noreferrer"
                                className="public-link"
                                data-reveal
                            >
                                {service.name}
                                <ExternalLink className="size-4" />
                            </a>
                        ))}
                    </div>
                </section>
            ) : null}
        </PublicLayout>
    );
}
