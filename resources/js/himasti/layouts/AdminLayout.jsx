import React, { useState } from "react";
import { Head, Link, router, usePage } from "@inertiajs/react";
import { ArrowLeft, User } from "lucide-react";
import { FlashAlert } from "../components/SharedUI";

/**
 * Struktur menu Sidebar Panel Pengurus persis Figma.
 * Setiap item menggabungkan modul-modul yang sudah ada (subs) — hak akses (RBAC) tetap
 * ditentukan oleh `allowed_modules`; item hanya tampil bila minimal satu modul diizinkan.
 */
const MENU_GROUPS = [
    {
        label: "Utama",
        items: [
            { label: "Dashboard", subs: [{ label: "Dashboard", href: "/admin/dashboard", mod: "dashboard" }] },
        ],
    },
    {
        label: "Organisasi",
        items: [
            {
                label: "Anggota & Kepengurusan",
                subs: [
                    { label: "Data & Status Anggota", href: "/admin/anggota", mod: "anggota" },
                    { label: "Profil & Kepengurusan", href: "/admin/profil-kepengurusan", mod: "profil_kepengurusan" },
                ],
            },
            {
                label: "Kegiatan (Proker & Event)",
                subs: [
                    { label: "Program Kerja", href: "/admin/proker", mod: "proker" },
                    { label: "Event & Pendaftar", href: "/admin/event", mod: "event" },
                    { label: "Verifikasi Bayar Event", href: "/admin/verifikasi-bayar", mod: "verifikasi_bayar" },
                ],
            },
            {
                label: "Keuangan & Store",
                subs: [
                    { label: "Keuangan & Kas Kelas", href: "/admin/keuangan", mod: "keuangan" },
                    { label: "Merchandise Store", href: "/admin/merchandise", mod: "merchandise" },
                ],
            },
            { label: "Hasil Rapat", subs: [{ label: "Hasil Rapat", href: "/admin/hasil-rapat", mod: "hasil_rapat" }] },
            { label: "Akademik", subs: [{ label: "Akademik", href: "/admin/akademik", mod: "akademik" }] },
            { label: "Prestasi Mahasiswa", subs: [{ label: "Verifikasi Prestasi", href: "/admin/prestasi", mod: "prestasi" }] },
        ],
    },
    {
        label: "Layanan",
        items: [
            { label: "Open Recruitment", subs: [{ label: "Open Recruitment", href: "/admin/oprec", mod: "oprec" }] },
            { label: "Aspirasi", subs: [{ label: "Aspirasi (MPH)", href: "/admin/aspirasi", mod: "aspirasi" }] },
            { label: "Pemira", subs: [{ label: "Pemira", href: "/admin/pemira", mod: "pemira" }] },
            { label: "Kolaborasi", subs: [{ label: "Kerja Sama & Kontak", href: "/admin/kerja-sama", mod: "kerja_sama" }] },
        ],
    },
    {
        label: "Publikasi",
        items: [
            { label: "Konten & Media", subs: [{ label: "Berita & Galeri", href: "/admin/berita-galeri", mod: "berita_galeri" }] },
        ],
    },
    {
        label: "Sistem",
        items: [
            {
                label: "Pengaturan & Log",
                subs: [
                    { label: "Akun Pengurus", href: "/admin/akun-pengurus", mod: "akun_pengurus" },
                    { label: "Kontak & Media Sosial", href: "/admin/pengaturan-kontak", mod: "pengaturan_kontak" },
                    { label: "Pengaturan Situs", href: "/admin/pengaturan-situs", mod: "pengaturan_situs" },
                    { label: "Log Aktivitas", href: "/admin/log-aktivitas", mod: "log_aktivitas" },
                ],
            },
        ],
    },
];

