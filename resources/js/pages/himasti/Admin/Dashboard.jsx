import React from "react";
import { Link, usePage } from "@inertiajs/react";
import AdminLayout from "../../../himasti/layouts/AdminLayout";

function formatJuta(nominal = 0) {
    const n = Number(nominal) || 0;
    const juta = n / 1_000_000;
    const teks = Number.isInteger(juta)
        ? String(juta)
        : juta.toLocaleString("id-ID", { minimumFractionDigits: 1, maximumFractionDigits: 1 });
    return `Rp ${teks} jt`;
}

export default function Dashboard({ summary = {}, prokerPerDivisi = [] }) {
    const { currentPengurus } = usePage().props;
    const allowed = new Set(currentPengurus?.allowed_modules || []);
    const can = (mod) => allowed.has(mod);

    // 6 kartu ringkasan persis Figma (hanya modul yang diizinkan peran saat ini)
    const kpiCards = [
        can("anggota") && { label: "Anggota aktif", value: summary.anggota_aktif ?? 0, href: "/admin/anggota" },
        can("profil_kepengurusan") && { label: "Pengurus", value: summary.pengurus_total ?? 0, href: "/admin/profil-kepengurusan" },
        can("proker") && { label: "Proker berjalan", value: summary.proker_berjalan ?? 0, href: "/admin/proker" },
        can("oprec") && { label: "Pendaftar oprec", value: summary.oprec_total ?? 0, href: "/admin/oprec" },
        can("aspirasi") && { label: "Aspirasi terbuka", value: summary.aspirasi_baru ?? 0, href: "/admin/aspirasi" },
        can("keuangan") && { label: "Saldo kas", value: formatJuta(summary.saldo), href: "/admin/keuangan" },
    ].filter(Boolean);

    // Daftar "Perlu Tindakan" persis Figma
    const actionItems = [
        can("oprec") && {
            tag: "OPREC",
            bg: "#E1E7FB",
            color: "#2540A6",
            text: `${summary.oprec_perlu_seleksi ?? 0} pendaftar baru perlu diseleksi berkas`,
            href: "/admin/oprec",
        },
        can("aspirasi") && {
            tag: "ASPIRASI",
            bg: "#FDECC8",
            color: "#9A5B07",
            text: `${summary.aspirasi_lewat_2_hari ?? 0} aspirasi belum dibalas > 2 hari`,
            href: "/admin/aspirasi",
        },
        can("proker") && {
            tag: "LPJ",
            bg: "#FDECC8",
            color: "#9A5B07",
            text: `${summary.lpj_terlambat ?? 0} LPJ proker melewati tenggat 14 hari`,
            href: "/admin/proker",
        },
        can("verifikasi_bayar") && {
            tag: "EVENT",
            bg: "#E1E7FB",
            color: "#2540A6",
            text: `${summary.bayar_pending ?? 0} bukti bayar pendaftar perlu diverifikasi`,
            href: "/admin/verifikasi-bayar",
        },
        can("merchandise") && {
            tag: "STORE",
            bg: "#E1E7FB",
            color: "#2540A6",
            text: `${summary.produk_perlu_update ?? 0} produk perlu diperbarui informasinya`,
            href: "/admin/merchandise",
        },
        can("berita_galeri") && {
            tag: "KONTEN",
            bg: "#E1E7FB",
            color: "#2540A6",
            text: `${summary.konten_menunggu ?? 0} artikel anggota menunggu review`,
            href: "/admin/berita-galeri",
        },
    ].filter(Boolean);

    return (
        <AdminLayout title="Dashboard Pengurus" pageTitle="Dashboard">
            <div className="stack" style={{ gap: "22px" }}>
                {/* 1. Ringkasan angka — 6 kartu putih persis Figma */}
                {kpiCards.length > 0 && (
                    <div className="adm-kpi-grid">
                        {kpiCards.map((card) => (
                            <div key={card.label} className="adm-kpi-card">
                                <span className="adm-kpi-label">{card.label}</span>
                                <span className="adm-kpi-value">{card.value}</span>
                                <Link href={card.href} className="adm-kpi-link">
                                    Kelola &rarr;
                                </Link>
                            </div>
                        ))}
                    </div>
                )}

                {/* 2. Perlu Tindakan — daftar baris dengan tag + tautan Buka */}
                {actionItems.length > 0 && (
                    <section className="adm-card">
                        <h2 className="adm-card-title">Perlu Tindakan</h2>
                        <div className="adm-action-list">
                            {actionItems.map((act) => (
                                <div key={act.tag} className="adm-action-row">
                                    <span className="adm-action-tag" style={{ background: act.bg, color: act.color }}>
                                        {act.tag}
                                    </span>
                                    <span className="adm-action-text">{act.text}</span>
                                    <Link href={act.href} className="adm-action-open">
                                        Buka
                                    </Link>
                                </div>
                            ))}
                        </div>
                    </section>
                )}

                {/* 3. Progres Proker per Divisi — tabel 5 kolom persis Figma */}
                {can("proker") && (
                    <section className="adm-card">
                        <h2 className="adm-card-title">Progres Proker per Divisi</h2>
                        <div style={{ overflowX: "auto" }}>
                            <table className="adm-table">
                                <thead>
                                    <tr>
                                        <th>DIVISI</th>
                                        <th>TOTAL</th>
                                        <th>SELESAI</th>
                                        <th>BERJALAN</th>
                                        <th>LPJ MASUK</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {prokerPerDivisi.length === 0 ? (
                                        <tr>
                                            <td colSpan={5} style={{ textAlign: "center", color: "#64748B", padding: "22px" }}>
                                                Belum ada divisi pada periode aktif.
                                            </td>
                                        </tr>
                                    ) : (
                                        prokerPerDivisi.map((d) => (
                                            <tr key={d.id}>
                                                <td className="adm-td-strong">{d.nama}</td>
                                                <td>{d.total}</td>
                                                <td>{d.selesai}</td>
                                                <td>{d.berjalan}</td>
                                                <td>
                                                    {d.lpj_masuk}/{d.lpj_target}
                                                </td>
                                            </tr>
                                        ))
                                    )}
                                </tbody>
                            </table>
                        </div>
                    </section>
                )}
            </div>
        </AdminLayout>
    );
}
