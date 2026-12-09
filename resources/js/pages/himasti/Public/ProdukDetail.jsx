import React from "react";
import { Link } from "@inertiajs/react";
import PublicLayout from "../../../himasti/layouts/PublicLayout";
import { formatRupiah } from "../../../himasti/lib/format";

function getVariantPills(nama = "") {
    const low = nama.toLowerCase();
    if (low.includes("kaos") || low.includes("jaket") || low.includes("hoodie")) {
        return ["S", "M", "L", "XL"];
    }
    if (low.includes("tote")) {
        return ["Hitam", "Putih"];
    }
    if (low.includes("lanyard")) {
        return ["Biru", "Hitam"];
    }
    if (low.includes("stiker")) {
        return ["Paket 6 desain"];
    }
    return ["Standar"];
}

export default function ProdukDetail({ produk }) {
    const variants = getVariantPills(produk?.nama);

    return (
        <PublicLayout title={produk?.nama || "Detail Produk"}>
            {/* Banner Terang + Gelombang Kanan + Tombol Kembali ke Store + Gelombang Bawah persis Figma */}
            <section className="figma-tentang-banner" style={{ paddingBottom: "58px" }}>
                <div className="figma-tentang-wave-right" aria-hidden="true">
                    <svg viewBox="0 0 640 280" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="prodDetWaveNavy" x1="0" y1="0" x2="1" y2="1">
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
                            fill="url(#prodDetWaveNavy)"
                        />
                    </svg>
                </div>

                <div className="container figma-tentang-banner-inner">
                    <div className="page-banner-crumb">
                        <Link href="/">Beranda</Link>
                        <span>/</span>
                        <Link href="/store">Store</Link>
                        <span>/</span>
                        <span>Detail Produk</span>
                    </div>
                    <h1>Detail Produk</h1>
                    <p>Informasi lengkap produk dan cara memesan.</p>
                    <Link href="/store" className="figma-prestasi-cta">
                        Kembali ke Store
                    </Link>
                </div>

                <svg className="figma-event-banner-wave-bot" viewBox="0 0 1440 28" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,12 C280,0 560,26 920,14 C1180,5 1340,18 1440,10 L1440,28 L0,28 Z" fill="#FAFBFD" />
                </svg>
            </section>

            {/* Kartu Detail Produk Tunggal Persis Figma */}
            <div style={{ background: "#FAFBFD" }}>
                <section className="section" style={{ paddingTop: "36px", paddingBottom: "72px" }}>
                    <div className="container">
                        <div className="figma-store-featured-card">
                            <div className="figma-store-photo-box" style={{ height: "270px", borderRadius: "14px" }}>
                                {produk?.image_url ? (
                                    <img src={produk.image_url} alt={produk.nama} />
                                ) : (
                                    <>
                                        <span className="figma-pemira-photo-deco-yellow" aria-hidden="true" />
                                        <span className="figma-pemira-photo-deco-blue" aria-hidden="true" />
                                        <span style={{ position: "relative", zIndex: 2 }}>[Foto produk]</span>
                                    </>
                                )}
                            </div>

                            <div className="figma-store-featured-body">
                                <div>
                                    <span
                                        className={
                                            produk?.status === "Tersedia"
                                                ? "figma-store-st-ready"
                                                : "figma-store-st-habis"
                                        }
                                    >
                                        {produk?.status || "Tersedia"}
                                    </span>
                                </div>
                                <h3>{produk?.nama}</h3>
                                <div className="figma-store-featured-price">{formatRupiah(produk?.harga)}</div>
                                <div style={{ fontSize: "12px", color: "#64748B", fontWeight: 700 }}>Varian</div>
                                <div className="figma-store-var-row">
                                    {variants.map((v) => (
                                        <span key={v} className="figma-store-var-pill">
                                            {v}
                                        </span>
                                    ))}
                                </div>
                                <p style={{ fontSize: "13.5px", color: "#556782", lineHeight: 1.55, marginTop: "4px" }}>
                                    {produk?.deskripsi ||
                                        "Merchandise resmi kabinet HIMASTI berbahan berkualitas. Pesan langsung melalui WhatsApp resmi HIMASTI Store."}
                                </p>
                                <div className="figma-store-featured-actions">
                                    <Link href="/store" className="figma-evd-pill-btn">
                                        Kembali ke Katalog
                                    </Link>
                                    <a
                                        href={produk?.wa_url}
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        className="figma-store-wa-btn"
                                    >
                                        Hubungi Penjual (WhatsApp)
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </PublicLayout>
    );
}
