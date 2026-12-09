import React, { useEffect, useRef, useState } from "react";
import { Link, usePage } from "@inertiajs/react";
import { AlertTriangle, ChevronLeft, ChevronRight, X } from "lucide-react";

export function FlashAlert() {
    const { flash, errors } = usePage().props;
    const errorList = errors ? Object.values(errors) : [];

    return (
        <>
            {flash?.success && (
                <div className="alert alert-ok" role="status">
                    {flash.success}
                </div>
            )}
            {flash?.error && (
                <div className="alert alert-err" role="alert">
                    {flash.error}
                </div>
            )}
            {errorList.length > 0 && (
                <div className="alert alert-err" role="alert">
                    <strong>Periksa kembali isian formulir Anda:</strong>
                    <ul style={{ margin: "6px 0 0 18px" }}>
                        {errorList.map((msg, i) => (
                            <li key={i}>{msg}</li>
                        ))}
                    </ul>
                </div>
            )}
        </>
    );
}

/* Figma Subpage Banner: Light Pale Blue (#EAF1FB) + Right Double-Layered Navy Wave */
export function PageBanner({ eyebrow, title, subtitle, backHref, backLabel, actions }) {
    return (
        <section className="page-banner">
            <div className="page-banner-wave" aria-hidden="true">
                <svg viewBox="0 0 520 220" preserveAspectRatio="none">
                    <defs>
                        <linearGradient id="subWaveNavy" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0%" stopColor="#3B67A8" />
                            <stop offset="55%" stopColor="#1E3B76" />
                            <stop offset="100%" stopColor="#0F1B4C" />
                        </linearGradient>
                    </defs>
                    <path d="M135,0 C75,65 165,145 75,220 L520,220 L520,0 Z" fill="#CFE0F5" opacity="0.9" />
                    <path d="M210,0 C145,70 235,148 155,220 L520,220 L520,0 Z" fill="url(#subWaveNavy)" />
                </svg>
            </div>

            <div className="container page-banner-inner">
                <div className="row-between" style={{ alignItems: "flex-end", gap: "18px" }}>
                    <div style={{ maxWidth: "740px" }}>
                        <div className="page-banner-crumb">
                            {backHref ? (
                                <Link href={backHref}>&larr; {backLabel || "Kembali"}</Link>
                            ) : (
                                <>
                                    <Link href="/">Beranda</Link>
                                    <span>/</span>
                                    <span>{eyebrow || title}</span>
                                </>
                            )}
                        </div>
                        <h1>{title}</h1>
                        {subtitle && <p>{subtitle}</p>}
                    </div>
                    {actions && <div className="row">{actions}</div>}
                </div>
            </div>
        </section>
    );
}

