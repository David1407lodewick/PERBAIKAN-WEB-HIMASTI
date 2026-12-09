import React, { useEffect, useMemo, useState } from "react";
import { Link } from "@inertiajs/react";
import { ChevronLeft, ChevronRight } from "lucide-react";
import PublicLayout from "../../../himasti/layouts/PublicLayout";
import { formatRupiah } from "../../../himasti/lib/format";

function getVariantInfo(nama = "") {
    const low = nama.toLowerCase();
    if (low.includes("kaos") || low.includes("jaket") || low.includes("hoodie")) {
        return { pills: ["S", "M", "L", "XL"], label: "Ukuran: S, M, L, XL" };
    }
    if (low.includes("tote")) {
        return { pills: ["Hitam", "Putih"], label: "Varian: Hitam, Putih" };
    }
    if (low.includes("lanyard")) {
        return { pills: ["Biru", "Hitam"], label: "Varian: Biru, Hitam" };
    }
    if (low.includes("stiker")) {
        return { pills: ["Paket 6 desain"], label: "Varian: Paket 6 desain" };
    }
    return { pills: ["Standar"], label: "Varian: Resmi HIMASTI" };
}

function StorePhoto({ src, alt, height = 256, radius = 14 }) {
    return (
        <div className="figma-store-photo-box" style={{ height: `${height}px`, borderRadius: `${radius}px` }}>
            {src ? (
                <img src={src} alt={alt} loading="lazy" />
            ) : (
                <>
                    <span className="figma-pemira-photo-deco-yellow" aria-hidden="true" />
                    <span className="figma-pemira-photo-deco-blue" aria-hidden="true" />
                    <span style={{ position: "relative", zIndex: 2 }}>[Foto produk]</span>
                </>
            )}
        </div>
    );
}

