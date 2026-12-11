import React, { useState } from "react";
import { router, useForm, usePage } from "@inertiajs/react";
import AdminLayout from "../../../himasti/layouts/AdminLayout";
import { MediaImage } from "../../../himasti/components/SharedUI";
import { generalStatusBadge } from "../../../himasti/lib/format";

function AlbumUploadCard({ album, canEdit }) {
    const [files, setFiles] = useState([]);
    const [keterangan, setKeterangan] = useState("");
    const [uploading, setUploading] = useState(false);

    const submitPhotos = (e) => {
        e.preventDefault();
        if (!files.length) return;
        setUploading(true);
        const fd = new FormData();
        files.forEach((f) => fd.append("files[]", f));
        if (keterangan) fd.append("keterangan", keterangan);

        router.post(`/admin/album/${album.id}/foto`, fd, {
            preserveScroll: true,
            onFinish: () => {
                setUploading(false);
                setFiles([]);
                setKeterangan("");
            },
        });
    };

    return (
        <div className="card stack" style={{ gap: "16px" }}>
            <div className="row-between">
                <div>
                    <h3 style={{ fontSize: "20px" }}>{album.judul}</h3>
                    <div className="muted text-sm">
                        {album.divisi_nama} &middot; {album.tanggal_kegiatan} &middot; <strong>{album.foto?.length || 0} foto</strong>
                    </div>
                </div>
            </div>

            {canEdit && (
                <form onSubmit={submitPhotos} className="row" style={{ alignItems: "end", background: "var(--surface)", padding: "14px", borderRadius: "14px" }}>
                    <div className="field" style={{ flex: 1, minWidth: "220px" }}>
                        <label>Unggah Foto Galeri (Bisa pilih banyak foto sekaligus · JPG/PNG/WEBP)</label>
                        <input
                            type="file"
                            multiple
                            required
                            accept=".jpg,.jpeg,.png,.webp"
                            onChange={(e) => setFiles(Array.from(e.target.files || []))}
                        />
                    </div>
                    <div className="field" style={{ flex: 1, minWidth: "200px" }}>
                        <label>Keterangan Foto (opsional)</label>
                        <input type="text" placeholder="Contoh: Sesi foto bersama peserta" value={keterangan} onChange={(e) => setKeterangan(e.target.value)} />
                    </div>
                    <button type="submit" className="btn btn-primary btn-sm" disabled={uploading}>
                        {uploading ? "Mengunggah..." : `Unggah ${files.length > 0 ? `(${files.length} Foto)` : "Foto"}`}
                    </button>
                </form>
            )}

            {album.foto?.length > 0 && (
                <div className="grid-4">
                    {album.foto.map((f) => (
                        <div key={f.id} className="stack" style={{ gap: "8px" }}>
                            <MediaImage src={f.image_url} alt={f.keterangan || album.judul} label="Foto" height={135} />
                            <div className="row-between">
                                <span className="muted text-sm" style={{ overflow: "hidden", textOverflow: "ellipsis", whiteSpace: "nowrap" }}>
                                    {f.keterangan || "Dokumentasi"}
                                </span>
                                {canEdit && (
                                    <button
                                        type="button"
                                        className="btn btn-danger btn-sm"
                                        style={{ padding: "4px 10px", fontSize: "13px" }}
                                        onClick={() => confirm("Hapus foto ini?") && router.delete(`/admin/foto-galeri/${f.id}`, { preserveScroll: true })}
                                    >
                                        Hapus
                                    </button>
                                )}
                            </div>
                        </div>
                    ))}
                </div>
            )}
        </div>
    );
}

