import React, { useState } from "react";
import { router, useForm, usePage } from "@inertiajs/react";
import { Download, Printer } from "lucide-react";
import { Bar, BarChart, CartesianGrid, Legend, ResponsiveContainer, Tooltip, XAxis, YAxis } from "recharts";
import AdminLayout from "../../../himasti/layouts/AdminLayout";
import { formatRupiah, kasStatusBadge } from "../../../himasti/lib/format";

function KasKelasRow({ row, defaultDate, selected, onToggle, canEdit }) {
    const [tanggal, setTanggal] = useState(row.tanggal_bayar || defaultDate);
    const [nominal, setNominal] = useState(String(row.nominal));
    const [catatan, setCatatan] = useState(row.catatan || "");
    const lunas = row.status === "Sudah Bayar";

    return (
        <tr>
            {canEdit && (
                <td>
                    {!lunas && (
                        <input
                            type="checkbox"
                            checked={selected}
                            onChange={() => onToggle(row.id)}
                            aria-label={`Pilih kelas ${row.kelas_kode}`}
                        />
                    )}
                </td>
            )}
            <td>
                <strong>{row.kelas_kode}</strong>
                <div className="muted text-sm">{row.kelas_nama}</div>
            </td>
            <td>
                <span className={`badge ${kasStatusBadge(row.status)}`}>{row.status}</span>
                {lunas && row.tanggal_bayar_fmt && (
                    <div className="muted text-sm" style={{ marginTop: "4px" }}>Dibayar: {row.tanggal_bayar_fmt}</div>
                )}
            </td>
            <td>
                {lunas || !canEdit ? (
                    <strong>{formatRupiah(row.nominal)}</strong>
                ) : (
                    <div className="row" style={{ gap: "8px" }}>
                        <input
                            type="date"
                            value={tanggal}
                            onChange={(e) => setTanggal(e.target.value)}
                            style={{ padding: "7px 10px", borderRadius: "10px", border: "1.5px solid var(--line)" }}
                        />
                        <input
                            type="number"
                            min="100"
                            value={nominal}
                            onChange={(e) => setNominal(e.target.value)}
                            style={{ width: "130px", padding: "7px 10px", borderRadius: "10px", border: "1.5px solid var(--line)" }}
                        />
                        <input
                            type="text"
                            placeholder="Catatan (opsional)"
                            value={catatan}
                            onChange={(e) => setCatatan(e.target.value)}
                            style={{ width: "150px", padding: "7px 10px", borderRadius: "10px", border: "1.5px solid var(--line)" }}
                        />
                    </div>
                )}
            </td>
            {canEdit && (
                <td>
                    {lunas ? (
                        <button
                            type="button"
                            className="btn btn-danger btn-sm"
                            onClick={() =>
                                confirm(`Batalkan status Sudah Bayar untuk kelas ${row.kelas_kode}? Pemasukan terkait akan otomatis dihapus.`) &&
                                router.post(`/admin/keuangan/kas/${row.id}/batal`, {}, { preserveScroll: true })
                            }
                        >
                            Batalkan Bayar
                        </button>
                    ) : (
                        <button
                            type="button"
                            className="btn btn-primary btn-sm"
                            onClick={() =>
                                router.post(`/admin/keuangan/kas/${row.id}/bayar`, {
                                    tanggal_bayar: tanggal,
                                    nominal: Number(nominal),
                                    catatan,
                                }, { preserveScroll: true })
                            }
                        >
                            Tandai Sudah Bayar
                        </button>
                    )}
                </td>
            )}
        </tr>
    );
}