export default function Store({ produks = [], status = "" }) {
    const [slideIdx, setSlideIdx] = useState(0);
    const [filterStatus, setFilterStatus] = useState(status || "Semua");
    const [showSizeChart, setShowSizeChart] = useState(false);

    const featuredList = useMemo(() => produks.slice(0, 5), [produks]);

    useEffect(() => {
        if (featuredList.length <= 1) return;
        const timer = setInterval(() => {
            setSlideIdx((prev) => (prev + 1) % featuredList.length);
        }, 6000);
        return () => clearInterval(timer);
    }, [featuredList.length]);

    const activeProd = featuredList[slideIdx] || featuredList[0] || null;
    const activeVariant = getVariantInfo(activeProd?.nama);

    const catalogItems = useMemo(() => {
        if (filterStatus === "Semua" || filterStatus === "") return produks;
        return produks.filter((p) => p.status === filterStatus);
    }, [produks, filterStatus]);

    return (
        <PublicLayout title="HIMASTI Store">
            {/* Banner Terang + Sub-Tab 5 Item + Size Chart + Gelombang Bawah persis Figma */}
            <section className="figma-tentang-banner" style={{ paddingTop: "22px", paddingBottom: "58px" }}>
                <div className="figma-tentang-wave-right" aria-hidden="true">
                    <svg viewBox="0 0 640 280" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="storeWaveNavy" x1="0" y1="0" x2="1" y2="1">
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
                            fill="url(#storeWaveNavy)"
                        />
                    </svg>
                </div>

                <div className="container figma-tentang-banner-inner">
                    <div className="figma-event-banner-top" style={{ marginBottom: "6px" }}>
                        <div className="page-banner-crumb" style={{ marginBottom: 0 }}>
                            <Link href="/">Beranda</Link>
                            <span>/</span>
                            <span>Store</span>
                        </div>

                        <div className="figma-subtabs" role="tablist" aria-label="Subbagian Layanan" style={{ justifySelf: "center" }}>
                            <Link href="/oprec" className="figma-subtab" style={{ textDecoration: "none" }}>
                                Open Recruitment
                            </Link>
                            <Link href="/aspirasi" className="figma-subtab" style={{ textDecoration: "none" }}>
                                Aspirasi
                            </Link>
                            <Link href="/pemira" className="figma-subtab" style={{ textDecoration: "none" }}>
                                Pemira
                            </Link>
                            <span className="figma-subtab active" role="tab" aria-selected="true">
                                Store
                            </span>
                            <Link href="/akademik" className="figma-subtab" style={{ textDecoration: "none" }}>
                                Pusat Akademik
                            </Link>
                        </div>
                    </div>

                    <h1>HIMASTI Store</h1>
                    <p>
                        Merchandise resmi kabinet HIMASTI 2025/2026. Seluruh keuntungan dipakai untuk mendanai program kerja — dikelola Divisi Kewirausahaan.
                    </p>
                    <button
                        type="button"
                        className="figma-prestasi-cta"
                        onClick={() => setShowSizeChart((v) => !v)}
                    >
                        Size chart
                    </button>
                </div>

                <svg className="figma-event-banner-wave-bot" viewBox="0 0 1440 28" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,12 C280,0 560,26 920,14 C1180,5 1340,18 1440,10 L1440,28 L0,28 Z" fill="#FAFBFD" />
                </svg>
            </section>

            <div style={{ background: "#FAFBFD" }}>
                {/* Opsional Size Chart saat tombol diklik */}
                {showSizeChart && (
                    <section className="section" style={{ paddingTop: "24px", paddingBottom: "0" }}>
                        <div className="container">
                            <div className="figma-pemira-hasil-card">
                                <div className="row-between">
                                    <h2 style={{ fontSize: "18px" }}>Panduan Ukuran (Size Chart)</h2>
                                    <button
                                        type="button"
                                        className="figma-evd-pill-outline"
                                        onClick={() => setShowSizeChart(false)}
                                    >
                                        Tutup
                                    </button>
                                </div>
                                <table className="figma-pemira-hasil-table">
                                    <thead>
                                        <tr>
                                            <th>UKURAN</th>
                                            <th>LEBAR DADA (CM)</th>
                                            <th>PANJANG BADAN (CM)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr><td>S</td><td>48</td><td>68</td></tr>
                                        <tr><td>M</td><td>51</td><td>71</td></tr>
                                        <tr><td>L</td><td>54</td><td>74</td></tr>
                                        <tr><td>XL</td><td>57</td><td>77</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </section>
                )}

                {/* 1. Sorotan Produk — Carousel 1 Kartu Besar Persis Figma */}
                {activeProd && (
                    <section className="section" style={{ paddingTop: "32px", paddingBottom: "22px" }}>
                        <div className="container stack" style={{ gap: "18px" }}>
                            <div className="figma-store-sec-head">
                                <div>
                                    <h2>Sorotan Produk</h2>
                                    <div className="figma-store-sec-sub">Pilihan produk terbaik kabinet saat ini.</div>
                                </div>
                                {featuredList.length > 1 && (
                                    <div className="figma-store-nav-controls">
                                        <span className="figma-store-counter">
                                            {slideIdx + 1}/{featuredList.length}
                                        </span>
                                        <button
                                            type="button"
                                            className="figma-store-arrow-btn"
                                            aria-label="Produk sebelumnya"
                                            onClick={() =>
                                                setSlideIdx((prev) => (prev - 1 + featuredList.length) % featuredList.length)
                                            }
                                        >
                                            <ChevronLeft size={16} />
                                        </button>
                                        <button
                                            type="button"
                                            className="figma-store-arrow-btn"
                                            aria-label="Produk berikutnya"
                                            onClick={() => setSlideIdx((prev) => (prev + 1) % featuredList.length)}
                                        >
                                            <ChevronRight size={16} />
                                        </button>
                                    </div>
                                )}
                            </div>

                            <div className="figma-store-featured-card">
                                <StorePhoto src={activeProd.image_url} alt={activeProd.nama} height={256} radius={14} />

                                <div className="figma-store-featured-body">
                                    <div>
                                        <span
                                            className={
                                                activeProd.status === "Tersedia"
                                                    ? "figma-store-st-ready"
                                                    : "figma-store-st-habis"
                                            }
                                        >
                                            {activeProd.status}
                                        </span>
                                    </div>
                                    <h3>{activeProd.nama}</h3>
                                    <div className="figma-store-featured-price">{formatRupiah(activeProd.harga)}</div>
                                    <div style={{ fontSize: "12px", color: "#64748B", fontWeight: 700 }}>Varian</div>
                                    <div className="figma-store-var-row">
                                        {activeVariant.pills.map((v) => (
                                            <span key={v} className="figma-store-var-pill">
                                                {v}
                                            </span>
                                        ))}
                                    </div>
                                    <p style={{ fontSize: "13.5px", color: "#556782", lineHeight: 1.55, marginTop: "4px" }}>
                                        {activeProd.deskripsi ||
                                            "Merchandise resmi kabinet HIMASTI berbahan berkualitas. Pesan langsung melalui WhatsApp resmi HIMASTI Store."}
                                    </p>
                                    <div className="figma-store-featured-actions">
                                        <Link href={`/store/${activeProd.id}`} className="figma-evd-pill-btn">
                                            Lihat Detail Produk
                                        </Link>
                                        <a
                                            href={activeProd.wa_url}
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            className="figma-store-wa-btn"
                                        >
                                            Hubungi Penjual (WhatsApp)
                                        </a>
                                    </div>
                                </div>
                            </div>

                            {featuredList.length > 1 && (
                                <div className="figma-store-dots" role="tablist" aria-label="Slide produk sorotan">
                                    {featuredList.map((p, idx) => (
                                        <button
                                            key={p.id}
                                            type="button"
                                            className={`figma-store-dot ${idx === slideIdx ? "active" : ""}`}
                                            aria-label={`Tampilkan produk ${idx + 1}`}
                                            onClick={() => setSlideIdx(idx)}
                                        />
                                    ))}
                                </div>
                            )}
                        </div>
                    </section>
                )}

                {/* 2. Katalog Lengkap — Filter 3 Pill + Grid 3 Kolom Persis Figma */}
                <section className="section" style={{ paddingTop: "20px", paddingBottom: "72px" }}>
                    <div className="container stack" style={{ gap: "20px" }}>
                        <div>
                            <h2 style={{ color: "#0F172A", fontSize: "clamp(22px, 2.3vw, 27px)", fontWeight: 800 }}>
                                Katalog Lengkap
                            </h2>
                            <div className="figma-store-sec-sub">Semua merchandise resmi HIMASTI dalam satu tempat.</div>
                        </div>

                        <div className="figma-store-filter-row" role="group" aria-label="Filter ketersediaan produk">
                            {[
                                ["Semua", "Semua Produk"],
                                ["Tersedia", "Tersedia"],
                                ["Habis", "Habis"],
                            ].map(([val, label]) => (
                                <button
                                    key={val}
                                    type="button"
                                    className={`figma-store-filter-pill ${filterStatus === val ? "active" : ""}`}
                                    onClick={() => setFilterStatus(val)}
                                >
                                    {label}
                                </button>
                            ))}
                        </div>

                        {catalogItems.length === 0 ? (
                            <div className="empty">Belum ada produk pada filter ini.</div>
                        ) : (
                            <div className="grid-3">
                                {catalogItems.map((p) => {
                                    const vInfo = getVariantInfo(p.nama);
                                    return (
                                        <article key={p.id} className="figma-store-card">
                                            <StorePhoto src={p.image_url} alt={p.nama} height={272} radius={0} />
                                            <div className="figma-store-card-body">
                                                <div className="row-between" style={{ gap: "8px", alignItems: "flex-start" }}>
                                                    <h3 className="figma-store-card-title">{p.nama}</h3>
                                                    <span
                                                        className={
                                                            p.status === "Tersedia"
                                                                ? "figma-store-st-ready"
                                                                : "figma-store-st-habis"
                                                        }
                                                    >
                                                        {p.status === "Tersedia" ? "Ready" : "Habis"}
                                                    </span>
                                                </div>
                                                <div className="figma-store-card-price">{formatRupiah(p.harga)}</div>
                                                <div className="figma-store-card-var">{vInfo.label}</div>
                                                <Link
                                                    href={`/store/${p.id}`}
                                                    className="figma-evd-pill-btn"
                                                    style={{ width: "100%", marginTop: "auto", paddingTop: "9px", paddingBottom: "9px" }}
                                                >
                                                    Lihat Detail Produk
                                                </Link>
                                            </div>
                                        </article>
                                    );
                                })}
                            </div>
                        )}
                    </div>
                </section>
            </div>
        </PublicLayout>
    );
}
