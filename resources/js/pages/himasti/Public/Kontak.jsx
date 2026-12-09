import React from "react";
import { Link, usePage } from "@inertiajs/react";
import PublicLayout from "../../../himasti/layouts/PublicLayout";

function extractInstagramHandle(url = "") {
    if (!url) return "@himasti.itdel";
    const cleaned = url.replace(/\/+$/, "").split("/").pop();
    if (!cleaned) return "@himasti.itdel";
    return cleaned.startsWith("@") ? cleaned : `@${cleaned}`;
}

export default function Kontak() {
    const { contactSettings } = usePage().props;
    const cs = contactSettings || {};

    const alamat =
        cs.alamat ||
        "Institut Teknologi Del, Jl. Sisingamangaraja, Sitoluama, Laguboti, Kab. Toba, Sumatera Utara 22381";
    const email = cs.email_resmi || "himasti@del.ac.id";
    const instagram = extractInstagramHandle(cs.instagram_url);
    const telepon = cs.telepon || "(0632) 331234";

    return (
        <PublicLayout title="Kontak HIMASTI">
            {/* Sub-Tab Pill Switcher 2 Item persis Figma: Kontak | Kolaborasi */}
            <div className="figma-subtabs-wrap">
                <div className="figma-subtabs" role="tablist" aria-label="Subbagian Kontak">
                    <span className="figma-subtab active" role="tab" aria-selected="true">
                        Kontak
                    </span>
                    <Link href="/kerja-sama" className="figma-subtab" style={{ textDecoration: "none" }}>
                        Kolaborasi
                    </Link>
                </div>
            </div>

            {/* Banner Terang + Gelombang Kanan + Gelombang Bawah Halus persis Figma */}
            <section className="figma-tentang-banner" style={{ paddingBottom: "56px" }}>
                <div className="figma-tentang-wave-right" aria-hidden="true">
                    <svg viewBox="0 0 640 280" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="kontakWaveNavy" x1="0" y1="0" x2="1" y2="1">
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
                            fill="url(#kontakWaveNavy)"
                        />
                    </svg>
                </div>

                <div className="container figma-tentang-banner-inner">
                    <div className="page-banner-crumb">
                        <Link href="/">Beranda</Link>
                        <span>/</span>
                        <span>Kontak</span>
                    </div>
                    <h1>Kontak</h1>
                    <p>Temui kami di sekretariat atau hubungi lewat kanal resmi.</p>
                </div>

                <svg className="figma-event-banner-wave-bot" viewBox="0 0 1440 28" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,12 C280,0 560,26 920,14 C1180,5 1340,18 1440,10 L1440,28 L0,28 Z" fill="#FAFBFD" />
                </svg>
            </section>

            {/* Konten Kontak — Kartu Info + Area Peta Persis Figma */}
            <div style={{ background: "#FAFBFD" }}>
                <section className="section" style={{ paddingTop: "32px", paddingBottom: "72px" }}>
                    <div className="container stack" style={{ gap: "20px" }}>
                        <div className="figma-kontak-card">
                            <h2>Kontak Institut Teknologi Del</h2>
                            <div className="figma-kontak-rows">
                                <div className="figma-kontak-row">
                                    <span className="figma-kontak-label">Alamat</span>
                                    <span className="figma-kontak-val">{alamat}</span>
                                </div>
                                <div className="figma-kontak-row">
                                    <span className="figma-kontak-label">Jam buka</span>
                                    <span className="figma-kontak-val">Senin–Jumat, 10.00–17.00</span>
                                </div>
                                <div className="figma-kontak-row">
                                    <span className="figma-kontak-label">Email</span>
                                    <span className="figma-kontak-val">{email}</span>
                                </div>
                                <div className="figma-kontak-row">
                                    <span className="figma-kontak-label">Instagram</span>
                                    <span className="figma-kontak-val">{instagram}</span>
                                </div>
                                <div className="figma-kontak-row">
                                    <span className="figma-kontak-label">Narahubung</span>
                                    <span className="figma-kontak-val">Divisi Humas HIMASTI &mdash; {telepon}</span>
                                </div>
                            </div>
                        </div>

                        <div className="figma-kontak-map">
                            <span>Peta Institut Teknologi Del</span>
                        </div>
                    </div>
                </section>
            </div>
        </PublicLayout>
    );
}
