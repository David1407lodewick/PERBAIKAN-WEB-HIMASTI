import React, { useState } from "react";
import { router, useForm, usePage } from "@inertiajs/react";
import { ExternalLink } from "lucide-react";
import AdminLayout from "../../../himasti/layouts/AdminLayout";
import { Pagination } from "../../../himasti/components/SharedUI";
import { generalStatusBadge } from "../../../himasti/lib/format";

function PrestasiPendingRow({ pr, canEdit }) {
    const [alasan, setAlasan] = useState("");
    const [linkBukti, setLinkBukti] = useState(pr.link_bukti || "");
    const [foto, setFoto] = useState(null);

    return (
        <div className="card stack" style={{ background: "var(--surface)", gap: "12px" }}>
            <div className="row-between">
                <div>
                    <strong>{pr.nama_lomba}</strong> — <span className="badge badge-ok">{pr.capaian}</span>
                    <div className="muted text-sm">
                        {pr.nama_peraih} &middot; {pr.tingkat} &middot; {pr.tanggal}
                    </div>
                </div>
                <div className="row">
                    {pr.bukti_url && (
                        <a href={pr.bukti_url} target="_blank" rel="noopener noreferrer" className="btn btn-outline btn-sm">
                            Lihat Berkas Bukti
                        </a>
                    )}
                    {pr.link_bukti && (
                        <a href={pr.link_bukti} target="_blank" rel="noopener noreferrer" className="btn btn-outline btn-sm">
                            Link Bukti <ExternalLink size={14} />
                        </a>
                    )}
                </div>
            </div>

            {canEdit && (
                <>
                    <div className="grid-3">
                        <div className="field">
                            <label>Link Bukti Publik (tampil di Detail Prestasi)</label>
                            <input
                                type="url"
                                placeholder="https://pengumuman-resmi-lomba..."
                                value={linkBukti}
                                onChange={(e) => setLinkBukti(e.target.value)}
                            />
                        </div>
                        <div className="field">
                            <label>Foto Prestasi Publik (opsional — gambar bukti otomatis tampil)</label>
                            <input
                                type="file"
                                accept=".jpg,.jpeg,.png,.webp"
                                onChange={(e) => setFoto(e.target.files[0] || null)}
                            />
                        </div>
                        <div className="field">
                            <label>Alasan Penolakan (wajib jika ditolak)</label>
                            <input
                                type="text"
                                placeholder="Tuliskan alasan jika ditolak..."
                                value={alasan}
                                onChange={(e) => setAlasan(e.target.value)}
                            />
                        </div>
                    </div>

                    <div className="row">
                        <button
                            type="button"
                            className="btn btn-primary btn-sm"
                            onClick={() =>
                                router.post(
                                    `/admin/prestasi/${pr.id}/verifikasi`,
                                    { keputusan: "Disetujui", link_bukti: linkBukti || null, foto },
                                    { forceFormData: true }
                                )
                            }
                        >
                            Setujui &amp; Publikasikan
                        </button>
                        <button
                            type="button"
                            className="btn btn-danger btn-sm"
                            onClick={() =>
                                router.post(`/admin/prestasi/${pr.id}/verifikasi`, {
                                    keputusan: "Ditolak",
                                    alasan_tolak: alasan,
                                })
                            }
                        >
                            Tolak
                        </button>
                    </div>
                </>
            )}
        </div>
    );
}

