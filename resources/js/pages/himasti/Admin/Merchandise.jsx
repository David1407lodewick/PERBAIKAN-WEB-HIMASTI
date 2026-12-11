import React from "react";
import { router, useForm, usePage } from "@inertiajs/react";
import AdminLayout from "../../../himasti/layouts/AdminLayout";
import { formatRupiah, generalStatusBadge } from "../../../himasti/lib/format";

export default function Merchandise({ produks = [], waStore = "" }) {
    const { currentPengurus } = usePage().props;
    const canEdit = (currentPengurus?.editable_modules || []).includes("merchandise");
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

    const totalProduk = produks.length;
    const readyProduk = produks.filter((p) => p.status === "Tersedia").length;
    const habisProduk = produks.filter((p) => p.status === "Habis").length;

    return (
        <AdminLayout title="Merchandise Store" pageTitle="Kelola Katalog HIMASTI Store & WhatsApp Penjual">
            <div className="stack" style={{ gap: "24px" }}>
                <div className="adm-card stack" style={{ gap: "16px" }}>
                    <div>
                        <h2 style={{ fontSize: "20px", fontWeight: 900, color: "#0F1B4C" }}>
                            HIMASTI Store (Informasi)
                        </h2>
                        <p className="muted" style={{ fontSize: "13px", marginTop: "4px" }}>
                            Katalog informasi produk. Tidak ada keranjang atau pembayaran di website.
                        </p>
                    </div>
                    <div className="adm-kpi-grid" style={{ gridTemplateColumns: "repeat(auto-fit, minmax(170px, 240px))" }}>
                        <div className="adm-kpi-card">
                            <span className="adm-kpi-label">Total produk</span>
                            <span className="adm-kpi-value">{totalProduk}</span>
                        </div>
                        <div className="adm-kpi-card">
                            <span className="adm-kpi-label">Ready</span>
                            <span className="adm-kpi-value">{readyProduk}</span>
                        </div>
                        <div className="adm-kpi-card">
                            <span className="adm-kpi-label">Stok habis</span>
                            <span className="adm-kpi-value">{habisProduk}</span>
                        </div>
                    </div>
                </div>

                {canEdit && (
                <div className="card stack">
                    <h2>Tambah Produk Merchandise</h2>
                    <form id="form-tambah-produk" onSubmit={submitProduk} className="stack">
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
                    </form>
                    <div className="adm-store-form-foot">
                        <button type="submit" form="form-tambah-produk" className="btn btn-primary btn-sm" disabled={prodForm.processing}>
                            Simpan Produk
                        </button>
                        <form
                            onSubmit={(e) => {
                                e.preventDefault();
                                waForm.post("/admin/merchandise/whatsapp", { preserveScroll: true });
                            }}
                            className="adm-store-wa-inline"
                        >
                            <div className="field" style={{ flex: 1, minWidth: "240px" }}>
                                <label>Nomor WhatsApp Penjual Resmi HIMASTI Store (format 628xxx)</label>
                                <input type="text" required value={waForm.data.no_whatsapp_store} onChange={(e) => waForm.setData("no_whatsapp_store", e.target.value)} />
                            </div>
                            <button type="submit" className="btn btn-primary btn-sm" disabled={waForm.processing}>
                                Simpan Nomor WA
                            </button>
                        </form>
                    </div>
                </div>
                )}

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
                            {canEdit && (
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
                            )}
                        </div>
                    ))}
                </div>
            </div>
        </AdminLayout>
    );
}
