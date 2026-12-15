import React from "react";
import { router, useForm, usePage } from "@inertiajs/react";
import { Download } from "lucide-react";
import AdminLayout from "../../../himasti/layouts/AdminLayout";
import { MediaImage } from "../../../himasti/components/SharedUI";
import { generalStatusBadge } from "../../../himasti/lib/format";

export default function Event({ events = [], selectedEvent = null, pendaftars = [], divisiList = [] }) {
    const { currentPengurus } = usePage().props;
    const canEdit = (currentPengurus?.editable_modules || []).includes("event");
    const form = useForm({
        divisi_id: divisiList[0]?.id || "",
        judul: "",
        deskripsi: "",
        tanggal: "",
        waktu: "09.00 WIB",
        tempat: "",
        status: "Terbit",
        pendaftaran_dibuka: true,
        sasaran_peserta: "Umum",
        kuota: "100",
        batas_daftar: "",
        biaya: "0",
        info_pembayaran: "",
        poster: null,
    });

    const submit = (e) => {
        e.preventDefault();
        form.post("/admin/event", {
            forceFormData: true,
            onSuccess: () => form.reset("judul", "deskripsi", "tanggal", "tempat", "batas_daftar", "info_pembayaran", "poster"),
        });
    };

    return (
        <AdminLayout title="Event & Pendaftar" pageTitle="Kelola Event HIMASTI & Daftar Peserta">
            <div className="stack" style={{ gap: "24px" }}>
                {canEdit && (
                <form onSubmit={submit} className="card stack">
                    <h2>Buat Event Baru</h2>
                    <div className="grid-3">
                        <div className="field">
                            <label>Divisi Penyelenggara</label>
                            <select required value={form.data.divisi_id} onChange={(e) => form.setData("divisi_id", e.target.value)}>
                                {divisiList.map((d) => <option key={d.id} value={d.id}>{d.nama}</option>)}
                            </select>
                        </div>
                        <div className="field">
                            <label>Judul Event</label>
                            <input type="text" required value={form.data.judul} onChange={(e) => form.setData("judul", e.target.value)} />
                        </div>
                        <div className="field">
                            <label>Tempat</label>
                            <input type="text" required value={form.data.tempat} onChange={(e) => form.setData("tempat", e.target.value)} />
                        </div>
                    </div>
                    <div className="grid-4">
                        <div className="field">
                            <label>Tanggal</label>
                            <input type="date" required value={form.data.tanggal} onChange={(e) => form.setData("tanggal", e.target.value)} />
                        </div>
                        <div className="field">
                            <label>Waktu</label>
                            <input type="text" required value={form.data.waktu} onChange={(e) => form.setData("waktu", e.target.value)} />
                        </div>
                        <div className="field">
                            <label>Sasaran Peserta</label>
                            <select value={form.data.sasaran_peserta} onChange={(e) => form.setData("sasaran_peserta", e.target.value)}>
                                <option value="Umum">Umum</option>
                                <option value="Anggota saja">Anggota saja</option>
                            </select>
                        </div>
                        <div className="field">
                            <label>Status Publikasi</label>
                            <select value={form.data.status} onChange={(e) => form.setData("status", e.target.value)}>
                                <option value="Terbit">Terbit</option>
                                <option value="Draf">Draf</option>
                            </select>
                        </div>
                    </div>
                    <div className="grid-4">
                        <div className="field">
                            <label>Kuota Peserta</label>
                            <input type="number" min="1" required value={form.data.kuota} onChange={(e) => form.setData("kuota", e.target.value)} />
                        </div>
                        <div className="field">
                            <label>Biaya (Rp · 0 = Gratis)</label>
                            <input type="number" min="0" required value={form.data.biaya} onChange={(e) => form.setData("biaya", e.target.value)} />
                        </div>
                        <div className="field">
                            <label>Batas Pendaftaran</label>
                            <input type="date" value={form.data.batas_daftar} onChange={(e) => form.setData("batas_daftar", e.target.value)} />
                        </div>
                        <div className="field">
                            <label>Poster Event (JPG/PNG/WEBP)</label>
                            <input type="file" accept=".jpg,.jpeg,.png,.webp" onChange={(e) => form.setData("poster", e.target.files[0])} />
                        </div>
                    </div>
                    <div className="grid-2">
                        <div className="field">
                            <label>Deskripsi</label>
                            <textarea rows={3} value={form.data.deskripsi} onChange={(e) => form.setData("deskripsi", e.target.value)} />
                        </div>
                        <div className="field">
                            <label>Info Pembayaran (jika berbayar)</label>
                            <textarea rows={3} value={form.data.info_pembayaran} onChange={(e) => form.setData("info_pembayaran", e.target.value)} />
                        </div>
                    </div>
                    <button type="submit" className="btn btn-primary btn-sm" style={{ alignSelf: "flex-start" }} disabled={form.processing}>
                        Simpan Event
                    </button>
                </form>
                )}

                <div className="card stack">
                    <h2>Daftar Event ({events.length})</h2>
                    <div className="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Poster</th>
                                    <th>Event</th>
                                    <th>Kuota</th>
                                    <th>Pendaftaran</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {events.map((ev) => (
                                    <tr key={ev.id}>
                                        <td style={{ width: "90px" }}>
                                            <MediaImage src={ev.image_url} alt={ev.judul} label="" height={60} />
                                        </td>
                                        <td>
                                            <strong>{ev.judul}</strong>
                                            <div className="muted text-sm">{ev.divisi_nama} &middot; {ev.tanggal}</div>
                                        </td>
                                        <td>{ev.terpakai} / {ev.kuota}</td>
                                        <td>
                                            <span className={`badge ${ev.pendaftaran_dibuka ? "badge-ok" : "badge-danger"}`}>
                                                {ev.pendaftaran_dibuka ? "Dibuka" : "Ditutup"}
                                            </span>
                                        </td>
                                        <td>
                                            <div className="row">
                                                <button
                                                    type="button"
                                                    className="btn btn-primary btn-sm"
                                                    onClick={() => router.get("/admin/event", { event_id: ev.id }, { preserveScroll: true })}
                                                >
                                                    Pendaftar
                                                </button>
                                                {canEdit && (
                                                    <>
                                                        <button
                                                            type="button"
                                                            className="btn btn-outline btn-sm"
                                                            onClick={() => router.post(`/admin/event/${ev.id}/toggle`, {}, { preserveScroll: true })}
                                                        >
                                                            {ev.pendaftaran_dibuka ? "Tutup" : "Buka"}
                                                        </button>
                                                        <label className="btn btn-outline btn-sm" style={{ cursor: "pointer" }}>
                                                            Ganti Poster
                                                            <input
                                                                type="file"
                                                                hidden
                                                                accept=".jpg,.jpeg,.png,.webp"
                                                                onChange={(e) =>
                                                                    e.target.files[0] &&
                                                                    router.post(`/admin/event/${ev.id}/poster`, { poster: e.target.files[0] }, { forceFormData: true, preserveScroll: true })
                                                                }
                                                            />
                                                        </label>
                                                    </>
                                                )}
                                            </div>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>

                {selectedEvent && (
                    <div className="card stack">
                        <div className="row-between">
                            <h2>Daftar Pendaftar: {selectedEvent.judul} ({pendaftars.length})</h2>
                            <a href={selectedEvent.export_url} className="btn btn-primary btn-sm">
                                <Download size={16} /> Unduh Excel Pendaftar
                            </a>
                        </div>
                        {pendaftars.length === 0 ? (
                            <div className="empty">Belum ada pendaftar pada event ini.</div>
                        ) : (
                            <div className="table-wrap">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Nomor</th>
                                            <th>Peserta</th>
                                            <th>Status Peserta</th>
                                            <th>Instansi</th>
                                            <th>Status</th>
                                            {canEdit && <th>Aksi</th>}
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {pendaftars.map((p) => (
                                            <tr key={p.id}>
                                                <td><strong>{p.nomor}</strong></td>
                                                <td>
                                                    <strong>{p.nama}</strong>
                                                    <div className="muted text-sm">{p.email}</div>
                                                </td>
                                                <td>{p.status_peserta || "-"}</td>
                                                <td className="muted">{p.instansi}</td>
                                                <td><span className={`badge ${generalStatusBadge(p.status)}`}>{p.status}</span></td>
                                                {canEdit && (
                                                    <td>
                                                        {p.status !== "Dibatalkan" && (
                                                            <button
                                                                type="button"
                                                                className="btn btn-danger btn-sm"
                                                                onClick={() => confirm(`Batalkan pendaftaran ${p.nomor}?`) && router.post(`/admin/pendaftaran/${p.id}/batal`)}
                                                            >
                                                                Batalkan
                                                            </button>
                                                        )}
                                                    </td>
                                                )}
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                        )}
                    </div>
                )}
            </div>
        </AdminLayout>
    );
}
