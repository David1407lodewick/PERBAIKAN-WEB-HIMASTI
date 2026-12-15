import React, { useRef, useState } from "react";
import { router, useForm, usePage } from "@inertiajs/react";
import { Building2, Eye, EyeOff, ImagePlus, Trash2, Upload } from "lucide-react";
import AdminLayout from "../../../himasti/layouts/AdminLayout";
import { generalStatusBadge } from "../../../himasti/lib/format";

function KerjaSamaItem({ k, canEdit }) {
    const [status, setStatus] = useState(k.status);
    const [catatan, setCatatan] = useState(k.catatan || "");

    return (
        <div className="card stack" style={{ gap: "12px" }}>
            <div className="row-between">
                <div>
                    <span className="badge badge-info">{k.jenis}</span>{" "}
                    <strong style={{ marginLeft: "6px", fontSize: "19px" }}>{k.instansi}</strong>
                    <div className="muted text-sm">{k.nama} &middot; {k.email}</div>
                </div>
                <span className={`badge ${generalStatusBadge(k.status)}`}>{k.status}</span>
            </div>
            <p style={{ whiteSpace: "pre-line", color: "var(--ink-soft)" }}>{k.pesan}</p>
            {canEdit ? (
                <div className="row" style={{ paddingTop: "10px", borderTop: "1px solid var(--line)" }}>
                    <select value={status} onChange={(e) => setStatus(e.target.value)} style={{ padding: "8px 12px", borderRadius: "10px", border: "1.5px solid var(--line)" }}>
                        <option value="Baru">Baru</option>
                        <option value="Dihubungi">Dihubungi</option>
                        <option value="Selesai">Selesai</option>
                    </select>
                    <input
                        type="text"
                        placeholder="Catatan tindak lanjut BPH..."
                        value={catatan}
                        onChange={(e) => setCatatan(e.target.value)}
                        style={{ flex: 1, minWidth: "240px", padding: "8px 12px", borderRadius: "10px", border: "1.5px solid var(--line)" }}
                    />
                    <button
                        type="button"
                        className="btn btn-primary btn-sm"
                        onClick={() => router.post(`/admin/kerja-sama/${k.id}`, { status, catatan }, { preserveScroll: true })}
                    >
                        Simpan Tindak Lanjut
                    </button>
                </div>
            ) : k.catatan ? (
                <div className="muted text-sm" style={{ paddingTop: "8px", borderTop: "1px solid var(--line)" }}>
                    <strong>Catatan tindak lanjut:</strong> {k.catatan}
                </div>
            ) : null}
        </div>
    );
}

