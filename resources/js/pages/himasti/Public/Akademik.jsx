import React, { useMemo, useState } from "react";
import { Link, usePage } from "@inertiajs/react";
import { Code2 } from "lucide-react";
import PublicLayout from "../../../himasti/layouts/PublicLayout";

const STUDY_CLUBS = [
    {
        slug: "web-development",
        nama: "Web Development",
        jadwal: "Kamis 19.00 · Lab 1 / Daring",
        mentor: "Mentor: Divisi Ristek · 32 peserta",
    },
    {
        slug: "mobile-flutter",
        nama: "Mobile (Flutter)",
        jadwal: "Selasa 19.00 · Lab 2",
        mentor: "Mentor: Divisi Ristek · 24 peserta",
    },
    {
        slug: "ai-data",
        nama: "AI & Data",
        jadwal: "Rabu 19.00 · Daring",
        mentor: "Mentor: Divisi Ristek · 28 peserta",
    },
    {
        slug: "competitive-programming",
        nama: "Competitive Programming",
        jadwal: "Sabtu 09.00 · Lab 3",
        mentor: "Mentor: Divisi Pendidikan · 30 peserta",
    },
    {
        slug: "ui-ux",
        nama: "UI/UX",
        jadwal: "Jumat 16.00 · Daring",
        mentor: "Mentor: Divisi Kominfo · 22 peserta",
    },
    {
        slug: "cyber-security",
        nama: "Cyber Security",
        jadwal: "Senin 19.00 · Lab Jarkom",
        mentor: "Mentor: Divisi Ristek · 20 peserta",
    },
];

const INFO_BEASISWA = [
    {
        judul: "Beasiswa Unggulan & Prestasi Informatika",
        meta: "Tutup 30 Des 2026 · IPK min 3.25",
    },
    {
        judul: "Program Magang Industri Teknologi & Kampus Merdeka",
        meta: "Tutup 15 Jan 2027 · Semester 5+",
    },
    {
        judul: "Program Pertukaran Mahasiswa / MBKM",
        meta: "Tutup 20 Jan 2027",
    },
];

const HARI = ["Sen", "Sel", "Rab", "Kam", "Jum", "Sab", "Min"];

