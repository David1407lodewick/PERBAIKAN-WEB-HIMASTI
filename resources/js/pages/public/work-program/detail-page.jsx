import EditorialCard from "@/components/public/editorial-card";
import EmptyPublicState from "@/components/public/empty-public-state";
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

function formatRange(startDate, endDate) {
    if (!startDate) {
        return null;
    }

    const start = dateFormatter.format(new Date(startDate));
    const end = endDate ? dateFormatter.format(new Date(endDate)) : null;

    return end && end !== start ? `${start} - ${end}` : start;
}

export default function PublicWorkProgramDetailPage() {
    const { workProgram } = usePage().props;

    return (
        <PublicLayout>
            {/* Tata letak artikel: judul di atas gambar, semuanya rata kiri. */}
            <section className="public-section bg-white pt-28 sm:pt-32">
                <div className="public-container space-y-8">
                    <Link href={route("work-programs.index")} className="public-link" data-reveal>
                        Kembali ke Program Kerja
                    </Link>

                    <header className="max-w-4xl space-y-4" data-reveal>
                        <p className="public-kicker text-volt-deep">
                            {[workProgram.division?.name || "Program Kerja", workProgram.year, workProgram.status]
                                .filter(Boolean)
                                .join(" · ")}
                        </p>
                        <h1 className="font-editorial text-4xl leading-tight font-semibold text-ink sm:text-5xl md:text-6xl">
                            {workProgram.name}
                        </h1>
                    </header>

                    {/* Isi di kiri, keterangan jadi rel kanan supaya ruang layar lebar
                        tidak terbuang jadi area kosong. */}
                    <div className="grid gap-10 lg:grid-cols-[minmax(0,1fr)_320px] lg:gap-14">
                        <div className="min-w-0 space-y-8">
                            <ImageFallback
                                src={workProgram.cover_image ? `/storage/${workProgram.cover_image}` : null}
                                alt={workProgram.name}
                                className="w-full overflow-hidden bg-slate-100"
                                imgClassName={`${MEDIA_RATIO.workProgram.aspect} w-full object-cover`}
                                fallbackLabel={workProgram.name}
                            />
                            <article className="text-sm leading-8 whitespace-pre-line text-slate-700 md:text-base" data-reveal>
                                {workProgram.description || "Deskripsi program kerja belum tersedia."}
                            </article>
                        </div>

                        <aside className="lg:border-l lg:border-line lg:pl-10" data-reveal>
                            <dl className="space-y-5">
                                <div>
                                    <dt className="public-kicker text-volt-deep">Divisi</dt>
                                    <dd className="mt-1 text-sm text-slate-700">{workProgram.division?.name || "-"}</dd>
                                </div>
                                <div>
                                    <dt className="public-kicker text-volt-deep">Periode</dt>
                                    <dd className="mt-1 text-sm text-slate-700">{formatRange(workProgram.start_date, workProgram.end_date) || "-"}</dd>
                                </div>
                            </dl>
                        </aside>
                    </div>

                    <div className="space-y-8">
                        <h2 className="font-editorial text-4xl font-semibold text-ink" data-reveal>
                            Dokumentasi Terkait
                        </h2>
                        {workProgram.documentations.length ? (
                            <div className="grid grid-cols-2 gap-5 md:gap-10 xl:grid-cols-3">
                                {workProgram.documentations.map((item) => (
                                    <EditorialCard
                                        key={item.id}
                                        href={route("public.documentation.show", item.slug)}
                                        image={item.cover_image ? `/storage/${item.cover_image}` : item.images?.[0]?.image ? `/storage/${item.images[0].image}` : null}
                                        alt={item.title}
                                        eyebrow={item.event_date ? dateFormatter.format(new Date(item.event_date)) : "Dokumentasi"}
                                        title={item.title}
                                        description={item.location}
                                    />
                                ))}
                            </div>
                        ) : (
                            <EmptyPublicState
                                title="Belum ada dokumentasi"
                                description="Dokumentasi terkait program kerja ini belum tersedia."
                            />
                        )}
                    </div>
                </div>
            </section>
        </PublicLayout>
    );
}
