import React, { useEffect, useMemo, useState } from "react";
import { Link, router, usePage } from "@inertiajs/react";
import { ArrowRight, BookOpen, Building2, FileText } from "lucide-react";
import PublicLayout from "../../../himasti/layouts/PublicLayout";
import { MediaImage } from "../../../himasti/components/SharedUI";

function detectInitialTab() {
    if (typeof window !== "undefined") {
        const hash = window.location.hash.replace("#", "").toLowerCase();
        if (hash === "pengurus" || hash === "kabinet") return "kabinet";
        if (hash === "divisi") return "divisi";
        const params = new URLSearchParams(window.location.search);
        if (params.has("periode")) return "kabinet";
    }
    return "profil";
}

const BIDANG_KEGIATAN_MAP = {
    pendidikan: "Kegiatan akademik, pembelajaran, bank soal, dan tutor sebaya",
    riset: "Riset, workshop, pengembangan teknologi, dan kompetisi informatika",
    kominfo: "Media sosial, website, publikasi, newsletter, dan dokumentasi",
    humas: "Hubungan masyarakat, kerja sama, alumni, dan media partner",
    minat: "Olahraga, seni, e-sport, dan pengembangan minat bakat anggota",
    dana: "Pendanaan, HIMASTI Store (merchandise), dan kewirausahaan",
    kaderisasi: "Pengembangan SDM, LKMM/LDK, keakraban, dan regenerasi pengurus",
};

function getBidangKegiatan(namaDivisi, fallbackCount) {
    const low = (namaDivisi || "").toLowerCase();
    for (const [key, text] of Object.entries(BIDANG_KEGIATAN_MAP)) {
        if (low.includes(key)) return text;
    }
    return fallbackCount;
}

function formatStatusProker(status) {
    if (status === "Rencana") return "Direncanakan";
    return status || "Direncanakan";
}

function getInitials(name, fallback = "MP") {
    if (!name) return fallback;
    return name
        .trim()
        .split(/\s+/)
        .slice(0, 2)
        .map((w) => w[0])
        .join("")
        .toUpperCase();
}

