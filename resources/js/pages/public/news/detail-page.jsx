import EditorialCard from "@/components/public/editorial-card";
import ImageFallback from "@/components/public/image-fallback";
import PublicLayout from "@/components/public/public-layout";
import { MEDIA_RATIO } from "@/lib/media-ratio";
import { Link, usePage } from "@inertiajs/react";
import { route } from "ziggy-js";

const dateFormatter = new Intl.DateTimeFormat("id-ID", {
    day: "numeric",
    month: "long",
    year: "numeric",
});

export default function NewsDetailPage() {
    const { newsItem } = usePage().props;
    const relatedItems = newsItem.related_items ?? [];

    // Banyak berita menyalin ringkasan sebagai paragraf pertama isi. Bila begitu,
    // ringkasan tidak ditampilkan terpisah agar kalimatnya tidak muncul dua kali.
    const ringkas = (newsItem.excerpt ?? "").trim();
    const isi = (newsItem.content ?? "").trim();
    const tampilkanRingkasan = ringkas !== "" && !isi.startsWith(ringkas);

    return (
        <PublicLayout>
            {/* Tata letak artikel: judul di atas gambar, semuanya rata kiri.
                Gambar dan teks berbagi lebar kolom yang sama agar tepinya sejajar. */}
            <section className="public-section bg-white pt-28 sm:pt-32">
                <div className="public-container space-y-8">
                    <Link href={route("public.news.index")} className="public-link" data-reveal>
                        Kembali ke Berita
                    </Link>

                    <header className="max-w-4xl space-y-4" data-reveal>
                        <p className="public-kicker text-volt-deep">
                            Berita
                            {newsItem.published_at ? ` · ${dateFormatter.format(new Date(newsItem.published_at))}` : ""}
                        </p>
                        <h1 className="font-editorial text-4xl leading-tight font-semibold text-ink sm:text-5xl md:text-6xl">
                            {newsItem.title}
                        </h1>
                    </header>

                    <div className="space-y-8">
                        <ImageFallback
                            src={newsItem.cover_image ? `/storage/${newsItem.cover_image}` : null}
                            alt={newsItem.title}
                            className="w-full max-w-5xl overflow-hidden bg-slate-100"
                            imgClassName={`${MEDIA_RATIO.news.aspect} w-full object-cover`}
                            fallbackLabel={newsItem.title}
                        />

                        <article className="max-w-5xl space-y-6" data-reveal>
                            {tampilkanRingkasan ? (
                                <p className="font-editorial text-2xl leading-snug text-ink sm:text-3xl md:leading-tight">
                                    {newsItem.excerpt}
                                </p>
                            ) : null}
                            <div className="space-y-5 text-sm leading-8 whitespace-pre-line text-slate-700 md:text-base">
                                {newsItem.content || "Konten berita belum tersedia."}
                            </div>
                        </article>
                    </div>

                    {relatedItems.length ? (
                        <div className="space-y-8 pt-4">
                            <h2 className="font-editorial text-3xl font-semibold text-ink sm:text-4xl" data-reveal>
                                Berita Terkait
                            </h2>
                            <div className="grid grid-cols-2 gap-5 md:gap-10 xl:grid-cols-3">
                                {relatedItems.map((item) => (
                                    <EditorialCard
                                        key={item.id}
                                        href={route("public.news.show", item.slug)}
                                        image={item.cover_image ? `/storage/${item.cover_image}` : null}
                                        alt={item.title}
                                        eyebrow={item.published_at ? dateFormatter.format(new Date(item.published_at)) : "Berita HIMASTI"}
                                        title={item.title}
                                        description={item.excerpt}
                                    />
                                ))}
                            </div>
                        </div>
                    ) : null}
                </div>
            </section>
        </PublicLayout>
    );
}
