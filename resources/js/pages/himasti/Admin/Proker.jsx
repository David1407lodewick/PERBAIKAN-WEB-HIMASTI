import React, { useState } from "react";
import { router, useForm, usePage } from "@inertiajs/react";
import AdminLayout from "../../../himasti/layouts/AdminLayout";
import { MediaImage } from "../../../himasti/components/SharedUI";
import { generalStatusBadge } from "../../../himasti/lib/format";

function ProkerCard({ pk, canReview, canEdit }) {
    const [status, setStatus] = useState(pk.status);
    const [jenisDoc, setJenisDoc] = useState("proposal");
    const [docFile, setDocFile] = useState(null);
    const [statusTinjauan, setStatusTinjauan] = useState("Disetujui");
    const [catatanTinjauan, setCatatanTinjauan] = useState(pk.catatan_tinjauan || "");

    const uploadDoc = (e) => {
        e.preventDefault();
        if (!docFile) return;
        router.post(`/admin/proker/${pk.id}/dokumen`, { jenis: jenisDoc, berkas: docFile }, { forceFormData: true, preserveScroll: true });
    };

    const tinjau = (e) => {
        e.preventDefault();
        router.post(`/admin/proker/${pk.id}/tinjau`, { status_tinjauan: statusTinjauan, catatan_tinjauan: catatanTinjauan }, { preserveScroll: true });
    };

    return (
        <div id={`proker-${pk.id}`} className="card stack" style={{ gap: "16px" }}>
            <div className="row-between" style={{ alignItems: "flex-start" }}>
                <div className="row" style={{ gap: "16px", alignItems: "flex-start" }}>
                    <div style={{ width: "120px", flexShrink: 0 }}>
                        <MediaImage src={pk.image_url} alt={pk.nama} label="Proker" height={90} />
                    </div>
                    <div className="stack" style={{ gap: "6px" }}>
                        <div className="row">
                            <span className="badge badge-info">{pk.divisi_nama}</span>
                            <span className={`badge ${generalStatusBadge(pk.status)}`}>{pk.status}</span>
                            <span className={`badge ${generalStatusBadge(pk.status_tinjauan)}`}>Tinjauan: {pk.status_tinjauan}</span>
                            {pk.lpj_terlambat && (
                                <span className="badge badge-danger">LPJ Terlambat {pk.hari_terlambat} hari</span>
                            )}
                        </div>
                        <h3 style={{ fontSize: "20px" }}>{pk.nama}</h3>
                        <div className="muted text-sm">
                            PJ: {pk.penanggung_jawab} &middot; {pk.tanggal_mulai} s.d. {pk.tanggal_selesai}
                        </div>
                    </div>
                </div>

                {canEdit && (
                    <div className="row">
                        <select
                            value={status}
                            onChange={(e) => setStatus(e.target.value)}
                            style={{ padding: "8px 12px", borderRadius: "10px", border: "1.5px solid var(--line)", fontSize: "14.5px" }}
                        >
                            <option value="Rencana">Rencana</option>
                            <option value="Berjalan">Berjalan</option>
                            <option value="Selesai">Selesai</option>
                            <option value="Batal">Batal</option>
                        </select>
                        <button
                            type="button"
                            className="btn btn-outline btn-sm"
                            onClick={() => router.post(`/admin/proker/${pk.id}/status`, { status }, { preserveScroll: true })}
                        >
                            Ubah Status
                        </button>
                        <label className="btn btn-outline btn-sm" style={{ cursor: "pointer" }}>
                            Ganti Gambar
                            <input
                                type="file"
                                hidden
                                accept=".jpg,.jpeg,.png,.webp"
                                onChange={(e) =>
                                    e.target.files[0] &&
                                    router.post(`/admin/proker/${pk.id}/foto`, { gambar: e.target.files[0] }, { forceFormData: true, preserveScroll: true })
                                }
                            />
                        </label>
                        <button
                            type="button"
                            className="btn btn-danger btn-sm"
                            onClick={() => confirm(`Hapus program kerja "${pk.nama}"?`) && router.delete(`/admin/proker/${pk.id}`)}
                        >
                            Hapus
                        </button>
                    </div>
                )}
            </div>

            {pk.catatan_tinjauan && (
                <div className="alert alert-info" style={{ marginBottom: 0 }}>
                    <strong>Catatan Tinjauan BPH ({pk.peninjau_nama || "BPH"}):</strong> {pk.catatan_tinjauan}
                </div>
            )}

            <div className="grid-2" style={{ paddingTop: "12px", borderTop: "1px solid var(--line)" }}>
                <form onSubmit={uploadDoc} className="stack" style={{ gap: "10px" }}>
                    <strong>Berkas Proposal &amp; LPJ (PDF · Maks 5 MB)</strong>
                    <div className="row">
                        {pk.proposal_url ? (
                            <a href={pk.proposal_url} className="btn btn-outline btn-sm">Unduh Proposal</a>
                        ) : (
                            <span className="badge badge-gray">Proposal belum diunggah</span>
                        )}
                        {pk.lpj_url ? (
                            <a href={pk.lpj_url} className="btn btn-outline btn-sm">Unduh LPJ</a>
                        ) : (
                            <span className="badge badge-warn">LPJ belum diunggah</span>
                        )}
                    </div>
                    {canEdit && (
                        <div className="row">
                            <select value={jenisDoc} onChange={(e) => setJenisDoc(e.target.value)} style={{ padding: "8px 10px", borderRadius: "10px", border: "1.5px solid var(--line)" }}>
                                <option value="proposal">Proposal</option>
                                <option value="lpj">LPJ</option>
                            </select>
                            <input type="file" accept=".pdf" required onChange={(e) => setDocFile(e.target.files[0])} />
                            <button type="submit" className="btn btn-primary btn-sm">Unggah PDF</button>
                        </div>
                    )}
                </form>

                {canEdit && canReview && (
                    <form onSubmit={tinjau} className="stack" style={{ gap: "10px" }}>
                        <strong>Tinjauan BPH</strong>
                        <div className="row">
                            <select value={statusTinjauan} onChange={(e) => setStatusTinjauan(e.target.value)} style={{ padding: "8px 10px", borderRadius: "10px", border: "1.5px solid var(--line)" }}>
                                <option value="Disetujui">Disetujui</option>
                                <option value="Perlu Revisi">Perlu Revisi</option>
                            </select>
                            <input
                                type="text"
                                placeholder="Catatan tinjauan BPH..."
                                value={catatanTinjauan}
                                onChange={(e) => setCatatanTinjauan(e.target.value)}
                                style={{ flex: 1, padding: "8px 12px", borderRadius: "10px", border: "1.5px solid var(--line)" }}
                            />
                            <button type="submit" className="btn btn-primary btn-sm">Simpan Tinjauan</button>
                        </div>
                    </form>
                )}
            </div>
        </div>
    );
}

