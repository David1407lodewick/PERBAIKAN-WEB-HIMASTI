import React from "react";
import { Link, usePage } from "@inertiajs/react";
import PublicLayout from "../../../himasti/layouts/PublicLayout";

function statusClass(st) {
    if (st === "Ditindaklanjuti") return "figma-asp-st-ok";
    if (st === "Diproses") return "figma-asp-st-proc";
    return "figma-asp-st-new";
}

export default function Aspirasi({ rekap = [], ringkasan = {} }) {
    const { currentAnggota } = usePage().props;

    return (
        <PublicLayout title="Kotak Aspirasi">
            {/* Banner Terang + Sub-Tab 5 Item di atas + Gelombang Kanan + Gelombang Bawah Halus persis Figma */}
            <section className="figma-tentang-banner" style={{ paddingTop: "22px", paddingBottom: "58px" }}>
                <div className="figma-tentang-wave-right" aria-hidden="true">
                    <svg viewBox="0 0 640 280" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="aspWaveNavy" x1="0" y1="0" x2="1" y2="1">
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
                            fill="url(#aspWaveNavy)"
                        />
                    </svg>
                </div>

                <div className="container figma-tentang-banner-inner">
                    <div className="figma-event-banner-top" style={{ marginBottom: "6px" }}>
                        <div className="page-banner-crumb" style={{ marginBottom: 0 }}>
                            <Link href="/">Beranda</Link>
                            <span>/</span>
                            <span>Aspirasi</span>
                        </div>

                        <div className="figma-subtabs" role="tablist" aria-label="Subbagian Layanan" style={{ justifySelf: "center" }}>
                            <Link href="/oprec" className="figma-subtab" style={{ textDecoration: "none" }}>
                                Open Recruitment
                            </Link>
                            <span className="figma-subtab active" role="tab" aria-selected="true">
                                Aspirasi
                            </span>
                            <Link href="/pemira" className="figma-subtab" style={{ textDecoration: "none" }}>
                                Pemira
                            </Link>
                            <Link href="/store" className="figma-subtab" style={{ textDecoration: "none" }}>
                                Store
                            </Link>
                            <Link href="/akademik" className="figma-subtab" style={{ textDecoration: "none" }}>
                                Pusat Akademik
                            </Link>
                        </div>
                    </div>

                    <h1>Kotak Aspirasi</h1>
                    <p>
                        Suarakan keluhan, kritik, dan ide untuk himpunan, prodi, maupun fakultas. Boleh anonim. Dikelola Divisi MPH dan diawasi BPH Inti.
                    </p>
                </div>

                <svg className="figma-event-banner-wave-bot" viewBox="0 0 1440 28" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,12 C280,0 560,26 920,14 C1180,5 1340,18 1440,10 L1440,28 L0,28 Z" fill="#FAFBFD" />
                </svg>
            </section>

            <div style={{ background: "#FAFBFD" }}>
                <section className="section" style={{ paddingTop: "32px", paddingBottom: "72px" }}>
                    <div className="container stack" style={{ gap: "34px" }}>
                        {/* 1. Kartu Kirim Aspirasi Khusus Anggota persis Figma */}
                        <div className="figma-asp-cta-card">
                            <h2>Kirim aspirasi khusus anggota</h2>
                            <p>
                                Masuk dengan akun SDI sebagai anggota HIMASTI untuk mengirim aspirasi dan memantau statusnya. Rekap aspirasi di bawah dapat dilihat siapa saja.
                            </p>
                            <div style={{ marginTop: "6px" }}>
                                <Link
                                    href={currentAnggota ? "/portal/aspirasi" : "/login?tab=anggota"}
                                    className="figma-evd-pill-btn"
                                >
                                    {currentAnggota ? "Kirim Aspirasi" : "Masuk sebagai Anggota"}
                                </Link>
                            </div>
                        </div>

                        {/* 2. Rekap Aspirasi Publik — Tabel 5 Kolom Persis Figma */}
                        <div className="stack" style={{ gap: "16px" }}>
                            <h2 style={{ color: "#0F1B4C", fontSize: "clamp(21px, 2.2vw, 26px)", fontWeight: 800 }}>
                                Rekap Aspirasi Publik
                            </h2>

                            <div className="figma-asp-table-card">
                                <div style={{ overflowX: "auto" }}>
                                    <table className="figma-asp-table">
                                        <thead>
                                            <tr>
                                                <th style={{ width: "120px" }}>KODE</th>
                                                <th style={{ width: "140px" }}>KATEGORI</th>
                                                <th style={{ minWidth: "240px" }}>ASPIRASI</th>
                                                <th style={{ width: "150px" }}>STATUS</th>
                                                <th style={{ minWidth: "280px" }}>TINDAK LANJUT</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {rekap.length === 0 ? (
                                                <tr>
                                                    <td colSpan={5} style={{ textAlign: "center", color: "#64748B", padding: "28px" }}>
                                                        Belum ada rekap aspirasi pada periode ini.
                                                    </td>
                                                </tr>
                                            ) : (
                                                rekap.map((row) => (
                                                    <tr key={row.id}>
                                                        <td className="figma-asp-code">{row.kode}</td>
                                                        <td>{row.kategori}</td>
                                                        <td>{row.judul}</td>
                                                        <td>
                                                            <span className={statusClass(row.status)}>
                                                                {row.status}
                                                            </span>
                                                        </td>
                                                        <td>{row.tindak_lanjut}</td>
                                                    </tr>
                                                ))
                                            )}
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div className="figma-asp-footnote">
                                Periode ini: {ringkasan.total_masuk ?? rekap.length} aspirasi masuk &middot;{" "}
                                {ringkasan.total_ditindaklanjuti ?? 0} ditindaklanjuti &middot; rata-rata respons{" "}
                                {ringkasan.rata_respons_hari ?? 2} hari.
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </PublicLayout>
    );
}
