import React, { useState } from "react";
import { Link } from "@inertiajs/react";
import PublicLayout from "../../../himasti/layouts/PublicLayout";

function formatPaslonNumber(num) {
    return String(num).padStart(2, "0");
}

export default function Pemira({ pemiraList = [] }) {
    const activePemira = pemiraList[0] || null;
    const kandidatList = activePemira?.kandidat || [];
    const totalSuara = kandidatList.reduce((acc, k) => acc + Number(k.perolehan_suara || 0), 0);
    const [openMisiId, setOpenMisiId] = useState(null);

    const toggleMisi = (id) => {
        setOpenMisiId((prev) => (prev === id ? null : id));
    };

    return (
        <PublicLayout title="Pemilihan Raya HIMASTI">
            {/* Banner Terang + Sub-Tab 5 Item + Peraturan Pemira (PDF) + Gelombang Bawah persis Figma */}
            <section className="figma-tentang-banner" style={{ paddingTop: "22px", paddingBottom: "58px" }}>
                <div className="figma-tentang-wave-right" aria-hidden="true">
                    <svg viewBox="0 0 640 280" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="pemiraWaveNavy" x1="0" y1="0" x2="1" y2="1">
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
                            fill="url(#pemiraWaveNavy)"
                        />
                    </svg>
                </div>

                <div className="container figma-tentang-banner-inner">
                    <div className="figma-event-banner-top" style={{ marginBottom: "6px" }}>
                        <div className="page-banner-crumb" style={{ marginBottom: 0 }}>
                            <Link href="/">Beranda</Link>
                            <span>/</span>
                            <span>Pemira</span>
                        </div>

                        <div className="figma-subtabs" role="tablist" aria-label="Subbagian Layanan" style={{ justifySelf: "center" }}>
                            <Link href="/oprec" className="figma-subtab" style={{ textDecoration: "none" }}>
                                Open Recruitment
                            </Link>
                            <Link href="/aspirasi" className="figma-subtab" style={{ textDecoration: "none" }}>
                                Aspirasi
                            </Link>
                            <span className="figma-subtab active" role="tab" aria-selected="true">
                                Pemira
                            </span>
                            <Link href="/store" className="figma-subtab" style={{ textDecoration: "none" }}>
                                Store
                            </Link>
                            <Link href="/akademik" className="figma-subtab" style={{ textDecoration: "none" }}>
                                Pusat Akademik
                            </Link>
                        </div>
                    </div>

                    <h1>{activePemira?.nama || "Pemilihan Raya HIMASTI 2026"}</h1>
                    <p>
                        Pemilihan Ketua Himpunan dan anggota MPH periode 2026/2027. Diselenggarakan oleh Panitia Pemira yang dibentuk MPH. Satu NIM, satu suara.
                    </p>
                    <a
                        href="#hasil-pemira"
                        className="figma-prestasi-cta"
                        onClick={(e) => {
                            e.preventDefault();
                            const el = document.getElementById("hasil-pemira");
                            if (el) el.scrollIntoView({ behavior: "smooth", block: "start" });
                        }}
                    >
                        Peraturan Pemira (PDF)
                    </a>
                </div>

                <svg className="figma-event-banner-wave-bot" viewBox="0 0 1440 28" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,12 C280,0 560,26 920,14 C1180,5 1340,18 1440,10 L1440,28 L0,28 Z" fill="#FAFBFD" />
                </svg>
            </section>

            <div style={{ background: "#FAFBFD" }}>
                {/* 1. Pasangan Calon Ketua & Wakil — 2 Kartu Putih Persis Figma */}
                <section className="section" style={{ paddingTop: "32px", paddingBottom: "28px" }}>
                    <div className="container stack" style={{ gap: "22px" }}>
                        <h2 style={{ color: "#0F1B4C", fontSize: "clamp(21px, 2.2vw, 26px)", fontWeight: 800 }}>
                            Pasangan Calon Ketua &amp; Wakil
                        </h2>

                        {kandidatList.length === 0 ? (
                            <div className="empty">Daftar pasangan calon belum dipublikasikan.</div>
                        ) : (
                            <div className="grid-2" style={{ gap: "24px" }}>
                                {kandidatList.map((k) => {
                                    const num = formatPaslonNumber(k.nomor_urut);
                                    const isMisiOpen = openMisiId === k.id;
                                    return (
                                        <article key={k.id} className="figma-pemira-card">
                                            <div className="figma-pemira-num">{num}</div>

                                            <div className="figma-pemira-photo">
                                                {k.image_url ? (
                                                    <img src={k.image_url} alt={k.nama} />
                                                ) : (
                                                    <>
                                                        <span className="figma-pemira-photo-deco-yellow" aria-hidden="true" />
                                                        <span className="figma-pemira-photo-deco-blue" aria-hidden="true" />
                                                        <span style={{ position: "relative", zIndex: 2 }}>
                                                            [Foto paslon {k.nomor_urut}]
                                                        </span>
                                                    </>
                                                )}
                                            </div>

                                            <h3 className="figma-pemira-name">{k.nama}</h3>
                                            <div className="figma-pemira-angkatan">Angkatan 2023 &middot; 2024</div>
                                            <p className="figma-pemira-visi">
                                                <strong>Visi:</strong> {k.visi}
                                            </p>

                                            <div className="figma-pemira-links">
                                                <button
                                                    type="button"
                                                    className="figma-pemira-link"
                                                    onClick={() => toggleMisi(k.id)}
                                                >
                                                    Misi &amp; program
                                                </button>
                                                <button
                                                    type="button"
                                                    className="figma-pemira-link"
                                                    onClick={() => toggleMisi(k.id)}
                                                >
                                                    Video debat
                                                </button>
                                                <button
                                                    type="button"
                                                    className="figma-pemira-link"
                                                    onClick={() => toggleMisi(k.id)}
                                                >
                                                    CV
                                                </button>
                                            </div>

                                            {isMisiOpen && k.misi && (
                                                <div
                                                    style={{
                                                        width: "100%",
                                                        textAlign: "left",
                                                        background: "#F5F8FF",
                                                        border: "1px solid #DDE7F8",
                                                        borderRadius: "12px",
                                                        padding: "14px 16px",
                                                        fontSize: "13px",
                                                        color: "#334155",
                                                        whiteSpace: "pre-line",
                                                        lineHeight: 1.6,
                                                    }}
                                                >
                                                    <strong style={{ color: "#0F1B4C", display: "block", marginBottom: "6px" }}>
                                                        Misi &amp; Program Paslon {num}:
                                                    </strong>
                                                    {k.misi}
                                                </div>
                                            )}
                                        </article>
                                    );
                                })}
                            </div>
                        )}
                    </div>
                </section>

                {/* 2. Hasil — Kartu Putih Tabel 3 Kolom Persis Figma */}
                <section id="hasil-pemira" className="section" style={{ paddingTop: "8px", paddingBottom: "72px" }}>
                    <div className="container">
                        <div className="figma-pemira-hasil-card">
                            <h2>Hasil</h2>
                            <p className="figma-pemira-hasil-sub">Ditampilkan setelah pemungutan suara ditutup.</p>

                            <div style={{ overflowX: "auto" }}>
                                <table className="figma-pemira-hasil-table">
                                    <thead>
                                        <tr>
                                            <th style={{ width: "160px" }}>PASLON</th>
                                            <th style={{ width: "180px" }}>SUARA</th>
                                            <th>PERSENTASE</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {kandidatList.map((k) => {
                                            const persen = totalSuara > 0 ? Math.round((k.perolehan_suara / totalSuara) * 100) : 0;
                                            return (
                                                <tr key={k.id}>
                                                    <td>{formatPaslonNumber(k.nomor_urut)}</td>
                                                    <td>{activePemira?.hasil_diumumkan ? k.perolehan_suara : "—"}</td>
                                                    <td>{activePemira?.hasil_diumumkan ? `${persen}%` : "—"}</td>
                                                </tr>
                                            );
                                        })}
                                        <tr>
                                            <td>Golput</td>
                                            <td>{activePemira?.hasil_diumumkan ? 0 : "—"}</td>
                                            <td>{activePemira?.hasil_diumumkan ? "0%" : "—"}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div className="figma-asp-footnote">
                                Partisipasi: {activePemira?.hasil_diumumkan ? "100%" : "—"} dari{" "}
                                {activePemira?.hasil_diumumkan ? totalSuara : "—"} pemilih terdaftar
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </PublicLayout>
    );
}
