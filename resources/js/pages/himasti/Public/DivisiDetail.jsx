import React from "react";
import { Link } from "@inertiajs/react";
import PublicLayout from "../../../himasti/layouts/PublicLayout";

function statusClass(status) {
    if (status === "Berjalan") return "figma-pk-pill-berjalan";
    if (status === "Selesai") return "figma-pk-pill-selesai";
    return "figma-pk-pill-rencana";
}

function statusLabel(status) {
    if (status === "Rencana") return "Direncanakan";
    return status || "Direncanakan";
}

export default function DivisiDetail({ divisi, divisiLain = [] }) {
    const pengurusList = divisi.pengurus || [];
    const pengurusSlots = [
        ...pengurusList,
        ...Array.from({ length: Math.max(0, 8 - pengurusList.length) }, (_, i) => {
            const stafNo = Math.max(1, pengurusList.length - 1 + i);
            return {
                id: `slot-${i}`,
                nama: `Staf ${divisi.nama} ${stafNo}`,
                jabatan: `Anggota ${divisi.nama}`,
                image_url: null,
            };
        }),
    ];
    const prokerList = divisi.program_kerja || [];
    const fungsiList = divisi.fungsi_tujuan || [];
    const bagianList = divisi.bagian_divisi || [];

    return (
        <PublicLayout title={divisi.nama}>
            {/* Sub-Tab Pill Switcher 3 Item persis Figma: Profil & LPJ | Kabinet | Divisi */}
            <div className="figma-subtabs-wrap">
                <div className="figma-subtabs" role="tablist" aria-label="Subbagian Tentang HIMASTI">
                    <Link href="/tentang" className="figma-subtab" style={{ textDecoration: "none" }}>
                        Profil &amp; LPJ
                    </Link>
                    <Link href="/tentang#pengurus" className="figma-subtab" style={{ textDecoration: "none" }}>
                        Kabinet
                    </Link>
                    <span className="figma-subtab active" role="tab" aria-selected="true">
                        Divisi
                    </span>
                    <Link href="/anggota" className="figma-subtab" style={{ textDecoration: "none" }}>
                        Anggota &amp; Alumni
                    </Link>
                </div>
            </div>

            {/* Banner Terang + Gelombang S-Curve Kanan + Garis Teal Bawah persis Figma */}
            <section className="figma-tentang-banner figma-divisi-banner">
                <div className="figma-tentang-wave-right" aria-hidden="true">
                    <svg viewBox="0 0 640 280" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="divisiWaveNavy" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stopColor="#6D95CE" />
                                <stop offset="50%" stopColor="#355F9F" />
                                <stop offset="100%" stopColor="#162D68" />
                            </linearGradient>
                        </defs>
                        <path
                            d="M158,0 C74,44 68,108 118,160 C158,200 94,242 108,280 L640,280 L640,0 Z"
                            fill="#CFE0F5"
                            opacity="0.95"
                        />
                        <path
                            d="M212,0 C130,44 124,110 174,162 C214,202 152,244 166,280 L640,280 L640,0 Z"
                            fill="url(#divisiWaveNavy)"
                        />
                    </svg>
                </div>

                <div className="container figma-tentang-banner-inner">
                    <div className="page-banner-crumb">
                        <Link href="/">Beranda</Link>
                        <span>/</span>
                        <Link href="/tentang#pengurus">Kabinet</Link>
                        <span>/</span>
                        <span>{divisi.nama}</span>
                    </div>

                    <h1>{divisi.nama}</h1>
                    <p>{divisi.deskripsi}</p>

                    <div className="row" style={{ marginTop: "20px", gap: "10px" }}>
                        {divisi.kepala && (
                            <span className="figma-divisi-meta-pill">Kepala: {divisi.kepala}</span>
                        )}
                        {divisi.wakil && (
                            <span className="figma-divisi-meta-pill">Wakil: {divisi.wakil}</span>
                        )}
                        <span className="figma-divisi-meta-pill">
                            {prokerList.length} program kerja
                        </span>
                    </div>
                </div>
            </section>

            <div style={{ background: "#FAFBFD" }}>
                {/* 1. Fungsi & Tujuan (kiri) + Bagian di dalam divisi (kanan) */}
                <section className="section">
                    <div className="container">
                        <div className="figma-divisi-intro-grid">
                            <div className="stack" style={{ gap: "14px" }}>
                                <h2 style={{ color: "#0F1B4C", fontSize: "clamp(23px, 2.3vw, 28px)" }}>
                                    Fungsi &amp; Tujuan
                                </h2>
                                <ul className="figma-fungsi-list">
                                    {fungsiList.map((item, idx) => (
                                        <li key={idx}>{item}</li>
                                    ))}
                                </ul>
                            </div>

                            <div className="figma-bagian-card">
                                <h3 style={{ color: "#0F1B4C", fontSize: "19px", marginBottom: "6px" }}>
                                    Bagian di dalam divisi
                                </h3>
                                <div>
                                    {bagianList.map((bagian) => (
                                        <div key={bagian} className="figma-bagian-item">
                                            <strong>{bagian}</strong>
                                            <span>Lihat program kerja terkait di bagian bawah halaman.</span>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {/* 2. Pengurus Divisi — 4 Kolom Kartu Potret Warna-Warni Figma */}
                <section className="section" style={{ paddingTop: "10px" }}>
                    <div className="container stack" style={{ gap: "20px" }}>
                        <h2 style={{ color: "#0F1B4C", fontSize: "clamp(23px, 2.3vw, 28px)" }}>
                            Pengurus Divisi
                        </h2>

                        <div className="figma-divisi-pengurus-grid">
                            {pengurusSlots.map((pg, idx) => (
                                <div key={pg.id} className={`figma-bph-card figma-bph-theme-${idx % 5}`}>
                                    {pg.image_url ? (
                                        <>
                                            <img src={pg.image_url} alt={pg.nama} className="figma-bph-photo" />
                                            <div className="figma-bph-scrim" />
                                        </>
                                    ) : (
                                        <div className="figma-bph-silhouette" aria-hidden="true">
                                            <svg viewBox="0 0 180 200" width="145" height="165" fill="#FFFFFF">
                                                <circle cx="90" cy="58" r="38" />
                                                <path d="M18,186 C18,136 48,108 90,108 C132,108 162,136 162,186 Z" />
                                            </svg>
                                        </div>
                                    )}

                                    <div className="figma-bph-info">
                                        <strong className="figma-bph-name">{pg.nama}</strong>
                                        <span className="figma-bph-role">{pg.jabatan}</span>
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                </section>

                {/* 3. Program Kerja Divisi — 2 Kolom Kartu Putih Bersih */}
                <section className="section" style={{ paddingTop: "12px" }}>
                    <div className="container stack" style={{ gap: "20px" }}>
                        <h2 style={{ color: "#0F1B4C", fontSize: "clamp(23px, 2.3vw, 28px)" }}>
                            Program Kerja Divisi
                        </h2>

                        {prokerList.length === 0 ? (
                            <div className="empty">Belum ada program kerja pada divisi ini.</div>
                        ) : (
                            <div className="figma-divisi-proker-grid">
                                {prokerList.map((pk) => (
                                    <article key={pk.id} className="figma-divisi-proker-card">
                                        <div className="stack" style={{ gap: "10px" }}>
                                            <div className="row-between" style={{ alignItems: "flex-start", gap: "12px" }}>
                                                <h3 style={{ fontSize: "18.5px", color: "#0F1B4C", lineHeight: 1.32 }}>
                                                    {pk.nama}
                                                </h3>
                                                <span className={statusClass(pk.status)}>
                                                    {statusLabel(pk.status)}
                                                </span>
                                            </div>

                                            <p className="muted" style={{ fontSize: "14.5px", lineHeight: 1.55 }}>
                                                {pk.deskripsi || "Program kerja resmi divisi HIMASTI Institut Teknologi Del."}
                                            </p>

                                            <div style={{ fontSize: "13.5px", color: "#64748B", fontWeight: 600 }}>
                                                Pelaksanaan {pk.tanggal_mulai || "-"} &middot; PJ: {pk.penanggung_jawab}
                                            </div>
                                        </div>

                                        <div>
                                            <Link href={`/proker/${pk.id}`} className="figma-inline-link" style={{ fontSize: "14px" }}>
                                                Detail &amp; laporan &rarr;
                                            </Link>
                                        </div>
                                    </article>
                                ))}
                            </div>
                        )}
                    </div>
                </section>

                {/* 4. Divisi Lain — Pill Gradient Border menuju 6 Divisi Lainnya */}
                {divisiLain.length > 0 && (
                    <section className="section" style={{ paddingTop: "8px", paddingBottom: "56px" }}>
                        <div className="container">
                            <h2 style={{ color: "#0F1B4C", fontSize: "clamp(22px, 2.2vw, 26px)" }}>
                                Divisi lain
                            </h2>
                            <div className="figma-divisi-lain-row">
                                {divisiLain.map((item) => (
                                    <Link key={item.key} href={item.href} className="figma-divisi-lain-pill">
                                        {item.label}
                                    </Link>
                                ))}
                            </div>
                        </div>
                    </section>
                )}
            </div>
        </PublicLayout>
    );
}
