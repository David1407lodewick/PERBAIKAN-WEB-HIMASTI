import React, { useState } from "react";
import { router, useForm, usePage } from "@inertiajs/react";
import AdminLayout from "../../../himasti/layouts/AdminLayout";
import { generalStatusBadge } from "../../../himasti/lib/format";

function PendaftarOprecRow({ pf, canEdit }) {
    const [status, setStatus] = useState(pf.status);
    const [catatan, setCatatan] = useState(pf.catatan || "");

    return (
        <tr>
            <td>
                <strong>{pf.anggota_nama}</strong>
                <div className="muted text-sm">{pf.anggota_nim}</div>
            </td>
            <td>
                <strong>{pf.divisi_nama}</strong>
                <div className="muted text-sm">{pf.periode_nama}</div>
            </td>
            <td style={{ maxWidth: "300px" }}>{pf.alasan}</td>
            <td><span className={`badge ${generalStatusBadge(pf.status)}`}>{pf.status}</span></td>
            {canEdit && (
                <td>
                    <div className="row">
                        <select value={status} onChange={(e) => setStatus(e.target.value)} style={{ padding: "7px 10px", borderRadius: "10px", border: "1.5px solid var(--line)" }}>
                            <option value="Diproses">Diproses</option>
                            <option value="Wawancara">Wawancara</option>
                            <option value="Diterima">Diterima</option>
                            <option value="Tidak Diterima">Tidak Diterima</option>
                        </select>
                        <input
                            type="text"
                            placeholder="Catatan panitia..."
                            value={catatan}
                            onChange={(e) => setCatatan(e.target.value)}
                            style={{ padding: "7px 10px", borderRadius: "10px", border: "1.5px solid var(--line)" }}
                        />
                        <button
                            type="button"
                            className="btn btn-primary btn-sm"
                            onClick={() => router.post(`/admin/oprec/pendaftar/${pf.id}`, { status, catatan }, { preserveScroll: true })}
                        >
                            Simpan
                        </button>
                    </div>
                </td>
            )}
        </tr>
    );
}

export default function Oprec({ periodes = [], pendaftars = [] }) {
    const { currentPengurus } = usePage().props;
    const canEdit = (currentPengurus?.editable_modules || []).includes("oprec");
    const form = useForm({
        nama: "",
        tanggal_buka: "",
        tanggal_tutup: "",
    });

    return (
        <AdminLayout title="Open Recruitment" pageTitle="Kelola Periode & Seleksi Open Recruitment">
            <div className="stack" style={{ gap: "24px" }}>
                {canEdit && (
                <form
                    onSubmit={(e) => {
                        e.preventDefault();
                        form.post("/admin/oprec/periode", { onSuccess: () => form.reset() });
                    }}
                    className="card stack"
                >
                    <h2>Buka Periode Open Recruitment Baru</h2>
                    <div className="grid-3">
                        <div className="field">
                            <label>Nama Periode Oprec</label>
                            <input type="text" required placeholder="Contoh: Oprec Pengurus 2026/2027" value={form.data.nama} onChange={(e) => form.setData("nama", e.target.value)} />
                        </div>
                        <div className="field">
                            <label>Tanggal Buka</label>
                            <input type="date" required value={form.data.tanggal_buka} onChange={(e) => form.setData("tanggal_buka", e.target.value)} />
                        </div>
                        <div className="field">
                            <label>Tanggal Tutup</label>
                            <input type="date" required value={form.data.tanggal_tutup} onChange={(e) => form.setData("tanggal_tutup", e.target.value)} />
                        </div>
                    </div>
                    <button type="submit" className="btn btn-primary btn-sm" style={{ alignSelf: "flex-start" }}>Simpan Periode Oprec</button>
                </form>
                )}

                <div className="card stack">
                    <h2>Daftar Periode Oprec</h2>
                    <div className="grid-3">
                        {periodes.map((po) => (
                            <div key={po.id} className="card stack" style={{ background: "var(--surface)", gap: "8px", padding: "16px" }}>
                                <span className={`badge ${po.sedang_dibuka ? "badge-ok" : "badge-gray"}`} style={{ alignSelf: "flex-start" }}>
                                    {po.sedang_dibuka ? "Sedang Dibuka" : "Ditutup"}
                                </span>
                                <strong>{po.nama}</strong>
                                <div className="muted text-sm">{po.tanggal_buka} – {po.tanggal_tutup}</div>
                                <div className="text-sm">Pendaftar: <strong>{po.pendaftar_count}</strong></div>
                            </div>
                        ))}
                    </div>
                </div>

                <div className="card stack">
                    <h2>Daftar Pendaftar Oprec ({pendaftars.length})</h2>
                    {pendaftars.length === 0 ? (
                        <div className="empty">Belum ada pendaftar Open Recruitment.</div>
                    ) : (
                        <div className="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Anggota</th>
                                        <th>Divisi &amp; Periode</th>
                                        <th>Alasan</th>
                                        <th>Status</th>
                                        {canEdit && <th>Perbarui Seleksi</th>}
                                    </tr>
                                </thead>
                                <tbody>
                                    {pendaftars.map((pf) => <PendaftarOprecRow key={pf.id} pf={pf} canEdit={canEdit} />)}
                                </tbody>
                            </table>
                        </div>
                    )}
                </div>
            </div>
        </AdminLayout>
    );
}
