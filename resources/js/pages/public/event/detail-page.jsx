import ImageFallback from "@/components/public/image-fallback";
import PublicLayout from "@/components/public/public-layout";
import { MEDIA_RATIO } from "@/lib/media-ratio";
import { Link, usePage } from "@inertiajs/react";
import { ExternalLink } from "lucide-react";
import { route } from "ziggy-js";

const dateFormatter = new Intl.DateTimeFormat("id-ID", {
    day: "numeric",
    month: "long",
    year: "numeric",
});

function formatRange(startDate, endDate) {
    if (!startDate) {
        return "-";
    }

    const start = dateFormatter.format(new Date(startDate));
    const end = endDate ? dateFormatter.format(new Date(endDate)) : null;

    return end && end !== start ? `${start} - ${end}` : start;
}

export default function EventDetailPage() {
    const { eventItem } = usePage().props;

    return (
        <PublicLayout>
            {/* Tata letak artikel: judul di atas gambar, semuanya rata kiri. */}
            <section className="public-section bg-white pt-28 sm:pt-32">
                <div className="public-container space-y-8">
                    <Link href={route("public.event.index")} className="public-link" data-reveal>
                        Kembali ke Kegiatan
                    </Link>

                    <header className="max-w-4xl space-y-4" data-reveal>
                        <p className="public-kicker text-volt-deep">
                            Kegiatan
                            {eventItem.status ? ` · ${eventItem.status}` : ""}
                        </p>
                        <h1 className="font-editorial text-4xl leading-tight font-semibold text-ink sm:text-5xl md:text-6xl">
                            {eventItem.title}
                        </h1>
                    </header>

                    {/* Isi di kiri, keterangan jadi rel kanan supaya ruang layar lebar
                        tidak terbuang jadi area kosong. */}
                    <div className="grid gap-10 lg:grid-cols-[minmax(0,1fr)_320px] lg:gap-14">
                        <div className="min-w-0 space-y-8">
                            <ImageFallback
                                src={eventItem.cover_image ? `/storage/${eventItem.cover_image}` : null}
                                alt={eventItem.title}
                                className="w-full overflow-hidden bg-slate-100"
                                imgClassName={`${MEDIA_RATIO.event.aspect} w-full object-cover`}
                                fallbackLabel={eventItem.title}
                            />

                            <article className="space-y-5 text-sm leading-8 whitespace-pre-line text-slate-700 md:text-base" data-reveal>
                                {eventItem.description || "Deskripsi kegiatan belum tersedia."}
                            </article>
                        </div>

                        <aside className="space-y-6 lg:border-l lg:border-line lg:pl-10" data-reveal>
                            <dl className="space-y-5">
                                <div className="grid gap-1">
                                    <dt className="public-kicker text-volt-deep">Tanggal</dt>
                                    <dd className="text-sm text-slate-700">{formatRange(eventItem.start_date, eventItem.end_date)}</dd>
                                </div>
                                <div className="grid gap-1">
                                    <dt className="public-kicker text-volt-deep">Lokasi</dt>
                                    <dd className="text-sm text-slate-700">{eventItem.location || "-"}</dd>
                                </div>
                                <div className="grid gap-1">
                                    <dt className="public-kicker text-volt-deep">Status</dt>
                                    <dd className="text-sm text-slate-700">{eventItem.status || "-"}</dd>
                                </div>
                            </dl>

                            {eventItem.registration_url ? (
                                <a
                                    href={eventItem.registration_url}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    className="public-link"
                                >
                                    Pendaftaran Kegiatan
                                    <ExternalLink className="size-4" />
                                </a>
                            ) : null}
                        </aside>
                    </div>
                </div>
            </section>
        </PublicLayout>
    );
}
