import React from "react";
import { router, useForm } from "@inertiajs/react";
import AdminLayout from "../../../himasti/layouts/AdminLayout";
import { formatRupiah, generalStatusBadge } from "../../../himasti/lib/format";

export default function Merchandise({ produks = [], waStore = "" }) {
    const waForm = useForm({ no_whatsapp_store: waStore });
    const prodForm = useForm({
        nama: "",
        deskripsi: "",
        harga: "",
        varian: "",
        status: "Tersedia",
        foto: null,
        galeri: [],
    });

    const submitProduk = (e) => {
        e.preventDefault();
        prodForm.post("/admin/merchandise/produk", {
            forceFormData: true,
            onSuccess: () => prodForm.reset("nama", "deskripsi", "harga", "varian", "foto", "galeri"),
        });
    };

    return (
        <AdminLayout title="Merchandise Store" pageTitle="Kelola Katalog HIMASTI Store & WhatsApp Penjual">
            <div className="stack" style={{ gap: "24px" }}>
                <form
                    onSubmit={(e) => {
                        e.preventDefault();
                        waForm.post("/admin/merchandise/whatsapp");
                    }}
                    className="card row"
                    style={{ alignItems: "end" }}
                >
                    <div className="field" style={{ flex: 1, minWidth: "240px" }}>
                        <label>Nomor WhatsApp Penjual Resmi HIMASTI Store (format 628xxx)</label>
                        <input type="text" required value={waForm.data.no_whatsapp_store} onChange={(e) => waForm.setData("no_whatsapp_store", e.target.value)} />
                    </div>
                    <button type="submit" className="btn btn-primary btn-sm">Simpan Nomor WA</button>
                </form>

                <form onSubmit={submitProduk} className="card stack">
                    <h2>Tambah Produk Merchandise</h2>
                    <div className="grid-4">
                        <div className="field">
                            <label>Nama Produk</label>
                            <input type="text" required value={prodForm.data.nama} onChange={(e) => prodForm.setData("nama", e.target.value)} />
                        </div>
                        <div className="field">
                            <label>Harga (Rp)</label>
                            <input type="number" min="0" required value={prodForm.data.harga} onChange={(e) => prodForm.setData("harga", e.target.value)} />
                        </div>
                        <div className="field">
                            <label>Varian / Ukuran</label>
                            <input type="text" placeholder="S, M, L, XL, XXL" value={prodForm.data.varian} onChange={(e) => prodForm.setData("varian", e.target.value)} />
                        </div>
                        <div className="field">
                            <label>Status Stok</label>
                            <select value={prodForm.data.status} onChange={(e) => prodForm.setData("status", e.target.value)}>
                                <option value="Tersedia">Tersedia</option>
                                <option value="Habis">Habis</option>
                            </select>
                        </div>
                    </div>
                    <div className="grid-3">
                        <div className="field">
                            <label>Deskripsi Produk</label>
                            <textarea rows={3} value={prodForm.data.deskripsi} onChange={(e) => prodForm.setData("deskripsi", e.target.value)} />
                        </div>
                        <div className="field">
                            <label>Foto Utama Produk (Auto-Layout · JPG/PNG/WEBP)</label>
                            <input type="file" accept=".jpg,.jpeg,.png,.webp" onChange={(e) => prodForm.setData("foto", e.target.files[0])} />
                        </div>
                        <div className="field">
                            <label>Foto Tambahan Slideshow (Opsional · bisa pilih banyak)</label>
                            <input type="file" multiple accept=".jpg,.jpeg,.png,.webp" onChange={(e) => prodForm.setData("galeri", Array.from(e.target.files || []))} />
                        </div>
                    </div>
                    <button type="submit" className="btn btn-primary btn-sm" style={{ alignSelf: "flex-start" }} disabled={prodForm.processing}>
                        Simpan Produk
                    </button>
                </form>

                <div className="grid-3">
                    {produks.map((p) => (
                        <div key={p.id} className="card stack" style={{ justifyContent: "space-between", gap: "12px" }}>
                            <div className="stack" style={{ gap: "10px" }}>
                                <div className="store-frame">
                                    {p.image_url ? (
                                        <img src={p.image_url} alt={p.nama} />
                                    ) : (
                                        <div className="media-placeholder" style={{ minHeight: "100%", borderRadius: 0 }}>
                                            <img src="/img/himasti-logo-light.png" alt="Logo HIMASTI" />
                                            <span>HIMASTI Store</span>
                                        </div>
                                    )}
                                </div>
                                <div className="row-between">
                                    <span className={`badge ${generalStatusBadge(p.status)}`}>{p.status}</span>
                                    {p.galeri_count > 1 && <span className="badge badge-info">{p.galeri_count} Foto</span>}
                                </div>
                                <h3 style={{ fontSize: "19px" }}>{p.nama}</h3>
                                <strong style={{ fontSize: "20px", color: "var(--primary)" }}>{formatRupiah(p.harga)}</strong>
                                {p.varian && <div className="muted text-sm">{p.varian}</div>}
                            </div>
                            <div className="row" style={{ paddingTop: "10px", borderTop: "1px solid var(--line)" }}>
                                <button
                                    type="button"
                                    className="btn btn-outline btn-sm"
                                    onClick={() => router.post(`/admin/merchandise/produk/${p.id}/toggle`, {}, { preserveScroll: true })}
                                >
                                    {p.status === "Tersedia" ? "Tandai Habis" : "Tandai Tersedia"}
                                </button>
                                <label className="btn btn-outline btn-sm" style={{ cursor: "pointer" }}>
                                    Ganti Foto
                                    <input
                                        type="file"
                                        hidden
                                        accept=".jpg,.jpeg,.png,.webp"
                                        onChange={(e) =>
                                            e.target.files[0] &&
                                            router.post(`/admin/merchandise/produk/${p.id}/foto`, { foto: e.target.files[0] }, { forceFormData: true, preserveScroll: true })
                                        }
                                    />
                                </label>
                                <button
                                    type="button"
                                    className="btn btn-danger btn-sm"
                                    onClick={() => confirm(`Hapus produk "${p.nama}"?`) && router.delete(`/admin/merchandise/produk/${p.id}`)}
                                >
                                    Hapus
                                </button>
                            </div>
                        </div>
                    ))}
                </div>
            </div>
        </AdminLayout>
    );
}
