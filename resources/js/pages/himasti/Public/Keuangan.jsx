import React, { useState } from "react";
import { Link, router, usePage } from "@inertiajs/react";
import { ArrowDownCircle, ArrowUpCircle, CheckCircle2, Clock, Wallet } from "lucide-react";
import PublicLayout from "../../../himasti/layouts/PublicLayout";
import { PageBanner, Pagination } from "../../../himasti/components/SharedUI";
import { formatRupiah, kasStatusBadge } from "../../../himasti/lib/format";

export default function Keuangan({
    ringkasan = {},
    transaksis,
    bulanFilter = "",
    periodeKasList = [],
    selectedPeriode = null,
    statusPerKelas = [],
    sudahBayarCount = 0,
    totalKelasAktif = 0,
    matriks = { tahun: new Date().getFullYear(), available_years: [], columns: [], rows: [] },
}) {
    const { currentAnggota, currentPengurus } = usePage().props;
    const isLoggedIn = Boolean(currentAnggota || currentPengurus);
    const [bulan, setBulan] = useState(bulanFilter);

    const filterTransaksi = (e) => {
        e.preventDefault();
        router.get(
            "/keuangan",
            {
                bulan: bulan || undefined,
                periode_kas_id: selectedPeriode?.id || undefined,
                tahun: matriks.tahun || undefined,
            },
            { preserveScroll: true }
        );
    };

    const gantiPeriodeKas = (id) => {
        router.get(
            "/keuangan",
            {
                bulan: bulanFilter || undefined,
                periode_kas_id: id,
                tahun: matriks.tahun || undefined,
            },
            { preserveScroll: true }
        );
    };

    const gantiTahunMatriks = (th) => {
        router.get(
            "/keuangan",
            {
                bulan: bulanFilter || undefined,
                periode_kas_id: selectedPeriode?.id || undefined,
                tahun: th,
            },
            { preserveScroll: true }
        );
    };

    const persenKelasBayar = totalKelasAktif > 0 ? Math.round((sudahBayarCount / totalKelasAktif) * 100) : 0;

    return (
        <PublicLayout title="Transparansi Keuangan & Uang Kas">
            <div className="figma-subtabs-wrap">
                <div className="figma-subtabs" role="tablist" aria-label="Subbagian Kabar">
                    <Link href="/berita" className="figma-subtab" style={{ textDecoration: "none" }}>
                        Berita
                    </Link>
                    <Link href="/galeri" className="figma-subtab" style={{ textDecoration: "none" }}>
                        Galeri
                    </Link>
                    <Link href="/prestasi" className="figma-subtab" style={{ textDecoration: "none" }}>
                        Prestasi
                    </Link>
                    <span className="figma-subtab active" role="tab" aria-selected="true">
                        Keuangan
                    </span>
                </div>
            </div>

            <PageBanner
                eyebrow="Akuntabilitas Organisasi"
                title="Transparansi Keuangan HIMASTI"
                subtitle="Ringkasan pemasukan, pengeluaran, sisa saldo, status pembayaran Uang Kas per kelas, matriks rekap bulanan, serta riwayat transaksi ringkas secara terbuka."
            />

            <section className="section">
                <div className="container stack" style={{ gap: "32px" }}>
                    {/* Ringkasan Saldo + Filter Bulan */}
                    <div className="stack" style={{ gap: "18px" }}>
                        <div className="row-between">
                            <div>
                                <h2>Ringkasan Keuangan {bulanFilter ? `(${bulanFilter})` : "(Keseluruhan)"}</h2>
                                <p className="muted">Data ditarik langsung dari pembukuan resmi Bendahara HIMASTI.</p>
                            </div>
                            <form onSubmit={filterTransaksi} className="row">
                                <div className="field" style={{ minWidth: "190px" }}>
                                    <input
                                        type="month"
                                        value={bulan}
                                        onChange={(e) => setBulan(e.target.value)}
                                        aria-label="Filter bulan keuangan"
                                    />
                                </div>
                                <button type="submit" className="btn btn-primary btn-sm">Terapkan</button>
                                {bulanFilter && (
                                    <button
                                        type="button"
                                        className="btn btn-outline btn-sm"
                                        onClick={() => {
                                            setBulan("");
                                            router.get("/keuangan", { periode_kas_id: selectedPeriode?.id, tahun: matriks.tahun });
                                        }}
                                    >
                                        Semua Periode
                                    </button>
                                )}
                            </form>
                        </div>

                        <div className="grid-3">
                            <div className="kpi-card">
                                <div className="row-between">
                                    <span className="kpi-label">Total Pemasukan</span>
                                    <ArrowDownCircle size={22} color="#15803D" />
                                </div>
                                <span className="kpi-value" style={{ color: "#15803D" }}>
                                    {formatRupiah(ringkasan.total_pemasukan)}
                                </span>
                            </div>
                            <div className="kpi-card">
                                <div className="row-between">
                                    <span className="kpi-label">Total Pengeluaran</span>
                                    <ArrowUpCircle size={22} color="#B42318" />
                                </div>
                                <span className="kpi-value" style={{ color: "#B42318" }}>
                                    {formatRupiah(ringkasan.total_pengeluaran)}
                                </span>
                            </div>
                            <div className="kpi-card" style={{ background: "linear-gradient(135deg, #0F1B4C, #2F5B96)", borderColor: "transparent" }}>
                                <div className="row-between">
                                    <span className="kpi-label" style={{ color: "#CFE0F5" }}>Sisa Saldo</span>
                                    <Wallet size={22} color="#FFD23F" />
                                </div>
                                <span className="kpi-value" style={{ color: "#FFFFFF" }}>
                                    {formatRupiah(ringkasan.saldo)}
                                </span>
                            </div>
                        </div>
                    </div>

                    {/* Status Uang Kas per Kelas, Matriks & Riwayat Transaksi — Khusus Anggota / Pengurus yang sudah login */}
                    {isLoggedIn && (
                        <>
                    <div className="card stack" style={{ gap: "20px", padding: "28px" }}>
                        <div className="row-between">
                            <div>
                                <h2>Status Uang Kas per Kelas</h2>
                                <p className="muted">
                                    Pencatatan uang kas dilakukan per kelas sebagai satu kesatuan (tanpa data individu anggota).
                                </p>
                            </div>
                            {periodeKasList.length > 0 && (
                                <div className="field" style={{ minWidth: "260px" }}>
                                    <label htmlFor="periode_kas_select">Pilih Bulan Kas</label>
                                    <select
                                        id="periode_kas_select"
                                        value={selectedPeriode?.id || ""}
                                        onChange={(e) => gantiPeriodeKas(e.target.value)}
                                    >
                                        {periodeKasList.map((p) => (
                                            <option key={p.id} value={p.id}>
                                                {p.nama} ({formatRupiah(p.nominal_per_kelas)}/kelas)
                                            </option>
                                        ))}
                                    </select>
                                </div>
                            )}
                        </div>

                        {!selectedPeriode ? (
                            <div className="empty">Belum ada periode uang kas yang dibuat oleh Bendahara.</div>
                        ) : (
                            <>
                                <div className="alert alert-info" style={{ marginBottom: 0 }}>
                                    <div className="row-between">
                                        <div>
                                            <strong>
                                                {sudahBayarCount} dari {totalKelasAktif} kelas sudah membayar kas bulan ini ({selectedPeriode.nama})
                                            </strong>
                                            <div style={{ fontSize: "14.5px", marginTop: "4px" }}>
                                                Nominal kas per kelas: <strong>{formatRupiah(selectedPeriode.nominal_per_kelas)}</strong>
                                                {selectedPeriode.tenggat_bayar && <> &middot; Tenggat bayar: <strong>{selectedPeriode.tenggat_bayar}</strong></>}
                                            </div>
                                        </div>
                                        <span className="badge badge-info">{persenKelasBayar}% Lunas</span>
                                    </div>
                                    <div style={{ marginTop: "10px", height: "10px", background: "#CFE0F5", borderRadius: "999px", overflow: "hidden" }}>
                                        <div style={{ width: `${persenKelasBayar}%`, height: "100%", background: "#2F5B96", borderRadius: "999px" }} />
                                    </div>
                                </div>

                                <div className="table-wrap">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th style={{ width: "60px", textAlign: "center" }}>No</th>
                                                <th>Kode Kelas</th>
                                                <th>Keterangan Kelas</th>
                                                <th>Status Pembayaran</th>
                                                <th>Tanggal Bayar</th>
                                                <th style={{ textAlign: "right" }}>Nominal Kas</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {statusPerKelas.map((k, idx) => {
                                                const lunas = k.status === "Sudah Bayar";
                                                return (
                                                    <tr key={k.kelas_id}>
                                                        <td style={{ textAlign: "center", fontWeight: 700 }}>{idx + 1}</td>
                                                        <td><strong style={{ color: "var(--ink)", fontSize: "16.5px" }}>{k.kode}</strong></td>
                                                        <td className="muted">{k.nama || `Kelas ${k.kode}`}</td>
                                                        <td>
                                                            <span className={`badge ${kasStatusBadge(k.status)}`}>
                                                                {lunas ? <CheckCircle2 size={15} /> : <Clock size={15} />}
                                                                {k.status}
                                                            </span>
                                                        </td>
                                                        <td>{lunas ? <strong>{k.tanggal_bayar || "-"}</strong> : <span className="muted">Belum tercatat</span>}</td>
                                                        <td style={{ textAlign: "right", fontWeight: 800, color: lunas ? "#15803D" : "var(--muted)" }}>
                                                            {formatRupiah(k.nominal)}
                                                        </td>
                                                    </tr>
                                                );
                                            })}
                                        </tbody>
                                    </table>
                                </div>
                            </>
                        )}
                    </div>

                    {/* Matriks Rekap Uang Kas (Tabel Rapi Full-Width) */}
                    {matriks.columns?.length > 0 && (
                        <div className="card stack" style={{ gap: "18px", padding: "28px" }}>
                            <div className="row-between">
                                <div>
                                    <h2>Matriks Rekap Uang Kas ({matriks.tahun})</h2>
                                    <p className="muted">Perbandingan status pembayaran seluruh kelas sepanjang tahun {matriks.tahun}.</p>
                                </div>
                                {matriks.available_years?.length > 1 && (
                                    <div className="field" style={{ minWidth: "160px" }}>
                                        <select value={matriks.tahun} onChange={(e) => gantiTahunMatriks(e.target.value)}>
                                            {matriks.available_years.map((y) => (
                                                <option key={y} value={y}>Tahun {y}</option>
                                            ))}
                                        </select>
                                    </div>
                                )}
                            </div>
                            <div className="table-wrap">
                                <table>
                                    <thead>
                                        <tr>
                                            <th style={{ width: "60px", textAlign: "center" }}>No</th>
                                            <th style={{ minWidth: "140px" }}>Kelas</th>
                                            {matriks.columns.map((col) => (
                                                <th key={col.id} style={{ textAlign: "center", minWidth: "130px" }}>
                                                    {col.nama}
                                                </th>
                                            ))}
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {matriks.rows.map((row, idx) => (
                                            <tr key={row.kelas_id}>
                                                <td style={{ textAlign: "center", fontWeight: 700 }}>{idx + 1}</td>
                                                <td><strong style={{ color: "var(--ink)" }}>{row.kode}</strong></td>
                                                {matriks.columns.map((col) => {
                                                    const st = row.sel?.[col.id] || "Belum Bayar";
                                                    return (
                                                        <td key={col.id} style={{ textAlign: "center" }}>
                                                            <span className={`badge ${kasStatusBadge(st)}`}>
                                                                {st === "Sudah Bayar" ? "Sudah Bayar" : "Belum Bayar"}
                                                            </span>
                                                        </td>
                                                    );
                                                })}
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    )}

                    {/* Riwayat Transaksi Ringkas */}
                    <div className="card stack" style={{ gap: "18px", padding: "28px" }}>
                        <div>
                            <h2>Riwayat Transaksi Ringkas</h2>
                            <p className="muted">Catatan pemasukan dan pengeluaran organisasi (tanpa menampilkan bukti nota internal atau data pribadi).</p>
                        </div>

                        {!transaksis?.data?.length ? (
                            <div className="empty">Belum ada transaksi keuangan pada periode yang dipilih.</div>
                        ) : (
                            <>
                                <div className="table-wrap">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th style={{ minWidth: "130px" }}>Tanggal</th>
                                                <th>Keterangan</th>
                                                <th>Kategori</th>
                                                <th>Jenis</th>
                                                <th style={{ textAlign: "right", minWidth: "150px" }}>Nominal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {transaksis.data.map((t) => (
                                                <tr key={t.id}>
                                                    <td className="muted">{t.tanggal}</td>
                                                    <td><strong style={{ color: "var(--ink)" }}>{t.keterangan}</strong></td>
                                                    <td><span className="badge badge-info">{t.kategori}</span></td>
                                                    <td>
                                                        <span className={`badge ${t.jenis === "Pemasukan" ? "badge-ok" : "badge-danger"}`}>
                                                            {t.jenis}
                                                        </span>
                                                    </td>
                                                    <td style={{ textAlign: "right", fontWeight: 800, color: t.jenis === "Pemasukan" ? "#15803D" : "#B42318" }}>
                                                        {t.jenis === "Pemasukan" ? "+ " : "- "}
                                                        {formatRupiah(t.nominal)}
                                                    </td>
                                                </tr>
                                            ))}
                                        </tbody>
                                    </table>
                                </div>
                                <Pagination meta={transaksis} />
                            </>
                        )}
                    </div>
                        </>
                    )}
                </div>
            </section>
        </PublicLayout>
    );
}
