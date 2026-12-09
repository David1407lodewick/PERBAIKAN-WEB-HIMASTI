import React, { useEffect, useState } from "react";
import { Head, Link, router, usePage } from "@inertiajs/react";
import { ChevronDown, Menu, X } from "lucide-react";
import { FlashAlert } from "../components/SharedUI";

const NAV_DROPDOWNS = {
    tentang: [
        { href: "/tentang", title: "Profil & LPJ", sub: "Visi, misi, dan sejarah" },
        { href: "/tentang#pengurus", title: "Kabinet", sub: "Pengurus kabinet" },
        { href: "/divisi/bph", title: "Divisi", sub: "Divisi dan programnya" },
        { href: "/anggota", title: "Anggota & Alumni", sub: "Direktori keanggotaan" },
    ],
    kegiatan: [
        { href: "/proker", title: "Program Kerja", sub: "Proker per divisi" },
        { href: "/event", title: "Event", sub: "Agenda dan pendaftaran" },
        { href: "/kalender", title: "Kalender Akademik", sub: "Jadwal akademik" },
    ],
    kabar: [
        { href: "/berita", title: "Berita", sub: "Artikel dan pengumuman" },
        { href: "/galeri", title: "Galeri", sub: "Dokumentasi kegiatan" },
        { href: "/prestasi", title: "Prestasi", sub: "Capaian mahasiswa" },
        { href: "/keuangan", title: "Keuangan", sub: "Transparansi kas" },
    ],
    layanan: [
        { href: "/oprec", title: "Open Recruitment", sub: "Pendaftaran pengurus baru" },
        { href: "/aspirasi", title: "Aspirasi", sub: "Kotak aspirasi mahasiswa" },
        { href: "/pemira", title: "Pemira", sub: "Pemilihan raya" },
        { href: "/store", title: "Store", sub: "Merchandise HIMASTI" },
        { href: "/akademik", title: "Pusat Akademik", sub: "Bank soal & materi" },
    ],
    kontak: [
        { href: "/kontak", title: "Kontak", sub: "Alamat dan media sosial" },
        { href: "/kerja-sama", title: "Kolaborasi", sub: "Kerja sama & sponsor" },
    ],
};