function MitraLogoCard({ m }) {
    const fileRef = useRef(null);

    const handleReplace = (e) => {
        const file = e.target.files?.[0];
        if (!file) return;
        router.post(
            `/admin/kerja-sama/mitra/${m.id}/logo`,
            { logo: file },
            { forceFormData: true, preserveScroll: true }
        );
        e.target.value = "";
    };

    const handleDelete = () => {
        if (!window.confirm(`Hapus logo mitra "${m.nama_instansi}" dari Beranda?`)) return;
        router.delete(`/admin/kerja-sama/mitra/${m.id}`, { preserveScroll: true });
    };

    return (
        <div className="card stack" style={{ padding: "18px", gap: "12px", justifyContent: "space-between" }}>
            <div className="stack" style={{ gap: "10px" }}>
                <div
                    style={{
                        height: "92px",
                        borderRadius: "14px",
                        background: "#F8FAFD",
                        border: "1px solid var(--line)",
                        display: "flex",
                        alignItems: "center",
                        justifyContent: "center",
                        padding: "12px",
                    }}
                >
                    {m.image_url ? (
                        <img
                            src={m.image_url}
                            alt={m.nama_instansi}
                            style={{ maxHeight: "66px", maxWidth: "100%", objectFit: "contain" }}
                        />
                    ) : (
                        <Building2 size={28} color="#526082" />
                    )}
                </div>

                <div className="row-between" style={{ gap: "6px" }}>
                    <span className="badge badge-info">{m.kategori}</span>
                    <span className={`badge ${m.aktif ? "badge-ok" : "badge-gray"}`}>
                        {m.aktif ? "Tampil" : "Disembunyikan"}
                    </span>
                </div>

                <div>
                    <strong style={{ color: "var(--ink)", fontSize: "16px", display: "block" }}>{m.nama_instansi}</strong>
                    <span className="muted text-sm">Urutan #{m.urutan}</span>
                </div>
            </div>

            <div className="row" style={{ gap: "8px", paddingTop: "10px", borderTop: "1px solid var(--line)" }}>
                <input
                    ref={fileRef}
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    style={{ display: "none" }}
                    onChange={handleReplace}
                />
                <button
                    type="button"
                    className="btn btn-outline btn-sm"
                    onClick={() => fileRef.current?.click()}
                    style={{ flex: 1 }}
                >
                    <Upload size={14} /> Ganti Logo
                </button>
                <button
                    type="button"
                    className="btn btn-outline btn-sm"
                    onClick={() => router.post(`/admin/kerja-sama/mitra/${m.id}/toggle`, {}, { preserveScroll: true })}
                    title={m.aktif ? "Sembunyikan dari Beranda" : "Tampilkan di Beranda"}
                >
                    {m.aktif ? <EyeOff size={15} /> : <Eye size={15} />}
                </button>
                <button
                    type="button"
                    className="btn btn-danger btn-sm"
                    onClick={handleDelete}
                    title="Hapus mitra"
                >
                    <Trash2 size={15} />
                </button>
            </div>
        </div>
    );
}

