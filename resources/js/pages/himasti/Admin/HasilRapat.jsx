import React, { useState } from "react";
import { router, useForm } from "@inertiajs/react";
import AdminLayout from "../../../himasti/layouts/AdminLayout";
import { generalStatusBadge } from "../../../himasti/lib/format";

export default function HasilRapat({
    canEdit = false,
    summary = { total: 0, menunggu_notulen: 0 },
    rapats = { data: [], current_page: 1, last_page: 1, total: 0, from: 0, to: 0 },
    divisiList = [],
    filters = { q: "", divisi_id: "", status: "" },
}) {
    const [showForm, setShowForm] = useState(false);
    const [editing, setEditing] = useState(null);
    const [previewRapat, setPreviewRapat] = useState(null);
    const [q, setQ] = useState(filters.q || "");
    const [divisiId, setDivisiId] = useState(filters.divisi_id || "");
    const [statusFilter, setStatusFilter] = useState(filters.status || "");

    const form = useForm({
        judul: "",
        jenis: "",
        tanggal: "",
        divisi_id: "",
        jumlah_peserta: "",
        status: "Final",
        ringkasan: "",
    });

    const applyFilter = (overrides = {}) => {
        router.get(
            "/admin/hasil-rapat",
            {
                q: (overrides.q !== undefined ? overrides.q : q) || undefined,
                divisi_id: (overrides.divisi_id !== undefined ? overrides.divisi_id : divisiId) || undefined,
                status: (overrides.status !== undefined ? overrides.status : statusFilter) || undefined,
                page: overrides.page || undefined,
            },
            { preserveState: true, preserveScroll: true }
        );
    };

    const openCreate = () => {
        if (!canEdit) return;
        setEditing(null);
        form.setData({
            judul: "",
            jenis: "",
            tanggal: "",
            divisi_id: "",
            jumlah_peserta: "",
            status: "Final",
            ringkasan: "",
        });
        setShowForm(true);
    };

    const openEdit = (r) => {
        if (!canEdit) return;
        setEditing(r);
        form.setData({
            judul: r.judul || "",
            jenis: r.jenis || "",
            tanggal: r.tanggal || "",
            divisi_id: r.divisi_id ? String(r.divisi_id) : "",
            jumlah_peserta: r.jumlah_peserta ? String(r.jumlah_peserta) : "",
            status: r.status || "Final",
            ringkasan: r.ringkasan || "",
        });
        setShowForm(true);
    };

    const submitForm = (e) => {
        e.preventDefault();
        const url = editing ? `/admin/hasil-rapat/${editing.id}` : "/admin/hasil-rapat";
        form.post(url, {
            onSuccess: () => {
                setShowForm(false);
                setEditing(null);
                form.reset();
            },
        });
    };

    const rows = rapats?.data || [];
    const currentPage = rapats?.current_page || 1;
    const lastPage = rapats?.last_page || 1;

    return (
        <AdminLayout
            title="Hasil Rapat"
            pageTitle="Hasil Rapat"
        >
            <div className="stack" style={{ gap: "20px" }}>
                {canEdit && showForm ? (
                    <section className="adm-card stack" style={{ gap: "18px" }}>
                        <div className="row-between">
                            <h2 style={{ fontSize: "20px", fontWeight: 800, color: "#0F1B4C" }}>
                                {editing ? "Edit Hasil Rapat" : "Unggah Hasil Rapat"}
                            </h2>
                            <span className="muted text-sm">Hanya BPH dan admin yang dapat mengunggah</span>
                        </div>

                        <form onSubmit={submitForm} className="stack" style={{ gap: "16px" }}>
                            <div className="adm-rapat-fieldset">
                                <div className="adm-rapat-legend">Data Rapat</div>

                                <div className="grid-3">
                                    <div className="field">
                                        <label>Judul rapat *</label>
                                        <input
                                            type="text"
                                            required
                                            placeholder="Rapat pleno I"
                                            value={form.data.judul}
                                            onChange={(e) => form.setData("judul", e.target.value)}
                                        />
                                    </div>
                                    <div className="field">
                                        <label>Jenis rapat *</label>
                                        <input
                                            type="text"
                                            required
                                            maxLength={60}
                                            placeholder="Contoh: Pleno, BPH, Divisi, Proker..."
                                            value={form.data.jenis}
                                            onChange={(e) => form.setData("jenis", e.target.value)}
                                        />
                                    </div>
                                    <div className="field">
                                        <label>Tanggal rapat</label>
                                        <input
                                            type="date"
                                            value={form.data.tanggal}
                                            onChange={(e) => form.setData("tanggal", e.target.value)}
                                        />
                                    </div>
                                </div>

                                <div className="grid-3">
                                    <div className="field">
                                        <label>Divisi (opsional)</label>
                                        <select
                                            value={form.data.divisi_id}
                                            onChange={(e) => form.setData("divisi_id", e.target.value)}
                                        >
                                            <option value="">Umum / BPH</option>
                                            {divisiList.map((d) => (
                                                <option key={d.id} value={d.id}>{d.nama}</option>
                                            ))}
                                        </select>
                                    </div>
                                    <div className="field">
                                        <label>Jumlah peserta</label>
                                        <input
                                            type="number"
                                            min="0"
                                            placeholder="0"
                                            value={form.data.jumlah_peserta}
                                            onChange={(e) => form.setData("jumlah_peserta", e.target.value)}
                                        />
                                    </div>
                                    <div className="field">
                                        <label>Status</label>
                                        <select
                                            value={form.data.status}
                                            onChange={(e) => form.setData("status", e.target.value)}
                                        >
                                            <option value="Final">Final</option>
                                            <option value="Draf">Draf</option>
                                            <option value="Arsip">Arsip</option>
                                        </select>
                                    </div>
                                </div>

                                <div className="field">
                                    <label>Ringkasan keputusan dan tindak lanjut</label>
                                    <textarea
                                        rows={5}
                                        value={form.data.ringkasan}
                                        onChange={(e) => form.setData("ringkasan", e.target.value)}
                                    />
                                </div>
                            </div>

                            <div className="row" style={{ justifyContent: "flex-end", gap: "10px" }}>
                                <button
                                    type="button"
                                    className="btn btn-outline btn-sm"
                                    onClick={() => {
                                        setShowForm(false);
                                        setEditing(null);
                                    }}
                                >
                                    Batal
                                </button>
                                <button
                                    type="submit"
                                    className="btn btn-primary btn-sm"
                                    disabled={form.processing}
                                >
                                    {form.processing ? "Menyimpan..." : "Simpan"}
                                </button>
                            </div>
                        </form>
                    </section>
                ) : (
                    <>
                        <div className="row-between" style={{ alignItems: "center", gap: "12px" }}>
                            <p className="muted" style={{ fontSize: "13.5px" }}>
                                Notulensi dan keputusan rapat. Tidak tampil di website publik; dosen dapat melihat (hanya baca).
                            </p>
                            {canEdit && (
                                <button type="button" className="btn btn-outline btn-sm" onClick={openCreate}>
                                    + Unggah hasil rapat
                                </button>
                            )}
                        </div>

                        <div className="adm-rapat-kpi-row">
                            <div className="adm-kpi-card" style={{ minWidth: "180px" }}>
                                <span className="adm-kpi-label">Total rapat</span>
                                <span className="adm-kpi-value">{summary.total ?? 0}</span>
                            </div>
                            <div className="adm-kpi-card" style={{ minWidth: "180px" }}>
                                <span className="adm-kpi-label">Menunggu notulen</span>
                                <span className="adm-kpi-value">{summary.menunggu_notulen ?? 0}</span>
                            </div>
                        </div>

                        <section className="adm-card stack" style={{ gap: "16px" }}>
                            <form
                                onSubmit={(e) => {
                                    e.preventDefault();
                                    applyFilter({ page: 1 });
                                }}
                                className="adm-rapat-filters"
                            >
                                <input
                                    type="search"
                                    className="adm-rapat-search"
                                    placeholder="Cari judul rapat"
                                    value={q}
                                    onChange={(e) => setQ(e.target.value)}
                                />
                                <select
                                    value={divisiId}
                                    onChange={(e) => {
                                        setDivisiId(e.target.value);
                                        applyFilter({ divisi_id: e.target.value, page: 1 });
                                    }}
                                >
                                    <option value="">Semua divisi</option>
                                    {divisiList.map((d) => (
                                        <option key={d.id} value={d.id}>{d.nama}</option>
                                    ))}
                                </select>
                                <select
                                    value={statusFilter}
                                    onChange={(e) => {
                                        setStatusFilter(e.target.value);
                                        applyFilter({ status: e.target.value, page: 1 });
                                    }}
                                >
                                    <option value="">Semua status</option>
                                    <option value="Final">Final</option>
                                    <option value="Draf">Draf</option>
                                    <option value="Arsip">Arsip</option>
                                </select>
                            </form>

                            <div style={{ overflowX: "auto" }}>
                                <table className="adm-table">
                                    <thead>
                                        <tr>
                                            <th>JUDUL RAPAT</th>
                                            <th>JENIS</th>
                                            <th>TANGGAL</th>
                                            <th>PESERTA</th>
                                            <th>NOTULEN</th>
                                            <th>DIUNGGAH OLEH</th>
                                            <th>STATUS</th>
                                            {canEdit && <th></th>}
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {rows.length === 0 ? (
                                            <tr>
                                                <td colSpan={canEdit ? 8 : 7} style={{ textAlign: "center", color: "#64748B", padding: "24px" }}>
                                                    Belum ada data hasil rapat.
                                                </td>
                                            </tr>
                                        ) : (
                                            rows.map((r) => (
                                                <tr key={r.id}>
                                                    <td className="adm-td-strong">{r.judul}</td>
                                                    <td>{r.jenis}</td>
                                                    <td>{r.tanggal_fmt}</td>
                                                    <td>{r.jumlah_peserta > 0 ? `${r.jumlah_peserta} orang` : "—"}</td>
                                                    <td>
                                                        {r.ringkasan ? (
                                                            <button
                                                                type="button"
                                                                className="adm-link-btn"
                                                                onClick={() => setPreviewRapat(r)}
                                                            >
                                                                lihat
                                                            </button>
                                                        ) : (
                                                            <span>—</span>
                                                        )}
                                                    </td>
                                                    <td>{r.diunggah_oleh}</td>
                                                    <td>
                                                        <span className={`badge ${r.status === "Final" ? "badge-ok" : generalStatusBadge(r.status)}`}>
                                                            {r.status}
                                                        </span>
                                                    </td>
                                                    {canEdit && (
                                                        <td>
                                                            <button
                                                                type="button"
                                                                className="adm-link-btn"
                                                                onClick={() => openEdit(r)}
                                                            >
                                                                Edit
                                                            </button>
                                                        </td>
                                                    )}
                                                </tr>
                                            ))
                                        )}
                                    </tbody>
                                </table>
                            </div>

                            <div className="adm-rapat-footer">
                                <span className="muted text-sm">
                                    Menampilkan {rapats.from || 0}&ndash;{rapats.to || 0} dari {rapats.total || 0} rapat
                                </span>
                                {lastPage > 1 && (
                                    <div className="adm-rapat-pages">
                                        <button
                                            type="button"
                                            className="adm-page-btn"
                                            disabled={currentPage <= 1}
                                            onClick={() => applyFilter({ page: currentPage - 1 })}
                                        >
                                            &lsaquo;
                                        </button>
                                        {Array.from({ length: lastPage }, (_, i) => i + 1).map((pg) => (
                                            <button
                                                key={pg}
                                                type="button"
                                                className={`adm-page-btn ${pg === currentPage ? "active" : ""}`}
                                                onClick={() => applyFilter({ page: pg })}
                                            >
                                                {pg}
                                            </button>
                                        ))}
                                        <button
                                            type="button"
                                            className="adm-page-btn"
                                            disabled={currentPage >= lastPage}
                                            onClick={() => applyFilter({ page: currentPage + 1 })}
                                        >
                                            &rsaquo;
                                        </button>
                                    </div>
                                )}
                            </div>
                        </section>
                    </>
                )}

                {previewRapat && (
                    <div className="adm-modal-backdrop" role="dialog" aria-modal="true" onClick={() => setPreviewRapat(null)}>
                        <div className="adm-modal-card stack" onClick={(e) => e.stopPropagation()}>
                            <div className="row-between">
                                <div>
                                    <span className="badge badge-info">{previewRapat.jenis}</span>
                                    <h3 style={{ marginTop: "6px", color: "#0F1B4C" }}>{previewRapat.judul}</h3>
                                    <div className="muted text-sm">
                                        {previewRapat.tanggal_fmt} &middot; {previewRapat.divisi_nama} &middot; Diunggah oleh {previewRapat.diunggah_oleh}
                                    </div>
                                </div>
                                <button type="button" className="btn btn-outline btn-sm" onClick={() => setPreviewRapat(null)}>
                                    Tutup
                                </button>
                            </div>
                            <div style={{ whiteSpace: "pre-line", color: "#334155", lineHeight: 1.65, paddingTop: "8px", borderTop: "1px solid var(--line)" }}>
                                {previewRapat.ringkasan}
                            </div>
                        </div>
                    </div>
                )}
            </div>
        </AdminLayout>
    );
}