/* Horizontal Swipeable Carousel (Touch Swipe + Mouse Drag + Tombol Panah Bulat < >) */
export function SwipeCarousel({ title, subtitle, moreHref, moreLabel, showArrows = true, children, ariaLabel = "Karusel Geser" }) {
    const trackRef = useRef(null);
    const dragState = useRef({ active: false, startX: 0, scrollLeft: 0, moved: false });
    const [dragging, setDragging] = useState(false);
    const [canPrev, setCanPrev] = useState(false);
    const [canNext, setCanNext] = useState(true);

    const updateEdges = () => {
        const el = trackRef.current;
        if (!el) return;
        setCanPrev(el.scrollLeft > 8);
        setCanNext(el.scrollLeft + el.clientWidth < el.scrollWidth - 8);
    };

    useEffect(() => {
        updateEdges();
        const onResize = () => updateEdges();
        window.addEventListener("resize", onResize);
        return () => window.removeEventListener("resize", onResize);
    }, [children]);

    const slideBy = (dir) => {
        const el = trackRef.current;
        if (!el) return;
        const step = Math.max(300, Math.round(el.clientWidth * 0.78));
        el.scrollBy({ left: dir * step, behavior: "smooth" });
    };

    const onMouseDown = (e) => {
        const el = trackRef.current;
        if (!el) return;
        dragState.current = { active: true, startX: e.pageX - el.offsetLeft, scrollLeft: el.scrollLeft, moved: false };
        setDragging(true);
    };

    const onMouseMove = (e) => {
        if (!dragState.current.active) return;
        const el = trackRef.current;
        if (!el) return;
        const x = e.pageX - el.offsetLeft;
        const walk = x - dragState.current.startX;
        if (Math.abs(walk) > 6) {
            dragState.current.moved = true;
            e.preventDefault();
            el.scrollLeft = dragState.current.scrollLeft - walk * 1.15;
        }
    };

    const stopDrag = () => {
        dragState.current.active = false;
        setDragging(false);
    };

    const onClickCapture = (e) => {
        if (dragState.current.moved) {
            e.preventDefault();
            e.stopPropagation();
            dragState.current.moved = false;
        }
    };

    return (
        <div>
            <div className="section-head">
                <div>
                    <h2>{title}</h2>
                    {subtitle && <p>{subtitle}</p>}
                </div>
                <div className="row" style={{ gap: "12px" }}>
                    {moreHref && (
                        <Link href={moreHref} className="figma-inline-link">
                            {moreLabel || "Lihat Semua"} &rarr;
                        </Link>
                    )}
                    {showArrows && (
                        <div className="carousel-controls" aria-label={`Navigasi ${ariaLabel}`}>
                            <button
                                type="button"
                                className="carousel-arrow"
                                onClick={() => slideBy(-1)}
                                disabled={!canPrev}
                                aria-label="Geser ke kiri"
                                title="Geser ke kiri"
                            >
                                <ChevronLeft size={20} />
                            </button>
                            <button
                                type="button"
                                className="carousel-arrow"
                                onClick={() => slideBy(1)}
                                disabled={!canNext}
                                aria-label="Geser ke kanan"
                                title="Geser ke kanan"
                            >
                                <ChevronRight size={20} />
                            </button>
                        </div>
                    )}
                </div>
            </div>

            <div
                ref={trackRef}
                className={`swipe-track ${dragging ? "dragging" : ""}`}
                onScroll={updateEdges}
                onMouseDown={onMouseDown}
                onMouseMove={onMouseMove}
                onMouseUp={stopDrag}
                onMouseLeave={stopDrag}
                onClickCapture={onClickCapture}
                role="region"
                aria-label={ariaLabel}
            >
                {children}
            </div>
        </div>
    );
}

export function MediaImage({ src, alt, label = "HIMASTI IT Del", height = 200, style = {}, className = "", onClick }) {
    return (
        <div
            className={`media-box ${className}`}
            style={{ height: typeof height === "number" ? `${height}px` : height, cursor: onClick ? "pointer" : "default", ...style }}
            onClick={onClick}
        >
            {src ? (
                <img src={src} alt={alt || label} loading="lazy" draggable="false" />
            ) : (
                <div className="media-placeholder" style={{ minHeight: typeof height === "number" ? `${height}px` : "180px" }}>
                    <img src="/img/himasti-logo-light.png" alt="Logo HIMASTI IT Del" draggable="false" />
                    <span>{label}</span>
                </div>
            )}
        </div>
    );
}

export function Pagination({ meta }) {
    if (!meta || meta.last_page <= 1) return null;
    return (
        <div className="row-between" style={{ marginTop: "22px" }}>
            <span className="muted text-sm">
                Halaman <strong>{meta.current_page}</strong> dari <strong>{meta.last_page}</strong> ({meta.total} data)
            </span>
            <div className="row">
                {meta.prev_page_url ? (
                    <Link href={meta.prev_page_url} className="btn btn-outline btn-sm" preserveScroll>
                        &larr; Sebelumnya
                    </Link>
                ) : (
                    <button type="button" className="btn btn-outline btn-sm" disabled>
                        &larr; Sebelumnya
                    </button>
                )}
                {meta.next_page_url ? (
                    <Link href={meta.next_page_url} className="btn btn-outline btn-sm" preserveScroll>
                        Berikutnya &rarr;
                    </Link>
                ) : (
                    <button type="button" className="btn btn-outline btn-sm" disabled>
                        Berikutnya &rarr;
                    </button>
                )}
            </div>
        </div>
    );
}

