import React from "react";
import { Link } from "@inertiajs/react";
import { Handshake, Megaphone, Users } from "lucide-react";
import PublicLayout from "../../../himasti/layouts/PublicLayout";

const KOLABORASI_CARDS = [
    {
        href: "/kerja-sama/sponsorship",
        title: "Sponsorship",
        desc: "Dukung event HIMASTI dan jangkau 300+ mahasiswa Informatika.",
        icon: Handshake,
    },
    {
        href: "/kerja-sama/media-partner",
        title: "Media Partner",
        desc: "Pertukaran publikasi event dengan himpunan/komunitas lain.",
        icon: Megaphone,
    },
    {
        href: "/kerja-sama/studi-banding",
        title: "Studi Banding & Kunjungan",
        desc: "Saling belajar tata kelola himpunan antarkampus.",
        icon: Users,
    },
];

export default function KerjaSama() {
    return (
        <PublicLayout title="Kolaborasi & Kerja Sama">
            {/* Sub-Tab Pill Switcher 2 Item persis Figma: Kontak | Kolaborasi */}
            <div className="figma-subtabs-wrap">
                <div className="figma-subtabs" role="tablist" aria-label="Subbagian Kontak">
                    <Link href="/kontak" className="figma-subtab" style={{ textDecoration: "none" }}>
                        Kontak
                    </Link>
                    <span className="figma-subtab active" role="tab" aria-selected="true">
                        Kolaborasi
                    </span>
                </div>
            </div>

            {/* Banner Terang + Gelombang Kanan + Gelombang Bawah Halus persis Figma */}
            <section className="figma-tentang-banner" style={{ paddingBottom: "56px" }}>
                <div className="figma-tentang-wave-right" aria-hidden="true">
                    <svg viewBox="0 0 640 280" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="kolabWaveNavy" x1="0" y1="0" x2="1" y2="1">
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
                            fill="url(#kolabWaveNavy)"
                        />
                    </svg>
                </div>

                <div className="container figma-tentang-banner-inner">
                    <div className="page-banner-crumb">
                        <Link href="/">Beranda</Link>
                        <span>/</span>
                        <span>Kolaborasi</span>
                    </div>
                    <h1>Kolaborasi &amp; Kerja Sama</h1>
                    <p>
                        Peluang sponsorship, media partner, studi banding, dan kolaborasi program untuk perusahaan, komunitas, dan himpunan kampus lain.
                    </p>
                </div>

                <svg className="figma-event-banner-wave-bot" viewBox="0 0 1440 28" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,12 C280,0 560,26 920,14 C1180,5 1340,18 1440,10 L1440,28 L0,28 Z" fill="#FAFBFD" />
                </svg>
            </section>

            {/* 3 Kartu Kolaborasi Persis Figma — masing-masing mengarah ke halaman detailnya */}
            <div style={{ background: "#FAFBFD" }}>
                <section className="section" style={{ paddingTop: "36px", paddingBottom: "78px" }}>
                    <div className="container">
                        <div className="grid-3">
                            {KOLABORASI_CARDS.map((card) => {
                                const Icon = card.icon;
                                return (
                                    <Link
                                        key={card.title}
                                        href={card.href}
                                        className="figma-akd-club-card"
                                        style={{ textDecoration: "none", padding: "24px 24px 26px" }}
                                    >
                                        <span className="figma-akd-code-icon" aria-hidden="true">
                                            <Icon size={18} />
                                        </span>
                                        <h3 style={{ fontSize: "16.5px", marginTop: "4px" }}>{card.title}</h3>
                                        <p className="figma-akd-club-meta" style={{ fontSize: "13.5px" }}>
                                            {card.desc}
                                        </p>
                                    </Link>
                                );
                            })}
                        </div>
                    </div>
                </section>
            </div>
        </PublicLayout>
    );
}
