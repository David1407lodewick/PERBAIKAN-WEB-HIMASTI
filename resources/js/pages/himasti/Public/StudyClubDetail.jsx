import React from "react";
import { Link } from "@inertiajs/react";
import PublicLayout from "../../../himasti/layouts/PublicLayout";

export default function StudyClubDetail({ club }) {
    return (
        <PublicLayout title={`Detail Study Club — ${club?.nama || ""}`}>
            {/* Banner Terang + Gelombang Kanan + Tombol Kembali ke Akademik + Gelombang Bawah persis Figma */}
            <section className="figma-tentang-banner" style={{ paddingBottom: "58px" }}>
                <div className="figma-tentang-wave-right" aria-hidden="true">
                    <svg viewBox="0 0 640 280" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="scWaveNavy" x1="0" y1="0" x2="1" y2="1">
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
                            fill="url(#scWaveNavy)"
                        />
                    </svg>
                </div>

                <div className="container figma-tentang-banner-inner">
                    <div className="page-banner-crumb">
                        <Link href="/">Beranda</Link>
                        <span>/</span>
                        <Link href="/akademik">Akademik</Link>
                        <span>/</span>
                        <span>Detail Study Club</span>
                    </div>
                    <h1>Detail Study Club</h1>
                    <p>Jadwal, mentor, materi, dan repositori.</p>
                    <Link href="/akademik" className="figma-prestasi-cta">
                        Kembali ke Akademik
                    </Link>
                </div>

                <svg className="figma-event-banner-wave-bot" viewBox="0 0 1440 28" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,12 C280,0 560,26 920,14 C1180,5 1340,18 1440,10 L1440,28 L0,28 Z" fill="#FAFBFD" />
                </svg>
            </section>

            {/* Kartu Tunggal Detail Study Club Persis Figma */}
            <div style={{ background: "#FAFBFD" }}>
                <section className="section" style={{ paddingTop: "36px", paddingBottom: "72px" }}>
                    <div className="container">
                        <div className="figma-akd-detail-card">
                            <div className="figma-akd-detail-head-meta">
                                <span className="figma-kabar-cat-pill">Study Club</span>
                                <span>{club?.jadwal}</span>
                            </div>

                            <h2>{club?.nama}</h2>

                            <div style={{ fontSize: "13.5px", fontWeight: 800, color: "#1E293B" }}>
                                Mentor: {club?.mentor} &middot; {club?.peserta} peserta
                            </div>

                            <p style={{ fontSize: "13.5px", color: "#556782", lineHeight: 1.6 }}>
                                {club?.deskripsi}
                            </p>

                            <div className="figma-akd-detail-subhead">Materi &amp; repositori</div>

                            <div className="figma-akd-row-list">
                                {(club?.materi || []).map((m, idx) => (
                                    <div key={idx} className="figma-akd-row-item">
                                        <span className="figma-akd-row-tag">{m.tag}</span>
                                        <span>{m.judul}</span>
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
