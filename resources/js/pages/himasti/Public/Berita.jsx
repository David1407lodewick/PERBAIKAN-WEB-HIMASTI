import React, { useMemo, useState } from "react";
import { Link } from "@inertiajs/react";
import PublicLayout from "../../../himasti/layouts/PublicLayout";
import { MediaImage } from "../../../himasti/components/SharedUI";

const KATEGORI_PILLS = ["Semua", "Berita", "Artikel", "Info Lomba"];

export default function Berita({ beritas, allBeritas = [], q = "" }) {
    const [cari, setCari] = useState(q || "");
    const [selectedKategori, setSelectedKategori] = useState("Semua");

    const sourceList = useMemo(() => {
        if (allBeritas && allBeritas.length > 0) return allBeritas;
        return beritas?.data || [];
    }, [allBeritas, beritas]);

    const sorotan = sourceList[0] || null;

    const gridItems = useMemo(() => {
        const kw = cari.trim().toLowerCase();
        const isFiltering = selectedKategori !== "Semua" || kw !== "";
        const base = isFiltering ? sourceList : sourceList.slice(1);

        return base.filter((item) => {
            if (selectedKategori !== "Semua" && item.kategori !== selectedKategori) {
                return false;
            }
            if (kw) {
                const hay = `${item.judul} ${item.excerpt || ""} ${item.divisi_short || ""} ${item.penulis_nama || ""} ${item.kategori || ""}`.toLowerCase();
                if (!hay.includes(kw)) return false;
            }
            return true;
        });
    }, [sourceList, cari, selectedKategori]);

    return (
        <PublicLayout title="Kabar HIMASTI">
            {/* Sub-Tab Pill Switcher 4 Item: Berita | Galeri | Prestasi | Keuangan */}
            <div className="figma-subtabs-wrap">
                <div className="figma-subtabs" role="tablist" aria-label="Subbagian Kabar">
                    <span className="figma-subtab active" role="tab" aria-selected="true">
                        Berita
                    </span>
                    <Link href="/galeri" className="figma-subtab" style={{ textDecoration: "none" }}>
                        Galeri
                    </Link>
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
                            <linearGradient id="kabarWaveNavy" x1="0" y1="0" x2="1" y2="1">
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
                            fill="url(#kabarWaveNavy)"
                        />
                    </svg>
                </div>

                <div className="container figma-tentang-banner-inner">
                    <div className="page-banner-crumb">
                        <Link href="/">Beranda</Link>
                        <span>/</span>
                        <span>Kabar</span>
                    </div>
                    <h1>Kabar HIMASTI</h1>
                    <p>
                        Berita kegiatan, artikel tulisan anggota, dan informasi lomba yang dikurasi Divisi Komunikasi dan Informasi.
                    </p>
                </div>

                <svg className="figma-event-banner-wave-bot" viewBox="0 0 1440 28" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,12 C280,0 560,26 920,14 C1180,5 1340,18 1440,10 L1440,28 L0,28 Z" fill="#FAFBFD" />
                </svg>
            </section>

            <div style={{ background: "#FAFBFD" }}>
                <section className="section" style={{ paddingTop: "32px", paddingBottom: "64px" }}>
                    <div className="container stack" style={{ gap: "26px" }}>
                        {/* 1. Kartu Sorotan Utama (50/50 split persis Figma) */}
                        {sorotan && (
                            <Link href={`/berita/${sorotan.id}`} className="figma-kabar-sorotan">
                                <div className="figma-kabar-sorotan-media">
                                    <MediaImage
                                        src={sorotan.image_url}
                                        alt={sorotan.judul}
                                        label="Sorotan HIMASTI"
                                        height={270}
                                        style={{ borderRadius: 0, height: "100%" }}
                                    />
                                </div>
                                <div className="figma-kabar-sorotan-body">
                                    <span className="figma-kabar-sorotan-badge">Sorotan</span>
                                    <h2>{sorotan.judul}</h2>
                                    <p>{sorotan.excerpt}</p>
                                    <div className="figma-kabar-meta">
                                        {sorotan.tanggal_terbit} &middot; {sorotan.penulis_nama}
                                    </div>
                                </div>
                            </Link>
                        )}

                        {/* 2. Cari tulisan + Pill Filter Kategori (Semua, Berita, Artikel, Info Lomba) */}
                        <div className="figma-kabar-toolbar">
                            <label htmlFor="cari-tulisan" className="figma-kabar-toolbar-label">
                                Cari tulisan
                            </label>
                            <div className="figma-kabar-toolbar-row">
                                <input
                                    id="cari-tulisan"
                                    type="text"
                                    className="figma-kabar-search"
                                    placeholder="Judul atau topik"
                                    value={cari}
                                    onChange={(e) => setCari(e.target.value)}
                                />
                                <div className="figma-kabar-pills" role="group" aria-label="Filter kategori kabar">
                                    {KATEGORI_PILLS.map((kat) => {
                                        const isActive = selectedKategori === kat;
                                        return (
                                            <button
                                                key={kat}
                                                type="button"
                                                className={`figma-pk-filter-pill ${isActive ? "active" : ""}`}
                                                onClick={() => setSelectedKategori(kat)}
                                            >
                                                {kat}
                                            </button>
                                        );
                                    })}
                                </div>
                            </div>
                        </div>

                        {/* 3. Grid 3 Kolom Kartu Tulisan Persis Figma */}
                        {gridItems.length === 0 ? (
                            <div className="empty">Tidak ada tulisan yang sesuai dengan pencarian atau filter.</div>
                        ) : (
                            <div className="grid-3">
                                {gridItems.map((br) => (
                                    <Link key={br.id} href={`/berita/${br.id}`} className="figma-kabar-card">
                                        <MediaImage
                                            src={br.image_url}
                                            alt={br.judul}
                                            label="Berita HIMASTI"
                                            height={168}
                                            style={{ borderRadius: 0 }}
                                        />
                                        <div className="figma-kabar-card-body">
                                            <span className="figma-kabar-cat-pill">{br.kategori || "Berita"}</span>
                                            <h3>{br.judul}</h3>
                                            <p className="figma-kabar-card-excerpt">{br.excerpt}</p>
                                            <div className="figma-kabar-meta" style={{ marginTop: "auto", paddingTop: "4px" }}>
                                                {br.tanggal_terbit} &middot; {br.penulis_nama} &middot; {br.divisi_short || "Kominfo"} &middot; {br.menit_baca || 3} menit baca
                                            </div>
                                        </div>
                                    </Link>
                                ))}
                            </div>
                        )}

                        {/* 4. Dua Tombol Pill Bawah Persis Figma: Galeri foto | Prestasi Mahasiswa */}
                        <div className="figma-kabar-bottom-links">
                            <Link href="/galeri" className="figma-kabar-bottom-pill">
                                Galeri foto
                            </Link>
                            <Link href="/prestasi" className="figma-kabar-bottom-pill">
                                Prestasi Mahasiswa
                            </Link>
                        </div>
                    </div>
                </section>
            </div>
        </PublicLayout>
    );
}
