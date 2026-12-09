import React from "react";
import { Link } from "@inertiajs/react";
import PublicLayout from "../../../himasti/layouts/PublicLayout";

export default function BeasiswaMagang({ diperbarui = "08 Des 2026", items = [] }) {
    return (
        <PublicLayout title="Info Beasiswa & Magang">
            {/* Banner Terang + Gelombang Kanan + Tombol Kembali ke Akademik + Gelombang Bawah persis Figma */}
            <section className="figma-tentang-banner" style={{ paddingBottom: "58px" }}>
                <div className="figma-tentang-wave-right" aria-hidden="true">
                    <svg viewBox="0 0 640 280" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="bmWaveNavy" x1="0" y1="0" x2="1" y2="1">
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
                            fill="url(#bmWaveNavy)"
                        />
                    </svg>
                </div>

                <div className="container figma-tentang-banner-inner">
                    <div className="page-banner-crumb">
                        <Link href="/">Beranda</Link>
                        <span>/</span>
                        <Link href="/akademik">Akademik</Link>
                        <span>/</span>
                        <span>Info Beasiswa &amp; Magang</span>
                    </div>
                    <h1>Info Beasiswa &amp; Magang</h1>
                    <p>Semua informasi peluang untuk mahasiswa.</p>
                    <Link href="/akademik" className="figma-prestasi-cta">
                        Kembali ke Akademik
                    </Link>
                </div>

                <svg className="figma-event-banner-wave-bot" viewBox="0 0 1440 28" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,12 C280,0 560,26 920,14 C1180,5 1340,18 1440,10 L1440,28 L0,28 Z" fill="#FAFBFD" />
                </svg>
            </section>

            {/* Kartu Tunggal Info Beasiswa & Magang Persis Figma */}
            <div style={{ background: "#FAFBFD" }}>
                <section className="section" style={{ paddingTop: "36px", paddingBottom: "72px" }}>
                    <div className="container">
                        <div className="figma-akd-detail-card">
                            <div className="figma-akd-detail-head-meta">
                                <span className="figma-kabar-cat-pill">Informasi</span>
                                <span>Diperbarui {diperbarui}</span>
                            </div>

                            <h2>Beasiswa &amp; Magang</h2>

                            <div className="figma-akd-row-list">
                                {items.map((item, idx) => (
                                    <div key={idx} className="figma-akd-row-item">
                                        <span className="figma-akd-row-tag">{item.tag}</span>
                                        <span>{item.judul}</span>
                                    </div>
                                ))}
                            </div>

                            <div style={{ marginTop: "8px" }}>
                                <Link href="/akademik" className="figma-evd-pill-btn">
                                    Kembali ke Pusat Akademik
                                </Link>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </PublicLayout>
    );
}
