import React from "react";
import { Head, Link, router, usePage } from "@inertiajs/react";
import { FlashAlert } from "../components/SharedUI";

export default function MemberLayout({ title, pageTitle, children }) {
    const { url, props } = usePage();
    const { currentAnggota } = props;

    const isActive = (path) => url.startsWith(path);

    return (
        <>
            <Head title={title || pageTitle} />
            <a href="#konten-anggota" className="skip-link">
                Lewati ke konten utama
            </a>

            <div className="app-shell">
                <aside className="app-sidebar" aria-label="Menu Portal Anggota">
                    <Link href="/" className="brand-box">
                        <img src="/img/himasti-logo-light.png" alt="Logo HIMASTI" style={{ height: "34px" }} />
                        <span>Portal Anggota</span>
                    </Link>

                    {currentAnggota && (
                        <div style={{ padding: "12px", background: "rgba(255,255,255,0.08)", borderRadius: "14px" }}>
                            <span className="badge-anggota">Anggota {currentAnggota.status}</span>
                            <div style={{ color: "#fff", fontWeight: 800, marginTop: "8px", fontSize: "15.5px" }}>{currentAnggota.nama}</div>
                            <div style={{ fontSize: "14px", color: "#CFE0F5" }}>
                                {currentAnggota.nim} &middot; {currentAnggota.kelas || `Angkatan ${currentAnggota.angkatan}`}
                            </div>
                        </div>
                    )}

                    <nav>
                        <div className="nav-group">Menu Portal</div>
                        <Link href="/portal/dashboard" className={isActive("/portal/dashboard") ? "active" : ""}>Dashboard Anggota</Link>
                        <Link href="/portal/profil" className={isActive("/portal/profil") ? "active" : ""}>Profil Saya (SDI)</Link>
                        <Link href="/portal/event-saya" className={isActive("/portal/event-saya") ? "active" : ""}>Event Saya</Link>
                        <Link href="/portal/aspirasi" className={isActive("/portal/aspirasi") ? "active" : ""}>Aspirasi ke MPH</Link>
                        <Link href="/portal/oprec" className={isActive("/portal/oprec") ? "active" : ""}>Open Recruitment</Link>
                        <Link href="/portal/akademik" className={isActive("/portal/akademik") ? "active" : ""}>Akademik (Soal &amp; Tutor)</Link>
                        <Link href="/portal/prestasi" className={isActive("/portal/prestasi") ? "active" : ""}>Prestasi Saya</Link>

                        <div className="nav-group">Website Publik</div>
                        <Link href="/">Beranda Publik</Link>
                        <Link href="/keuangan">Transparansi Keuangan</Link>
                        <Link href="/event">Jelajahi Event</Link>
                        <Link href="/store">HIMASTI Store</Link>
                    </nav>

                    <button type="button" className="btn btn-hero-outline btn-sm" style={{ width: "100%" }} onClick={() => router.post("/logout")}>
                        Keluar (Logout)
                    </button>
                </aside>

                <div className="app-main">
                    <header className="app-topbar">
                        <div>
                            <div className="eyebrow">Portal Anggota HIMASTI</div>
                            <h1 style={{ fontSize: "24px" }}>{pageTitle || title}</h1>
                        </div>
                        {currentAnggota && (
                            <div className="row">
                                <span className="badge-anggota">Anggota</span>
                                <span className="badge badge-info">{currentAnggota.nim}</span>
                            </div>
                        )}
                    </header>

                    <main id="konten-anggota" className="app-content">
                        <FlashAlert />
                        {children}
                    </main>
                </div>
            </div>
        </>
    );
}
