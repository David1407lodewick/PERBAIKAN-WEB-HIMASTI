import React from "react";
import { Link } from "@inertiajs/react";
import PublicLayout from "../../../himasti/layouts/PublicLayout";
import { MediaImage } from "../../../himasti/components/SharedUI";

export default function Galeri({ albums = [] }) {
    return (
        <PublicLayout title="Galeri Kegiatan">
            {/* Sub-Tab Pill Switcher 4 Item: Berita | Galeri | Prestasi | Keuangan */}
            <div className="figma-subtabs-wrap">
                <div className="figma-subtabs" role="tablist" aria-label="Subbagian Kabar">
                    <Link href="/berita" className="figma-subtab" style={{ textDecoration: "none" }}>
                        Berita
                    </Link>
                    <span className="figma-subtab active" role="tab" aria-selected="true">
                        Galeri
                    </span>
                    <Link href="/prestasi" className="figma-subtab" style={{ textDecoration: "none" }}>
                        Prestasi
                    </Link>
                    <Link href="/keuangan" className="figma-subtab" style={{ textDecoration: "none" }}>
                        Keuangan
                    </Link>
                </div>
            </div>

            {/* Banner Terang + Gelombang Kanan + Gelombang Bawah Halus persis Figma */}
            <section className="figma-tentang-banner" style={{ paddingBottom: "56px" }}>
                <div className="figma-tentang-wave-right" aria-hidden="true">
                    <svg viewBox="0 0 640 280" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="galeriWaveNavy" x1="0" y1="0" x2="1" y2="1">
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
                            fill="url(#galeriWaveNavy)"
                        />
                    </svg>
                </div>

                <div className="container figma-tentang-banner-inner">
                    <div className="page-banner-crumb">
                        <Link href="/">Beranda</Link>
                        <span>/</span>
                        <span>Galeri</span>
                    </div>
                    <h1>Galeri Kegiatan</h1>
                    <p>Dokumentasi kegiatan HIMASTI dalam bentuk album foto.</p>
                </div>

                <svg className="figma-event-banner-wave-bot" viewBox="0 0 1440 28" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,12 C280,0 560,26 920,14 C1180,5 1340,18 1440,10 L1440,28 L0,28 Z" fill="#FAFBFD" />
                </svg>
            </section>

            {/* Grid 3x3 Album Foto Bersih Persis Figma */}
            <div style={{ background: "#FAFBFD" }}>
                <section className="section" style={{ paddingTop: "32px", paddingBottom: "68px" }}>
                    <div className="container">
                        {albums.length === 0 ? (
                            <div className="empty">Belum ada album galeri yang dipublikasikan.</div>
                        ) : (
                            <div className="grid-3">
                                {albums.map((a) => (
                                    <Link key={a.id} href={`/galeri/${a.id}`} className="figma-galeri-card">
                                        <MediaImage
                                            src={a.cover_url}
                                            alt={a.judul}
                                            label={a.judul}
                                            height={192}
                                            style={{ borderRadius: 0 }}
                                        />
                                        <div className="figma-galeri-body">
                                            <h3>{a.judul}</h3>
                                            <span className="figma-galeri-year">
                                                {a.tahun || a.tanggal_kegiatan?.slice(-4)}
                                            </span>
                                        </div>
                                    </Link>
                                ))}
                            </div>
                        )}
                    </div>
                </section>
            </div>
        </PublicLayout>
    );
}
