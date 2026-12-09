import React from "react";
import { Link } from "@inertiajs/react";
import PublicLayout from "../../../himasti/layouts/PublicLayout";
import { MediaImage, PageBanner } from "../../../himasti/components/SharedUI";

export default function BeritaDetail({ berita, lainnya = [] }) {
    const paragraf = String(berita.isi || "")
        .split(/\r?\n\s*\r?\n/)
        .map((p) => p.trim())
        .filter(Boolean);

    return (
        <PublicLayout title={berita.judul}>
            <PageBanner
                backHref="/berita"
                backLabel="Kembali ke Berita & Galeri"
                eyebrow={berita.divisi_nama}
                title={berita.judul}
                subtitle={`Diterbitkan ${berita.tanggal_terbit || "-"} · Penulis: ${berita.penulis_nama}`}
            />

            <section className="section">
                <div className="container">
                    <div className="grid-2" style={{ gridTemplateColumns: "2.1fr 1fr", alignItems: "start" }}>
                        <article className="card stack" style={{ gap: "20px", padding: "28px" }}>
                            <MediaImage src={berita.image_url} alt={berita.judul} label="Dokumentasi Berita" height={360} />
                            <div className="stack" style={{ gap: "14px", fontSize: "17.5px", lineHeight: 1.8, color: "var(--ink)" }}>
                                {paragraf.length > 0 ? (
                                    paragraf.map((p, idx) => (
                                        <p key={idx} style={{ whiteSpace: "pre-line" }}>{p}</p>
                                    ))
                                ) : (
                                    <p style={{ whiteSpace: "pre-line" }}>{berita.isi}</p>
                                )}
                            </div>
                        </article>

                        <aside className="card stack">
                            <h3>Berita Lainnya</h3>
                            {lainnya.length === 0 ? (
                                <p className="muted">Belum ada berita lainnya.</p>
                            ) : (
                                <div className="stack" style={{ gap: "14px" }}>
                                    {lainnya.map((item) => (
                                        <Link
                                            key={item.id}
                                            href={`/berita/${item.id}`}
                                            style={{
                                                textDecoration: "none",
                                                paddingBottom: "12px",
                                                borderBottom: "1px solid var(--line)",
                                                display: "block",
                                            }}
                                        >
                                            <strong style={{ color: "var(--ink)", fontSize: "16px", display: "block", marginBottom: "4px" }}>
                                                {item.judul}
                                            </strong>
                                            <span className="muted text-sm">{item.tanggal_terbit}</span>
                                        </Link>
                                    ))}
                                </div>
                            )}
                        </aside>
                    </div>
                </div>
            </section>
        </PublicLayout>
    );
}