export default function Prestasi({ pending = [], semua }) {
    const { currentPengurus } = usePage().props;
    const canEdit = (currentPengurus?.editable_modules || []).includes("prestasi");
    const [editing, setEditing] = useState(null);

    const detailForm = useForm({
        link_bukti: "",
        kategori: "Lomba",
        ringkasan: "",
        detail: "",
        foto: null,
    });

    const startEditDetail = (s) => {
        setEditing(s);
        detailForm.setData({
            link_bukti: s.link_bukti || "",
            kategori: s.kategori || "Lomba",
            ringkasan: s.ringkasan || "",
            detail: s.detail || "",
            foto: null,
        });
    };

    const submitDetail = (e) => {
        e.preventDefault();
        if (!editing) return;
        detailForm.post(`/admin/prestasi/${editing.id}/detail`, {
            forceFormData: true,
            onSuccess: () => setEditing(null),
        });
    };

    return (
        <AdminLayout title="Verifikasi Prestasi" pageTitle="Verifikasi Pengajuan Prestasi Mahasiswa">
            <div className="stack" style={{ gap: "24px" }}>
                <div className="card stack">
                    <h2>Menunggu Verifikasi ({pending.length})</h2>
                    {pending.length === 0 ? (
                        <div className="empty">Tidak ada pengajuan prestasi baru saat ini.</div>
                    ) : (
                        pending.map((pr) => <PrestasiPendingRow key={pr.id} pr={pr} canEdit={canEdit} />)
                    )}
                </div>

                {canEdit && editing && (
                    <form onSubmit={submitDetail} className="card stack" style={{ borderColor: "var(--primary)", background: "var(--accent-soft)" }}>
                        <div className="row-between">
                            <h2>Kelola Link, Foto &amp; Detail Prestasi: {editing.nama_lomba}</h2>
                            <button type="button" className="btn btn-outline btn-sm" onClick={() => setEditing(null)}>
                                Batal
                            </button>
                        </div>
                        <div className="grid-3">
                            <div className="field">
                                <label>Link Bukti / Tautan Detail Prestasi</label>
                                <input
                                    type="url"
                                    placeholder="https://pengumuman-resmi-lomba..."
                                    value={detailForm.data.link_bukti}
                                    onChange={(e) => detailForm.setData("link_bukti", e.target.value)}
                                />
                            </div>
                            <div className="field">
                                <label>Kategori</label>
                                <input
                                    type="text"
                                    maxLength={60}
                                    placeholder="Lomba / Prestasi"
                                    value={detailForm.data.kategori}
                                    onChange={(e) => detailForm.setData("kategori", e.target.value)}
                                />
                            </div>
                            <div className="field">
                                <label>Foto Prestasi (JPG/PNG/WEBP — tampil di halaman publik)</label>
                                <input
                                    type="file"
                                    accept=".jpg,.jpeg,.png,.webp"
                                    onChange={(e) => detailForm.setData("foto", e.target.files[0] || null)}
                                />
                            </div>
                        </div>
                        <div className="grid-2">
                            <div className="field">
                                <label>Ringkasan Prestasi (opsional)</label>
                                <textarea
                                    rows={3}
                                    placeholder="Nama tim, lomba, penyelenggara, dan capaian yang diraih..."
                                    value={detailForm.data.ringkasan}
                                    onChange={(e) => detailForm.setData("ringkasan", e.target.value)}
                                />
                            </div>
                            <div className="field">
                                <label>Detail Prestasi (opsional)</label>
                                <textarea
                                    rows={3}
                                    placeholder="Anggota tim, dosen pembimbing, dan dokumentasi penghargaan..."
                                    value={detailForm.data.detail}
                                    onChange={(e) => detailForm.setData("detail", e.target.value)}
                                />
                            </div>
                        </div>
                        <button type="submit" className="btn btn-primary btn-sm" style={{ alignSelf: "flex-start" }} disabled={detailForm.processing}>
                            {detailForm.processing ? "Menyimpan..." : "Simpan Detail & Link"}
                        </button>
                    </form>
                )}

                <div className="card stack">
                    <h2>Arsip Prestasi Diverifikasi</h2>
                    <div className="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Peraih</th>
                                    <th>Lomba</th>
                                    <th>Capaian</th>
                                    <th>Tingkat</th>
                                    <th>Bukti &amp; Tautan</th>
                                    <th>Status</th>
                                    {canEdit && <th>Aksi</th>}
                                </tr>
                            </thead>
                            <tbody>
                                {(semua?.data || []).map((s) => (
                                    <tr key={s.id}>
                                        <td className="muted">{s.kode}</td>
                                        <td>
                                            <strong>{s.nama_peraih}</strong>
                                            {s.nim && s.nim !== "-" && <div className="muted text-sm">{s.nim}</div>}
                                        </td>
                                        <td>{s.nama_lomba}</td>
                                        <td>{s.capaian}</td>
                                        <td><span className="badge badge-info">{s.tingkat}</span></td>
                                        <td>
                                            <div className="row">
                                                {s.bukti_url && (
                                                    <a href={s.bukti_url} target="_blank" rel="noopener noreferrer" className="btn btn-outline btn-sm" style={{ minHeight: "34px", padding: "4px 10px", fontSize: "13.5px" }}>
                                                        Berkas
                                                    </a>
                                                )}
                                                {s.link_bukti ? (
                                                    <a href={s.link_bukti} target="_blank" rel="noopener noreferrer" className="btn btn-outline btn-sm" style={{ minHeight: "34px", padding: "4px 10px", fontSize: "13.5px" }}>
                                                        Link <ExternalLink size={13} />
                                                    </a>
                                                ) : !s.bukti_url ? (
                                                    <span className="muted text-sm">-</span>
                                                ) : null}
                                                {s.public_detail_url && (
                                                    <a href={s.public_detail_url} className="btn btn-outline btn-sm" style={{ minHeight: "34px", padding: "4px 10px", fontSize: "13.5px" }}>
                                                        Detail Publik
                                                    </a>
                                                )}
                                            </div>
                                        </td>
                                        <td><span className={`badge ${generalStatusBadge(s.status)}`}>{s.status}</span></td>
                                        {canEdit && (
                                            <td>
                                                <button type="button" className="btn btn-outline btn-sm" onClick={() => startEditDetail(s)}>
                                                    Tambah / Edit Link
                                                </button>
                                            </td>
                                        )}
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                    <Pagination meta={semua} />
                </div>
            </div>
        </AdminLayout>
    );
}
