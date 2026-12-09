import React from "react";
import { Link, usePage } from "@inertiajs/react";
import PublicLayout from "../../../himasti/layouts/PublicLayout";
import { MediaImage } from "../../../himasti/components/SharedUI";

export default function Event({ mendatang = [], selesai = [], semuaEvent = [] }) {
    const { currentAnggota, currentPengurus } = usePage().props;
    const isLoggedIn = Boolean(currentAnggota || currentPengurus);
    const allList = semuaEvent.length > 0 ? semuaEvent : [...mendatang, ...selesai];

    return (
        <PublicLayout title="Event HIMASTI">
            {/* Banner Terang + Gelombang Kanan + Sub-Tab "Program Kerja | Event" DI DALAM BANNER persis Figma */}
            <section className="figma-tentang-banner" style={{ paddingBottom: "62px" }}>
                <div className="figma-tentang-wave-right" aria-hidden="true">
                    <svg viewBox="0 0 640 280" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="eventWaveNavy" x1="0" y1="0" x2="1" y2="1">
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
                            fill="url(#eventWaveNavy)"
                        />
                    </svg>
                </div>

                <div className="container figma-tentang-banner-inner">
                    <div className="page-banner-crumb">
                        <Link href="/">Beranda</Link>
                        <span>/</span>
                        <span>Event</span>
                    </div>

                    <div className="figma-event-banner-top">
                        <h1>Event HIMASTI</h1>

                        <div className="figma-subtabs" role="tablist" aria-label="Subbagian Kegiatan" style={{ justifySelf: "center" }}>
                            <Link href="/proker" className="figma-subtab" style={{ textDecoration: "none" }}>
                                Program Kerja
                            </Link>
                            <span className="figma-subtab active" role="tab" aria-selected="true">
                                Event
                            </span>
                            <Link href="/kalender" className="figma-subtab" style={{ textDecoration: "none" }}>
                                Kalender Akademik
                            </Link>
                        </div>
                    </div>

                    <p style={{ marginTop: "12px" }}>
                        Dari study club mingguan sampai kompetisi nasional. Daftar langsung dari halaman ini.
                    </p>
                </div>

                <svg className="figma-event-banner-wave-bot" viewBox="0 0 1440 28" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,12 C280,0 560,26 920,14 C1180,5 1340,18 1440,10 L1440,28 L0,28 Z" fill="#FAFBFD" />
                </svg>
            </section>

            <div style={{ background: "#FAFBFD" }}>
                {/* 1. Agenda Mendatang — 4 Kolom Kartu Putih + Link "Lihat kalender ->" */}
                <section className="section" style={{ paddingTop: "36px", paddingBottom: "28px" }}>
                    <div className="container stack" style={{ gap: "22px" }}>
                        <div className="row-between">
                            <h2 style={{ color: "#0F1B4C", fontSize: "clamp(22px, 2.3vw, 28px)" }}>
                                Agenda Mendatang
                            </h2>
                            <Link href="/kalender" className="figma-inline-link" style={{ fontSize: "14.5px" }}>
                                Lihat kalender &rarr;
                            </Link>
                        </div>

                        {mendatang.length === 0 ? (
                            <div className="empty">Belum ada agenda event mendatang saat ini.</div>
                        ) : (
                            <div className="figma-ev-upcoming-grid">
                                {mendatang.map((ev) => {
                                    const isKhususAnggota = /anggota/i.test(ev.sasaran_peserta || "");
                                    return (
                                        <article key={ev.id} className="figma-ev-upcoming-card">
                                            <Link href={`/event/${ev.id}`} className="figma-ev-upcoming-media" style={{ display: "block", textDecoration: "none" }}>
                                                <div className="figma-ev-upcoming-date">
                                                    <strong>{ev.hari || ev.tanggal?.slice(0, 2)}</strong>
                                                    <span>{ev.bulan_singkat || ev.tanggal?.slice(3, 6)}</span>
                                                </div>
                                                <span className="figma-ev-upcoming-div">
                                                    {ev.divisi_short || "HIMASTI"}
                                                </span>
                                                <span className="figma-ev-upcoming-audience">
                                                    {isKhususAnggota ? "Khusus Anggota" : "Terbuka untuk Umum"}
                                                </span>
                                                <MediaImage
                                                    src={ev.image_url}
                                                    alt={ev.judul}
                                                    label="Poster Event"
                                                    height={156}
                                                    style={{ borderRadius: 0 }}
                                                />
                                            </Link>

                                            <div className="figma-ev-upcoming-body">
                                                <div className="stack" style={{ gap: "6px", width: "100%" }}>
                                                    <Link href={`/event/${ev.id}`} style={{ textDecoration: "none", color: "inherit" }}>
                                                        <h3>{ev.judul}</h3>
                                                    </Link>
                                                    <div className="figma-ev-upcoming-meta">
                                                        {ev.waktu} &middot; {ev.tempat}
                                                    </div>
                                                </div>

                                                <Link href={`/event/${ev.id}`} className="figma-ev-upcoming-btn">
                                                    {isKhususAnggota && !isLoggedIn ? "Masuk untuk Daftar" : "Daftar"}
                                                </Link>
                                            </div>
                                        </article>
                                    );
                                })}
                            </div>
                        )}
                    </div>
                </section>

                {/* 2. Semua Event — 3 Kolom Kartu Putih Bersih Persis Figma */}
                <section className="section" style={{ paddingTop: "24px", paddingBottom: "72px" }}>
                    <div className="container stack" style={{ gap: "22px" }}>
                        <h2 style={{ color: "#0F1B4C", fontSize: "clamp(22px, 2.3vw, 28px)" }}>
                            Semua Event
                        </h2>

                        {allList.length === 0 ? (
                            <div className="empty">Belum ada event yang diterbitkan.</div>
                        ) : (
                            <div className="grid-3">
                                {allList.map((ev) => {
                                    const isKhususAnggota = /anggota/i.test(ev.sasaran_peserta || "");
                                    return (
                                        <Link key={ev.id} href={`/event/${ev.id}`} className="figma-ev-all-card">
                                            <MediaImage
                                                src={ev.image_url}
                                                alt={ev.judul}
                                                label="Poster Event"
                                                height={160}
                                                style={{ borderRadius: 0 }}
                                            />
                                            <div className="figma-ev-all-body">
                                                <div className="row-between" style={{ gap: "8px" }}>
                                                    <span className="figma-ev-soft-pill">
                                                        {ev.divisi_short || "HIMASTI"}
                                                    </span>
                                                    <span className="figma-ev-soft-pill">
                                                        {isKhususAnggota ? "Khusus Anggota" : "Terbuka untuk Umum"}
                                                    </span>
                                                </div>
                                                <h3>{ev.judul}</h3>
                                                <div className="figma-ev-all-meta">
                                                    {ev.tanggal} &middot; {ev.pendaftar_count ?? 0} peserta &middot; Lihat galeri
                                                </div>
                                            </div>
                                        </Link>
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