export default function Proker({ prokers = [], divisiList = [], canReview = false }) {
    const { currentPengurus } = usePage().props;
    const canEdit = (currentPengurus?.editable_modules || []).includes("proker");
    const form = useForm({
        divisi_id: divisiList[0]?.id || "",
        nama: "",
        penanggung_jawab: "",
        deskripsi: "",
        tanggal_mulai: "",
        tanggal_selesai: "",
        status: "Rencana",
        gambar: null,
    });

    const submit = (e) => {
        e.preventDefault();
        form.post("/admin/proker", {
            forceFormData: true,
            onSuccess: () => form.reset("nama", "penanggung_jawab", "deskripsi", "tanggal_mulai", "tanggal_selesai", "gambar"),
        });
    };

    return (
        <AdminLayout title="Program Kerja" pageTitle="Kelola Program Kerja, Proposal & LPJ">
            <div className="stack" style={{ gap: "24px" }}>
                {canEdit && (
                <form onSubmit={submit} className="card stack">
                    <h2>Tambah Program Kerja Baru</h2>
                    <div className="grid-3">
                        <div className="field">
                            <label>Divisi</label>
                            <select required value={form.data.divisi_id} onChange={(e) => form.setData("divisi_id", e.target.value)}>
                                {divisiList.map((d) => <option key={d.id} value={d.id}>{d.nama}</option>)}
                            </select>
                        </div>
                        <div className="field">
                            <label>Nama Program Kerja</label>
                            <input type="text" required value={form.data.nama} onChange={(e) => form.setData("nama", e.target.value)} />
                        </div>
                        <div className="field">
                            <label>Penanggung Jawab</label>
                            <input type="text" required value={form.data.penanggung_jawab} onChange={(e) => form.setData("penanggung_jawab", e.target.value)} />
                        </div>
                    </div>
                    <div className="grid-4">
                        <div className="field">
                            <label>Tanggal Mulai</label>
                            <input type="date" required value={form.data.tanggal_mulai} onChange={(e) => form.setData("tanggal_mulai", e.target.value)} />
                        </div>
                        <div className="field">
                            <label>Tanggal Selesai</label>
                            <input type="date" required value={form.data.tanggal_selesai} onChange={(e) => form.setData("tanggal_selesai", e.target.value)} />
                        </div>
                        <div className="field">
                            <label>Status</label>
                            <select value={form.data.status} onChange={(e) => form.setData("status", e.target.value)}>
                                <option value="Rencana">Rencana</option>
                                <option value="Berjalan">Berjalan</option>
                                <option value="Selesai">Selesai</option>
                                <option value="Batal">Batal</option>
                            </select>
                        </div>
                        <div className="field">
                            <label>Gambar Proker (opsional)</label>
                            <input type="file" accept=".jpg,.jpeg,.png,.webp" onChange={(e) => form.setData("gambar", e.target.files[0])} />
                        </div>
                    </div>
                    <div className="field">
                        <label>Deskripsi</label>
                        <textarea rows={3} value={form.data.deskripsi} onChange={(e) => form.setData("deskripsi", e.target.value)} />
                    </div>
                    <button type="submit" className="btn btn-primary btn-sm" style={{ alignSelf: "flex-start" }} disabled={form.processing}>
                        Simpan Program Kerja
                    </button>
                </form>
                )}

                {prokers.length === 0 ? (
                    <div className="card empty">Belum ada program kerja tercatat.</div>
                ) : (
                    prokers.map((pk) => <ProkerCard key={pk.id} pk={pk} canReview={canReview} canEdit={canEdit} />)
                )}
            </div>
        </AdminLayout>
    );
}