export default function AdminLayout({ title, pageTitle, modul = null, children }) {
    const { url, props } = usePage();
    const { currentPengurus } = props;
    const allowed = new Set(currentPengurus?.allowed_modules || []);
    const editable = new Set(currentPengurus?.editable_modules || []);
    const [keyword, setKeyword] = useState("");

    const isActivePath = (path) => url === path || url.startsWith(path + "/") || url.startsWith(path + "?");

    // Hanya modul yang diizinkan peran saat ini
    const visibleGroups = MENU_GROUPS.map((group) => ({
        ...group,
        items: group.items
            .map((item) => ({ ...item, subs: item.subs.filter((s) => allowed.has(s.mod)) }))
            .filter((item) => item.pending || item.subs.length > 0),
    })).filter((group) => group.items.length > 0);

    const allSubs = visibleGroups.flatMap((g) => g.items.flatMap((i) => i.subs));
    const currentModul = modul || allSubs.find((s) => isActivePath(s.href))?.mod || null;
    const isEditMode = currentModul ? editable.has(currentModul) : false;

    const handleSearch = (e) => {
        e.preventDefault();
        const kw = keyword.trim().toLowerCase();
        if (!kw) return;
        const extra = {
            "/admin/anggota": ["anggota", "alumni", "nim", "mahasiswa"],
            "/admin/event": ["event", "acara", "pendaftar"],
            "/admin/proker": ["proker", "program kerja", "lpj"],
            "/admin/aspirasi": ["aspirasi", "keluhan"],
            "/admin/keuangan": ["keuangan", "kas", "saldo", "transaksi"],
            "/admin/oprec": ["oprec", "recruitment", "rekrutmen"],
            "/admin/pemira": ["pemira", "pemilihan", "kandidat"],
            "/admin/prestasi": ["prestasi", "lomba"],
            "/admin/hasil-rapat": ["rapat", "hasil rapat", "notulen", "pleno"],
            "/admin/akademik": ["akademik", "bank soal", "kalender"],
            "/admin/berita-galeri": ["berita", "galeri", "konten", "artikel", "foto"],
            "/admin/merchandise": ["store", "merchandise", "produk"],
            "/admin/kerja-sama": ["kerja sama", "kolaborasi", "sponsor", "mitra"],
            "/admin/log-aktivitas": ["log", "audit"],
            "/admin/akun-pengurus": ["akun", "pengurus", "role"],
        };
        const hit = allSubs.find(
            (s) => s.label.toLowerCase().includes(kw) || (extra[s.href] || []).some((k) => k.includes(kw) || kw.includes(k))
        );
        if (hit) {
            router.visit(hit.href);
        }
    };

    const handleBack = () => {
        if (url.startsWith("/admin/dashboard")) {
            router.visit("/");
        } else if (typeof window !== "undefined" && window.history.length > 1) {
            window.history.back();
        } else {
            router.visit("/admin/dashboard");
        }
    };

    const peranLabel = currentPengurus
        ? `${currentPengurus.peran}${currentPengurus.divisi_nama ? ` (${currentPengurus.divisi_nama})` : ""}`
        : "Pengurus";

    return (
        <>
            <Head title={title || pageTitle} />
            <a href="#konten-admin" className="skip-link">
                Lewati ke konten utama
            </a>

            <div className="adm-shell">
                <aside className="adm-sidebar no-print" aria-label="Menu Panel Pengurus">
                    <div className="adm-logo-card">
                        <img src="/img/himasti-logo.png" alt="Logo HIMASTI IT Del" />
                    </div>

                    <nav>
                        {visibleGroups.map((group) => (
                            <div key={group.label} className="adm-nav-section">
                                <div className="adm-nav-group">{group.label}</div>
                                {group.items.map((item) => {
                                    if (item.pending) {
                                        return (
                                            <span key={item.label} className="adm-nav-link adm-nav-pending" aria-disabled="true">
                                                {item.label}
                                            </span>
                                        );
                                    }
                                    const active = item.subs.some((s) => isActivePath(s.href));
                                    return (
                                        <React.Fragment key={item.label}>
                                            <Link
                                                href={item.subs[0].href}
                                                className={`adm-nav-link ${active ? "active" : ""}`}
                                            >
                                                {item.label}
                                            </Link>
                                            {active && item.subs.length > 1 && (
                                                <div className="adm-subnav">
                                                    {item.subs.map((s) => (
                                                        <Link
                                                            key={s.href}
                                                            href={s.href}
                                                            className={isActivePath(s.href) ? "active" : ""}
                                                        >
                                                            {s.label}
                                                        </Link>
                                                    ))}
                                                </div>
                                            )}
                                        </React.Fragment>
                                    );
                                })}
                            </div>
                        ))}

                        <div className="adm-nav-section">
                            <Link href="/" className="adm-nav-link">
                                Lihat situs publik &#8599;
                            </Link>
                            <button type="button" className="adm-nav-link adm-nav-btn" onClick={() => router.post("/logout")}>
                                Keluar
                            </button>
                        </div>
                    </nav>
                </aside>

                <div className="adm-main">
                    <header className="adm-head no-print">
                        <div className="adm-head-text">
                            <h1>{pageTitle || title}</h1>
                            {currentPengurus && (
                                <div className="adm-head-sub">
                                    Halo, {currentPengurus.nama} &middot; Peran: {peranLabel}
                                </div>
                            )}
                        </div>
                        <div className="adm-head-actions">
                            <button type="button" className="adm-back-btn" onClick={handleBack}>
                                <ArrowLeft size={14} /> Kembali
                            </button>
                            {currentPengurus && (
                                <span
                                    className={`adm-role-pill ${isEditMode ? "" : "is-view"}`}
                                    aria-label={`Masuk sebagai ${currentPengurus.peran} – ${isEditMode ? "Mode Edit" : "Mode Lihat"}`}
                                >
                                    <span className="adm-role-pill-icon" aria-hidden="true">
                                        <User size={15} />
                                    </span>
                                    <span className="adm-role-pill-text">
                                        <strong>Masuk sebagai {currentPengurus.peran}</strong>
                                        <span>{isEditMode ? "Mode Edit" : "Mode Lihat"}</span>
                                    </span>
                                </span>
                            )}
                            <form onSubmit={handleSearch} role="search">
                                <input
                                    type="search"
                                    className="adm-search"
                                    placeholder="Cari anggota, event, aspirasi..."
                                    aria-label="Cari modul admin"
                                    value={keyword}
                                    onChange={(e) => setKeyword(e.target.value)}
                                />
                            </form>
                        </div>
                    </header>

                    <main id="konten-admin" className="adm-content">
                        <FlashAlert />
                        {children}
                    </main>
                </div>
            </div>
        </>
    );
}