export default function PublicLayout({ title, children }) {
    const { url, props } = usePage();
    const { site, contactSettings, currentAnggota, currentPengurus, currentYear } = props;
    const cs = contactSettings || {};

    const [mobileOpen, setMobileOpen] = useState(false);
    const [openDrop, setOpenDrop] = useState(null);

    useEffect(() => {
        const closeAll = () => setOpenDrop(null);
        const onKey = (e) => {
            if (e.key === "Escape") {
                setOpenDrop(null);
                setMobileOpen(false);
            }
        };
        document.addEventListener("click", closeAll);
        document.addEventListener("keydown", onKey);
        return () => {
            document.removeEventListener("click", closeAll);
            document.removeEventListener("keydown", onKey);
        };
    }, []);

    const isActive = (prefix) => (prefix === "/" ? url === "/" : url.startsWith(prefix));
    const isTentang = isActive("/tentang") || isActive("/divisi") || isActive("/anggota");
    const isKegiatan = isActive("/proker") || isActive("/event") || isActive("/kalender");
    const isKabar = isActive("/berita") || isActive("/galeri") || isActive("/prestasi") || isActive("/keuangan");
    const isLayanan = isActive("/oprec") || isActive("/aspirasi") || isActive("/pemira") || isActive("/store") || isActive("/akademik") || isActive("/portal");
    const isKontak = isActive("/kontak") || isActive("/kerja-sama");

    const toggleDrop = (name, e) => {
        e.stopPropagation();
        setOpenDrop((prev) => (prev === name ? null : name));
    };

    const handleChevronEnter = (name) => {
        if (!mobileOpen) setOpenDrop(name);
    };

    const handleItemLeave = () => {
        if (!mobileOpen) setOpenDrop(null);
    };

    const handleLogout = (e) => {
        e.preventDefault();
        router.post("/logout");
    };

    const renderDropMenu = (key, label, active, alignRight = false) => (
        <li onMouseLeave={handleItemLeave}>
            <button
                type="button"
                className={`nav-drop-btn ${active ? "active" : ""}`}
                aria-expanded={openDrop === key}
                onClick={(e) => toggleDrop(key, e)}
            >
                <span>{label}</span>
                <span
                    className={`nav-chevron-trigger ${openDrop === key ? "open" : ""}`}
                    onMouseEnter={() => handleChevronEnter(key)}
                    aria-hidden="true"
                >
                    <ChevronDown size={15} />
                </span>
            </button>
            {openDrop === key && (
                <div className={`nav-dropdown-bridge ${alignRight ? "nav-dropdown-bridge-right" : ""}`}>
                    <div className="nav-dropdown" role="menu">
                        {NAV_DROPDOWNS[key].map((item) => (
                            <Link
                                key={`${key}-${item.title}`}
                                href={item.href}
                                role="menuitem"
                                onClick={() => {
                                    setOpenDrop(null);
                                    setMobileOpen(false);
                                }}
                            >
                                <span className="nav-drop-title">{item.title}</span>
                                <span className="nav-drop-sub">{item.sub}</span>
                            </Link>
                        ))}
                    </div>
                </div>
            )}
        </li>
    );

    const hasSocials = Boolean(cs.instagram_url || cs.tiktok_url || cs.youtube_url || cs.linkedin_url || cs.email_resmi);

    return (
        <div className="figma-public-shell">
            <Head title={title} />
            <a href="#konten-utama" className="skip-link">
                Lewati ke konten utama
            </a>

            {/* Dekorasi lingkaran biru lembut Figma */}
            <div className="figma-bg-orb figma-bg-orb-left" aria-hidden="true" />
            <div className="figma-bg-orb figma-bg-orb-right" aria-hidden="true" />

            {/* Floating White Pill Navbar sesuai Figma (6 Menu + Dropdown 2 Baris) */}
            <header className="himasti-header">
                <div className="container">
                    <div className="himasti-nav-pill">
                        <div className="himasti-nav-inner">
                            {/* Logo & Nama Organisasi — sengaja non-klik agar tidak redundan dengan Beranda */}
                            <div className="himasti-brand" aria-label="HIMASTI S1 Informatika IT Del">
                                <img src={site?.logo_url || "/img/himasti-logo.png"} alt="Logo HIMASTI IT Del" />
                                <div className="himasti-brand-text">
                                    <span className="himasti-brand-name">HIMASTI</span>
                                    <span className="himasti-brand-sub">S1 Informatika &middot; IT Del</span>
                                </div>
                            </div>

                            <button
                                type="button"
                                className="nav-toggle"
                                aria-expanded={mobileOpen}
                                aria-label="Buka menu navigasi"
                                onClick={() => setMobileOpen((v) => !v)}
                            >
                                {mobileOpen ? <X size={20} /> : <Menu size={20} />} Menu
                            </button>

                            <div className={`himasti-menu-wrap ${mobileOpen ? "open" : ""}`}>
                                <nav aria-label="Navigasi Utama" style={{ flex: 1, display: "flex", justifyContent: "center" }}>
                                    <ul className="himasti-menu">
                                        <li>
                                            <Link href="/" className={isActive("/") ? "active" : ""} onClick={() => setMobileOpen(false)}>
                                                Beranda
                                            </Link>
                                        </li>
                                        {renderDropMenu("tentang", "Tentang", isTentang)}
                                        {renderDropMenu("kegiatan", "Kegiatan", isKegiatan)}
                                        {renderDropMenu("kabar", "Kabar", isKabar)}
                                        {renderDropMenu("layanan", "Layanan", isLayanan)}
                                        {renderDropMenu("kontak", "Kontak", isKontak, true)}
                                    </ul>
                                </nav>

                                {/* Tombol Masuk / Akun tetap dipertahankan sesuai arahan */}
                                <div className="himasti-nav-right">
                                    {currentAnggota ? (
                                        <div style={{ position: "relative" }} onMouseLeave={handleItemLeave}>
                                            <button type="button" className="nav-account-btn" onClick={(e) => toggleDrop("akun", e)}>
                                                <span>{currentAnggota.nama.split(" ")[0]} (Anggota)</span>
                                                <span
                                                    className={`nav-chevron-trigger ${openDrop === "akun" ? "open" : ""}`}
                                                    onMouseEnter={() => handleChevronEnter("akun")}
                                                    aria-hidden="true"
                                                >
                                                    <ChevronDown size={16} />
                                                </span>
                                            </button>
                                            {openDrop === "akun" && (
                                                <div className="nav-dropdown-bridge nav-dropdown-bridge-right">
                                                    <div className="nav-dropdown nav-dropdown-right">
                                                        <div style={{ padding: "8px 12px", borderBottom: "1px solid var(--line)", marginBottom: "4px" }}>
                                                            <strong style={{ color: "var(--ink)", fontSize: "15px" }}>{currentAnggota.nama}</strong>
                                                            <div className="muted" style={{ fontSize: "13.5px" }}>
                                                                {currentAnggota.nim} &middot; Anggota {currentAnggota.status}
                                                            </div>
                                                        </div>
                                                        <Link href="/portal/dashboard" onClick={() => setOpenDrop(null)}>Portal Anggota</Link>
                                                        <Link href="/portal/profil" onClick={() => setOpenDrop(null)}>Profil Saya</Link>
                                                        <button type="button" onClick={handleLogout} style={{ color: "#B42318", fontWeight: 700 }}>
                                                            Keluar (Logout)
                                                        </button>
                                                    </div>
                                                </div>
                                            )}
                                        </div>
                                    ) : currentPengurus ? (
                                        <div style={{ position: "relative" }} onMouseLeave={handleItemLeave}>
                                            <button type="button" className="nav-account-btn" onClick={(e) => toggleDrop("akun", e)}>
                                                <span>{currentPengurus.nama.split(" ")[0]} ({currentPengurus.peran})</span>
                                                <span
                                                    className={`nav-chevron-trigger ${openDrop === "akun" ? "open" : ""}`}
                                                    onMouseEnter={() => handleChevronEnter("akun")}
                                                    aria-hidden="true"
                                                >
                                                    <ChevronDown size={16} />
                                                </span>
                                            </button>
                                            {openDrop === "akun" && (
                                                <div className="nav-dropdown-bridge nav-dropdown-bridge-right">
                                                    <div className="nav-dropdown nav-dropdown-right">
                                                        <div style={{ padding: "8px 12px", borderBottom: "1px solid var(--line)", marginBottom: "4px" }}>
                                                            <strong style={{ color: "var(--ink)", fontSize: "15px" }}>{currentPengurus.nama}</strong>
                                                            <div className="muted" style={{ fontSize: "13.5px" }}>{currentPengurus.peran}</div>
                                                        </div>
                                                        <Link href="/admin/dashboard" onClick={() => setOpenDrop(null)}>Panel Pengurus</Link>
                                                        <button type="button" onClick={handleLogout} style={{ color: "#B42318", fontWeight: 700 }}>
                                                            Keluar (Logout)
                                                        </button>
                                                    </div>
                                                </div>
                                            )}
                                        </div>
                                    ) : (
                                        <Link href="/login" className="btn btn-primary btn-sm">
                                            Masuk
                                        </Link>
                                    )}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <main id="konten-utama" className="figma-public-main">
                <div className="container" style={{ paddingTop: "8px" }}>
                    <FlashAlert />
                </div>
                {children}
            </main>

            <div className="figma-footer-wrap">
                <svg className="figma-footer-wave" viewBox="0 0 1440 64" preserveAspectRatio="none" aria-hidden="true">
                    <path
                        d="M0,14 C180,38 360,6 580,24 C780,40 960,8 1180,22 C1310,30 1385,18 1440,22 L1440,64 L0,64 Z"
                        fill="#5A77AC"
                    />
                    <path
                        d="M0,36 C210,12 460,44 740,28 C1010,12 1230,42 1440,26 L1440,64 L0,64 Z"
                        fill="#0E1D4C"
                    />
                </svg>
                <footer className="figma-footer">
                    <div className="container">
                        <div className="figma-footer-grid">
                            <div className="stack" style={{ gap: "10px" }}>
                                <div className="figma-footer-logo-box">
                                    <img src={site?.logo_url || "/img/himasti-logo.png"} alt="Logo HIMASTI IT Del" />
                                </div>

                                <div style={{ fontSize: "14.5px", color: "#D6E4F7", lineHeight: 1.55, marginTop: "4px" }}>
                                    <div>Institut Teknologi Del</div>
                                    {cs.alamat_sekretariat && (
                                        <div>Sekretariat: {cs.alamat_sekretariat}</div>
                                    )}
                                </div>

                                {hasSocials && (
                                    <div className="figma-social-row" aria-label="Media Sosial dan Email HIMASTI">
                                        {cs.instagram_url && (
                                            <a href={cs.instagram_url} target="_blank" rel="noopener noreferrer" className="figma-social-btn" aria-label="Instagram HIMASTI" title="Instagram">
                                                <svg viewBox="0 0 24 24" fill="none">
                                                    <defs>
                                                        <linearGradient id="igGradFooter" x1="0" y1="1" x2="1" y2="0">
                                                            <stop offset="0%" stopColor="#FD5949" />
                                                            <stop offset="50%" stopColor="#D6249F" />
                                                            <stop offset="100%" stopColor="#285AEB" />
                                                        </linearGradient>
                                                    </defs>
                                                    <rect x="2.5" y="2.5" width="19" height="19" rx="5.5" stroke="url(#igGradFooter)" strokeWidth="2.2" />
                                                    <circle cx="12" cy="12" r="4.2" stroke="url(#igGradFooter)" strokeWidth="2.2" />
                                                    <circle cx="17.3" cy="6.7" r="1.2" fill="#D6249F" />
                                                </svg>
                                            </a>
                                        )}
                                        {cs.tiktok_url && (
                                            <a href={cs.tiktok_url} target="_blank" rel="noopener noreferrer" className="figma-social-btn" aria-label="TikTok HIMASTI" title="TikTok">
                                                <svg viewBox="0 0 24 24">
                                                    <path fill="#25F4EE" d="M18.6 6.2a4.8 4.8 0 0 1-3.5-4h-3v13.5a2.6 2.6 0 1 1-2-2.5V9.9a5.8 5.8 0 1 0 5.1 5.8V9.2a7.7 7.7 0 0 0 4.4 1.4V7.4a4.5 4.5 0 0 1-1-.2z" transform="translate(-0.7 -0.4)" />
                                                    <path fill="#FE2C55" d="M18.6 6.2a4.8 4.8 0 0 1-3.5-4h-3v13.5a2.6 2.6 0 1 1-2-2.5V9.9a5.8 5.8 0 1 0 5.1 5.8V9.2a7.7 7.7 0 0 0 4.4 1.4V7.4a4.5 4.5 0 0 1-1-.2z" transform="translate(0.7 0.5)" />
                                                    <path fill="#111111" d="M18.6 6.2a4.8 4.8 0 0 1-3.5-4h-3v13.5a2.6 2.6 0 1 1-2-2.5V9.9a5.8 5.8 0 1 0 5.1 5.8V9.2a7.7 7.7 0 0 0 4.4 1.4V7.4a4.5 4.5 0 0 1-1-.2z" />
                                                </svg>
                                            </a>
                                        )}
                                        {cs.youtube_url && (
                                            <a href={cs.youtube_url} target="_blank" rel="noopener noreferrer" className="figma-social-btn" aria-label="YouTube HIMASTI" title="YouTube">
                                                <svg viewBox="0 0 24 24" fill="#FF0000">
                                                    <path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31.4 31.4 0 0 0 0 12a31.4 31.4 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1A31.4 31.4 0 0 0 24 12a31.4 31.4 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z" />
                                                </svg>
                                            </a>
                                        )}
                                        {cs.linkedin_url && (
                                            <a href={cs.linkedin_url} target="_blank" rel="noopener noreferrer" className="figma-social-btn" aria-label="LinkedIn HIMASTI" title="LinkedIn">
                                                <svg viewBox="0 0 24 24" fill="#0A66C2">
                                                    <path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z" />
                                                </svg>
                                            </a>
                                        )}
                                        {cs.email_resmi && (
                                            <a href={`mailto:${cs.email_resmi}`} className="figma-social-btn" aria-label="Email Resmi HIMASTI" title={cs.email_resmi}>
                                                <svg viewBox="0 0 24 24" fill="none">
                                                    <rect x="2.5" y="5" width="19" height="14" rx="2.5" fill="#EA4335" />
                                                    <path d="M4 6.8 12 12.6 20 6.8" stroke="#FFFFFF" strokeWidth="2.1" strokeLinecap="round" strokeLinejoin="round" />
                                                </svg>
                                            </a>
                                        )}
                                    </div>
                                )}

                                {cs.telepon && (
                                    <div style={{ fontSize: "14.5px", color: "#D6E4F7", marginTop: "2px" }}>
                                        Telepon:{" "}
                                        <a href={`tel:${cs.telepon.replace(/[^0-9+]/g, "")}`} style={{ color: "#D6E4F7", textDecoration: "none", fontWeight: 600 }}>
                                            {cs.telepon}
                                        </a>
                                    </div>
                                )}
                            </div>

                            <div>
                                <h3>Himpunan</h3>
                                <ul className="figma-footer-links">
                                    <li><Link href="/tentang">Tentang</Link></li>
                                    <li><Link href="/tentang#pengurus">Kabinet &amp; Pengurus</Link></li>
                                    <li><Link href="/proker">Program Kerja</Link></li>
                                    <li><Link href="/prestasi">Prestasi</Link></li>
                                    <li><Link href="/galeri">Galeri</Link></li>
                                </ul>
                            </div>

                            <div>
                                <h3>Layanan Anggota</h3>
                                <ul className="figma-footer-links">
                                    <li><Link href="/akademik">Bank Soal &amp; Materi</Link></li>
                                    <li><Link href="/aspirasi">Aspirasi</Link></li>
                                    <li><Link href="/pemira">Pemira</Link></li>
                                    <li><Link href="/store">HIMASTI Store</Link></li>
                                </ul>
                            </div>

                            <div>
                                <h3>Kerja Sama</h3>
                                <ul className="figma-footer-links">
                                    <li><Link href="/kerja-sama">Partnership &amp; Sponsor</Link></li>
                                    <li><Link href="/kerja-sama">Media Partner</Link></li>
                                    <li><Link href="/kontak">Kontak</Link></li>
                                    {cs.prodi_url && (
                                        <li>
                                            <a href={cs.prodi_url} target="_blank" rel="noopener noreferrer">
                                                Situs Prodi Informatika &#8599;
                                            </a>
                                        </li>
                                    )}
                                </ul>
                            </div>
                        </div>

                        <div className="figma-footer-bottom">
                            <span>
                                &copy; {currentYear || new Date().getFullYear()} HIMASTI Institut Teknologi Del &middot; Dikelola Divisi Kominfo &middot; Situs resmi organisasi mahasiswa, bukan situs resmi program studi.
                            </span>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
    );
}
