import React, { useEffect, useState } from "react";
import { Link, router, useForm, usePage } from "@inertiajs/react";
import PublicLayout from "../../../himasti/layouts/PublicLayout";
import { MediaImage } from "../../../himasti/components/SharedUI";
import { formatRupiah } from "../../../himasti/lib/format";

function computeRemaining(isoString) {
    if (!isoString) return { hari: "00", jam: "00", menit: "00", detik: "00" };
    const diff = Math.max(0, new Date(isoString).getTime() - Date.now());
    const totalSec = Math.floor(diff / 1000);
    const hari = Math.floor(totalSec / 86400);
    const jam = Math.floor((totalSec % 86400) / 3600);
    const menit = Math.floor((totalSec % 3600) / 60);
    const detik = totalSec % 60;
    const pad = (n) => String(n).padStart(2, "0");
    return { hari: pad(hari), jam: pad(jam), menit: pad(menit), detik: pad(detik) };
}

export default function EventDetail({
    event,
    cekQuery = { nomor: "", email: "" },
    cekHasil = null,
    cekTidakDitemukan = false,
}) {
    const { currentAnggota } = usePage().props;
    const butuhLoginAnggota = event.sasaran_peserta === "Anggota saja" && !currentAnggota;

    const [countdown, setCountdown] = useState(() => computeRemaining(event.batas_daftar_iso));
    useEffect(() => {
        setCountdown(computeRemaining(event.batas_daftar_iso));
        const timer = setInterval(() => {
            setCountdown(computeRemaining(event.batas_daftar_iso));
        }, 1000);
        return () => clearInterval(timer);
    }, [event.batas_daftar_iso]);

    // 3-step registration form state (mapped to real POST /event/{id}/daftar)
    const [step, setStep] = useState(1);
    const [namaTim, setNamaTim] = useState(currentAnggota?.nama || "");
    const [statusPeserta, setStatusPeserta] = useState(currentAnggota ? "Mahasiswa" : "Umum");
    const [kota, setKota] = useState("");
    const [stepError, setStepError] = useState("");

    const form = useForm({
        nama: currentAnggota?.nama || "",
        email: currentAnggota?.email || "",
        no_hp: "",
        instansi: currentAnggota ? `Institut Teknologi Del (${currentAnggota.nim})` : "",
    });

    const handleNextStep = () => {
        setStepError("");
        if (step === 1) {
            if (!namaTim.trim()) {
                setStepError("Nama tim wajib diisi.");
                return;
            }
            if (!form.data.nama.trim()) {
                form.setData("nama", namaTim.trim());
            }
            setStep(2);
            return;
        }
        if (step === 2) {
            if (!form.data.nama.trim() || !form.data.email.trim() || !form.data.no_hp.trim()) {
                setStepError("Nama ketua, Email, dan No. HP wajib diisi.");
                return;
            }
            setStep(3);
        }
    };

    const handleSubmitDaftar = (e) => {
        e.preventDefault();
        setStepError("");
        const instansiLengkap = [
            form.data.instansi.trim() || null,
            kota.trim() || null,
            statusPeserta ? `(${statusPeserta})` : null,
        ]
            .filter(Boolean)
            .join(" - ")
            .slice(0, 150);

        form.transform((data) => ({
            ...data,
            nama: (data.nama || namaTim).trim(),
            instansi: instansiLengkap,
        }));
        form.post(`/event/${event.id}/daftar`, {
            preserveScroll: true,
        });
    };

    // Inline Cek Status Pendaftaran state
    const [cekNomor, setCekNomor] = useState(cekQuery?.nomor || "");
    const [cekEmail, setCekEmail] = useState(cekQuery?.email || "");

    const handleCekStatus = (e) => {
        e.preventDefault();
        if (!cekNomor.trim() || !cekEmail.trim()) return;
        router.get(
            `/event/${event.id}`,
            { cek_nomor: cekNomor.trim(), cek_email: cekEmail.trim() },
            { preserveScroll: true, preserveState: true }
        );
    };

    const scrollToForm = () => {
        const el = document.getElementById("formulir-pendaftaran");
        if (el) el.scrollIntoView({ behavior: "smooth", block: "start" });
    };

    return (
        <PublicLayout title={event.judul}>
            {/* 1. HERO EVENT DETAIL — Split Light Left + Navy Wave Right + Ring + Bottom Wave persis Figma */}
            <section className="figma-evd-hero">
                <div className="figma-evd-hero-wave-right" aria-hidden="true">
                    <svg viewBox="0 0 760 440" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="evdWaveNavy" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stopColor="#6D95CE" />
                                <stop offset="48%" stopColor="#355F9F" />
                                <stop offset="100%" stopColor="#162D68" />
                            </linearGradient>
                        </defs>
                        <path
                            d="M175,0 C75,85 52,210 132,310 C175,365 110,410 120,440 L760,440 L760,0 Z"
                            fill="#CFE0F5"
                            opacity="0.95"
                        />
                        <path
                            d="M235,0 C140,85 120,210 200,315 C242,368 182,412 192,440 L760,440 L760,0 Z"
                            fill="url(#evdWaveNavy)"
                        />
                        <circle
                            cx="655"
                            cy="95"
                            r="118"
                            fill="none"
                            stroke="#3B68D6"
                            strokeWidth="26"
                            opacity="0.58"
                        />
                    </svg>
                </div>

                <div className="container figma-evd-hero-grid">
                    <div>
                        <span className="figma-evd-badge">
                            Event unggulan &middot; Divisi {event.divisi_short || "HIMASTI"}
                        </span>

                        <h1>{event.judul}</h1>

                        <p className="figma-evd-hero-desc">
                            {event.deskripsi ||
                                "Kompetisi teknologi dan seminar nasional untuk pelajar dan mahasiswa se-Indonesia."}
                        </p>

                        <p className="figma-evd-hero-meta" style={{ fontSize: "13.5px", color: "#334155", marginBottom: "18px", fontWeight: 600 }}>
                            {event.tanggal} &middot; {event.waktu} &middot; {event.tempat} &middot; Biaya:{" "}
                            {event.biaya > 0 ? formatRupiah(event.biaya) : "Gratis"} &middot; Kuota: {event.sisa_kuota}/{event.kuota}
                        </p>

                        <button type="button" className="figma-evd-cta" onClick={scrollToForm}>
                            Daftar sekarang
                        </button>

                        <div className="figma-evd-countdown-label">Pendaftaran ditutup dalam:</div>
                        <div className="figma-evd-countdown-row" aria-label="Hitung mundur penutupan pendaftaran">
                            <div className="figma-evd-cd-box">
                                <strong>{countdown.hari}</strong>
                                <span>hari</span>
                            </div>
                            <div className="figma-evd-cd-box">
                                <strong>{countdown.jam}</strong>
                                <span>jam</span>
                            </div>
                            <div className="figma-evd-cd-box">
                                <strong>{countdown.menit}</strong>
                                <span>menit</span>
                            </div>
                            <div className="figma-evd-cd-box">
                                <strong>{countdown.detik}</strong>
                                <span>detik</span>
                            </div>
                        </div>
                    </div>

                    <div className="figma-evd-photo-frame">
                        <MediaImage
                            src={event.image_url}
                            alt={event.judul}
                            label={event.judul}
                            height={295}
                            style={{ borderRadius: 0 }}
                        />
                    </div>
                </div>

                <svg className="figma-event-banner-wave-bot" viewBox="0 0 1440 28" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,12 C280,0 560,26 920,14 C1180,5 1340,18 1440,10 L1440,28 L0,28 Z" fill="#FAFBFD" />
                </svg>
            </section>

            <div style={{ background: "#FAFBFD" }}>
                {/* FORMULIR PENDAFTARAN — Kartu Putih 3 Langkah Persis Figma */}
                <section id="formulir-pendaftaran" className="section" style={{ paddingTop: "32px", paddingBottom: "18px" }}>
                    <div className="container">
                        <div className="figma-evd-form-card">
                            <div className="figma-evd-form-head">
                                <h2>Formulir Pendaftaran</h2>
                                <span className="figma-evd-form-step">Langkah {step} dari 3</span>
                            </div>

                            {stepError && (
                                <div className="alert alert-danger" style={{ marginBottom: "16px" }}>
                                    {stepError}
                                </div>
                            )}

                            {!event.pendaftaran_masih_dibuka && (
                                <div className="alert alert-warn" style={{ marginBottom: "16px" }}>
                                    Pendaftaran untuk event ini sudah ditutup atau kuota peserta telah penuh.
                                </div>
                            )}

                            {event.pendaftaran_masih_dibuka && butuhLoginAnggota && (
                                <div className="alert alert-info" style={{ marginBottom: "16px", display: "flex", alignItems: "center", justifyContent: "space-between", gap: "12px", flexWrap: "wrap" }}>
                                    <span>
                                        Event ini khusus <strong>Anggota Aktif HIMASTI</strong>. Silakan masuk menggunakan Akun SDI terlebih dahulu.
                                    </span>
                                    <Link href="/login?tab=anggota" className="figma-evd-pill-btn">
                                        Masuk Akun SDI
                                    </Link>
                                </div>
                            )}

                            <form onSubmit={handleSubmitDaftar}>
                                {step === 1 && (
                                    <div className="figma-evd-fieldset">
                                        <span className="figma-evd-fieldset-legend">Data tim</span>
                                        <div className="figma-evd-fields-4">
                                            <div className="figma-evd-field">
                                                <label htmlFor="evd-nama-tim">Nama tim *</label>
                                                <input
                                                    id="evd-nama-tim"
                                                    type="text"
                                                    className="figma-evd-input"
                                                    placeholder="Nama tim"
                                                    value={namaTim}
                                                    onChange={(e) => setNamaTim(e.target.value)}
                                                />
                                            </div>
                                            <div className="figma-evd-field">
                                                <label htmlFor="evd-status-peserta">Status *</label>
                                                <select
                                                    id="evd-status-peserta"
                                                    className="figma-evd-input"
                                                    value={statusPeserta}
                                                    onChange={(e) => setStatusPeserta(e.target.value)}
                                                >
                                                    <option value="Umum">Umum</option>
                                                    <option value="Mahasiswa">Mahasiswa</option>
                                                </select>
                                            </div>
                                            <div className="figma-evd-field">
                                                <label htmlFor="evd-instansi">Asal instansi</label>
                                                <input
                                                    id="evd-instansi"
                                                    type="text"
                                                    className="figma-evd-input"
                                                    placeholder="Universitas / sekolah (opsional)"
                                                    value={form.data.instansi}
                                                    onChange={(e) => form.setData("instansi", e.target.value)}
                                                />
                                            </div>
                                            <div className="figma-evd-field">
                                                <label htmlFor="evd-kota">Kota</label>
                                                <input
                                                    id="evd-kota"
                                                    type="text"
                                                    className="figma-evd-input"
                                                    placeholder="Kota"
                                                    value={kota}
                                                    onChange={(e) => setKota(e.target.value)}
                                                />
                                            </div>
                                        </div>
                                    </div>
                                )}

                                {step === 2 && (
                                    <div className="figma-evd-fieldset">
                                        <span className="figma-evd-fieldset-legend">Data ketua &amp; kontak</span>
                                        <div className="figma-evd-fields-4">
                                            <div className="figma-evd-field">
                                                <label htmlFor="evd-nama-ketua">Nama lengkap ketua *</label>
                                                <input
                                                    id="evd-nama-ketua"
                                                    type="text"
                                                    className="figma-evd-input"
                                                    placeholder="Nama lengkap"
                                                    readOnly={Boolean(currentAnggota)}
                                                    value={form.data.nama}
                                                    onChange={(e) => form.setData("nama", e.target.value)}
                                                />
                                            </div>
                                            <div className="figma-evd-field">
                                                <label htmlFor="evd-email">Email aktif *</label>
                                                <input
                                                    id="evd-email"
                                                    type="email"
                                                    className="figma-evd-input"
                                                    placeholder="email@kampus.ac.id"
                                                    readOnly={Boolean(currentAnggota)}
                                                    value={form.data.email}
                                                    onChange={(e) => form.setData("email", e.target.value)}
                                                />
                                            </div>
                                            <div className="figma-evd-field">
                                                <label htmlFor="evd-hp">No. HP / WhatsApp *</label>
                                                <input
                                                    id="evd-hp"
                                                    type="text"
                                                    className="figma-evd-input"
                                                    placeholder="0812xxxxxxxx"
                                                    value={form.data.no_hp}
                                                    onChange={(e) => form.setData("no_hp", e.target.value)}
                                                />
                                            </div>
                                            <div className="figma-evd-field">
                                                <label>Sisa kuota</label>
                                                <input
                                                    type="text"
                                                    className="figma-evd-input"
                                                    readOnly
                                                    value={`${event.sisa_kuota} / ${event.kuota} peserta`}
                                                />
                                            </div>
                                        </div>
                                    </div>
                                )}

                                {step === 3 && (
                                    <div className="figma-evd-fieldset">
                                        <span className="figma-evd-fieldset-legend">Konfirmasi pendaftaran</span>
                                        <div className="figma-evd-fields-4">
                                            <div className="figma-evd-field">
                                                <label>Tim &amp; Ketua</label>
                                                <input
                                                    type="text"
                                                    className="figma-evd-input"
                                                    readOnly
                                                    value={`${namaTim} (${form.data.nama})`}
                                                />
                                            </div>
                                            <div className="figma-evd-field">
                                                <label>Status &amp; Instansi</label>
                                                <input
                                                    type="text"
                                                    className="figma-evd-input"
                                                    readOnly
                                                    value={`${statusPeserta}${form.data.instansi.trim() ? ` · ${form.data.instansi.trim()}` : ""}${kota.trim() ? ` · ${kota.trim()}` : ""}`}
                                                />
                                            </div>
                                            <div className="figma-evd-field">
                                                <label>Kontak</label>
                                                <input
                                                    type="text"
                                                    className="figma-evd-input"
                                                    readOnly
                                                    value={`${form.data.email} · ${form.data.no_hp}`}
                                                />
                                            </div>
                                            <div className="figma-evd-field">
                                                <label>Biaya &amp; Jadwal</label>
                                                <input
                                                    type="text"
                                                    className="figma-evd-input"
                                                    readOnly
                                                    value={`${event.biaya > 0 ? formatRupiah(event.biaya) : "Gratis"} · ${event.tanggal}`}
                                                />
                                            </div>
                                        </div>
                                    </div>
                                )}

                                <div className="figma-evd-actions">
                                    {step > 1 && (
                                        <button
                                            type="button"
                                            className="figma-evd-pill-outline"
                                            onClick={() => {
                                                setStepError("");
                                                setStep((s) => Math.max(1, s - 1));
                                            }}
                                        >
                                            Kembali
                                        </button>
                                    )}

                                    {step < 3 ? (
                                        <button
                                            type="button"
                                            className="figma-evd-pill-btn"
                                            disabled={!event.pendaftaran_masih_dibuka || butuhLoginAnggota}
                                            onClick={handleNextStep}
                                        >
                                            Lanjut
                                        </button>
                                    ) : (
                                        <button
                                            type="submit"
                                            className="figma-evd-pill-btn"
                                            disabled={form.processing || !event.pendaftaran_masih_dibuka || butuhLoginAnggota}
                                        >
                                            {form.processing ? "Mendaftarkan..." : "Daftar sekarang"}
                                        </button>
                                    )}
                                </div>
                            </form>
                        </div>
                    </div>
                </section>

                {/* CEK STATUS PENDAFTARAN — Kartu Putih 4 Kolom Persis Figma */}
                <section className="section" style={{ paddingTop: "10px", paddingBottom: "64px" }}>
                    <div className="container">
                        <div className="figma-evd-form-card">
                            <div className="figma-evd-form-head">
                                <h2>Cek Status Pendaftaran</h2>
                                <span className="figma-evd-form-step">Nomor &amp; email</span>
                            </div>

                            <form onSubmit={handleCekStatus}>
                                <div className="figma-evd-fieldset">
                                    <span className="figma-evd-fieldset-legend">Data pendaftaran</span>
                                    <div className="figma-evd-fields-4">
                                        <div className="figma-evd-field">
                                            <label htmlFor="cek-nomor">Nomor pendaftaran *</label>
                                            <input
                                                id="cek-nomor"
                                                type="text"
                                                required
                                                className="figma-evd-input"
                                                placeholder="REG-xxxx"
                                                value={cekNomor}
                                                onChange={(e) => setCekNomor(e.target.value)}
                                            />
                                        </div>
                                        <div className="figma-evd-field">
                                            <label htmlFor="cek-email">Email *</label>
                                            <input
                                                id="cek-email"
                                                type="email"
                                                required
                                                className="figma-evd-input"
                                                placeholder="email pendaftar"
                                                value={cekEmail}
                                                onChange={(e) => setCekEmail(e.target.value)}
                                            />
                                        </div>
                                        <div className="figma-evd-field">
                                            <label htmlFor="cek-status">Status</label>
                                            <input
                                                id="cek-status"
                                                type="text"
                                                readOnly
                                                className="figma-evd-input"
                                                placeholder="Menunggu / Terverifikasi"
                                                value={cekHasil?.status || ""}
                                            />
                                        </div>
                                        <div className="figma-evd-field">
                                            <label htmlFor="cek-bukti">Bukti bayar</label>
                                            <input
                                                id="cek-bukti"
                                                type="text"
                                                readOnly
                                                className="figma-evd-input"
                                                placeholder="Belum / Sudah"
                                                value={cekHasil?.bukti_bayar || ""}
                                            />
                                        </div>
                                    </div>
                                </div>

                                <div className="figma-evd-actions" style={{ justifyContent: cekHasil || cekTidakDitemukan ? "space-between" : "flex-end", flexWrap: "wrap" }}>
                                    {cekHasil && (
                                        <Link
                                            href={`/event/cek-status?nomor=${encodeURIComponent(cekHasil.nomor)}&email=${encodeURIComponent(cekHasil.email)}`}
                                            className="figma-inline-link"
                                            style={{ fontSize: "13.5px" }}
                                        >
                                            Lihat detail &amp; unggah bukti bayar &rarr;
                                        </Link>
                                    )}
                                    {cekTidakDitemukan && (
                                        <span style={{ color: "#DC2626", fontSize: "13px", fontWeight: 700 }}>
                                            Data pendaftaran tidak ditemukan. Periksa kembali nomor &amp; email Anda.
                                        </span>
                                    )}
                                    <button type="submit" className="figma-evd-pill-btn">
                                        Cek
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </section>
            </div>
        </PublicLayout>
    );
}
