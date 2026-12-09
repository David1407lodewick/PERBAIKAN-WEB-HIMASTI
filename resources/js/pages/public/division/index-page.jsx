import EditorialCard from "@/components/public/editorial-card";
import EmptyPublicState from "@/components/public/empty-public-state";
import PaginationLinks from "@/components/public/pagination-links";
import PublicLayout from "@/components/public/public-layout";
import { MEDIA_RATIO } from "@/lib/media-ratio";
import { usePage } from "@inertiajs/react";
import { route } from "ziggy-js";

export default function DivisionIndexPage() {
    const { divisions } = usePage().props;

    return (
        <PublicLayout
            pageHeader={{
                kicker: "Struktur",
                title: "Divisi",
                description: "Struktur divisi HIMASTI beserta peran dan fokus kerjanya.",
            }}
        >
            <section className="public-section bg-white">
                <div className="public-container space-y-10">
                    {divisions.data.length ? (
                        <>
                            <div className="grid grid-cols-2 gap-5 md:gap-10 xl:grid-cols-3">
                                {divisions.data.map((item) => (
                                    <EditorialCard
                                        key={item.id}
                                        href={route("public.division.show", item.slug)}
                                        image={item.cover_image ? `/storage/${item.cover_image}` : item.logo ? `/storage/${item.logo}` : null}
                                        alt={item.name}
                                        eyebrow={item.short_name || "Divisi HIMASTI"}
                                        title={item.name}
                                        description={item.description}
                                        meta={`${item.members_count ?? 0} anggota`}
                                        imageClassName={`${MEDIA_RATIO.divisionCover.aspect} w-full object-cover`}
                                        containImage={!item.cover_image && Boolean(item.logo)}
                                    />
                                ))}
                            </div>
                            <PaginationLinks links={divisions.links} />
                        </>
                    ) : (
                        <EmptyPublicState
                            title="Belum ada divisi aktif"
                            description="Divisi aktif akan muncul di sini setelah datanya tersedia."
                        />
                    )}
                </div>
            </section>
        </PublicLayout>
    );
}