export default function Tentang({
    semuaPeriode = [],
    periodeTampil,
    periodeSebelumnya = null,
    lpjList = [],
    pengurus = [],
    divisiList = [],
}) {
    const { url, props } = usePage();
    const { site } = props;
    const [activeTab, setActiveTab] = useState(() => detectInitialTab());
    const [filterDivisiPengurus, setFilterDivisiPengurus] = useState("");

    useEffect(() => {
        const syncHash = () => {
            const hash = window.location.hash.replace("#", "").toLowerCase();
            if (hash === "pengurus" || hash === "kabinet") setActiveTab("kabinet");
            else if (hash === "divisi") setActiveTab("divisi");
            else if (hash === "sejarah" || hash === "visi-misi" || hash === "profil" || hash === "") {
                const params = new URLSearchParams(window.location.search);
                if (!params.has("periode")) setActiveTab("profil");
            }
        };
        syncHash();
        window.addEventListener("hashchange", syncHash);
        return () => window.removeEventListener("hashchange", syncHash);
    }, [url]);

    const gantiPeriode = (periodeId) => {
        setActiveTab("kabinet");
        router.get("/tentang", { periode: periodeId }, { preserveScroll: true });
    };

    const pengurusBph = pengurus.filter((p) => p.is_inti && !p.is_mph);
    const pengurusMph = pengurus.filter((p) => p.is_mph);
    const pengurusDivisiAll = pengurus.filter((p) => !p.is_inti);

    const namaDivisiUnik = useMemo(
        () => Array.from(new Set(pengurusDivisiAll.map((p) => p.divisi_nama).filter(Boolean))),
        [pengurusDivisiAll]
    );
    const pengurusDivisi = filterDivisiPengurus
        ? pengurusDivisiAll.filter((p) => p.divisi_nama === filterDivisiPengurus)
        : pengurusDivisiAll;

    const misiItems = useMemo(() => {
        const raw = (site?.misi || "").trim();
        if (!raw) return [];
        return raw
            .split(/\r?\n/)
            .map((line) => line.replace(/^\d+[\.\)]\s*/, "").trim())
            .filter(Boolean);
    }, [site?.misi]);

    const periodeYear = periodeTampil?.nama
        ? periodeTampil.nama.replace(/^Periode\s+/i, "")
        : "2025/2026";

    const bannerCopy = {
        profil: {
            crumb: "Tentang",
            title: "Tentang HIMASTI",
            subtitle:
                "Himpunan Mahasiswa S1 Informatika Institut Teknologi Del — organisasi kemahasiswaan tingkat program studi yang dijalankan oleh, dari, dan untuk mahasiswa Informatika.",
        },
        kabinet: {
            crumb: "Kabinet",
            title: `Kabinet HIMASTI ${periodeYear}`,
            subtitle: `Susunan pengurus HIMASTI periode ${periodeYear}: Badan Pengurus Harian, ${divisiList.length || 7} divisi, dan Majelis Permusyawaratan Himpunan.`,
        },
        divisi: {
            crumb: "Divisi",
            title: "Divisi HIMASTI",
            subtitle: "Kenali tugas pokok, susunan pengurus, serta program kerja dari setiap divisi aktif HIMASTI IT Del.",
        },
    }[activeTab];

    const switchTab = (next) => {
        setActiveTab(next);
        if (typeof window !== "undefined") {
            const hashMap = { profil: "", kabinet: "#pengurus", divisi: "#divisi" };
            window.history.replaceState(null, "", `/tentang${hashMap[next] || ""}`);
        }
    };

    return (
        <PublicLayout title="Tentang HIMASTI">
            {/* Sub-Tab Pill Switcher 3 Item persis Figma: Profil & LPJ | Kabinet | Divisi */}
            <div className="figma-subtabs-wrap">
                <div className="figma-subtabs" role="tablist" aria-label="Subbagian Tentang HIMASTI">
                    <button
                        type="button"
                        role="tab"
                        aria-selected={activeTab === "profil"}
                        className={`figma-subtab ${activeTab === "profil" ? "active" : ""}`}
                        onClick={() => switchTab("profil")}
                    >
                        Profil &amp; LPJ
                    </button>
                    <button
                        type="button"
                        role="tab"
                        aria-selected={activeTab === "kabinet"}
                        className={`figma-subtab ${activeTab === "kabinet" ? "active" : ""}`}
                        onClick={() => switchTab("kabinet")}
                    >
                        Kabinet
                    </button>
                    <Link
                        href="/divisi/bph"
                        role="tab"
                        aria-selected={false}
                        className="figma-subtab"
                        style={{ textDecoration: "none" }}
                    >
                        Divisi
                    </Link>
                    <Link
                        href="/anggota"
                        role="tab"
                        aria-selected={false}
                        className="figma-subtab"
                        style={{ textDecoration: "none" }}
                    >
                        Anggota &amp; Alumni
                    </Link>
                </div>
            </div>

            {/* Banner Subhalaman Terang + Gelombang S-Curve Kanan persis Figma */}
            <section className="figma-tentang-banner">
                <div className="figma-tentang-wave-right" aria-hidden="true">
                    <svg viewBox="0 0 640 280" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="tentangWaveNavy" x1="0" y1="0" x2="1" y2="1">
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
                            fill="url(#tentangWaveNavy)"
                        />
                    </svg>
                </div>

                <div className="container figma-tentang-banner-inner">
                    <div className="page-banner-crumb">
                        <Link href="/">Beranda</Link>
                        <span>/</span>
                        <span>{bannerCopy.crumb}</span>
                    </div>
                    <h1>{bannerCopy.title}</h1>
                    <p>{bannerCopy.subtitle}</p>

                    {activeTab === "profil" && (
                        <div className="row" style={{ marginTop: "20px", gap: "10px" }}>
                            <a href="#sejarah" className="figma-jump-pill">Sejarah</a>
                            <a href="#visi-misi" className="figma-jump-pill">Visi &amp; Misi</a>
                        </div>
                    )}

                    {/* Dropdown Periode langsung di Banner Kabinet persis Figma */}
                    {activeTab === "kabinet" && semuaPeriode.length > 0 && (
                        <div className="figma-periode-select-wrap">
                            <label htmlFor="kabinet_periode">Periode</label>
                            <select
                                id="kabinet_periode"
                                className="figma-periode-select"
                                value={periodeTampil?.id || ""}
                                onChange={(e) => gantiPeriode(e.target.value)}
                            >
                                {semuaPeriode.map((p) => {
                                    const yr = p.nama.replace(/^Periode\s+/i, "");
                                    return (
                                        <option key={p.id} value={p.id}>
                                            {yr} &middot; Kabinet HIMASTI {p.aktif ? "(Aktif)" : "(Arsip)"}
                                        </option>
                                    );
                                })}
                            </select>
                        </div>
                    )}
                </div>
            </section>

            {/* =====================================================
                TAB 1: PROFIL & LPJ
                ===================================================== */}
            {activeTab === "profil" && (
                <div style={{ background: "#FAFBFD" }}>
                    <section id="sejarah" className="section">
                        <div className="container">
                            <div className="figma-sejarah-grid">
                                <div className="stack" style={{ gap: "14px" }}>
                                    <h2 style={{ color: "#0F1B4C", fontSize: "clamp(24px, 2.5vw, 30px)" }}>Sejarah Singkat</h2>
                                    <p style={{ whiteSpace: "pre-line", color: "#334566", fontSize: "16.5px", lineHeight: 1.72 }}>
                                        {site?.profil || "HIMASTI berdiri sebagai wadah resmi mahasiswa Program Studi S1 Informatika Institut Teknologi Del untuk menghimpun aspirasi, mengembangkan kompetensi akademik dan teknologi, serta memperkuat kolaborasi antarmahasiswa lintas angkatan."}
                                    </p>
                                </div>

                                <div className="figma-sejarah-media">
                                    <img src={site?.logo_url || "/img/himasti-logo.png"} alt="HIMASTI Institut Teknologi Del" />
                                    <strong style={{ color: "#0F1B4C", fontSize: "16px" }}>HIMASTI Institut Teknologi Del</strong>
                                    <span style={{ color: "#223D72", fontSize: "14px", fontWeight: 600 }}>
                                        Program Studi S1 Informatika &middot; {semuaPeriode.length} Periode Tercatat
                                    </span>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section id="visi-misi" className="section" style={{ paddingTop: "10px" }}>
                        <div className="container">
                            <h2 style={{ color: "#0F1B4C", fontSize: "clamp(24px, 2.5vw, 30px)", marginBottom: "20px" }}>
                                Visi &amp; Misi
                            </h2>

                            <div className="figma-visi-banner stack" style={{ gap: "10px" }}>
                                <span className="figma-visi-label">VISI</span>
                                <p style={{ whiteSpace: "pre-line" }}>
                                    &ldquo;{site?.visi || "Menjadi himpunan mahasiswa Informatika yang inklusif, progresif, kolaboratif, dan berdampak bagi mahasiswa serta masyarakat."}&rdquo;
                                </p>
                            </div>

                            <div className="figma-misi-wrap">
                                <div className="figma-misi-label">MISI</div>
                                {misiItems.length > 0 ? (
                                    <ul className="figma-misi-list">
                                        {misiItems.map((item, idx) => (
                                            <li key={idx}>{item}</li>
                                        ))}
                                    </ul>
                                ) : (
                                    <p style={{ whiteSpace: "pre-line", color: "#334566" }}>{site?.misi || "-"}</p>
                                )}
                            </div>
                        </div>
                    </section>

                    <section id="lpj" className="section" style={{ paddingBottom: "72px" }}>
                        <div className="container stack" style={{ gap: "20px" }}>
                            <h2 style={{ color: "#0F1B4C", fontSize: "clamp(24px, 2.5vw, 30px)" }}>
                                Laporan Pertanggungjawaban Kabinet Sebelumnya
                            </h2>

                            {lpjList.length > 0 ? (
                                <div className="stack" style={{ gap: "16px" }}>
                                    {lpjList.map((lpj) => (
                                        <div key={lpj.id} className="figma-lpj-card">
                                            <div className="figma-lpj-thumb">
                                                {lpj.image_url ? (
                                                    <img src={lpj.image_url} alt={lpj.nama} />
                                                ) : (
                                                    <>
                                                        <FileText size={32} color="#1E3A6E" />
                                                        <span>Dokumen LPJ</span>
                                                    </>
                                                )}
                                            </div>
                                            <div className="stack" style={{ gap: "8px", alignItems: "flex-start" }}>
                                                <div className="figma-lpj-doc-icon" aria-hidden="true">
                                                    <BookOpen size={18} />
                                                </div>
                                                <h3 style={{ fontSize: "20px", color: "#0F1B4C" }}>
                                                    LPJ {lpj.nama}
                                                </h3>
                                                <span className="muted text-sm">
                                                    PDF &middot; {lpj.divisi_nama} &middot; {lpj.periode_nama}
                                                    {lpj.tanggal_selesai ? ` · Selesai ${lpj.tanggal_selesai}` : ""}
                                                </span>
                                                <Link href={`/proker/${lpj.id}`} className="btn btn-outline btn-sm" style={{ marginTop: "6px" }}>
                                                    Lihat Detail &amp; Arsip LPJ <ArrowRight size={15} />
                                                </Link>
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            ) : (
                                <div className="figma-lpj-card">
                                    <div className="figma-lpj-thumb">
                                        <FileText size={34} color="#1E3A6E" />
                                        <span>Arsip LPJ HIMASTI</span>
                                    </div>
                                    <div className="stack" style={{ gap: "8px", alignItems: "flex-start" }}>
                                        <div className="figma-lpj-doc-icon" aria-hidden="true">
                                            <BookOpen size={18} />
                                        </div>
                                        <h3 style={{ fontSize: "20px", color: "#0F1B4C" }}>
                                            Laporan Pertanggungjawaban Kabinet Sebelumnya
                                        </h3>
                                        <span className="muted text-sm">
                                            PDF &middot; {periodeSebelumnya?.nama || "Periode Sebelumnya"}
                                        </span>
                                        <p className="muted text-sm" style={{ maxWidth: "56ch" }}>
                                            Dokumen Laporan Pertanggungjawaban (LPJ) program kerja yang telah diselesaikan pengurus dapat ditinjau melalui halaman Program Kerja.
                                        </p>
                                        <Link href="/proker" className="btn btn-outline btn-sm" style={{ marginTop: "4px" }}>
                                            Buka Arsip Program Kerja &amp; LPJ <ArrowRight size={15} />
                                        </Link>
                                    </div>
                                </div>
                            )}
                        </div>
                    </section>
                </div>
            )}

            {/* =====================================================
                TAB 2: KABINET (PERSIS 4 SCREENSHOT FIGMA!)
                ===================================================== */}
            {activeTab === "kabinet" && (
                <div id="pengurus" style={{ background: "#FAFBFD" }}>
                    {/* 1. Badan Pengurus Harian — Portrait Colorful Gradient Cards */}
                    <section className="section">
                        <div className="container stack" style={{ gap: "22px" }}>
                            <h2 style={{ color: "#0F1B4C", fontSize: "clamp(24px, 2.5vw, 30px)" }}>
                                Badan Pengurus Harian
                            </h2>

                            {pengurusBph.length === 0 ? (
                                <div className="empty">Belum ada data Badan Pengurus Harian pada periode ini.</div>
                            ) : (
                                <div className="figma-bph-grid">
                                    {pengurusBph.map((pg, idx) => (
                                        <div key={pg.id} className={`figma-bph-card figma-bph-theme-${idx % 6}`}>
                                            {pg.image_url ? (
                                                <>
                                                    <img src={pg.image_url} alt={pg.nama} className="figma-bph-photo" />
                                                    <div className="figma-bph-scrim" />
                                                </>
                                            ) : (
                                                <div className="figma-bph-silhouette" aria-hidden="true">
                                                    <svg viewBox="0 0 180 200" width="145" height="165" fill="#FFFFFF">
                                                        <circle cx="90" cy="58" r="38" />
                                                        <path d="M18,186 C18,136 48,108 90,108 C132,108 162,136 162,186 Z" />
                                                    </svg>
                                                </div>
                                            )}

                                            <div className="figma-bph-info">
                                                <strong className="figma-bph-name">{pg.nama}</strong>
                                                <span className="figma-bph-role">{pg.jabatan}</span>
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            )}
                        </div>
                    </section>

                    {/* 2. Divisi — Kartu Pastel Lebar + 3 Mini Card Program Kerja Terbaru */}
                    <section className="section" style={{ paddingTop: "12px" }}>
                        <div className="container stack" style={{ gap: "22px" }}>
                            <h2 style={{ color: "#0F1B4C", fontSize: "clamp(24px, 2.5vw, 30px)" }}>
                                Divisi
                            </h2>

                            {divisiList.length === 0 ? (
                                <div className="empty">Belum ada data divisi pada periode ini.</div>
                            ) : (
                                <div className="stack" style={{ gap: "22px" }}>
                                    {divisiList.map((d, idx) => (
                                        <div key={d.id} className={`figma-divisi-row-card figma-divisi-tint-${idx % 7}`}>
                                            <div className="stack" style={{ gap: "10px" }}>
                                                <span className="figma-divisi-row-num">
                                                    DIVISI {String(idx + 1).padStart(2, "0")}
                                                </span>
                                                <h3 style={{ fontSize: "23px", color: "#0F1B4C" }}>
                                                    {d.nama.replace(/^Divisi\s+/i, "")}
                                                </h3>
                                                <p style={{ fontSize: "15px", color: "#334566", lineHeight: 1.55 }}>
                                                    {d.deskripsi || "Mengelola program kerja dan kegiatan resmi HIMASTI IT Del."}
                                                </p>
                                                <div style={{ fontSize: "13.5px", color: "#526082", marginTop: "2px", lineHeight: 1.5 }}>
                                                    <strong style={{ display: "block", color: "#3C4F73", fontSize: "12.5px", marginBottom: "2px" }}>
                                                        Bidang kegiatan
                                                    </strong>
                                                    {getBidangKegiatan(d.nama, `${d.pengurus_count} pengurus · ${d.program_kerja_count} program kerja`)}
                                                </div>
                                                <div style={{ marginTop: "6px" }}>
                                                    <Link href={`/divisi/${d.id}`} className="figma-divisi-row-btn">
                                                        Lihat divisi &rarr;
                                                    </Link>
                                                </div>
                                            </div>

                                            <div className="figma-divisi-proker-col">
                                                <span style={{ fontSize: "13.5px", fontWeight: 700, color: "#526082" }}>
                                                    Program kerja terbaru
                                                </span>

                                                {d.program_kerja_terbaru && d.program_kerja_terbaru.length > 0 ? (
                                                    <div className="figma-proker-mini-grid">
                                                        {d.program_kerja_terbaru.map((pk) => (
                                                            <Link key={pk.id} href={`/proker/${pk.id}`} className="figma-proker-mini">
                                                                <span className="figma-proker-mini-status">{formatStatusProker(pk.status)}</span>
                                                                <span className="figma-proker-mini-title">{pk.nama}</span>
                                                            </Link>
                                                        ))}
                                                    </div>
                                                ) : (
                                                    <div
                                                        style={{
                                                            background: "rgba(255,255,255,0.75)",
                                                            border: "1px dashed #CBD5E1",
                                                            borderRadius: "14px",
                                                            padding: "20px",
                                                            color: "#64748B",
                                                            fontSize: "14.5px",
                                                        }}
                                                    >
                                                        Belum ada program kerja tercatat pada divisi ini.
                                                    </div>
                                                )}
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            )}
                        </div>
                    </section>

                    {/* 3. Majelis Permusyawaratan Himpunan (MPH) */}
                    <section className="section" style={{ paddingTop: "12px" }}>
                        <div className="container stack" style={{ gap: "18px" }}>
                            <div>
                                <h2 style={{ color: "#0F1B4C", fontSize: "clamp(24px, 2.5vw, 30px)" }}>
                                    Majelis Permusyawaratan Himpunan (MPH)
                                </h2>
                                <p className="muted" style={{ marginTop: "4px", fontSize: "15.5px" }}>
                                    Lembaga legislatif yang mengawasi kinerja kabinet dan menampung aspirasi angkatan.
                                </p>
                            </div>

                            {pengurusMph.length === 0 ? (
                                <div className="empty">Belum ada data anggota MPH pada periode ini.</div>
                            ) : (
                                <div className="figma-mph-grid">
                                    {pengurusMph.map((pg) => (
                                        <div key={pg.id} className="figma-mph-card">
                                            <div className="figma-mph-avatar" aria-hidden="true">
                                                {pg.image_url ? (
                                                    <img src={pg.image_url} alt={pg.nama} />
                                                ) : (
                                                    getInitials(pg.nama, "MP")
                                                )}
                                            </div>
                                            <div style={{ minWidth: 0 }}>
                                                <strong style={{ display: "block", fontSize: "15.5px", color: "#0F1B4C" }}>
                                                    {pg.nama}
                                                </strong>
                                                <span className="muted" style={{ fontSize: "13.5px" }}>
                                                    {pg.jabatan}
                                                </span>
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            )}
                        </div>
                    </section>

                    {/* 4. Arsip Kepengurusan */}
                    {semuaPeriode.length > 0 && (
                        <section className="section" style={{ paddingTop: "10px", paddingBottom: "76px" }}>
                            <div className="container stack" style={{ gap: "20px" }}>
                                <h2 style={{ color: "#0F1B4C", fontSize: "clamp(24px, 2.5vw, 30px)" }}>
                                    Arsip Kepengurusan
                                </h2>

                                <div className="figma-arsip-grid">
                                    {semuaPeriode.map((p) => {
                                        const yr = p.nama.replace(/^Periode\s+/i, "");
                                        const isCurrent = periodeTampil?.id === p.id;
                                        return (
                                            <div key={p.id} className={`figma-arsip-card ${isCurrent ? "active" : ""}`}>
                                                <div className="row" style={{ gap: "14px", alignItems: "flex-start", flexWrap: "nowrap" }}>
                                                    <div className="figma-arsip-kb" aria-hidden="true">KB</div>
                                                    <div>
                                                        <div style={{ fontSize: "14px", fontWeight: 800, color: "#2C56C5" }}>
                                                            Kabinet {yr}
                                                        </div>
                                                        <strong style={{ display: "block", fontSize: "16.5px", color: "#0F1B4C", lineHeight: 1.35, marginTop: "2px" }}>
                                                            Arsip kepengurusan periode {yr}
                                                        </strong>
                                                    </div>
                                                </div>

                                                <div style={{ fontSize: "13.5px", color: "#475569", display: "flex", flexDirection: "column", gap: "3px" }}>
                                                    <span>Ketua: <strong>{p.ketua_nama}</strong></span>
                                                    <span>{p.divisi_count} divisi</span>
                                                </div>

                                                <button
                                                    type="button"
                                                    className="figma-arsip-btn"
                                                    onClick={() => gantiPeriode(p.id)}
                                                >
                                                    {isCurrent ? "Sedang ditampilkan" : "Lihat arsip →"}
                                                </button>
                                            </div>
                                        );
                                    })}
                                </div>
                            </div>
                        </section>
                    )}
                </div>
            )}

            {/* =====================================================
                TAB 3: DIVISI HIMASTI (+ FILTER PENGURUS DIVISI)
                ===================================================== */}
            {activeTab === "divisi" && (
                <section id="divisi" className="section">
                    <div className="container stack" style={{ gap: "48px" }}>
                        <div>
                            <div className="section-head">
                                <div>
                                    <span className="eyebrow">Struktur Organisasi</span>
                                    <h2 style={{ marginTop: "4px" }}>Divisi HIMASTI</h2>
                                    <p>Kenali tugas pokok, pengurus, serta program kerja setiap divisi pada periode berjalan.</p>
                                </div>
                            </div>

                            {divisiList.length === 0 ? (
                                <div className="empty">Belum ada data divisi pada periode ini.</div>
                            ) : (
                                <div className="grid-3">
                                    {divisiList.map((d) => (
                                        <div key={d.id} className="card stack" style={{ justifyContent: "space-between" }}>
                                            <div className="stack" style={{ gap: "12px" }}>
                                                <MediaImage src={d.image_url} alt={d.nama} label={d.nama} height={175} />
                                                <div className="row">
                                                    <span className="badge badge-info">
                                                        <Building2 size={14} /> {d.pengurus_count} Pengurus
                                                    </span>
                                                    <span className="badge badge-ok">{d.program_kerja_count} Proker</span>
                                                </div>
                                                <h3 style={{ fontSize: "20px" }}>{d.nama}</h3>
                                                <p className="muted" style={{ fontSize: "15.5px" }}>{d.deskripsi || "Divisi resmi HIMASTI IT Del."}</p>
                                            </div>
                                            <Link href={`/divisi/${d.id}`} className="btn btn-outline btn-sm" style={{ alignSelf: "flex-start" }}>
                                                Lihat Detail Divisi &rarr;
                                            </Link>
                                        </div>
                                    ))}
                                </div>
                            )}
                        </div>

                        {pengurusDivisiAll.length > 0 && (
                            <div className="section-divider" style={{ paddingTop: "40px" }}>
                                <div className="row-between" style={{ marginBottom: "20px" }}>
                                    <div>
                                        <h3>Pengurus Divisi</h3>
                                        <p className="muted text-sm">Saring pengurus berdasarkan divisi yang diinginkan.</p>
                                    </div>
                                    <div className="row" style={{ gap: "8px" }}>
                                        <button
                                            type="button"
                                            className={`tab ${filterDivisiPengurus === "" ? "active" : ""}`}
                                            style={{ padding: "7px 14px", fontSize: "14px" }}
                                            onClick={() => setFilterDivisiPengurus("")}
                                        >
                                            Semua Divisi
                                        </button>
                                        {namaDivisiUnik.map((nm) => (
                                            <button
                                                key={nm}
                                                type="button"
                                                className={`tab ${filterDivisiPengurus === nm ? "active" : ""}`}
                                                style={{ padding: "7px 14px", fontSize: "14px" }}
                                                onClick={() => setFilterDivisiPengurus(nm)}
                                            >
                                                {nm.replace(/^Divisi\s+/i, "")}
                                            </button>
                                        ))}
                                    </div>
                                </div>
                                <div className="grid-4">
                                    {pengurusDivisi.map((pg) => (
                                        <div key={pg.id} className="card stack" style={{ gap: "10px", padding: "18px" }}>
                                            <MediaImage src={pg.image_url} alt={pg.nama} label={pg.divisi_nama} height={165} />
                                            <span className="badge badge-info" style={{ alignSelf: "flex-start" }}>{pg.divisi_nama}</span>
                                            <strong style={{ fontSize: "17px", color: "var(--ink)" }}>{pg.nama}</strong>
                                            <span className="muted text-sm">{pg.jabatan}</span>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        )}
                    </div>
                </section>
            )}
        </PublicLayout>
    );
}
