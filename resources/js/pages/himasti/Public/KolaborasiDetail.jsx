import React from "react";
import { Link } from "@inertiajs/react";
import PublicLayout from "../../../himasti/layouts/PublicLayout";

export default function KolaborasiDetail({ crumb, title, subtitle, sections = [] }) {
    return (
        <PublicLayout title={title || "Kolaborasi & Kerja Sama"}>
            {/* Sub-Tab Pill Switcher 2 Item persis Figma: Kontak | Kolaborasi */}
            <div className="figma-subtabs-wrap">
                <div className="figma-subtabs" role="tablist" aria-label="Subbagian Kontak">
                    <Link href="/kontak" className="figma-subtab" style={{ textDecoration: "none" }}>
                        Kontak
                    </Link>
                    <Link href="/kerja-sama" className="figma-subtab active" role="tab" aria-selected="true" style={{ textDecoration: "none" }}>
                        Kolaborasi
                    </Link>
                </div>
            </div>

            {/* Banner Terang + Gelombang Kanan + Gelombang Bawah Halus persis Figma */}
            <section className="figma-tentang-banner" style={{ paddingBottom: "56px" }}>
                <div className="figma-tentang-wave-right" aria-hidden="true">
                    <svg viewBox="0 0 640 280" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="kolabDetWaveNavy" x1="0" y1="0" x2="1" y2="1">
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
                            fill="url(#kolabDetWaveNavy)"
                        />
                    </svg>
                </div>

                <div className="container figma-tentang-banner-inner">
                    <div className="page-banner-crumb">
                        <Link href="/">Beranda</Link>
                        <span>/</span>
                        <Link href="/kerja-sama">Kolaborasi</Link>
                        <span>/</span>
                        <span>{crumb || title}</span>
                    </div>
                    <h1>{title}</h1>
                    <p>{subtitle}</p>
                </div>

                <svg className="figma-event-banner-wave-bot" viewBox="0 0 1440 28" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,12 C280,0 560,26 920,14 C1180,5 1340,18 1440,10 L1440,28 L0,28 Z" fill="#FAFBFD" />
                </svg>
            </section>

            {/* 2 Seksi Kartu 3 Kolom + 2 Tombol Bawah Persis Figma */}
            <div style={{ background: "#FAFBFD" }}>
                <section className="section" style={{ paddingTop: "32px", paddingBottom: "72px" }}>
                    <div className="container stack" style={{ gap: "34px" }}>
                        {sections.map((sec) => (
                            <div key={sec.heading} className="stack" style={{ gap: "16px" }}>
                                <h2 style={{ color: "#0F172A", fontSize: "clamp(20px, 2vw, 24px)", fontWeight: 800 }}>
                                    {sec.heading}
                                </h2>
                                <div className="grid-3">
                                    {(sec.items || []).map((item) => (
                                        <article key={item.id} className="figma-ang-card" style={{ padding: "18px 20px" }}>
                                            <div className="figma-ang-avatar" style={{ width: "44px", height: "44px", borderRadius: "10px" }}>
                                                {item.logo_url && <img src={item.logo_url} alt={item.nama} loading="lazy" />}
                                            </div>
                                            <div className="figma-ang-info">
                                                <div className="figma-ang-name">{item.nama}</div>
                                                <div className="figma-ang-angkatan">{item.sub}</div>
                                            </div>
                                        </article>
                                    ))}
                                </div>
                            </div>
                        ))}

                        <div className="figma-store-featured-actions" style={{ marginTop: "4px" }}>
                            <Link href="/kerja-sama" className="figma-evd-pill-btn">
                                Kembali ke Kolaborasi
                            </Link>
                            <Link href="/kontak" className="figma-store-wa-btn">
                                Hubungi Kami
                            </Link>
                        </div>
                    </div>
                </section>
            </div>
        </PublicLayout>
    );
}
