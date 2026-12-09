import React from "react";
import PublicLayout from "../../../himasti/layouts/PublicLayout";
import { MediaImage, PageBanner } from "../../../himasti/components/SharedUI";
import { generalStatusBadge } from "../../../himasti/lib/format";

export default function ProkerDetail({ proker }) {
    return (
        <PublicLayout title={proker.nama}>
            <PageBanner
                backHref="/proker"
                backLabel="Kembali ke Program Kerja"
                eyebrow={proker.divisi_nama || "Program Kerja"}
                title={proker.nama}
                subtitle={`Penanggung Jawab: ${proker.penanggung_jawab} · ${proker.tanggal_mulai} s.d. ${proker.tanggal_selesai}`}
            />

            <section className="section">
                <div className="container">
                    <div className="grid-2" style={{ gridTemplateColumns: "2fr 1fr", alignItems: "start" }}>
                        <div className="card stack">
                            <MediaImage src={proker.image_url} alt={proker.nama} label={proker.nama} height={320} />
                            <h2>Deskripsi Kegiatan</h2>
                            <p style={{ whiteSpace: "pre-line", color: "var(--ink-soft)", lineHeight: 1.75 }}>
                                {proker.deskripsi || "Belum ada deskripsi rinci."}
                            </p>
                        </div>

                        <div className="card stack">
                            <h3>Informasi Pelaksanaan</h3>
                            <div className="row-between" style={{ paddingBottom: "10px", borderBottom: "1px solid var(--line)" }}>
                                <span className="muted">Status</span>
                                <span className={`badge ${generalStatusBadge(proker.status)}`}>{proker.status}</span>
                            </div>
                            <div className="row-between" style={{ paddingBottom: "10px", borderBottom: "1px solid var(--line)" }}>
                                <span className="muted">Divisi</span>
                                <strong>{proker.divisi_nama || "-"}</strong>
                            </div>
                            <div className="row-between" style={{ paddingBottom: "10px", borderBottom: "1px solid var(--line)" }}>
                                <span className="muted">Periode</span>
                                <strong>{proker.periode_nama || "-"}</strong>
                            </div>
                            <div className="row-between" style={{ paddingBottom: "10px", borderBottom: "1px solid var(--line)" }}>
                                <span className="muted">Penanggung Jawab</span>
                                <strong>{proker.penanggung_jawab}</strong>
                            </div>
                            <div className="row-between">
                                <span className="muted">Jadwal</span>
                                <strong>{proker.tanggal_mulai} – {proker.tanggal_selesai}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </PublicLayout>
    );
}
