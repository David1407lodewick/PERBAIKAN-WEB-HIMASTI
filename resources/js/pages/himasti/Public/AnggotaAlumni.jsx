import React, { useMemo, useState } from "react";
import { Link } from "@inertiajs/react";
import PublicLayout from "../../../himasti/layouts/PublicLayout";

function statusClass(status) {
    if (status === "Aktif") return "figma-ang-st-aktif";
    if (status === "Alumni") return "figma-ang-st-alumni";
    return "figma-ang-st-nonaktif";
}

export default function AnggotaAlumni({
    anggotaList = [],
    ringkasanAnggota = {},
    statusFilter = "",
}) {
    const [selectedStatus, setSelectedStatus] = useState(statusFilter || "");
    const [cari, setCari] = useState("");

    const filteredList = useMemo(() => {
        const kw = cari.trim().toLowerCase();
        return anggotaList.filter((a) => {
            if (selectedStatus && a.status !== selectedStatus) return false;
            if (kw) {
                const hay = `${a.nama} ${a.kelas || ""} ${a.angkatan || ""} ${a.status || ""}`.toLowerCase();
                if (!hay.includes(kw)) return false;
            }
            return true;
        });
    }, [anggotaList, selectedStatus, cari]);

    const total = ringkasanAnggota.total ?? anggotaList.length;
    const totalAktif = ringkasanAnggota.Aktif ?? 0;
    const totalTidakAktif = ringkasanAnggota["Tidak Aktif"] ?? 0;
    const totalAlumni = ringkasanAnggota.Alumni ?? 0;

    return (
        <PublicLayout title="Direktori Anggota & Alumni">
            {/* Sub-Tab Pill Switcher 4 Item: Profil & LPJ | Kabinet | Divisi | Anggota & Alumni */}
            <div className="figma-subtabs-wrap">
                <div className="figma-subtabs" role="tablist" aria-label="Subbagian Tentang HIMASTI">
                    <Link href="/tentang" className="figma-subtab" style={{ textDecoration: "none" }}>
                        Profil &amp; LPJ
                    </Link>
                    <Link href="/tentang#pengurus" className="figma-subtab" style={{ textDecoration: "none" }}>
                        Kabinet
                    </Link>
                    <Link href="/divisi/bph" className="figma-subtab" style={{ textDecoration: "none" }}>
                        Divisi
                    </Link>
                    <span className="figma-subtab active" role="tab" aria-selected="true">
                        Anggota &amp; Alumni
                    </span>
                </div>
            </div>

            {/* Banner Terang + Gelombang Kanan + Tombol Kembali ke Beranda + Gelombang Bawah persis Figma */}
            <section className="figma-tentang-banner" style={{ paddingBottom: "58px" }}>
                <div className="figma-tentang-wave-right" aria-hidden="true">
                    <svg viewBox="0 0 640 280" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="angWaveNavy" x1="0" y1="0" x2="1" y2="1">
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
                            fill="url(#angWaveNavy)"
                        />
                    </svg>
                </div>

                <div className="container figma-tentang-banner-inner">
                    <div className="page-banner-crumb">
                        <Link href="/">Beranda</Link>
                        <span>/</span>
                        <span>Anggota &amp; Alumni</span>
                    </div>
                    <h1>Direktori Anggota &amp; Alumni</h1>
                    <p>Data keanggotaan Program Studi S1 Informatika berdasarkan status keanggotaan.</p>
                    <Link href="/" className="figma-prestasi-cta">
                        Kembali ke Beranda
                    </Link>
                </div>

                <svg className="figma-event-banner-wave-bot" viewBox="0 0 1440 28" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,12 C280,0 560,26 920,14 C1180,5 1340,18 1440,10 L1440,28 L0,28 Z" fill="#FAFBFD" />
                </svg>
            </section>

            <div style={{ background: "#FAFBFD" }}>
                <section className="section" style={{ paddingTop: "32px", paddingBottom: "72px" }}>
                    <div className="container stack" style={{ gap: "22px" }}>
                        {/* 1. 4 Kartu KPI Persis Figma */}
                        <div className="figma-ang-kpi-grid">
                            <div className="figma-ang-kpi-card">
                                <span className="figma-ang-kpi-label">TOTAL TERDATA</span>
                                <span className="figma-ang-kpi-val">{total}</span>
                            </div>
                            <div className="figma-ang-kpi-card">
                                <span className="figma-ang-kpi-label">ANGGOTA AKTIF</span>
                                <span className="figma-ang-kpi-val" style={{ color: "#15803D" }}>
                                    {totalAktif}
                                </span>
                            </div>
                            <div className="figma-ang-kpi-card">
                                <span className="figma-ang-kpi-label">TIDAK AKTIF</span>
                                <span className="figma-ang-kpi-val">{totalTidakAktif}</span>
                            </div>
                            <div className="figma-ang-kpi-card">
                                <span className="figma-ang-kpi-label">ALUMNI</span>
                                <span className="figma-ang-kpi-val" style={{ color: "#2553C2" }}>
                                    {totalAlumni}
                                </span>
                            </div>
                        </div>

                        {/* 2. Bar Filter Status + Input Pencarian Persis Figma */}
                        <div className="figma-ang-bar">
                            <div className="figma-ang-pills" role="group" aria-label="Filter status keanggotaan">
                                {[
                                    ["", "Semua Status", total],
                                    ["Aktif", "Aktif", totalAktif],
                                    ["Tidak Aktif", "Tidak Aktif", totalTidakAktif],
                                    ["Alumni", "Alumni", totalAlumni],
                                ].map(([val, label, count]) => (
                                    <button
                                        key={val || "all"}
                                        type="button"
                                        className={`figma-ang-pill ${selectedStatus === val ? "active" : ""}`}
                                        onClick={() => setSelectedStatus(val)}
                                    >
                                        <span>{label}</span>
                                        <span style={{ opacity: 0.85 }}>{count}</span>
                                    </button>
                                ))}
                            </div>

                            <input
                                type="text"
                                className="figma-ang-search"
                                placeholder="Cari nama, kelas, atau angkatan..."
                                value={cari}
                                onChange={(e) => setCari(e.target.value)}
                            />
                        </div>

                        {/* 3. Grid 3 Kolom Kartu Anggota & Alumni Persis Figma */}
                        {filteredList.length === 0 ? (
                            <div className="empty">Tidak ada data anggota yang sesuai dengan filter atau pencarian.</div>
                        ) : (
                            <div className="grid-3">
                                {filteredList.map((a) => {
                                    const badgeKedua =
                                        a.status === "Alumni" && !a.kelas
                                            ? `Lulus ${Number(a.angkatan || 2020) + 4}`
                                            : a.kelas;
                                    return (
                                        <article key={a.id} className="figma-ang-card">
                                            <div className="figma-ang-avatar">
                                                {a.image_url && <img src={a.image_url} alt={a.nama} loading="lazy" />}
                                            </div>
                                            <div className="figma-ang-info">
                                                <div className="figma-ang-tags">
                                                    <span className={statusClass(a.status)}>{a.status}</span>
                                                    {badgeKedua && <span className="figma-ang-kelas-tag">{badgeKedua}</span>}
                                                </div>
                                                <div className="figma-ang-name">{a.nama}</div>
                                                <div className="figma-ang-angkatan">Angkatan {a.angkatan}</div>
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
