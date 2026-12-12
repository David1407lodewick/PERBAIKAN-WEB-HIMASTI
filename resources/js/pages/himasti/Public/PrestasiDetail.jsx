import React from "react";
import { Link } from "@inertiajs/react";
import { ExternalLink } from "lucide-react";
import PublicLayout from "../../../himasti/layouts/PublicLayout";
import { MediaImage } from "../../../himasti/components/SharedUI";

export default function PrestasiDetail({ prestasi }) {
    return (
        <PublicLayout title={prestasi.judul}>
            <section className="figma-prestasi-detail-hero">
                <div className="figma-prestasi-detail-wave" aria-hidden="true">
                    <svg viewBox="0 0 1440 160" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="prestasiDetailWave" x1="0" y1="0" x2="1" y2="0">
                                <stop offset="0%" stopColor="#DCE8F8" />
                                <stop offset="55%" stopColor="#9ABAE6" />
                                <stop offset="100%" stopColor="#1E3F86" />
                            </linearGradient>
                        </defs>
                        <path
                            d="M0,45 C320,120 620,10 960,65 C1180,100 1330,40 1440,55 L1440,0 L0,0 Z"
                            fill="url(#prestasiDetailWave)"
                            opacity="0.85"
                        />
                    </svg>
                </div>

                <div className="container figma-prestasi-detail-top">
                    <Link href="/prestasi" className="figma-prestasi-cta" style={{ marginTop: 0 }}>
                        Kembali ke Prestasi
                    </Link>
                </div>
            </section>

            <section className="section" style={{ paddingTop: "12px", paddingBottom: "72px", background: "#FAFBFD" }}>
                <div className="container">
                    <article className="figma-prestasi-detail-card">
                        <div className="figma-prestasi-detail-meta">
                            <span className="figma-prestasi-detail-cat">{prestasi.kategori || "Prestasi"}</span>
                            <span className="figma-prestasi-detail-info">
                                {prestasi.tahun} &middot; {prestasi.tingkat}
                            </span>
                        </div>

                        <h1 className="figma-prestasi-detail-title">{prestasi.judul}</h1>

                        <div className="figma-prestasi-detail-media">
                            <MediaImage
                                src={prestasi.image_url}
                                alt={prestasi.judul}
                                label="Foto prestasi"
                                height={360}
                            />
                        </div>

                        <div className="figma-prestasi-detail-body">
                            <p>{prestasi.ringkasan}</p>
                            <p>{prestasi.detail}</p>

                            {prestasi.link_bukti && (
                                <p>
                                    <a
                                        href={prestasi.link_bukti}
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        className="figma-prestasi-detail-link"
                                    >
                                        Lihat Tautan Dokumentasi / Sertifikat <ExternalLink size={15} />
                                    </a>
                                </p>
                            )}
                        </div>

                        <div className="figma-prestasi-detail-foot">
                            <Link href="/prestasi" className="figma-prestasi-detail-back-navy">
                                Kembali ke Prestasi
                            </Link>
                        </div>
                    </article>
                </div>
            </section>
        </PublicLayout>
    );
}
