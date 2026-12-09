import EmptyPublicState from "@/components/public/empty-public-state";
import ImageFallback from "@/components/public/image-fallback";
import PaginationLinks from "@/components/public/pagination-links";
import PublicLayout from "@/components/public/public-layout";
import { MEDIA_RATIO } from "@/lib/media-ratio";
import { usePage } from "@inertiajs/react";
import { Instagram } from "lucide-react";

const dateFormatter = new Intl.DateTimeFormat("id-ID", {
    day: "numeric",
    month: "long",
    year: "numeric",
});

export default function InstagramIndexPage() {
    const { instagramPosts, publicIdentity } = usePage().props;
    const accountUrl = publicIdentity?.instagram_url ?? null;

    return (
        <PublicLayout
            pageHeader={{
                kicker: "Instagram",
                title: "Postingan Instagram",
                description:
                    "Kumpulan unggahan Instagram HIMASTI. Pilih salah satu untuk membukanya langsung di Instagram.",
            }}
        >
            <section className="public-section bg-white">
                <div className="public-container space-y-10">
                    {instagramPosts.data.length ? (
                        <>
                            <div className="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
                                {instagramPosts.data.map((item) => (
                                    <a
                                        key={item.id}
                                        href={item.instagram_url}
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label={item.title || "Buka postingan di Instagram"}
                                        className="group hover-lift block focus-visible:ring-2 focus-visible:ring-volt focus-visible:ring-offset-2 focus-visible:outline-none"
                                        data-reveal
                                    >
                                        <div className="relative overflow-hidden bg-slate-100">
                                            <ImageFallback
                                                src={item.image ? `/storage/${item.image}` : null}
                                                alt={item.title || "Postingan Instagram HIMASTI"}
                                                className="overflow-hidden"
                                                imgClassName={`${MEDIA_RATIO.instagramPost.aspect} w-full bg-mist object-cover transition duration-500 group-hover:scale-105`}
                                                fallbackLabel="Instagram"
                                            />
                                            <span
                                                aria-hidden="true"
                                                className="absolute top-3 right-3 inline-flex size-8 items-center justify-center rounded-full bg-ink/70 text-white opacity-0 transition duration-300 group-hover:opacity-100"
                                            >
                                                <Instagram className="size-4" />
                                            </span>
                                        </div>
                                        {item.title || item.published_at ? (
                                            <div className="space-y-1 px-1 pt-3">
                                                {item.published_at ? (
                                                    <p className="public-kicker">
                                                        {dateFormatter.format(new Date(item.published_at))}
                                                    </p>
                                                ) : null}
                                                {item.title ? (
                                                    <p className="line-clamp-2 text-sm leading-6 font-medium text-ink transition duration-300 group-hover:text-volt-deep">
                                                        {item.title}
                                                    </p>
                                                ) : null}
                                            </div>
                                        ) : null}
                                    </a>
                                ))}
                            </div>

                            <PaginationLinks links={instagramPosts.links} />

                            {accountUrl ? (
                                <div className="flex justify-center">
                                    <a
                                        href={accountUrl}
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        className="btn-volt inline-flex items-center gap-2 rounded-full px-6 py-3 text-sm font-semibold text-white focus-visible:ring-2 focus-visible:ring-volt focus-visible:ring-offset-2 focus-visible:outline-none"
                                    >
                                        <Instagram className="size-4" aria-hidden="true" />
                                        Kunjungi Instagram HIMASTI
                                    </a>
                                </div>
                            ) : null}
                        </>
                    ) : (
                        <EmptyPublicState
                            title="Belum ada postingan Instagram"
                            description="Postingan yang ditandai tampil melalui admin akan muncul di halaman ini."
                        />
                    )}
                </div>
            </section>
        </PublicLayout>
    );
}
