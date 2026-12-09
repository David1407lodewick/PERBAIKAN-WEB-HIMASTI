import React, { useMemo, useState } from "react";
import { Link } from "@inertiajs/react";
import PublicLayout from "../../../himasti/layouts/PublicLayout";

const DIVISI_PILLS = [
    "BPH",
    "Pendidikan",
    "Riset & Teknologi",
    "Minat & Bakat",
    "Dana & Usaha",
    "Humas",
    "Kominfo",
];

function getStatusBadge(status) {
    if (status === "Selesai") return { cls: "figma-pk-status-selesai", label: "Selesai" };
    if (status === "Berjalan") return { cls: "figma-pk-status-berjalan", label: "Berjalan" };
    return { cls: "figma-pk-status-rencana", label: "Direncanakan" };
}

export default function Proker({ prokers = [], periodeAktifNama = "2025/2026" }) {
    const [cari, setCari] = useState("");
    const [selectedDivisi, setSelectedDivisi] = useState("Semua");
    const [selectedStatus, setSelectedStatus] = useState("");

    const filteredProkers = useMemo(() => {
        const kw = cari.trim().toLowerCase();
        return prokers.filter((pk) => {
            if (selectedDivisi !== "Semua" && pk.divisi_short !== selectedDivisi) {
                return false;
            }
            if (selectedStatus && pk.status !== selectedStatus) {
                return false;
            }
            if (kw) {
                const hay = `${pk.nama} ${pk.divisi_short || ""} ${pk.penanggung_jawab || ""} ${pk.pelaksanaan || ""}`.toLowerCase();
                if (!hay.includes(kw)) return false;
            }
            return true;
        });
    }, [prokers, cari, selectedDivisi, selectedStatus]);

    const pilihSemua = () => {
        setSelectedDivisi("Semua");
        setSelectedStatus("");
    };

    const pilihDivisi = (div) => {
        setSelectedDivisi((prev) => (prev === div ? "Semua" : div));
    };

    const toggleStatus = (st) => {
        setSelectedStatus((prev) => (prev === st ? "" : st));
    };

    return (
        <PublicLayout title="Program Kerja Kabinet">
            {/* Sub-Tab Pill Switcher 3 Item: Program Kerja | Event | Kalender Akademik */}
            <div className="figma-subtabs-wrap">
                <div className="figma-subtabs" role="tablist" aria-label="Subbagian Kegiatan">
                    <span className="figma-subtab active" role="tab" aria-selected="true">
                        Program Kerja
                    </span>
                    <Link href="/event" className="figma-subtab" style={{ textDecoration: "none" }}>
                        Event
                    </Link>
                    <Link href="/kalender" className="figma-subtab" style={{ textDecoration: "none" }}>
                        Kalender Akademik
                    </Link>
                </div>
            </div>

            {/* Banner Terang + Gelombang S-Curve Kanan persis Figma */}
            <section className="figma-tentang-banner">
                <div className="figma-tentang-wave-right" aria-hidden="true">
                    <svg viewBox="0 0 640 280" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="prokerWaveNavy" x1="0" y1="0" x2="1" y2="1">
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
                            fill="url(#prokerWaveNavy)"
                        />
                    </svg>
                </div>

                <div className="container figma-tentang-banner-inner">
                    <div className="page-banner-crumb">
                        <Link href="/">Beranda</Link>
                        <span>/</span>
                        <span>Program Kerja</span>
                    </div>
                    <h1>Program Kerja Kabinet</h1>
                    <p>
                        Seluruh program kerja periode {periodeAktifNama} beserta status dan laporan pertanggungjawabannya &mdash; bentuk transparansi kabinet kepada anggota.
                    </p>
                </div>
            </section>

            {/* Konten Pencarian, Filter Pill, dan Grid 3 Kolom Persis Figma */}
            <section className="section" style={{ background: "#FAFBFD", paddingTop: "36px", paddingBottom: "72px" }}>
                <div className="container stack" style={{ gap: "22px" }}>
                    <div className="figma-proker-search-wrap">
                        <label htmlFor="cari_proker">Cari program kerja</label>
                        <input
                            id="cari_proker"
                            type="text"
                            className="figma-proker-search-input"
                            placeholder="Nama program"
                            value={cari}
                            onChange={(e) => setCari(e.target.value)}
                        />
                    </div>

                    <div className="figma-proker-filters" role="group" aria-label="Filter Program Kerja">
                        <button
                            type="button"
                            className={`figma-pk-filter-pill ${selectedDivisi === "Semua" && selectedStatus === "" ? "active" : ""}`}
                            onClick={pilihSemua}
                        >
                            Semua
                        </button>

                        {DIVISI_PILLS.map((div) => (
                            <button
                                key={div}
                                type="button"
                                className={`figma-pk-filter-pill ${selectedDivisi === div ? "active" : ""}`}
                                onClick={() => pilihDivisi(div)}
                            >
                                {div}
                            </button>
                        ))}

                        <button
                            type="button"
                            className={`figma-pk-filter-pill figma-pk-filter-selesai ${selectedStatus === "Selesai" ? "active" : ""}`}
                            onClick={() => toggleStatus("Selesai")}
                        >
                            Selesai
                        </button>

                        <button
                            type="button"
                            className={`figma-pk-filter-pill figma-pk-filter-berjalan ${selectedStatus === "Berjalan" ? "active" : ""}`}
                            onClick={() => toggleStatus("Berjalan")}
                        >
                            Berjalan
                        </button>
                    </div>

                    {filteredProkers.length === 0 ? (
                        <div className="empty">Tidak ditemukan program kerja sesuai pencarian atau filter yang dipilih.</div>
                    ) : (
                        <div className="grid-3">
                            {filteredProkers.map((pk) => {
                                const st = getStatusBadge(pk.status);
                                const isRencana = pk.status === "Rencana";
                                return (
                                    <article key={pk.id} className="figma-pk-card">
                                        <div className="stack" style={{ gap: "10px" }}>
                                            <div className="row-between" style={{ gap: "10px", flexWrap: "nowrap" }}>
                                                <div className="row" style={{ gap: "10px", flexWrap: "nowrap", minWidth: 0 }}>
                                                    <span className={`figma-pk-code ${isRencana ? "soft" : ""}`}>
                                                        {pk.divisi_kode || "HM"}
                                                    </span>
                                                    <strong style={{ color: "#0F1B4C", fontSize: "14.5px", whiteSpace: "nowrap", overflow: "hidden", textOverflow: "ellipsis" }}>
                                                        {pk.divisi_short || "HIMASTI"}
                                                    </strong>
                                                </div>
                                                <span className={st.cls}>{st.label}</span>
                                            </div>

                                            <h3 style={{ fontSize: "16.5px", color: "#111827", lineHeight: 1.35 }}>
                                                {pk.nama}
                                            </h3>

                                            <div style={{ fontSize: "13px", color: "#526082", lineHeight: 1.5 }}>
                                                Pelaksanaan {pk.pelaksanaan || pk.tanggal_mulai} &middot; PJ: {pk.penanggung_jawab}
                                            </div>
                                        </div>

                                        <Link href={`/proker/${pk.id}`} className="figma-pk-doc-link">
                                            Dokumentasi
                                        </Link>
                                    </article>
                                );
                            })}
                        </div>
                    )}
                </div>
            </section>
        </PublicLayout>
    );
}