export default function Keuangan({
    tab = "kas",
    ringkasan = {},
    bulanan = [],
    transaksis = [],
    kelasList = [],
    periodeKasList = [],
    selectedPeriode = null,
    pembayaranBulan = [],
    rekapBulan = {},
    matriks = { tahun: new Date().getFullYear(), available_years: [], columns: [], rows: [] },
    namaBulanOptions = {},
    exportTransaksiUrl,
    exportKasUrl,
    cetakUrl,
}) {
    const { currentPengurus } = usePage().props;
    const canEdit = (currentPengurus?.editable_modules || []).includes("keuangan");
    const [activeTab, setActiveTab] = useState(tab);
    const today = new Date().toISOString().slice(0, 10);
    const [bulkIds, setBulkIds] = useState([]);
    const [bulkDate, setBulkDate] = useState(today);
    const [bulkNote, setBulkNote] = useState("");

    const periodeForm = useForm({
        bulan: String(new Date().getMonth() + 1),
        tahun: String(new Date().getFullYear()),
        nominal_per_kelas: "100000",
        tenggat_bayar: "",
    });

    const trxForm = useForm({
        tanggal: today,
        jenis: "Pemasukan",
        kategori: "Dana Kampus",
        nominal: "",
        keterangan: "",
        bukti: null,
    });

    const kelasForm = useForm({
        kode: "",
        nama: "",
        angkatan: String(new Date().getFullYear()),
        urutan: String(kelasList.length + 1),
    });

    const toggleBulkId = (id) => {
        setBulkIds((prev) => (prev.includes(id) ? prev.filter((x) => x !== id) : [...prev, id]));
    };

    const submitBulkBayar = (e) => {
        e.preventDefault();
        if (!bulkIds.length) return;
        router.post("/admin/keuangan/kas/bulk-bayar", {
            pembayaran_ids: bulkIds,
            tanggal_bayar: bulkDate,
            nominal: selectedPeriode?.nominal_per_kelas || undefined,
            catatan: bulkNote,
        }, {
            preserveScroll: true,
            onSuccess: () => {
                setBulkIds([]);
                setBulkNote("");
            },
        });
    };

    return (
        <AdminLayout title="Keuangan & Uang Kas" pageTitle="Manajemen Keuangan & Uang Kas per Kelas">
            <div className="stack" style={{ gap: "24px" }}>
                <div className="grid-3">
                    <div className="kpi-card">
                        <span className="kpi-label">Total Pemasukan</span>
                        <span className="kpi-value" style={{ color: "#15803D" }}>{formatRupiah(ringkasan.total_pemasukan)}</span>
                    </div>
                    <div className="kpi-card">
                        <span className="kpi-label">Total Pengeluaran</span>
                        <span className="kpi-value" style={{ color: "#B42318" }}>{formatRupiah(ringkasan.total_pengeluaran)}</span>
                    </div>
                    <div className="kpi-card" style={{ background: "linear-gradient(135deg, #0F1B4C, #2F5B96)", borderColor: "transparent" }}>
                        <span className="kpi-label" style={{ color: "#CFE0F5" }}>Sisa Saldo Kas</span>
                        <span className="kpi-value" style={{ color: "#FFFFFF" }}>{formatRupiah(ringkasan.saldo)}</span>
                    </div>
                </div>

                <div className="tabs">
                    <button type="button" className={`tab ${activeTab === "kas" ? "active" : ""}`} onClick={() => setActiveTab("kas")}>
                        Uang Kas per Kelas
                    </button>
                    <button type="button" className={`tab ${activeTab === "matriks" ? "active" : ""}`} onClick={() => setActiveTab("matriks")}>
                        Matriks Kelas &times; Bulan
                    </button>
                    <button type="button" className={`tab ${activeTab === "transaksi" ? "active" : ""}`} onClick={() => setActiveTab("transaksi")}>
                        Transaksi &amp; Grafik ({transaksis.length})
                    </button>
                    <button type="button" className={`tab ${activeTab === "kelas" ? "active" : ""}`} onClick={() => setActiveTab("kelas")}>
                        Master Kelas ({kelasList.length})
                    </button>
                </div>

                {/* TAB 1: UANG KAS PER KELAS */}
                {activeTab === "kas" && (
                    <div className="stack" style={{ gap: "24px" }}>
                        {canEdit && (
                        <form
                            onSubmit={(e) => {
                                e.preventDefault();
                                periodeForm.post("/admin/keuangan/periode-kas");
                            }}
                            className="card stack"
                        >
                            <h2>Buat Periode Kas Bulanan Baru</h2>
                            <p className="muted text-sm">
                                Saat periode dibuat, sistem otomatis membuat baris status <strong>Belum Bayar</strong> untuk seluruh kelas yang aktif (1 baris per kelas per bulan).
                            </p>
                            <div className="grid-4" style={{ alignItems: "end" }}>
                                <div className="field">
                                    <label>Bulan</label>
                                    <select value={periodeForm.data.bulan} onChange={(e) => periodeForm.setData("bulan", e.target.value)}>
                                        {Object.entries(namaBulanOptions).map(([num, nm]) => (
                                            <option key={num} value={num}>{nm}</option>
                                        ))}
                                    </select>
                                </div>
                                <div className="field">
                                    <label>Tahun</label>
                                    <input type="number" min="2020" max="2040" required value={periodeForm.data.tahun} onChange={(e) => periodeForm.setData("tahun", e.target.value)} />
                                </div>
                                <div className="field">
                                    <label>Nominal Kas per Kelas (Rp)</label>
                                    <input type="number" min="1000" required value={periodeForm.data.nominal_per_kelas} onChange={(e) => periodeForm.setData("nominal_per_kelas", e.target.value)} />
                                </div>
                                <div className="field">
                                    <label>Tenggat Bayar (opsional)</label>
                                    <input type="date" value={periodeForm.data.tenggat_bayar} onChange={(e) => periodeForm.setData("tenggat_bayar", e.target.value)} />
                                </div>
                            </div>
                            <button type="submit" className="btn btn-primary btn-sm" style={{ alignSelf: "flex-start" }} disabled={periodeForm.processing}>
                                Buat Periode Kas
                            </button>
                        </form>
                        )}

                        <div className="card stack" style={{ gap: "18px" }}>
                            <div className="row-between">
                                <div>
                                    <h2>Pencatatan Uang Kas per Kelas</h2>
                                    <p className="muted text-sm">
                                        Menandai kelas <strong>Sudah Bayar</strong> otomatis mencatat 1 Pemasukan kategori <em>Uang Kas</em> di modul keuangan.
                                    </p>
                                </div>
                                {periodeKasList.length > 0 && (
                                    <select
                                        value={selectedPeriode?.id || ""}
                                        onChange={(e) => router.get("/admin/keuangan", { tab: "kas", periode_kas_id: e.target.value }, { preserveScroll: true })}
                                        style={{ padding: "10px 14px", borderRadius: "12px", border: "1.5px solid var(--line)", fontSize: "15.5px", fontWeight: 700 }}
                                    >
                                        {periodeKasList.map((p) => (
                                            <option key={p.id} value={p.id}>
                                                {p.nama} ({formatRupiah(p.nominal_per_kelas)}/kelas)
                                            </option>
                                        ))}
                                    </select>
                                )}
                            </div>

                            {selectedPeriode ? (
                                <>
                                    <div className="kpi-grid">
                                        <div className="kpi-card">
                                            <span className="kpi-label">Kas Terkumpul ({selectedPeriode.nama})</span>
                                            <span className="kpi-value" style={{ fontSize: "24px", color: "#15803D" }}>
                                                {formatRupiah(rekapBulan.terkumpul)}
                                            </span>
                                        </div>
                                        <div className="kpi-card">
                                            <span className="kpi-label">Kelas Sudah Bayar</span>
                                            <span className="kpi-value" style={{ color: "#15803D" }}>
                                                {rekapBulan.sudah_bayar} / {rekapBulan.total_kelas}
                                            </span>
                                        </div>
                                        <div className="kpi-card">
                                            <span className="kpi-label">Kelas Belum Bayar</span>
                                            <span className="kpi-value" style={{ color: rekapBulan.belum_bayar > 0 ? "#B42318" : "#15803D" }}>
                                                {rekapBulan.belum_bayar}
                                            </span>
                                        </div>
                                    </div>

                                    {canEdit && bulkIds.length > 0 && (
                                        <form onSubmit={submitBulkBayar} className="alert alert-info row-between" style={{ marginBottom: 0 }}>
                                            <strong>{bulkIds.length} kelas dipilih untuk ditandai Sudah Bayar sekaligus:</strong>
                                            <div className="row">
                                                <input type="date" value={bulkDate} onChange={(e) => setBulkDate(e.target.value)} style={{ padding: "8px 10px", borderRadius: "10px", border: "1.5px solid var(--line)" }} />
                                                <input type="text" placeholder="Catatan massal (opsional)" value={bulkNote} onChange={(e) => setBulkNote(e.target.value)} style={{ padding: "8px 10px", borderRadius: "10px", border: "1.5px solid var(--line)" }} />
                                                <button type="submit" className="btn btn-primary btn-sm">Tandai {bulkIds.length} Kelas Sudah Bayar</button>
                                            </div>
                                        </form>
                                    )}

                                    <div className="table-wrap">
                                        <table>
                                            <thead>
                                                <tr>
                                                    {canEdit && <th style={{ width: "36px" }}>Pilih</th>}
                                                    <th>Kelas</th>
                                                    <th>Status</th>
                                                    <th>{canEdit ? "Tanggal, Nominal & Catatan" : "Nominal"}</th>
                                                    {canEdit && <th>Aksi</th>}
                                                </tr>
                                            </thead>
                                            <tbody>
                                                {pembayaranBulan.map((row) => (
                                                    <KasKelasRow
                                                        key={row.id}
                                                        row={row}
                                                        defaultDate={today}
                                                        selected={bulkIds.includes(row.id)}
                                                        onToggle={toggleBulkId}
                                                        canEdit={canEdit}
                                                    />
                                                ))}
                                            </tbody>
                                        </table>
                                    </div>
                                </>
                            ) : (
                                <div className="empty">Belum ada periode kas bulanan. Buat periode baru di atas.</div>
                            )}
                        </div>
                    </div>
                )}

                {/* TAB 2: MATRIKS KELAS x BULAN */}
                {activeTab === "matriks" && (
                    <div className="card stack">
                        <div className="row-between">
                            <div>
                                <h2>Matriks Uang Kas Kelas ({matriks.tahun})</h2>
                                <p className="muted text-sm">Baris = Kelas aktif, Kolom = Bulan kas, Sel = Status pembayaran.</p>
                            </div>
                            <div className="row">
                                {matriks.available_years?.length > 1 && (
                                    <select
                                        value={matriks.tahun}
                                        onChange={(e) => router.get("/admin/keuangan", { tab: "matriks", tahun: e.target.value })}
                                        style={{ padding: "9px 12px", borderRadius: "10px", border: "1.5px solid var(--line)" }}
                                    >
                                        {matriks.available_years.map((y) => <option key={y} value={y}>Tahun {y}</option>)}
                                    </select>
                                )}
                                <a href={exportKasUrl} className="btn btn-primary btn-sm">
                                    <Download size={16} /> Ekspor Rekap Kas Excel
                                </a>
                            </div>
                        </div>
                        <div className="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Kelas</th>
                                        {matriks.columns.map((c) => (
                                            <th key={c.id} style={{ textAlign: "center" }}>{c.bulan_singkat} {matriks.tahun}</th>
                                        ))}
                                    </tr>
                                </thead>
                                <tbody>
                                    {matriks.rows.map((r) => (
                                        <tr key={r.kelas_id}>
                                            <td><strong>{r.kode}</strong></td>
                                            {matriks.columns.map((c) => {
                                                const st = r.sel?.[c.id] || "Belum Bayar";
                                                return (
                                                    <td key={c.id} style={{ textAlign: "center" }}>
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

                {/* TAB 3: TRANSAKSI & GRAFIK */}
                {activeTab === "transaksi" && (
                    <div className="stack" style={{ gap: "24px" }}>
                        <div className="card stack">
                            <div className="row-between">
                                <h2>Arus Kas 6 Bulan Terakhir</h2>
                                <div className="row">
                                    <a href={exportTransaksiUrl} className="btn btn-primary btn-sm">
                                        <Download size={16} /> Unduh Excel
                                    </a>
                                    <a href={cetakUrl} target="_blank" rel="noopener noreferrer" className="btn btn-outline btn-sm">
                                        <Printer size={16} /> Cetak / PDF
                                    </a>
                                </div>
                            </div>
                            <div style={{ width: "100%", height: "300px" }}>
                                <ResponsiveContainer width="100%" height="100%">
                                    <BarChart data={bulanan}>
                                        <CartesianGrid strokeDasharray="3 3" stroke="#E2E8F0" />
                                        <XAxis dataKey="label" />
                                        <YAxis />
                                        <Tooltip formatter={(val) => formatRupiah(val)} />
                                        <Legend />
                                        <Bar dataKey="pemasukan" name="Pemasukan" fill="#2F5B96" radius={[6, 6, 0, 0]} />
                                        <Bar dataKey="pengeluaran" name="Pengeluaran" fill="#B42318" radius={[6, 6, 0, 0]} />
                                    </BarChart>
                                </ResponsiveContainer>
                            </div>
                        </div>

                        {canEdit && (
                        <form
                            onSubmit={(e) => {
                                e.preventDefault();
                                trxForm.post("/admin/keuangan/transaksi", {
                                    forceFormData: true,
                                    onSuccess: () => trxForm.reset("nominal", "keterangan", "bukti"),
                                });
                            }}
                            className="card stack"
                        >
                            <h2>Catat Transaksi Pemasukan / Pengeluaran</h2>
                            <div className="grid-4">
                                <div className="field">
                                    <label>Tanggal</label>
                                    <input type="date" required value={trxForm.data.tanggal} onChange={(e) => trxForm.setData("tanggal", e.target.value)} />
                                </div>
                                <div className="field">
                                    <label>Jenis</label>
                                    <select value={trxForm.data.jenis} onChange={(e) => trxForm.setData("jenis", e.target.value)}>
                                        <option value="Pemasukan">Pemasukan</option>
                                        <option value="Pengeluaran">Pengeluaran</option>
                                    </select>
                                </div>
                                <div className="field">
                                    <label>Kategori</label>
                                    <input type="text" required value={trxForm.data.kategori} onChange={(e) => trxForm.setData("kategori", e.target.value)} />
                                </div>
                                <div className="field">
                                    <label>Nominal (Rp)</label>
                                    <input type="number" min="100" required value={trxForm.data.nominal} onChange={(e) => trxForm.setData("nominal", e.target.value)} />
                                </div>
                            </div>
                            <div className="grid-2">
                                <div className="field">
                                    <label>Keterangan</label>
                                    <input type="text" value={trxForm.data.keterangan} onChange={(e) => trxForm.setData("keterangan", e.target.value)} />
                                </div>
                                <div className="field">
                                    <label>Bukti Nota Internal (JPG/PNG/PDF · tidak tampil di publik)</label>
                                    <input type="file" accept=".jpg,.jpeg,.png,.webp,.pdf" onChange={(e) => trxForm.setData("bukti", e.target.files[0])} />
                                </div>
                            </div>
                            <button type="submit" className="btn btn-primary btn-sm" style={{ alignSelf: "flex-start" }}>Simpan Transaksi</button>
                        </form>
                        )}

                        <div className="card table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Keterangan</th>
                                        <th>Kategori</th>
                                        <th>Jenis</th>
                                        <th style={{ textAlign: "right" }}>Nominal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {transaksis.map((t) => (
                                        <tr key={t.id}>
                                            <td className="muted">{t.tanggal}</td>
                                            <td>
                                                <strong>{t.keterangan || "-"}</strong>
                                                {t.is_kas_kelas && <span className="badge badge-info" style={{ marginLeft: "8px" }}>Sinkron Kas Kelas</span>}
                                            </td>
                                            <td>{t.kategori}</td>
                                            <td><span className={`badge ${t.jenis === "Pemasukan" ? "badge-ok" : "badge-danger"}`}>{t.jenis}</span></td>
                                            <td style={{ textAlign: "right", fontWeight: 800 }}>{formatRupiah(t.nominal)}</td>
                                            <td>
                                                <div className="row">
                                                    {t.bukti_url && (
                                                        <a href={t.bukti_url} target="_blank" rel="noopener noreferrer" className="btn btn-outline btn-sm">Bukti</a>
                                                    )}
                                                    {canEdit && !t.is_kas_kelas && (
                                                        <button
                                                            type="button"
                                                            className="btn btn-danger btn-sm"
                                                            onClick={() => confirm("Hapus transaksi ini?") && router.delete(`/admin/keuangan/transaksi/${t.id}`)}
                                                        >
                                                            Hapus
                                                        </button>
                                                    )}
                                                </div>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </div>
                )}

                {/* TAB 4: MASTER KELAS */}
                {activeTab === "kelas" && (
                    <div className={canEdit ? "grid-2" : "stack"} style={{ alignItems: "start" }}>
                        {canEdit && (
                        <form
                            onSubmit={(e) => {
                                e.preventDefault();
                                kelasForm.post("/admin/keuangan/kelas", { onSuccess: () => kelasForm.reset("kode", "nama") });
                            }}
                            className="card stack"
                        >
                            <h2>Tambah Master Kelas Baru</h2>
                            <p className="muted text-sm">
                                Gunakan fitur ini jika terdapat kelas atau angkatan baru yang mengikuti iuran kas HIMASTI.
                            </p>
                            <div className="field">
                                <label>Kode Kelas</label>
                                <input type="text" required placeholder="Contoh: 15IF1" value={kelasForm.data.kode} onChange={(e) => kelasForm.setData("kode", e.target.value)} />
                            </div>
                            <div className="field">
                                <label>Nama Kelas</label>
                                <input type="text" required placeholder="Contoh: Kelas 15IF1 (Angkatan 2025)" value={kelasForm.data.nama} onChange={(e) => kelasForm.setData("nama", e.target.value)} />
                            </div>
                            <div className="grid-2">
                                <div className="field">
                                    <label>Angkatan</label>
                                    <input type="number" value={kelasForm.data.angkatan} onChange={(e) => kelasForm.setData("angkatan", e.target.value)} />
                                </div>
                                <div className="field">
                                    <label>Urutan</label>
                                    <input type="number" min="1" value={kelasForm.data.urutan} onChange={(e) => kelasForm.setData("urutan", e.target.value)} />
                                </div>
                            </div>
                            <button type="submit" className="btn btn-primary btn-sm" style={{ alignSelf: "flex-start" }}>Tambah Kelas</button>
                        </form>
                        )}

                        <div className="card table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Nama</th>
                                        <th>Status</th>
                                        {canEdit && <th>Aksi</th>}
                                    </tr>
                                </thead>
                                <tbody>
                                    {kelasList.map((k) => (
                                        <tr key={k.id}>
                                            <td><strong>{k.kode}</strong></td>
                                            <td>{k.nama}</td>
                                            <td>
                                                <span className={`badge ${k.aktif ? "badge-ok" : "badge-gray"}`}>
                                                    {k.aktif ? "Aktif" : "Nonaktif"}
                                                </span>
                                            </td>
                                            {canEdit && (
                                                <td>
                                                    <button
                                                        type="button"
                                                        className="btn btn-outline btn-sm"
                                                        onClick={() => router.post(`/admin/keuangan/kelas/${k.id}/toggle`, {}, { preserveScroll: true })}
                                                    >
                                                        {k.aktif ? "Nonaktifkan" : "Aktifkan"}
                                                    </button>
                                                </td>
                                            )}
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </div>
                )}
            </div>
        </AdminLayout>
    );
}
