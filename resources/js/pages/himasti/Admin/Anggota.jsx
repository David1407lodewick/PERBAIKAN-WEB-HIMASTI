import React, { useState } from "react";
import { router, useForm, usePage } from "@inertiajs/react";
import AdminLayout from "../../../himasti/layouts/AdminLayout";
import { anggotaStatusBadge } from "../../../himasti/lib/format";

export default function Anggota({
    anggotas = [],
    kelasList = [],
    statusOptions = ["Aktif", "Tidak Aktif", "Alumni"],
    ringkasan = {},
    filters = {},
    sdiSync = {},
}) {
    const { currentPengurus } = usePage().props;
    const canEdit = (currentPengurus?.editable_modules || []).includes("anggota");
    const [statusFilter, setStatusFilter] = useState(filters.status || "");
    const [kelasFilter, setKelasFilter] = useState(filters.kelas_id || "");
    const [q, setQ] = useState(filters.q || "");
    const [selectedIds, setSelectedIds] = useState([]);
    const [bulkStatus, setBulkStatus] = useState("Alumni");
    const [editing, setEditing] = useState(null);

    const syncForm = useForm({
        angkatan: "",
        include_alumni: true,
    });

    const addForm = useForm({
        nim: "",
        nama: "",
        angkatan: String(new Date().getFullYear()),
        kelas_id: "",
        email: "",
        no_hp: "",
        status: "Aktif",
        foto: null,
    });

    const editForm = useForm({
        nama: "",
        angkatan: "",
        kelas_id: "",
        status: "Aktif",
        no_hp: "",
        foto: null,
    });

    const startEdit = (a) => {
        setEditing(a);
        editForm.setData({
            nama: a.nama,
            angkatan: String(a.angkatan),
            kelas_id: a.kelas_id ? String(a.kelas_id) : "",
            status: a.status,
            no_hp: a.no_hp || "",
            foto: null,
        });
    };

    const submitEdit = (e) => {
        e.preventDefault();
        editForm.post(`/admin/anggota/${editing.id}`, {
            forceFormData: true,
            onSuccess: () => setEditing(null),
        });
    };

    const applyFilter = (e) => {
        e.preventDefault();
        router.get("/admin/anggota", {
            status: statusFilter || undefined,
            kelas_id: kelasFilter || undefined,
            q: q || undefined,
        }, { preserveState: true });
    };

    const toggleSelect = (id) => {
        setSelectedIds((prev) => (prev.includes(id) ? prev.filter((x) => x !== id) : [...prev, id]));
    };

    const toggleAll = (checked) => {
        setSelectedIds(checked ? anggotas.map((a) => a.id) : []);
    };

    const submitBulk = (e) => {
        e.preventDefault();
        if (selectedIds.length === 0) return;
        router.post("/admin/anggota/bulk-status", { anggota_ids: selectedIds, status: bulkStatus }, {
            onSuccess: () => setSelectedIds([]),
        });
    };

    const submitSync = (e) => {
        e.preventDefault();
        syncForm.post("/admin/anggota/sync-sdi");
    };

    const connectSdiHref = () => {
        const params = new URLSearchParams();
        if (String(syncForm.data.angkatan || "").trim() !== "") {
            params.set("angkatan", String(syncForm.data.angkatan).trim());
        }
        params.set("include_alumni", syncForm.data.include_alumni ? "1" : "0");
        const qs = params.toString();
        return `/admin/anggota/connect-sdi${qs ? `?${qs}` : ""}`;
    };

    return (
        <AdminLayout title="Data & Status Anggota" pageTitle="Kelola Data & Status Anggota HIMASTI">
            <div className="stack" style={{ gap: "24px" }}>
                <div className="kpi-grid">
                    <div className="kpi-card">
                        <span className="kpi-label">Total Anggota</span>
                        <span className="kpi-value">{ringkasan.total ?? 0}</span>
                    </div>
                    <div className="kpi-card">
                        <span className="kpi-label">Aktif</span>
                        <span className="kpi-value" style={{ color: "#15803D" }}>{ringkasan.Aktif ?? 0}</span>
                    </div>
                    <div className="kpi-card">
                        <span className="kpi-label">Tidak Aktif</span>
                        <span className="kpi-value" style={{ color: "#475569" }}>{ringkasan["Tidak Aktif"] ?? 0}</span>
                    </div>
                    <div className="kpi-card">
                        <span className="kpi-label">Alumni</span>
                        <span className="kpi-value" style={{ color: "#2F5B96" }}>{ringkasan.Alumni ?? 0}</span>
                    </div>
                </div>

                {canEdit && (sdiSync.oidcEnabled || sdiSync.hasToken) && (
                    <form onSubmit={submitSync} className="card stack">
                        <div className="row-between" style={{ gap: "12px", flexWrap: "wrap" }}>
                            <div>
                                <h2>Sinkronisasi Anggota HIMASTI dari SDI / CIS</h2>
                                <p className="muted text-sm" style={{ marginTop: "4px" }}>
                                    Menarik data Mahasiswa &amp; Alumni khusus S1 Informatika (NIM <code>11S...</code> / username{" "}
                                    <code>ifs...</code>). Status <strong>Aktif</strong> &amp; <strong>Alumni</strong> dipetakan otomatis,
                                    sedangkan status <strong>Tidak Aktif</strong> dan kelas lokal tetap dipertahankan.
                                </p>
                            </div>
                            <span className={`badge ${sdiSync.hasToken ? "badge-success" : "badge-warning"}`}>
                                {sdiSync.hasToken ? "Token SDI Tersedia" : "Belum Terhubung ke SDI"}
                            </span>
                        </div>

                        <div className="grid-3" style={{ alignItems: "end" }}>
                            <div className="field">
                                <label>Filter Angkatan (opsional)</label>
                                <input
                                    type="number"
                                    min="2010"
                                    max="2035"
                                    placeholder="Kosongkan untuk semua angkatan"
                                    value={syncForm.data.angkatan}
                                    onChange={(e) => syncForm.setData("angkatan", e.target.value)}
                                />
                            </div>
                            <div className="field">
                                <label style={{ display: "flex", alignItems: "center", gap: "8px", cursor: "pointer", paddingBottom: "8px" }}>
                                    <input
                                        type="checkbox"
                                        checked={Boolean(syncForm.data.include_alumni)}
                                        onChange={(e) => syncForm.setData("include_alumni", e.target.checked)}
                                    />
                                    <span>Sertakan data Alumni S1 Informatika</span>
                                </label>
                            </div>
                            <div className="row" style={{ gap: "8px", flexWrap: "wrap" }}>
                                {sdiSync.hasToken ? (
                                    <>
                                        <button type="submit" className="btn btn-primary btn-sm" disabled={syncForm.processing}>
                                            {syncForm.processing ? "Menyinkronkan..." : "Sinkronkan dari SDI Sekarang"}
                                        </button>
                                        {sdiSync.oidcEnabled && (
                                            <a href={connectSdiHref()} className="btn btn-outline btn-sm" style={{ textDecoration: "none" }}>
                                                Hubungkan Ulang Akun SDI
                                            </a>
                                        )}
                                    </>
                                ) : (
                                    <a href={connectSdiHref()} className="btn btn-primary btn-sm" style={{ textDecoration: "none" }}>
                                        Hubungkan Akun SDI &amp; Sinkronkan
                                    </a>
                                )}
                            </div>
                        </div>
                    </form>
                )}

                {canEdit && editing && (
                    <form onSubmit={submitEdit} className="card stack" style={{ borderColor: "var(--primary)", background: "var(--accent-soft)" }}>
                        <div className="row-between">
                            <h2>Edit Anggota: {editing.nama} ({editing.nim})</h2>
                            <button type="button" className="btn btn-outline btn-sm" onClick={() => setEditing(null)}>Batal</button>
                        </div>
                        <div className="grid-3">
                            <div className="field">
                                <label>Nama Lengkap</label>
                                <input type="text" required value={editForm.data.nama} onChange={(e) => editForm.setData("nama", e.target.value)} />
                            </div>
                            <div className="field">
                                <label>Angkatan</label>
                                <input type="number" required value={editForm.data.angkatan} onChange={(e) => editForm.setData("angkatan", e.target.value)} />
                            </div>
                            <div className="field">
                                <label>Kelas</label>
                                <select value={editForm.data.kelas_id} onChange={(e) => editForm.setData("kelas_id", e.target.value)}>
                                    <option value="">Tanpa Kelas (Alumni/Umum)</option>
                                    {kelasList.map((k) => (
                                        <option key={k.id} value={k.id}>{k.kode} — {k.nama}</option>
                                    ))}
                                </select>
                            </div>
                        </div>
                        <div className="grid-3">
                            <div className="field">
                                <label>Status Keanggotaan</label>
                                <select value={editForm.data.status} onChange={(e) => editForm.setData("status", e.target.value)}>
                                    {statusOptions.map((s) => <option key={s} value={s}>{s}</option>)}
                                </select>
                            </div>
                            <div className="field">
                                <label>No HP</label>
                                <input type="text" value={editForm.data.no_hp} onChange={(e) => editForm.setData("no_hp", e.target.value)} />
                            </div>
                            <div className="field">
                                <label>Ganti Foto Profil (opsional)</label>
                                <input type="file" accept=".jpg,.jpeg,.png,.webp" onChange={(e) => editForm.setData("foto", e.target.files[0])} />
                            </div>
                        </div>
                        <button type="submit" className="btn btn-primary btn-sm" style={{ alignSelf: "flex-start" }} disabled={editForm.processing}>
                            Simpan Perubahan Anggota
                        </button>
                    </form>
                )}

                {canEdit && (
                <form
                    onSubmit={(e) => {
                        e.preventDefault();
                        addForm.post("/admin/anggota", {
                            forceFormData: true,
                            onSuccess: () => addForm.reset("nim", "nama", "email", "no_hp", "foto"),
                        });
                    }}
                    className="card stack"
                >
                    <h2>Tambah Anggota Baru</h2>
                    <div className="grid-4">
                        <div className="field">
                            <label>NIM</label>
                            <input type="text" required placeholder="Contoh: 11S24099" value={addForm.data.nim} onChange={(e) => addForm.setData("nim", e.target.value)} />
                        </div>
                        <div className="field">
                            <label>Nama Lengkap</label>
                            <input type="text" required value={addForm.data.nama} onChange={(e) => addForm.setData("nama", e.target.value)} />
                        </div>
                        <div className="field">
                            <label>Email SDI</label>
                            <input type="email" required value={addForm.data.email} onChange={(e) => addForm.setData("email", e.target.value)} />
                        </div>
                        <div className="field">
                            <label>Angkatan</label>
                            <input type="number" required value={addForm.data.angkatan} onChange={(e) => addForm.setData("angkatan", e.target.value)} />
                        </div>
                    </div>
                    <div className="grid-4">
                        <div className="field">
                            <label>Kelas</label>
                            <select value={addForm.data.kelas_id} onChange={(e) => addForm.setData("kelas_id", e.target.value)}>
                                <option value="">Pilih Kelas (opsional)</option>
                                {kelasList.map((k) => <option key={k.id} value={k.id}>{k.kode}</option>)}
                            </select>
                        </div>
                        <div className="field">
                            <label>Status</label>
                            <select value={addForm.data.status} onChange={(e) => addForm.setData("status", e.target.value)}>
                                {statusOptions.map((s) => <option key={s} value={s}>{s}</option>)}
                            </select>
                        </div>
                        <div className="field">
                            <label>No HP</label>
                            <input type="text" value={addForm.data.no_hp} onChange={(e) => addForm.setData("no_hp", e.target.value)} />
                        </div>
                        <div className="field">
                            <label>Foto (opsional)</label>
                            <input type="file" accept=".jpg,.jpeg,.png,.webp" onChange={(e) => addForm.setData("foto", e.target.files[0])} />
                        </div>
                    </div>
                    <button type="submit" className="btn btn-primary btn-sm" style={{ alignSelf: "flex-start" }} disabled={addForm.processing}>
                        Tambah Anggota
                    </button>
                </form>
                )}

                <div className="card stack">
                    <form onSubmit={applyFilter} className="grid-4" style={{ alignItems: "end" }}>
                        <div className="field">
                            <label>Cari Nama / NIM</label>
                            <input type="text" placeholder="Ketik nama atau NIM..." value={q} onChange={(e) => setQ(e.target.value)} />
                        </div>
                        <div className="field">
                            <label>Filter Status</label>
                            <select value={statusFilter} onChange={(e) => setStatusFilter(e.target.value)}>
                                <option value="">Semua Status</option>
                                {statusOptions.map((s) => <option key={s} value={s}>{s}</option>)}
                            </select>
                        </div>
                        <div className="field">
                            <label>Filter Kelas</label>
                            <select value={kelasFilter} onChange={(e) => setKelasFilter(e.target.value)}>
                                <option value="">Semua Kelas</option>
                                {kelasList.map((k) => <option key={k.id} value={k.id}>{k.kode}</option>)}
                            </select>
                        </div>
                        <div className="row">
                            <button type="submit" className="btn btn-primary btn-sm">Filter</button>
                            <button
                                type="button"
                                className="btn btn-outline btn-sm"
                                onClick={() => {
                                    setStatusFilter("");
                                    setKelasFilter("");
                                    setQ("");
                                    router.get("/admin/anggota");
                                }}
                            >
                                Reset
                            </button>
                        </div>
                    </form>

                    {canEdit && selectedIds.length > 0 && (
                        <form onSubmit={submitBulk} className="alert alert-info row-between" style={{ marginBottom: 0 }}>
                            <strong>{selectedIds.length} anggota dipilih untuk ubah status massal:</strong>
                            <div className="row">
                                <select
                                    value={bulkStatus}
                                    onChange={(e) => setBulkStatus(e.target.value)}
                                    style={{ padding: "8px 12px", borderRadius: "10px", border: "1.5px solid var(--line)", fontSize: "15px" }}
                                >
                                    {statusOptions.map((s) => <option key={s} value={s}>Ubah ke: {s}</option>)}
                                </select>
                                <button type="submit" className="btn btn-primary btn-sm">Terapkan Massal</button>
                            </div>
                        </form>
                    )}

                    <div className="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    {canEdit && (
                                        <th style={{ width: "42px" }}>
                                            <input
                                                type="checkbox"
                                                checked={anggotas.length > 0 && selectedIds.length === anggotas.length}
                                                onChange={(e) => toggleAll(e.target.checked)}
                                                aria-label="Pilih semua anggota"
                                            />
                                        </th>
                                    )}
                                    <th>NIM &amp; Nama</th>
                                    <th>Kelas / Angkatan</th>
                                    <th>Status</th>
                                    {canEdit && <th>Aksi</th>}
                                </tr>
                            </thead>
                            <tbody>
                                {anggotas.map((a) => (
                                    <tr key={a.id}>
                                        {canEdit && (
                                            <td>
                                                <input
                                                    type="checkbox"
                                                    checked={selectedIds.includes(a.id)}
                                                    onChange={() => toggleSelect(a.id)}
                                                    aria-label={`Pilih ${a.nama}`}
                                                />
                                            </td>
                                        )}
                                        <td>
                                            <strong>{a.nama}</strong>
                                            <div className="muted text-sm">{a.nim} &middot; {a.email}</div>
                                        </td>
                                        <td>
                                            {a.kelas_kode ? <span className="badge badge-info">{a.kelas_kode}</span> : <span className="muted">-</span>}{" "}
                                            <span className="muted text-sm">Angkatan {a.angkatan}</span>
                                        </td>
                                        <td>
                                            <span className={`badge ${anggotaStatusBadge(a.status)}`}>{a.status}</span>
                                        </td>
                                        {canEdit && (
                                            <td>
                                                <button type="button" className="btn btn-outline btn-sm" onClick={() => startEdit(a)}>
                                                    Edit / Ubah Status
                                                </button>
                                            </td>
                                        )}
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </AdminLayout>
    );
}
