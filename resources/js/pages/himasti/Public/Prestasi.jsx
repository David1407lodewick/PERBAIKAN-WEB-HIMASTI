import React, { useMemo, useState } from "react";
import { Link, usePage } from "@inertiajs/react";
import PublicLayout from "../../../himasti/layouts/PublicLayout";
import { MediaImage } from "../../../himasti/components/SharedUI";

const TINGKAT_PILLS = ["Semua", "Internasional", "Nasional", "Regional", "Internal"];

export default function Prestasi({ hallOfFame = [], prestasis }) {
    const { currentAnggota } = usePage().props;
    const [selectedTingkat, setSelectedTingkat] = useState("Semua");

    const sourceList = useMemo(() => {
        if (hallOfFame && hallOfFame.length > 0) return hallOfFame;
        return (prestasis?.data || []).map((pr) => ({
            id: pr.id,
            capaian: pr.capaian,
            nama_lomba: pr.nama_lomba,
            tingkat_pill: pr.tingkat?.includes("Internasional")
                ? "Internasional"
                : pr.tingkat?.includes("Nasional")
                ? "Nasional"
                : pr.tingkat?.includes("Regional")
                ? "Regional"
                : "Internal",
            peraih_label: pr.nama_peraih,
            angkatan: null,
            tahun: pr.tanggal?.slice(-4) || "-",
            link_bukti: pr.link_bukti,
        }));
    }, [hallOfFame, prestasis]);

    const visibleItems = useMemo(() => {
        const filtered =
            selectedTingkat === "Semua"
                ? sourceList
                : sourceList.filter((item) => item.tingkat_pill === selectedTingkat);
        return filtered.slice(0, 6);
    }, [sourceList, selectedTingkat]);

    return (
        <PublicLayout title="Hall of Fame — Prestasi Mahasiswa">
            {/* Sub-Tab Pill Switcher 4 Item: Berita | Galeri | Prestasi | Keuangan */}
            <div className="figma-subtabs-wrap">
                <div className="figma-subtabs" role="tablist" aria-label="Subbagian Kabar">
                    <Link href="/berita" className="figma-subtab" style={{ textDecoration: "none" }}>
                        Berita
                    </Link>
                    <Link href="/galeri" className="figma-subtab" style={{ textDecoration: "none" }}>
                        Galeri
                    </Link>
                    <span className="figma-subtab active" role="tab" aria-selected="true">
                        Prestasi
                    </span>
                    <Link href="/keuangan" className="figma-subtab" style={{ textDecoration: "none" }}>
                        Keuangan
                    </Link>
                </div>
            </div>

            {/* Banner Terang + Gelombang Kanan + Tombol Lapor Prestasi + Gelombang Bawah Halus */}
            <section className="figma-tentang-banner" style={{ paddingBottom: "56px" }}>
                <div className="figma-tentang-wave-right" aria-hidden="true">
                    <svg viewBox="0 0 640 280" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="prestasiWaveNavy" x1="0" y1="0" x2="1" y2="1">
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
                            fill="url(#prestasiWaveNavy)"
                        />
                    </svg>
                </div>

                <div className="container figma-tentang-banner-inner">
                    <div className="page-banner-crumb">
                        <Link href="/">Beranda</Link>
                        <span>/</span>
                        <span>Prestasi</span>
                    </div>
                    <h1>Hall of Fame</h1>
                    <p>
                        Apresiasi untuk anggota yang berprestasi di dalam dan luar kampus. Laporkan prestasimu agar tercatat.
                    </p>
                    <Link
                        href={currentAnggota ? "/portal/prestasi" : "/login?tab=anggota"}
                        className="figma-prestasi-cta"
                    >
                        {currentAnggota ? "Lapor Prestasi" : "Masuk untuk Lapor Prestasi"}
                    </Link>
                </div>

                <svg className="figma-event-banner-wave-bot" viewBox="0 0 1440 28" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,12 C280,0 560,26 920,14 C1180,5 1340,18 1440,10 L1440,28 L0,28 Z" fill="#FAFBFD" />
                </svg>
            </section>

            {/* Konten Prestasi Mahasiswa — Header + 5 Filter Pills + Grid 3x2 Kartu Bersih Persis Figma */}
            <div style={{ background: "#FAFBFD" }}>
                <section className="section" style={{ paddingTop: "32px", paddingBottom: "72px" }}>
                    <div className="container stack" style={{ gap: "22px" }}>
                        <div className="figma-prestasi-head">
                            <h2>Prestasi Mahasiswa</h2>

                            <div className="figma-kabar-pills" role="group" aria-label="Filter tingkat prestasi">
                                {TINGKAT_PILLS.map((t) => {
                                    const isActive = selectedTingkat === t;
                                    return (
                                        <button
                                            key={t}
                                            type="button"
                                            className={`figma-pk-filter-pill ${isActive ? "active" : ""}`}
                                            onClick={() => setSelectedTingkat(t)}
                                        >
                                            {t}
                                        </button>
                                    );
                                })}
                            </div>
                        </div>

                        {visibleItems.length === 0 ? (
                            <div className="empty">Belum ada prestasi terverifikasi pada tingkat {selectedTingkat}.</div>
                        ) : (
                            <div className="grid-3">
                                {visibleItems.map((pr) => {
                                    const metaParts = [pr.peraih_label, pr.angkatan, pr.tahun].filter(Boolean);
                                    const cardBody = (
                                        <>
                                            <MediaImage
                                                src={pr.image_url}
                                                alt={`${pr.capaian} — ${pr.nama_lomba}`}
                                                label={pr.nama_lomba}
                                                height={172}
                                                style={{ borderRadius: 0 }}
                                            />
                                            <div className="figma-prestasi-body">
                                                <span className="figma-prestasi-badge">{pr.tingkat_pill}</span>
                                                <h3>
                                                    {pr.capaian} &mdash; {pr.nama_lomba}
                                                </h3>
                                                <div className="figma-prestasi-meta">
                                                    {metaParts.join(" · ")}
                                                </div>
                                            </div>
                                        </>
                                    );

                                    return pr.link_bukti ? (
                                        <a
                                            key={pr.id}
                                            href={pr.link_bukti}
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            className="figma-prestasi-card"
                                        >
                                            {cardBody}
                                        </a>
                                    ) : (
                                        <article key={pr.id} className="figma-prestasi-card">
                                            {cardBody}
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
