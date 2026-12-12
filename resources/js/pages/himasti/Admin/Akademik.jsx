import React, { useState } from "react";
import { router, useForm, usePage } from "@inertiajs/react";
import AdminLayout from "../../../himasti/layouts/AdminLayout";
import { generalStatusBadge } from "../../../himasti/lib/format";

export default function Akademik({ tab = "bank-soal", bankSoals = [], agendas = [] }) {
    const { currentPengurus } = usePage().props;
    const canEdit = (currentPengurus?.editable_modules || []).includes("akademik");
    const [activeTab, setActiveTab] = useState(tab === "kalender" ? "kalender" : "bank-soal");

    const [showModal, setShowModal] = useState(false);
    const [editingItem, setEditingItem] = useState(null);
    const [rejectTarget, setRejectTarget] = useState(null);
    const [rejectReason, setRejectReason] = useState("");

    const uploadForm = useForm({
        mata_kuliah: "",
        semester: "1",
        tahun: String(new Date().getFullYear()),
        file: null,
    });

    const modalForm = useForm({
        mata_kuliah: "",
        semester: "1",
        tahun: String(new Date().getFullYear()),
        status: "Disetujui",
        alasan_tolak: "",
        file: null,
    });

    const calForm = useForm({
        judul: "",
        jenis: "",
        tanggal_mulai: "",
        tanggal_selesai: "",
        keterangan: "",
    });

    const openCreateModal = () => {
        if (!canEdit) return;
        setEditingItem(null);
        modalForm.setData({
            mata_kuliah: "",
            semester: "1",
            tahun: String(new Date().getFullYear()),
            status: "Disetujui",
            alasan_tolak: "",
            file: null,
        });
        setShowModal(true);
    };

    const openEditModal = (b) => {
        if (!canEdit) return;
        setEditingItem(b);
        modalForm.setData({
            mata_kuliah: b.mata_kuliah || "",
            semester: String(b.semester || 1),
            tahun: String(b.tahun || new Date().getFullYear()),
            status: b.status || "Menunggu Persetujuan",
            alasan_tolak: b.alasan_tolak || "",
            file: null,
        });
        setShowModal(true);
    };

    const submitModal = (e) => {
        e.preventDefault();
        const url = editingItem
            ? `/admin/akademik/bank-soal/${editingItem.id}`
            : "/admin/akademik/bank-soal";
        modalForm.post(url, {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => {
                setShowModal(false);
                setEditingItem(null);
                modalForm.reset("mata_kuliah", "alasan_tolak", "file");
            },
        });
    };

    const submitInlineUpload = (e) => {
        e.preventDefault();
        uploadForm.post("/admin/akademik/bank-soal", {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => uploadForm.reset("mata_kuliah", "file"),
        });
    };

    const submitReject = (e) => {
        e.preventDefault();
        if (!rejectTarget) return;
        router.post(
            `/admin/akademik/bank-soal/${rejectTarget.id}/moderasi`,
            { keputusan: "Ditolak", alasan_tolak: rejectReason },
            {
                preserveScroll: true,
                onSuccess: () => {
                    setRejectTarget(null);
                    setRejectReason("");
                },
            }
        );
    };

    return (
        <AdminLayout title="Akademik" pageTitle="Akademik">
            <div className="stack" style={{ gap: "20px" }}>
                <div className="adm-akd-toolbar">
                    <p className="muted" style={{ fontSize: "13.5px" }}>
                        Bank soal dan informasi kalender akademik
                    </p>
                    <div className="adm-akd-toolbar-actions">
                        <a href="/admin/akademik/bank-soal/export" className="btn btn-outline btn-sm">
                            Ekspor CSV
                        </a>
                        {canEdit && (
                            <button
                                type="button"
                                className="btn btn-primary btn-sm"
                                style={{ background: "#0F1B4C" }}
                                onClick={openCreateModal}
                            >
                                + Tambah materi
                            </button>
                        )}
                    </div>
                </div>

                <div className="adm-akd-tabs-card">
                    <button
                        type="button"
                        className={`adm-rapat-tab ${activeTab === "bank-soal" ? "active" : ""}`}
                        onClick={() => setActiveTab("bank-soal")}
                    >
                        Bank Soal ({bankSoals.length})
                    </button>
                    <button
                        type="button"
                        className={`adm-rapat-tab ${activeTab === "kalender" ? "active" : ""}`}
                        onClick={() => setActiveTab("kalender")}
                    >
                        Kalender Akademik ({agendas.length})
                    </button>
                </div>

                {activeTab === "bank-soal" && (
                    <div className="stack" style={{ gap: "20px" }}>
                        <section className="adm-card" style={{ padding: "12px 20px" }}>
                            <div style={{ overflowX: "auto" }}>
                                <table className="adm-table">
                                    <thead>
                                        <tr>
                                            <th>KODE</th>
                                            <th>MATA KULIAH</th>
                                            <th>SEMESTER</th>
                                            <th>TAHUN</th>
                                            <th>PENGUNGGAH</th>
                                            <th>TANGGAL</th>
                                            <th>BERKAS</th>
                                            <th>STATUS</th>
                                            {canEdit && <th>AKSI</th>}
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {bankSoals.length === 0 ? (
                                            <tr>
                                                <td
                                                    colSpan={canEdit ? 9 : 8}
                                                    style={{ textAlign: "center", color: "#64748B", padding: "24px" }}
                                                >
                                                    Belum ada data bank soal.
                                                </td>
                                            </tr>
                                        ) : (
                                            bankSoals.map((b) => (
                                                <tr key={b.id}>
                                                    <td className="muted" style={{ fontWeight: 700 }}>{b.kode}</td>
                                                    <td className="adm-td-strong">{b.mata_kuliah}</td>
                                                    <td>Semester {b.semester}</td>
                                                    <td>{b.tahun}</td>
                                                    <td>{b.pengunggah}</td>
                                                    <td>{b.tanggal}</td>
                                                    <td>
                                                        <a href={b.download_url} className="adm-link-btn">
                                                            Unduh PDF
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <span className={`badge ${generalStatusBadge(b.status)}`}>
                                                            {b.status}
                                                        </span>
                                                        {b.alasan_tolak && (
                                                            <div className="muted text-sm" style={{ marginTop: "4px", color: "#B42318" }}>
                                                                {b.alasan_tolak}
                                                            </div>
                                                        )}
                                                    </td>
                                                    {canEdit && (
                                                        <td>
                                                            <div className="row" style={{ gap: "10px", flexWrap: "wrap" }}>
                                                                {b.status === "Menunggu Persetujuan" && (
                                                                    <>
                                                                        <button
                                                                            type="button"
                                                                            className="adm-link-btn"
                                                                            style={{ color: "#15803D" }}
                                                                            onClick={() =>
                                                                                router.post(
                                                                                    `/admin/akademik/bank-soal/${b.id}/moderasi`,
                                                                                    { keputusan: "Disetujui" },
                                                                                    { preserveScroll: true }
                                                                                )
                                                                            }
                                                                        >
                                                                            Setujui
                                                                        </button>
                                                                        <button
                                                                            type="button"
                                                                            className="adm-link-danger"
                                                                            onClick={() => {
                                                                                setRejectTarget(b);
                                                                                setRejectReason("");
                                                                            }}
                                                                        >
                                                                            Tolak
                                                                        </button>
                                                                    </>
                                                                )}
                                                                <button
                                                                    type="button"
                                                                    className="adm-link-btn"
                                                                    onClick={() => openEditModal(b)}
                                                                >
                                                                    Edit
                                                                </button>
                                                                <button
                                                                    type="button"
                                                                    className="adm-link-danger"
                                                                    onClick={() =>
                                                                        confirm(`Hapus bank soal "${b.mata_kuliah}" (${b.tahun})?`) &&
                                                                        router.delete(`/admin/akademik/bank-soal/${b.id}`, {
                                                                            preserveScroll: true,
                                                                        })
                                                                    }
                                                                >
                                                                    Hapus
                                                                </button>
                                                            </div>
                                                        </td>
                                                    )}
                                                </tr>
                                            ))
                                        )}
                                    </tbody>
                                </table>
                            </div>
                        </section>

                        {canEdit && (
                            <form
                                onSubmit={submitInlineUpload}
                                className="adm-card stack"
                                style={{ maxWidth: "560px", gap: "14px" }}
                            >
                                <h2 style={{ fontSize: "19px", fontWeight: 900, color: "#0F1B4C" }}>
                                    Kontribusi Unggah Bank Soal (PDF)
                                </h2>
                                <div className="field">
                                    <label>Mata Kuliah</label>
                                    <input
                                        type="text"
                                        required
                                        value={uploadForm.data.mata_kuliah}
                                        onChange={(e) => uploadForm.setData("mata_kuliah", e.target.value)}
                                    />
                                </div>
                                <div className="grid-2">
                                    <div className="field">
                                        <label>Semester</label>
                                        <select
                                            value={uploadForm.data.semester}
                                            onChange={(e) => uploadForm.setData("semester", e.target.value)}
                                        >
                                            {[1, 2, 3, 4, 5, 6, 7, 8].map((s) => (
                                                <option key={s} value={s}>Semester {s}</option>
                                            ))}
                                        </select>
                                    </div>
                                    <div className="field">
                                        <label>Tahun</label>
                                        <input
                                            type="number"
                                            min="2015"
                                            max="2030"
                                            required
                                            value={uploadForm.data.tahun}
                                            onChange={(e) => uploadForm.setData("tahun", e.target.value)}
                                        />
                                    </div>
                                </div>
                                <div className="field">
                                    <label>Berkas PDF (Maks. 10 MB)</label>
                                    <input
                                        type="file"
                                        required
                                        accept=".pdf"
                                        onChange={(e) => uploadForm.setData("file", e.target.files[0])}
                                    />
                                </div>
                                <button
                                    type="submit"
                                    className="btn btn-primary btn-sm"
                                    disabled={uploadForm.processing}
                                    style={{ alignSelf: "flex-start" }}
                                >
                                    {uploadForm.processing ? "Mengunggah..." : "Unggah Bank Soal"}
                                </button>
                            </form>
                        )}
                    </div>
                )}

                {activeTab === "kalender" && (
                    <div className="stack" style={{ gap: "24px" }}>
                        {canEdit && (
                            <form
                                onSubmit={(e) => {
                                    e.preventDefault();
                                    calForm.post("/admin/akademik/kalender", {
                                        onSuccess: () => calForm.reset("judul", "jenis", "tanggal_mulai", "tanggal_selesai", "keterangan"),
                                    });
                                }}
                                className="card stack"
                            >
                                <h2>Tambah Agenda Kalender Akademik</h2>
                                <div className="grid-4">
                                    <div className="field">
                                        <label>Judul Agenda</label>
                                        <input type="text" required value={calForm.data.judul} onChange={(e) => calForm.setData("judul", e.target.value)} />
                                    </div>
                                    <div className="field">
                                        <label>Jenis</label>
                                        <input
                                            type="text"
                                            required
                                            maxLength={50}
                                            placeholder="Contoh: Akademik, Ujian, Libur..."
                                            value={calForm.data.jenis}
                                            onChange={(e) => calForm.setData("jenis", e.target.value)}
                                        />
                                    </div>
                                    <div className="field">
                                        <label>Tanggal Mulai</label>
                                        <input type="date" required value={calForm.data.tanggal_mulai} onChange={(e) => calForm.setData("tanggal_mulai", e.target.value)} />
                                    </div>
                                    <div className="field">
                                        <label>Tanggal Selesai</label>
                                        <input type="date" required value={calForm.data.tanggal_selesai} onChange={(e) => calForm.setData("tanggal_selesai", e.target.value)} />
                                    </div>
                                </div>
                                <div className="field">
                                    <label>Keterangan</label>
                                    <input type="text" value={calForm.data.keterangan} onChange={(e) => calForm.setData("keterangan", e.target.value)} />
                                </div>
                                <button type="submit" className="btn btn-primary btn-sm" style={{ alignSelf: "flex-start" }}>Tambah Agenda</button>
                            </form>
                        )}

                        <div className="card table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Agenda</th>
                                        <th>Jenis</th>
                                        <th>Jadwal</th>
                                        {canEdit && <th>Aksi</th>}
                                    </tr>
                                </thead>
                                <tbody>
                                    {agendas.map((a) => (
                                        <tr key={a.id}>
                                            <td><strong>{a.judul}</strong></td>
                                            <td><span className="badge badge-info">{a.jenis}</span></td>
                                            <td className="muted">{a.tanggal_mulai} – {a.tanggal_selesai}</td>
                                            {canEdit && (
                                                <td>
                                                    <button
                                                        type="button"
                                                        className="btn btn-danger btn-sm"
                                                        onClick={() => confirm(`Hapus agenda "${a.judul}"?`) && router.delete(`/admin/akademik/kalender/${a.id}`)}
                                                    >
                                                        Hapus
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

                {canEdit && showModal && (
                    <div className="adm-modal-backdrop" role="dialog" aria-modal="true" onClick={() => setShowModal(false)}>
                        <div className="adm-modal-card stack" style={{ gap: "16px" }} onClick={(e) => e.stopPropagation()}>
                            <div className="row-between">
                                <h3 style={{ fontSize: "18px", fontWeight: 800, color: "#0F1B4C" }}>
                                    {editingItem ? `Edit Bank Soal (${editingItem.kode})` : "Tambah Bank Soal"}
                                </h3>
                                <button type="button" className="btn btn-outline btn-sm" onClick={() => setShowModal(false)}>
                                    Tutup
                                </button>
                            </div>
                            <form onSubmit={submitModal} className="stack" style={{ gap: "14px" }}>
                                <div className="field">
                                    <label>Mata Kuliah *</label>
                                    <input
                                        type="text"
                                        required
                                        value={modalForm.data.mata_kuliah}
                                        onChange={(e) => modalForm.setData("mata_kuliah", e.target.value)}
                                    />
                                </div>
                                <div className="grid-3">
                                    <div className="field">
                                        <label>Semester *</label>
                                        <select
                                            value={modalForm.data.semester}
                                            onChange={(e) => modalForm.setData("semester", e.target.value)}
                                        >
                                            {[1, 2, 3, 4, 5, 6, 7, 8].map((s) => (
                                                <option key={s} value={s}>Semester {s}</option>
                                            ))}
                                        </select>
                                    </div>
                                    <div className="field">
                                        <label>Tahun *</label>
                                        <input
                                            type="number"
                                            min="2015"
                                            max="2030"
                                            required
                                            value={modalForm.data.tahun}
                                            onChange={(e) => modalForm.setData("tahun", e.target.value)}
                                        />
                                    </div>
                                    <div className="field">
                                        <label>Status *</label>
                                        <select
                                            value={modalForm.data.status}
                                            onChange={(e) => modalForm.setData("status", e.target.value)}
                                        >
                                            <option value="Disetujui">Disetujui</option>
                                            <option value="Menunggu Persetujuan">Menunggu Persetujuan</option>
                                            <option value="Ditolak">Ditolak</option>
                                        </select>
                                    </div>
                                </div>
                                {modalForm.data.status === "Ditolak" && (
                                    <div className="field">
                                        <label>Alasan Penolakan *</label>
                                        <input
                                            type="text"
                                            required
                                            value={modalForm.data.alasan_tolak}
                                            onChange={(e) => modalForm.setData("alasan_tolak", e.target.value)}
                                        />
                                    </div>
                                )}
                                <div className="field">
                                    <label>
                                        Berkas PDF (Maks. 10 MB){editingItem ? " — opsional jika tidak diganti" : " *"}
                                    </label>
                                    <input
                                        type="file"
                                        required={!editingItem}
                                        accept=".pdf"
                                        onChange={(e) => modalForm.setData("file", e.target.files[0])}
                                    />
                                </div>
                                <div className="row" style={{ justifyContent: "flex-end", gap: "10px" }}>
                                    <button type="button" className="btn btn-outline btn-sm" onClick={() => setShowModal(false)}>
                                        Batal
                                    </button>
                                    <button type="submit" className="btn btn-primary btn-sm" disabled={modalForm.processing}>
                                        {modalForm.processing ? "Menyimpan..." : "Simpan"}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                )}

                {canEdit && rejectTarget && (
                    <div className="adm-modal-backdrop" role="dialog" aria-modal="true" onClick={() => setRejectTarget(null)}>
                        <div className="adm-modal-card stack" style={{ gap: "14px" }} onClick={(e) => e.stopPropagation()}>
                            <h3 style={{ fontSize: "18px", fontWeight: 800, color: "#0F1B4C" }}>
                                Tolak Bank Soal: {rejectTarget.mata_kuliah}
                            </h3>
                            <form onSubmit={submitReject} className="stack" style={{ gap: "14px" }}>
                                <div className="field">
                                    <label>Alasan Penolakan *</label>
                                    <input
                                        type="text"
                                        required
                                        placeholder="Contoh: Berkas tidak terbaca atau salah mata kuliah"
                                        value={rejectReason}
                                        onChange={(e) => setRejectReason(e.target.value)}
                                    />
                                </div>
                                <div className="row" style={{ justifyContent: "flex-end", gap: "10px" }}>
                                    <button type="button" className="btn btn-outline btn-sm" onClick={() => setRejectTarget(null)}>
                                        Batal
                                    </button>
                                    <button type="submit" className="btn btn-danger btn-sm">
                                        Tolak Bank Soal
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                )}
            </div>
        </AdminLayout>
    );
}
