import React, { useState } from "react";
import { router, useForm } from "@inertiajs/react";
import PublicLayout from "../../../himasti/layouts/PublicLayout";
import { PageBanner } from "../../../himasti/components/SharedUI";
import { formatRupiah, generalStatusBadge } from "../../../himasti/lib/format";

export default function EventStatus({ nomor = "", email = "", hasil = null, tidakDitemukan = false }) {
    const [cariNomor, setCariNomor] = useState(nomor);
    const [cariEmail, setCariEmail] = useState(email);

    const uploadForm = useForm({
        email_verifikasi: hasil?.email || email || "",
        bukti_bayar: null,
    });

    const cari = (e) => {
        e.preventDefault();
        router.get("/event/cek-status", { nomor: cariNomor, email: cariEmail });
    };

    const unggah = (e) => {
        e.preventDefault();
        uploadForm.post(`/pendaftaran-event/${hasil.id}/bukti-bayar`, { forceFormData: true });
    };

    const bolehUnggah = hasil && ["Menunggu Pembayaran", "Ditolak"].includes(hasil.status);

    return (
        <PublicLayout title="Cek Status Pendaftaran Event">
            <PageBanner
                backHref="/event"
                backLabel="Kembali ke Event"
                eyebrow="Layanan Peserta"
                title="Cek Status Pendaftaran Event"
                subtitle="Masukkan nomor pendaftaran dan email Anda untuk memeriksa status atau mengunggah bukti pembayaran."
            />

            <section className="section">
                <div className="container stack" style={{ maxWidth: "780px" }}>
                    <form onSubmit={cari} className="card stack">
                        <div className="grid-2">
                            <div className="field">
                                <label htmlFor="nomor">Nomor Pendaftaran</label>
                                <input
                                    id="nomor"
                                    type="text"
                                    required
                                    placeholder="Contoh: EVT-2026-XXXXXX"
                                    value={cariNomor}
                                    onChange={(e) => setCariNomor(e.target.value)}
                                />
                            </div>
                            <div className="field">
                                <label htmlFor="email">Email Pendaftar</label>
                                <input
                                    id="email"
                                    type="email"
                                    required
                                    placeholder="Email saat mendaftar"
                                    value={cariEmail}
                                    onChange={(e) => setCariEmail(e.target.value)}
                                />
                            </div>
                        </div>
                        <button type="submit" className="btn btn-primary" style={{ alignSelf: "flex-start" }}>
                            Periksa Status
                        </button>
                    </form>

                    {tidakDitemukan && (
                        <div className="alert alert-err">
                            Data pendaftaran tidak ditemukan. Pastikan nomor pendaftaran dan email sesuai.
                        </div>
                    )}

                    {hasil && (
                        <div className="card stack">
                            <div className="row-between">
                                <div>
                                    <span className="muted text-sm">Nomor Pendaftaran</span>
                                    <h2 style={{ fontSize: "24px" }}>{hasil.nomor}</h2>
                                </div>
                                <span className={`badge ${generalStatusBadge(hasil.status)}`}>{hasil.status}</span>
                            </div>

                            <div className="grid-2" style={{ paddingTop: "12px", borderTop: "1px solid var(--line)" }}>
                                <div>
                                    <div className="muted text-sm">Nama Peserta</div>
                                    <strong>{hasil.nama}</strong>
                                </div>
                                <div>
                                    <div className="muted text-sm">Email</div>
                                    <strong>{hasil.email}</strong>
                                </div>
                                <div>
                                    <div className="muted text-sm">Event</div>
                                    <strong>{hasil.event_judul}</strong>
                                </div>
                                <div>
                                    <div className="muted text-sm">Biaya</div>
                                    <strong>{hasil.event_biaya > 0 ? formatRupiah(hasil.event_biaya) : "Gratis"}</strong>
                                </div>
                            </div>

                            {hasil.alasan_tolak && (
                                <div className="alert alert-err" style={{ marginBottom: 0 }}>
                                    <strong>Catatan Penolakan Bendahara:</strong> {hasil.alasan_tolak}
                                </div>
                            )}

                            {hasil.info_pembayaran && hasil.event_biaya > 0 && (
                                <div className="alert alert-info" style={{ marginBottom: 0 }}>
                                    <strong>Rekening / Info Pembayaran:</strong>
                                    <div style={{ whiteSpace: "pre-line", marginTop: "4px" }}>{hasil.info_pembayaran}</div>
                                </div>
                            )}

                            {bolehUnggah && (
                                <form onSubmit={unggah} className="stack" style={{ paddingTop: "14px", borderTop: "1px solid var(--line)" }}>
                                    <h3>Unggah Bukti Pembayaran</h3>
                                    <div className="field">
                                        <label htmlFor="bukti_bayar">Berkas Bukti Bayar (JPG, PNG, WEBP, atau PDF · Maks. 2 MB)</label>
                                        <input
                                            id="bukti_bayar"
                                            type="file"
                                            required
                                            accept=".jpg,.jpeg,.png,.webp,.pdf"
                                            onChange={(e) => uploadForm.setData("bukti_bayar", e.target.files[0])}
                                        />
                                    </div>
                                    <button type="submit" className="btn btn-primary" disabled={uploadForm.processing} style={{ alignSelf: "flex-start" }}>
                                        {uploadForm.processing ? "Mengunggah..." : "Unggah Bukti Pembayaran"}
                                    </button>
                                </form>
                            )}
                        </div>
                    )}
                </div>
            </section>
        </PublicLayout>
    );
}
