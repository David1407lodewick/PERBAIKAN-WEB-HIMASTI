import React, { useState } from "react";
import { Link, usePage } from "@inertiajs/react";
import { ArrowRight, ChevronLeft, ChevronRight, ExternalLink } from "lucide-react";
import PublicLayout from "../../../himasti/layouts/PublicLayout";
import { MediaImage, SwipeCarousel } from "../../../himasti/components/SharedUI";

export default function Beranda({
    banners = [],
    divisiList = [],
    ketuaHimpunan = null,
    eventsTerdekat = [],
    beritaTerbaru = [],
    periodeAktif,
    mitraList = [],
}) {
    const { currentAnggota, currentPengurus } = usePage().props;
    const isLoggedIn = Boolean(currentAnggota || currentPengurus);
    const [bannerIdx, setBannerIdx] = useState(0);

    const activeBanner = banners.length > 0 ? banners[bannerIdx % banners.length] : null;
    const dotCount = Math.max(banners.length, 3);
    const ketuaInitials = ketuaHimpunan?.nama
        ? ketuaHimpunan.nama.split(" ").slice(0, 2).map((w) => w[0]).join("").toUpperCase()
        : "KH";

    const periodeText = periodeAktif?.nama
        ? periodeAktif.nama.replace(/^Periode\s+/i, "")
        : "2025/2026";

    return (
        <PublicLayout title="Beranda">
            {/* =====================================================
                1. HERO FIGMA: SPLIT LIGHT-LEFT + ORGANIC S-CURVE RIGHT
                ===================================================== */}
            <section className="figma-hero">
                <div className="figma-hero-dots" aria-hidden="true" />
                <div className="figma-hero-wave-right" aria-hidden="true">
                    <svg viewBox="0 0 820 560" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="figmaHeroWaveGrad" x1="0.1" y1="0" x2="0.95" y2="1">
                                <stop offset="0%" stopColor="#729AD2" />
                                <stop offset="48%" stopColor="#355F9F" />
                                <stop offset="100%" stopColor="#162D68" />
                            </linearGradient>
                        </defs>
                        <path
                            d="M156,0 C76,78 72,148 118,224 C162,294 64,366 78,448 C88,504 114,536 122,560 L820,560 L820,0 Z"
                            fill="#CFE0F5"
                            opacity="0.92"
                        />
                        <path
                            d="M214,0 C138,76 130,152 176,226 C216,294 122,368 134,450 C142,504 166,536 174,560 L820,560 L820,0 Z"
                            fill="url(#figmaHeroWaveGrad)"
                        />
                    </svg>
                </div>

                <div className="figma-hero-watermark" aria-hidden="true">HIMASTI</div>

                <div className="container">
                    <div className="figma-hero-grid">
                        <div className="figma-hero-copy stack" style={{ gap: "16px" }}>
                            <h1 className="figma-hero-title">
                                Himpunan Mahasiswa
                                <br />
                                S1 Informatika
                            </h1>
                            <p className="figma-hero-subtitle">
                                Program Studi S1 Informatika
                                <br />
                                Institut Teknologi Del
                            </p>
                            <div className="row" style={{ marginTop: "8px" }}>
                                <Link href="/tentang" className="figma-hero-cta">
                                    Kenali Himasti
                                </Link>
                            </div>
                        </div>

                        <div className="figma-hero-emblem-wrap" aria-hidden="true">
                            <svg className="figma-hero-node-svg" viewBox="0 0 420 340" fill="none">
                                <line x1="92" y1="158" x2="294" y2="38" stroke="#1A2C47" strokeWidth="18" strokeLinecap="square" />
                                <line x1="92" y1="186" x2="230" y2="270" stroke="#1A2C47" strokeWidth="18" strokeLinecap="square" />
                                <line x1="258" y1="262" x2="366" y2="196" stroke="#1A2C47" strokeWidth="12" strokeLinecap="square" />
                                <line x1="258" y1="278" x2="314" y2="312" stroke="#1A2C47" strokeWidth="12" strokeLinecap="square" />
                                <rect x="28" y="138" width="76" height="68" fill="#1A2C47" />
                                <rect x="52" y="159" width="28" height="26" fill="#4670B0" />
                                <rect x="284" y="8" width="60" height="54" fill="#1A2C47" />
                                <rect x="303" y="25" width="22" height="20" fill="#2A4F8E" />
                                <rect x="214" y="246" width="52" height="46" fill="#1A2C47" />
                                <rect x="230" y="260" width="20" height="18" fill="#234380" />
                                <rect x="356" y="182" width="26" height="24" fill="#1A2C47" />
                                <rect x="364" y="189" width="10" height="10" fill="#213E79" />
                                <rect x="308" y="302" width="24" height="22" fill="#1A2C47" />
                                <rect x="315" y="308" width="10" height="10" fill="#1A336E" />
                            </svg>
                        </div>
                    </div>
                </div>
            </section>

            {/* =====================================================
                2. MEDIA SHOWCASE (KIRI) + KUTIPAN KETUA (KANAN)
                ===================================================== */}
            <section className="figma-showcase-section">
                <div className="figma-showcase-orb-left" aria-hidden="true" />
                <div className="figma-showcase-orb-right" aria-hidden="true" />

                <div className="container">
                    <div className="figma-showcase-grid">
                        <div>
                            <div className="figma-media-stage">
                                {activeBanner?.image_url && (
                                    <>
                                        <img src={activeBanner.image_url} alt={activeBanner.judul} className="figma-media-stage-img" />
                                        <div className="figma-media-stage-scrim" />
                                    </>
                                )}

                                {banners.length > 1 && (
                                    <div style={{ position: "absolute", top: "18px", right: "18px", zIndex: 4, display: "flex", gap: "8px" }}>
                                        <button
                                            type="button"
                                            className="carousel-arrow"
                                            style={{ width: "36px", height: "36px" }}
                                            onClick={() => setBannerIdx((i) => (i - 1 + banners.length) % banners.length)}
                                            aria-label="Sorotan sebelumnya"
                                        >
                                            <ChevronLeft size={16} />
                                        </button>
                                        <button
                                            type="button"
                                            className="carousel-arrow"
                                            style={{ width: "36px", height: "36px" }}
                                            onClick={() => setBannerIdx((i) => (i + 1) % banners.length)}
                                            aria-label="Sorotan berikutnya"
                                        >
                                            <ChevronRight size={16} />
                                        </button>
                                    </div>
                                )}

                                <div
                                    className="figma-media-stage-content stack"
                                    style={{
                                        gap: "8px",
                                        alignItems: activeBanner?.image_url ? "flex-start" : "center",
                                        textAlign: activeBanner?.image_url ? "left" : "center",
                                        margin: activeBanner?.image_url ? "0" : "auto",
                                    }}
                                >
                                    <span
                                        className="badge"
                                        style={{
                                            background: activeBanner?.image_url ? "rgba(15,27,76,0.78)" : "rgba(255,255,255,0.68)",
                                            color: activeBanner?.image_url ? "#FFD23F" : "#0F1B4C",
                                            border: "none",
                                            fontSize: "13px",
                                        }}
                                    >
                                        {activeBanner ? "Sorotan & Pengumuman Aktif" : `Kabinet HIMASTI ${periodeText}`}
                                    </span>

                                    <h2
                                        style={{
                                            color: activeBanner?.image_url ? "#FFFFFF" : "#0F1B4C",
                                            fontSize: "clamp(22px, 2.3vw, 30px)",
                                            maxWidth: "34ch",
                                        }}
                                    >
                                        {activeBanner ? activeBanner.judul : "Portal Resmi & Dokumentasi Kegiatan HIMASTI IT Del"}
                                    </h2>

                                    <p
                                        style={{
                                            color: activeBanner?.image_url ? "#E2ECF9" : "#223D72",
                                            fontSize: "15.5px",
                                            fontWeight: 500,
                                            maxWidth: "48ch",
                                        }}
                                    >
                                        {activeBanner
                                            ? `Informasi resmi HIMASTI IT Del · Berlaku hingga ${activeBanner.tampil_sampai}.`
                                            : "Wadah aspirasi, pengembangan akademik, kolaborasi teknologi, dan transparansi mahasiswa S1 Informatika."}
                                    </p>

                                    <div className="row" style={{ marginTop: "6px" }}>
                                        {activeBanner?.tautan ? (
                                            activeBanner.tautan.startsWith("http") ? (
                                                <a href={activeBanner.tautan} target="_blank" rel="noopener noreferrer" className="btn btn-primary btn-sm">
                                                    Buka Tautan <ExternalLink size={15} />
                                                </a>
                                            ) : (
                                                <Link href={activeBanner.tautan} className="btn btn-primary btn-sm">
                                                    Selengkapnya <ArrowRight size={15} />
                                                </Link>
                                            )
                                        ) : (
                                            <Link href="/galeri" className="btn btn-primary btn-sm">
                                                Lihat Galeri Kegiatan <ArrowRight size={15} />
                                            </Link>
                                        )}
                                    </div>
                                </div>
                            </div>

                            <div className="figma-stage-dots" aria-label="Navigasi sorotan">
                                {Array.from({ length: dotCount }).map((_, i) => (
                                    <button
                                        key={i}
                                        type="button"
                                        className={`figma-stage-dot ${(bannerIdx % dotCount) === i ? "active" : ""}`}
                                        onClick={() => banners.length > 0 && setBannerIdx(i % banners.length)}
                                        aria-label={`Sorotan ${i + 1}`}
                                    />
                                ))}
                            </div>
                        </div>

                        <div className="figma-quote-col">
                            <blockquote className="figma-quote-text" style={{ margin: 0 }}>
                                &ldquo;Bersama membangun S1 Informatika IT Del yang kolaboratif, unggul dalam karya teknologi, dan transparan bagi seluruh mahasiswa.&rdquo;
                            </blockquote>

                            <div>
                                <div className="figma-quote-indicator" aria-hidden="true">
                                    <span className="figma-quote-pill" />
                                    <span className="figma-quote-dot" />
                                    <span className="figma-quote-dot" />
                                </div>

                                <div className="row" style={{ gap: "12px", alignItems: "center" }}>
                                    <div className="figma-ketua-avatar" aria-hidden="true">
                                        {ketuaHimpunan?.image_url ? (
                                            <img src={ketuaHimpunan.image_url} alt={ketuaHimpunan.nama} />
                                        ) : (
                                            ketuaInitials
                                        )}
                                    </div>
                                    <div>
                                        <strong style={{ display: "block", fontSize: "16.5px", color: "#0F1B4C" }}>
                                            {ketuaHimpunan?.nama || "Ketua Himpunan HIMASTI"}
                                        </strong>
                                        <span className="muted" style={{ fontSize: "14px" }}>
                                            {ketuaHimpunan?.jabatan || "Ketua HIMASTI"} &middot; Kabinet {periodeText}
                                        </span>
                                    </div>
                                </div>

                                <Link href="/tentang#pengurus" className="figma-kabinet-link">
                                    Lihat struktur kabinet &rarr;
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {/* =====================================================
                3. DIVISI — KARTU GRADIEN BIRU-NAVY TEKS TENGAH + SWIPE
                ===================================================== */}
            {divisiList.length > 0 && (
                <section className="section" style={{ background: "#FFFFFF", borderTop: "1px solid #EEF2F8" }}>
                    <div className="container">
                        <SwipeCarousel
                            title="Divisi"
                            subtitle={`${divisiList.length} divisi Kabinet HIMASTI ${periodeText}.`}
                            ariaLabel="Daftar Divisi HIMASTI"
                        >
                            {divisiList.map((d) => (
                                <div key={d.id} className="swipe-item-divisi">
                                    <Link href={d.href || `/divisi/${d.id}`} className="figma-divisi-card" draggable="false">
                                        <MediaImage
                                            src={d.image_url}
                                            alt={d.nama}
                                            label={d.nama}
                                            height={165}
                                            style={{ borderRadius: "14px" }}
                                        />
                                        <div className="stack" style={{ gap: "6px", padding: "2px 8px 0" }}>
                                            <h3>{d.nama.replace(/^Divisi\s+/i, "")}</h3>
                                            <p>{d.deskripsi || "Divisi resmi penggerak program kerja HIMASTI IT Del."}</p>
                                        </div>
                                    </Link>
                                </div>
                            ))}
                        </SwipeCarousel>
                    </div>
                </section>
            )}

            {/* =====================================================
                4. EVENT — PITA BIRU LEMBUT + SWIPE CAROUSEL FIGMA
                ===================================================== */}
            <section className="figma-event-band">
                <div className="container">
                    {eventsTerdekat.length === 0 ? (
                        <div className="stack">
                            <div className="section-head">
                                <div>
                                    <h2>Event</h2>
                                    <p>Event mendatang dan unggulan HIMASTI.</p>
                                </div>
                            </div>
                            <div className="empty">Belum ada event mendatang saat ini.</div>
                        </div>
                    ) : (
                        <SwipeCarousel
                            title="Event"
                            subtitle="Event mendatang dan unggulan HIMASTI."
                            ariaLabel="Event Mendatang HIMASTI"
                        >
                            {eventsTerdekat.map((ev) => {
                                const isKhususAnggota = /anggota/i.test(ev.sasaran_peserta || "");
                                const divShort = (ev.divisi_nama || "HIMASTI").replace(/^Divisi\s+/i, "");
                                return (
                                    <article key={ev.id} className="swipe-item-event">
                                        <div className="figma-event-card">
                                            <div className="figma-event-media">
                                                <div className="figma-event-date-badge">
                                                    <span className="figma-event-date-day">{ev.hari || ev.tanggal?.slice(0, 2)}</span>
                                                    <span className="figma-event-date-mon">{ev.bulan_singkat || ev.tanggal?.slice(3, 6)}</span>
                                                </div>
                                                <MediaImage
                                                    src={ev.image_url}
                                                    alt={ev.judul}
                                                    label="Poster Event"
                                                    height={188}
                                                    style={{ borderRadius: "14px" }}
                                                />
                                            </div>

                                            <div className="figma-event-body">
                                                <div className="figma-event-meta-pills">
                                                    <span className="figma-pill-white">
                                                        {isKhususAnggota ? "Khusus Anggota" : "Terbuka untuk Umum"}
                                                    </span>
                                                    <span className="figma-pill-white-soft">{divShort}</span>
                                                </div>

                                                <div className="stack" style={{ gap: "6px", marginTop: "4px" }}>
                                                    <h3>{ev.judul}</h3>
                                                    <div className="figma-event-subline">
                                                        {ev.waktu} &middot; {ev.tempat} &middot; Kuota {ev.sisa_kuota}/{ev.kuota}
                                                    </div>
                                                </div>

                                                <Link href={`/event/${ev.id}`} className="figma-event-cta" draggable="false">
                                                    {isKhususAnggota && !isLoggedIn ? "Masuk untuk Daftar" : "Daftar"}
                                                </Link>
                                            </div>
                                        </div>
                                    </article>
                                );
                            })}
                        </SwipeCarousel>
                    )}
                </div>
            </section>

            {/* =====================================================
                5. BERITA — SWIPE CAROUSEL GRADIEN FIGMA + "Semua berita ->"
                ===================================================== */}
            <section className="section" style={{ background: "#FAFBFD" }}>
                <div className="container">
                    {beritaTerbaru.length === 0 ? (
                        <div className="stack">
                            <div className="section-head">
                                <div>
                                    <h2>Berita</h2>
                                    <p>Berita terbaru dari HIMASTI</p>
                                </div>
                                <Link href="/berita" className="figma-inline-link">
                                    Semua berita &rarr;
                                </Link>
                            </div>
                            <div className="empty">Belum ada berita yang diterbitkan.</div>
                        </div>
                    ) : (
                        <SwipeCarousel
                            title="Berita"
                            subtitle={`${Math.min(beritaTerbaru.length, 3)} berita terbaru dari HIMASTI`}
                            moreHref="/berita"
                            moreLabel="Semua berita"
                            showArrows={false}
                            ariaLabel="Berita Terbaru HIMASTI"
                        >
                            {beritaTerbaru.map((br) => (
                                <article key={br.id} className="swipe-item-berita">
                                    <Link href={`/berita/${br.id}`} className="figma-berita-card" draggable="false">
                                        <div style={{ padding: "12px 12px 0" }}>
                                            <MediaImage
                                                src={br.image_url}
                                                alt={br.judul}
                                                label="Berita HIMASTI"
                                                height={176}
                                                style={{ borderRadius: "14px" }}
                                            />
                                        </div>
                                        <div className="stack" style={{ padding: "16px 20px 22px", gap: "10px", flex: 1, justifyContent: "space-between" }}>
                                            <div className="stack" style={{ gap: "8px", alignItems: "flex-start" }}>
                                                <span className="figma-pill-white">
                                                    {(br.divisi_nama || "Berita").replace(/^Divisi\s+/i, "")}
                                                </span>
                                                <h3>{br.judul}</h3>
                                                <p>{br.excerpt}</p>
                                            </div>
                                            <div style={{ fontSize: "13px", color: "#B8D0F0", fontWeight: 600, marginTop: "4px" }}>
                                                {br.tanggal_terbit} &middot; {br.penulis_nama}
                                            </div>
                                        </div>
                                    </Link>
                                </article>
                            ))}
                        </SwipeCarousel>
                    )}
                </div>
            </section>

            {/* =====================================================
                6. MITRA & MEDIA PARTNER
                Logo instansi non-klik (diunggah oleh BPH / Super Admin),
                HANYA "Ajukan Kerja Sama ->" yang dapat diklik.
                ===================================================== */}
            <section className="figma-mitra-section">
                <div className="container">
                    <h2 style={{ color: "#0F1B4C", fontSize: "clamp(24px, 2.4vw, 30px)" }}>
                        Mitra &amp; Media Partner
                    </h2>
                    <div className="figma-mitra-grid">
                        {mitraList.map((m) => (
                            <div
                                key={m.id}
                                className="figma-mitra-slot"
                                title={`${m.nama_instansi} (${m.kategori})`}
                                aria-label={m.nama_instansi}
                            >
                                {m.image_url ? (
                                    <img src={m.image_url} alt={m.nama_instansi} loading="lazy" />
                                ) : (
                                    <span style={{ fontSize: "13.5px", fontWeight: 700, color: "#0F1B4C" }}>
                                        {m.nama_instansi}
                                    </span>
                                )}
                            </div>
                        ))}

                        {Array.from({ length: Math.max(0, 5 - mitraList.length) }).map((_, i) => (
                            <div key={`empty-mitra-${i}`} className="figma-mitra-placeholder" aria-hidden="true">
                                Logo Mitra
                            </div>
                        ))}

                        <Link href="/kerja-sama" className="figma-mitra-cta">
                            Ajukan Kerja Sama &rarr;
                        </Link>
                    </div>
                </div>
            </section>
        </PublicLayout>
    );
}