export default function BeritaGaleri({ tab = "berita", beritas = [], albums = [], divisiList = [] }) {
    const { currentPengurus } = usePage().props;
    const canEdit = (currentPengurus?.editable_modules || []).includes("berita_galeri");
    const [activeTab, setActiveTab] = useState(tab);

    const beritaForm = useForm({
        divisi_id: divisiList[0]?.id || "",
        judul: "",
        isi: "",
        status: "Terbit",
        tanggal_terbit: new Date().toISOString().slice(0, 10),
        gambar: null,
    });

    const albumForm = useForm({
        divisi_id: divisiList[0]?.id || "",
        judul: "",
        tanggal_kegiatan: new Date().toISOString().slice(0, 10),
    });

    return (
        <AdminLayout title="Berita & Galeri" pageTitle="Kelola Berita Kegiatan & Album Galeri">
            <div className="stack" style={{ gap: "24px" }}>
                <div className="tabs">
                    <button type="button" className={`tab ${activeTab === "berita" ? "active" : ""}`} onClick={() => setActiveTab("berita")}>
                        Berita ({beritas.length})
                    </button>
                    <button type="button" className={`tab ${activeTab === "galeri" ? "active" : ""}`} onClick={() => setActiveTab("galeri")}>
                        Album Galeri ({albums.length})
                    </button>
                </div>

                {activeTab === "berita" && (
                    <div className="stack" style={{ gap: "24px" }}>
                        {canEdit && (
                        <form
                            onSubmit={(e) => {
                                e.preventDefault();
                                beritaForm.post("/admin/berita", {
                                    forceFormData: true,
                                    onSuccess: () => beritaForm.reset("judul", "isi", "gambar"),
                                });
                            }}
                            className="card stack"
                        >
                            <h2>Tambah Berita Baru</h2>
                            <div className="grid-3">
                                <div className="field">
                                    <label>Divisi</label>
                                    <select required value={beritaForm.data.divisi_id} onChange={(e) => beritaForm.setData("divisi_id", e.target.value)}>
                                        {divisiList.map((d) => <option key={d.id} value={d.id}>{d.nama}</option>)}
                                    </select>
                                </div>
                                <div className="field">
                                    <label>Judul Berita</label>
                                    <input type="text" required value={beritaForm.data.judul} onChange={(e) => beritaForm.setData("judul", e.target.value)} />
                                </div>
                                <div className="field">
                                    <label>Status</label>
                                    <select value={beritaForm.data.status} onChange={(e) => beritaForm.setData("status", e.target.value)}>
                                        <option value="Terbit">Terbit</option>
                                        <option value="Draf">Draf</option>
                                    </select>
                                </div>
                            </div>
                            <div className="grid-2">
                                <div className="field">
                                    <label>Tanggal Terbit</label>
                                    <input type="date" value={beritaForm.data.tanggal_terbit} onChange={(e) => beritaForm.setData("tanggal_terbit", e.target.value)} />
                                </div>
                                <div className="field">
                                    <label>Gambar Sampul Berita (JPG/PNG/WEBP, Maks. 2 MB)</label>
                                    <input type="file" accept=".jpg,.jpeg,.png,.webp" onChange={(e) => beritaForm.setData("gambar", e.target.files[0])} />
                                </div>
                            </div>
                            <div className="field">
                                <label>Isi Berita</label>
                                <textarea rows={5} required value={beritaForm.data.isi} onChange={(e) => beritaForm.setData("isi", e.target.value)} />
                            </div>
                            <button type="submit" className="btn btn-primary btn-sm" style={{ alignSelf: "flex-start" }} disabled={beritaForm.processing}>
                                Simpan Berita
                            </button>
                        </form>
                        )}

                        <div className="card table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Gambar</th>
                                        <th>Judul &amp; Divisi</th>
                                        <th>Status</th>
                                        {canEdit && <th>Aksi</th>}
                                    </tr>
                                </thead>
                                <tbody>
                                    {beritas.map((b) => (
                                        <tr key={b.id}>
                                            <td style={{ width: "100px" }}>
                                                <MediaImage src={b.image_url} alt={b.judul} label="" height={62} />
                                            </td>
                                            <td>
                                                <strong>{b.judul}</strong>
                                                <div className="muted text-sm">{b.divisi_nama} &middot; {b.tanggal_terbit || "-"}</div>
                                            </td>
                                            <td><span className={`badge ${generalStatusBadge(b.status)}`}>{b.status}</span></td>
                                            {canEdit && (
                                                <td>
                                                    <div className="row">
                                                        <label className="btn btn-outline btn-sm" style={{ cursor: "pointer" }}>
                                                            Ganti Gambar
                                                            <input
                                                                type="file"
                                                                hidden
                                                                accept=".jpg,.jpeg,.png,.webp"
                                                                onChange={(e) =>
                                                                    e.target.files[0] &&
                                                                    router.post(`/admin/berita/${b.id}/foto`, { gambar: e.target.files[0] }, { forceFormData: true, preserveScroll: true })
                                                                }
                                                            />
                                                        </label>
                                                        <button
                                                            type="button"
                                                            className="btn btn-danger btn-sm"
                                                            onClick={() => confirm(`Hapus berita "${b.judul}"?`) && router.delete(`/admin/berita/${b.id}`)}
                                                        >
                                                            Hapus
                                                        </button>
                                                    </div>
                                                </td>
                                            )}
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </div>
                )}

                {activeTab === "galeri" && (
                    <div className="stack" style={{ gap: "24px" }}>
                        {canEdit && (
                        <form
                            onSubmit={(e) => {
                                e.preventDefault();
                                albumForm.post("/admin/album", { onSuccess: () => albumForm.reset("judul") });
                            }}
                            className="card stack"
                        >
                            <h2>Buat Album Galeri Baru</h2>
                            <div className="grid-3">
                                <div className="field">
                                    <label>Divisi</label>
                                    <select required value={albumForm.data.divisi_id} onChange={(e) => albumForm.setData("divisi_id", e.target.value)}>
                                        {divisiList.map((d) => <option key={d.id} value={d.id}>{d.nama}</option>)}
                                    </select>
                                </div>
                                <div className="field">
                                    <label>Judul Album</label>
                                    <input type="text" required value={albumForm.data.judul} onChange={(e) => albumForm.setData("judul", e.target.value)} />
                                </div>
                                <div className="field">
                                    <label>Tanggal Kegiatan</label>
                                    <input type="date" required value={albumForm.data.tanggal_kegiatan} onChange={(e) => albumForm.setData("tanggal_kegiatan", e.target.value)} />
                                </div>
                            </div>
                            <button type="submit" className="btn btn-primary btn-sm" style={{ alignSelf: "flex-start" }}>
                                Buat Album
                            </button>
                        </form>
                        )}

                        {albums.map((a) => <AlbumUploadCard key={a.id} album={a} canEdit={canEdit} />)}
                    </div>
                )}
            </div>
        </AdminLayout>
    );
}