export default function Akademik({ bankSoalRows = [], kalenderLabel = "Desember 2026", kalenderCells = [] }) {
    const { currentAnggota } = usePage().props;
    const [cari, setCari] = useState("");
    const [semester, setSemester] = useState("Semua");

    const filteredRows = useMemo(() => {
        const kw = cari.trim().toLowerCase();
        return bankSoalRows.filter((row) => {
            if (semester !== "Semua" && String(row.semester) !== String(semester)) {
                return false;
            }
            if (kw && !row.mata_kuliah.toLowerCase().includes(kw)) {
                return false;
            }
            return true;
        });
    }, [bankSoalRows, cari, semester]);

    return (
        <PublicLayout title="Pusat Akademik">
            {/* Banner Terang + Sub-Tab 5 Item + Gelombang Bawah persis Figma */}
            <section className="figma-tentang-banner" style={{ paddingTop: "22px", paddingBottom: "58px" }}>
                <div className="figma-tentang-wave-right" aria-hidden="true">
                    <svg viewBox="0 0 640 280" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="akdWaveNavy" x1="0" y1="0" x2="1" y2="1">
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
                            fill="url(#akdWaveNavy)"
                        />
                    </svg>
                </div>

                <div className="container figma-tentang-banner-inner">
                    <div className="figma-event-banner-top" style={{ marginBottom: "6px" }}>
                        <div className="page-banner-crumb" style={{ marginBottom: 0 }}>
                            <Link href="/">Beranda</Link>
                            <span>/</span>
                            <span>Akademik</span>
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
                            <Link href="/store" className="figma-subtab" style={{ textDecoration: "none" }}>
                                Store
                            </Link>
                            <span className="figma-subtab active" role="tab" aria-selected="true">
                                Pusat Akademik
                            </span>
                        </div>
                    </div>

                    <h1>Pusat Akademik</h1>
                    <p>
                        Bank soal, materi kuliah, study club, tutor sebaya, dan kalender akademik — dikelola Divisi Riset &amp; Teknologi untuk seluruh anggota.
                    </p>
                </div>

                <svg className="figma-event-banner-wave-bot" viewBox="0 0 1440 28" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,12 C280,0 560,26 920,14 C1180,5 1340,18 1440,10 L1440,28 L0,28 Z" fill="#FAFBFD" />
                </svg>
            </section>

            <div style={{ background: "#FAFBFD" }}>
                {/* 1. Bank Soal & Materi — Search + Semester + Tabel 8 Mata Kuliah persis Figma */}
                <section className="section" style={{ paddingTop: "32px", paddingBottom: "28px" }}>
                    <div className="container stack" style={{ gap: "18px" }}>
                        <div className="figma-store-sec-head">
                            <div>
                                <h2>Bank Soal &amp; Materi</h2>
                                <div className="figma-store-sec-sub">
                                    Login sebagai anggota untuk mengunduh. Soal dikurasi dan bebas dari kunci jawaban yang dilarang dosen.
                                </div>
                            </div>
                            <Link
                                href={currentAnggota ? "/portal/akademik" : "/login?tab=anggota"}
                                className="figma-prestasi-cta"
                                style={{ marginTop: 0 }}
                            >
                                {currentAnggota ? "Buka Portal Akademik" : "Masuk sebagai Anggota"}
                            </Link>
                        </div>

                        <div className="figma-akd-filter-grid">
                            <div className="figma-kabar-toolbar">
                                <label htmlFor="cari-mk" className="figma-kabar-toolbar-label">
                                    Cari mata kuliah
                                </label>
                                <input
                                    id="cari-mk"
                                    type="text"
                                    className="figma-akd-input"
                                    placeholder="Contoh: Struktur Data"
                                    value={cari}
                                    onChange={(e) => setCari(e.target.value)}
                                />
                            </div>
                            <div className="figma-kabar-toolbar">
                                <label htmlFor="filter-sem" className="figma-kabar-toolbar-label">
                                    Semester
                                </label>
                                <select
                                    id="filter-sem"
                                    className="figma-akd-input"
                                    value={semester}
                                    onChange={(e) => setSemester(e.target.value)}
                                >
                                    <option value="Semua">Semua</option>
                                    {[1, 2, 3, 4, 5, 6, 7, 8].map((s) => (
                                        <option key={s} value={String(s)}>
                                            Semester {s}
                                        </option>
                                    ))}
                                </select>
                            </div>
                        </div>

                        <div className="figma-asp-table-card">
                            <div style={{ overflowX: "auto" }}>
                                <table className="figma-asp-table">
                                    <thead>
                                        <tr>
                                            <th style={{ minWidth: "220px" }}>MATA KULIAH</th>
                                            <th style={{ width: "110px" }}>SEMESTER</th>
                                            <th style={{ minWidth: "180px" }}>TERSEDIA</th>
                                            <th style={{ width: "110px" }}>MATERI</th>
                                            <th style={{ width: "130px" }}>DIPERBARUI</th>
                                            <th style={{ width: "90px" }} />
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {filteredRows.length === 0 ? (
                                            <tr>
                                                <td colSpan={6} style={{ textAlign: "center", color: "#64748B", padding: "26px" }}>
                                                    Mata kuliah tidak ditemukan.
                                                </td>
                                            </tr>
                                        ) : (
                                            filteredRows.map((row) => (
                                                <tr key={row.mata_kuliah}>
                                                    <td style={{ fontWeight: 800, color: "#0F172A" }}>{row.mata_kuliah}</td>
                                                    <td>{row.semester}</td>
                                                    <td>{row.tersedia}</td>
                                                    <td>{row.jumlah_file} file</td>
                                                    <td>{row.diperbarui}</td>
                                                    <td>
                                                        {currentAnggota && row.download_id ? (
                                                            <a
                                                                href={`/file/bank-soal/${row.download_id}`}
                                                                className="figma-pemira-link"
                                                            >
                                                                Unduh
                                                            </a>
                                                        ) : (
                                                            <Link
                                                                href={currentAnggota ? "/portal/akademik" : "/login?tab=anggota"}
                                                                className="figma-pemira-link"
                                                            >
                                                                Unduh
                                                            </Link>
                                                        )}
                                                    </td>
                                                </tr>
                                            ))
                                        )}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>

                {/* 2. Study Club — Grid 3x2 Persis Figma */}
                <section className="section" style={{ paddingTop: "12px", paddingBottom: "28px" }}>
                    <div className="container stack" style={{ gap: "20px" }}>
                        <h2 style={{ color: "#0F1B4C", fontSize: "clamp(21px, 2.2vw, 26px)", fontWeight: 800 }}>
                            Study Club
                        </h2>

                        <div className="grid-3">
                            {STUDY_CLUBS.map((club) => (
                                <article key={club.nama} className="figma-akd-club-card">
                                    <span className="figma-akd-code-icon" aria-hidden="true">
                                        <Code2 size={18} />
                                    </span>
                                    <h3>{club.nama}</h3>
                                    <div className="figma-akd-club-meta">{club.jadwal}</div>
                                    <div className="figma-akd-club-meta">{club.mentor}</div>
                                    <div className="figma-akd-club-links">
                                        <Link href="/event" className="figma-pemira-link">
                                            Daftar
                                        </Link>
                                        <Link
                                            href={`/akademik/study-club/${club.slug}`}
                                            className="figma-pemira-link"
                                        >
                                            Materi &amp; repo
                                        </Link>
                                    </div>
                                </article>
                            ))}
                        </div>
                    </div>
                </section>

                {/* 3. Info Beasiswa & Magang — Kartu Putih 3 Baris Persis Figma */}
                <section className="section" style={{ paddingTop: "8px", paddingBottom: "32px" }}>
                    <div className="container">
                        <div className="figma-akd-info-card">
                            <h2>Info Beasiswa &amp; Magang</h2>

                            {INFO_BEASISWA.map((info) => (
                                <div key={info.judul} className="figma-akd-info-item">
                                    <strong>{info.judul}</strong>
                                    <span>{info.meta}</span>
                                </div>
                            ))}

                            <div>
                                <Link href="/akademik/beasiswa-magang" className="figma-pemira-link">
                                    Semua info &rarr;
                                </Link>
                            </div>
                        </div>
                    </div>
                </section>

                {/* 4. Kalender Informatika — Grid 7 Kolom Persis Figma */}
                <section className="section" style={{ paddingTop: "8px", paddingBottom: "72px" }}>
                    <div className="container stack" style={{ gap: "18px" }}>
                        <div className="figma-store-sec-head">
                            <div>
                                <h2>Kalender Informatika</h2>
                                <div className="figma-store-sec-sub">
                                    {kalenderLabel} &middot; gabungan agenda akademik prodi dan kegiatan himpunan.
                                </div>
                            </div>
                            <div className="figma-akd-cal-legend">
                                <span className="figma-akd-leg-keg">Kegiatan</span>
                                <span className="figma-akd-leg-akd">Akademik</span>
                                <span className="figma-akd-leg-besar">Himpunan besar</span>
                            </div>
                        </div>

                        <div style={{ overflowX: "auto" }}>
                            <div style={{ minWidth: "700px" }}>
                                <div className="figma-akd-cal-grid" style={{ marginBottom: "6px" }}>
                                    {HARI.map((h) => (
                                        <div key={h} className="figma-akd-cal-head">
                                            {h}
                                        </div>
                                    ))}
                                </div>
                                <div className="figma-akd-cal-grid">
                                    {kalenderCells.map((cell) => (
                                        <div
                                            key={cell.date}
                                            className={`figma-akd-cal-cell ${cell.outOfMonth ? "out" : ""}`}
                                        >
                                            {!cell.outOfMonth && (
                                                <>
                                                    <div className="figma-akd-cal-day">{cell.day}</div>
                                                    {cell.items.map((it) => (
                                                        <Link
                                                            key={it.id}
                                                            href={it.href}
                                                            className={`figma-akd-cal-chip ${it.jenis}`}
                                                            title={it.label}
                                                        >
                                                            {it.label}
                                                        </Link>
                                                    ))}
                                                </>
                                            )}
                                        </div>
                                    ))}
                                </div>
                            </div>
                        </div>

                        <div className="figma-asp-footnote">
                            Di ponsel, agenda ditandai garis warna; ketuk tanggal untuk melihat detail.
                        </div>
                    </div>
                </section>
            </div>
        </PublicLayout>
    );
}