export function Lightbox({ photos, index, onClose, onNavigate }) {
    useEffect(() => {
        if (index === null || index === undefined) return;
        const onKey = (e) => {
            if (e.key === "Escape") onClose();
            if (e.key === "ArrowLeft") onNavigate((index - 1 + photos.length) % photos.length);
            if (e.key === "ArrowRight") onNavigate((index + 1) % photos.length);
        };
        window.addEventListener("keydown", onKey);
        return () => window.removeEventListener("keydown", onKey);
    }, [index, photos, onClose, onNavigate]);

    if (index === null || index === undefined || !photos[index]) return null;
    const current = photos[index];

    return (
        <div className="lightbox-backdrop" onClick={onClose} role="dialog" aria-modal="true" aria-label="Pratinjau Foto Galeri">
            <div className="lightbox-card" onClick={(e) => e.stopPropagation()}>
                <div className="row-between" style={{ width: "100%", color: "#FFFFFF" }}>
                    <span style={{ fontWeight: 700, fontSize: "15px" }}>
                        Foto {index + 1} dari {photos.length}
                    </span>
                    <button type="button" className="btn btn-hero-outline btn-sm" onClick={onClose} aria-label="Tutup">
                        <X size={18} /> Tutup
                    </button>
                </div>

                <img src={current.image_url} alt={current.keterangan || "Foto kegiatan"} />

                <div className="row-between" style={{ width: "100%", color: "#CFE0F5" }}>
                    <span style={{ fontSize: "15px" }}>{current.keterangan || "Dokumentasi kegiatan HIMASTI IT Del"}</span>
                    {photos.length > 1 && (
                        <div className="row">
                            <button
                                type="button"
                                className="btn btn-hero-outline btn-sm"
                                onClick={() => onNavigate((index - 1 + photos.length) % photos.length)}
                            >
                                <ChevronLeft size={18} /> Sebelumnya
                            </button>
                            <button
                                type="button"
                                className="btn btn-hero-outline btn-sm"
                                onClick={() => onNavigate((index + 1) % photos.length)}
                            >
                                Berikutnya <ChevronRight size={18} />
                            </button>
                        </div>
                    )}
                </div>
            </div>
        </div>
    );
}

export function LpjAlert({ items }) {
    if (!items || items.length === 0) return null;
    return (
        <section className="lpj-alert" role="alert" aria-label="Peringatan LPJ Belum Diunggah">
            <div className="lpj-alert-header">
                <div className="lpj-alert-icon" aria-hidden="true">
                    <AlertTriangle size={22} />
                </div>
                <div>
                    <h2 style={{ fontSize: "20px", color: "#92400E" }}>Peringatan: LPJ Belum Diunggah</h2>
                    <p style={{ fontSize: "15px", color: "#92400E", marginTop: "3px" }}>
                        Terdapat {items.length} kegiatan yang melewati batas 14 hari sejak selesai namun belum melengkapi dokumen LPJ.
                    </p>
                </div>
            </div>

            <div className="lpj-alert-list">
                {items.map((lp) => (
                    <div key={lp.id} className="lpj-alert-item">
                        <div>
                            <strong style={{ color: "var(--ink)", fontSize: "16px" }}>{lp.nama}</strong>
                            <div className="muted" style={{ fontSize: "14px", marginTop: "4px" }}>
                                {lp.divisi_nama} &middot; Selesai {lp.tanggal_selesai}{" "}
                                <span className="badge badge-danger" style={{ marginLeft: "6px" }}>
                                    Terlambat {lp.hari_terlambat} hari
                                </span>
                            </div>
                        </div>
                        <Link href={`/admin/proker#proker-${lp.id}`} className="btn btn-primary btn-sm">
                            Unggah LPJ
                        </Link>
                    </div>
                ))}
            </div>
        </section>
    );
}