export default function KerjaSama({ daftar = [], mitraList = [], canManageMitra = false }) {
    const { currentPengurus } = usePage().props;
    const canEdit = (currentPengurus?.editable_modules || []).includes("kerja_sama");
    const [tab, setTab] = useState(canManageMitra ? "mitra" : "pengajuan");
    const [preview, setPreview] = useState(null);
    const fileInputRef = useRef(null);

    const mitraForm = useForm({
        nama_instansi: "",
        kategori: "Mitra",
        urutan: (mitraList.length || 0) + 1,
        logo: null,
    });

    const handleFileChange = (e) => {
        const file = e.target.files?.[0] || null;
        mitraForm.setData("logo", file);
        setPreview(file ? URL.createObjectURL(file) : null);
    };

    const submitMitra = (e) => {
        e.preventDefault();
        mitraForm.post("/admin/kerja-sama/mitra", {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => {
                mitraForm.reset("nama_instansi", "logo");
                mitraForm.setData("urutan", mitraList.length + 2);
                setPreview(null);
                if (fileInputRef.current) fileInputRef.current.value = "";
            },
        });
    };

    return (
        <AdminLayout title="Kerja Sama & Logo Mitra" pageTitle="Kerja Sama, Kontak Masuk & Logo Mitra">
            <div className="stack" style={{ gap: "22px" }}>
                <div className="tabs">
                    {canManageMitra && (
                        <button
                            type="button"
                            className={`tab ${tab === "mitra" ? "active" : ""}`}
                            onClick={() => setTab("mitra")}
                        >
                            Logo Mitra &amp; Media Partner <span className="tab-count">{mitraList.length}</span>
                        </button>
                    )}
                    <button
                        type="button"
                        className={`tab ${tab === "pengajuan" ? "active" : ""}`}
                        onClick={() => setTab("pengajuan")}
                    >
                        Pengajuan Kerja Sama Masuk <span className="tab-count">{daftar.length}</span>
                    </button>
                </div>

                {canManageMitra && tab === "mitra" && (
                    <div className="stack" style={{ gap: "22px" }}>
                        <form onSubmit={submitMitra} className="card stack" style={{ gap: "18px" }}>
                            <div>
                                <span className="eyebrow">Khusus BPH &amp; Super Admin</span>
                                <h2 style={{ fontSize: "22px", marginTop: "4px" }}>Unggah Logo Mitra / Media Partner</h2>
                                <p className="muted text-sm" style={{ marginTop: "4px" }}>
                                    Logo instansi yang diunggah di sini otomatis tampil di bagian <strong>Mitra &amp; Media Partner</strong> halaman Beranda (hanya sebagai logo instansi, tidak dapat diklik).
                                </p>
                            </div>

                            <div className="grid-3">
                                <div className="field">
                                    <label htmlFor="mitra_nama">Nama Instansi / Mitra *</label>
                                    <input
                                        id="mitra_nama"
                                        type="text"
                                        required
                                        placeholder="Contoh: PT Teknologi Nusantara"
                                        value={mitraForm.data.nama_instansi}
                                        onChange={(e) => mitraForm.setData("nama_instansi", e.target.value)}
                                    />
                                </div>
                                <div className="field">
                                    <label htmlFor="mitra_kategori">Kategori *</label>
                                    <select
                                        id="mitra_kategori"
                                        value={mitraForm.data.kategori}
                                        onChange={(e) => mitraForm.setData("kategori", e.target.value)}
                                    >
                                        <option value="Mitra">Mitra</option>
                                        <option value="Media Partner">Media Partner</option>
                                        <option value="Sponsor">Sponsor</option>
                                    </select>
                                </div>
                                <div className="field">
                                    <label htmlFor="mitra_urutan">Urutan Tampil</label>
                                    <input
                                        id="mitra_urutan"
                                        type="number"
                                        min="1"
                                        value={mitraForm.data.urutan}
                                        onChange={(e) => mitraForm.setData("urutan", e.target.value)}
                                    />
                                </div>
                            </div>

                            <div className="field">
                                <label htmlFor="mitra_logo">File Logo Instansi (PNG / JPG / WEBP, maks. 2 MB) *</label>
                                <input
                                    ref={fileInputRef}
                                    id="mitra_logo"
                                    type="file"
                                    required
                                    accept="image/jpeg,image/png,image/webp"
                                    onChange={handleFileChange}
                                />
                                <span className="help">Disarankan logo berlatar transparan (PNG/WEBP) agar rapi di kotak putih Beranda.</span>
                            </div>

                            {preview && (
                                <div className="row" style={{ gap: "14px", padding: "12px 16px", background: "#F8FAFD", borderRadius: "14px", border: "1px solid var(--line)" }}>
                                    <img src={preview} alt="Pratinjau logo" style={{ height: "54px", width: "auto", objectFit: "contain" }} />
                                    <span className="muted text-sm">Pratinjau tampilan logo di Beranda</span>
                                </div>
                            )}

                            <div>
                                <button type="submit" className="btn btn-primary" disabled={mitraForm.processing}>
                                    <ImagePlus size={18} /> {mitraForm.processing ? "Mengunggah..." : "Unggah Logo Mitra"}
                                </button>
                            </div>
                        </form>

                        {mitraList.length === 0 ? (
                            <div className="card empty">
                                Belum ada logo mitra yang diunggah. Unggah logo instansi melalui formulir di atas agar langsung tampil di Beranda.
                            </div>
                        ) : (
                            <div className="grid-4">
                                {mitraList.map((m) => (
                                    <MitraLogoCard key={m.id} m={m} />
                                ))}
                            </div>
                        )}
                    </div>
                )}

                {tab === "pengajuan" && (
                    <div className="stack">
                        {daftar.length === 0 ? (
                            <div className="card empty">Belum ada pengajuan kerja sama masuk.</div>
                        ) : (
                            daftar.map((k) => <KerjaSamaItem key={k.id} k={k} canEdit={canEdit} />)
                        )}
                    </div>
                )}
            </div>
        </AdminLayout>
    );
}
