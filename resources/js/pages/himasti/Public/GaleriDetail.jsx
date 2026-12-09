import React, { useState } from "react";
import { ZoomIn } from "lucide-react";
import PublicLayout from "../../../himasti/layouts/PublicLayout";
import { Lightbox, MediaImage, PageBanner } from "../../../himasti/components/SharedUI";

export default function GaleriDetail({ album }) {
    const [lightboxIdx, setLightboxIdx] = useState(null);
    const photos = (album.foto || []).filter((f) => Boolean(f.image_url));

    return (
        <PublicLayout title={album.judul}>
            <PageBanner
                backHref="/galeri"
                backLabel="Kembali ke Galeri"
                eyebrow={album.divisi_nama || "Album Galeri"}
                title={album.judul}
                subtitle={`Tanggal kegiatan: ${album.tanggal_kegiatan} · ${album.foto?.length || 0} foto (klik foto untuk memperbesar)`}
            />

            <section className="section">
                <div className="container">
                    {!album.foto?.length ? (
                        <div className="card empty">Belum ada foto dalam album ini.</div>
                    ) : (
                        <div className="grid-3">
                            {album.foto.map((f, idx) => {
                                const playableIdx = photos.findIndex((p) => p.id === f.id);
                                return (
                                    <div key={f.id} className="card stack" style={{ gap: "10px", padding: "14px" }}>
                                        <div style={{ position: "relative" }}>
                                            <MediaImage
                                                src={f.image_url}
                                                alt={f.keterangan || album.judul}
                                                label="Dokumentasi"
                                                height={230}
                                                onClick={() => playableIdx >= 0 && setLightboxIdx(playableIdx)}
                                            />
                                            {playableIdx >= 0 && (
                                                <button
                                                    type="button"
                                                    onClick={() => setLightboxIdx(playableIdx)}
                                                    className="btn btn-primary btn-sm"
                                                    style={{ position: "absolute", right: "10px", bottom: "10px", padding: "6px 12px" }}
                                                    aria-label="Perbesar foto"
                                                >
                                                    <ZoomIn size={16} /> Perbesar
                                                </button>
                                            )}
                                        </div>
                                        {f.keterangan && <p className="muted text-sm">{f.keterangan}</p>}
                                    </div>
                                );
                            })}
                        </div>
                    )}
                </div>
            </section>

            <Lightbox
                photos={photos}
                index={lightboxIdx}
                onClose={() => setLightboxIdx(null)}
                onNavigate={(nextIdx) => setLightboxIdx(nextIdx)}
            />
        </PublicLayout>
    );
}
