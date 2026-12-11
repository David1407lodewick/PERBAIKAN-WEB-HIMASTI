import React from "react";
import { useForm, usePage } from "@inertiajs/react";
import AdminLayout from "../../../himasti/layouts/AdminLayout";

export default function PengaturanSitus({ form: initial = {} }) {
    const { currentPengurus } = usePage().props;
    const canEdit = (currentPengurus?.editable_modules || []).includes("pengaturan_situs");
    const form = useForm({
        nama_situs: initial.nama_situs || "HIMASTI IT Del",
        no_whatsapp_store: initial.no_whatsapp_store || "",
        logo: null,
    });

    const submit = (e) => {
        e.preventDefault();
        form.post("/admin/pengaturan-situs", {
            forceFormData: true,
            onSuccess: () => form.setData("logo", null),
        });
    };

    return (
        <AdminLayout title="Pengaturan Situs" pageTitle="Pengaturan Identitas & Logo Situs">
            <form onSubmit={submit} className="card stack" style={{ maxWidth: "740px" }}>
                <h2>Identitas Situs HIMASTI</h2>
                <div className="row" style={{ gap: "18px", alignItems: "center" }}>
                    <div style={{ width: "84px", height: "84px", borderRadius: "18px", background: "var(--surface)", border: "1px solid var(--line)", display: "grid", placeItems: "center", padding: "10px" }}>
                        <img src={initial.logo_url || "/img/himasti-logo.png"} alt="Logo Situs" style={{ maxWidth: "100%", maxHeight: "100%", objectFit: "contain" }} />
                    </div>
                    {canEdit && (
                        <div className="field" style={{ flex: 1 }}>
                            <label htmlFor="logo">Ganti Logo Situs (JPG/PNG/WEBP · Maks. 2 MB)</label>
                            <input id="logo" type="file" accept=".jpg,.jpeg,.png,.webp" onChange={(e) => form.setData("logo", e.target.files[0])} />
                        </div>
                    )}
                </div>
                <div className="field">
                    <label htmlFor="nama_situs">Nama Situs</label>
                    <input id="nama_situs" type="text" required disabled={!canEdit} value={form.data.nama_situs} onChange={(e) => form.setData("nama_situs", e.target.value)} />
                </div>
                <div className="field">
                    <label htmlFor="no_whatsapp_store">Nomor WhatsApp HIMASTI Store</label>
                    <input id="no_whatsapp_store" type="text" disabled={!canEdit} value={form.data.no_whatsapp_store} onChange={(e) => form.setData("no_whatsapp_store", e.target.value)} />
                </div>
                {canEdit && (
                    <button type="submit" className="btn btn-primary" disabled={form.processing} style={{ alignSelf: "flex-start" }}>
                        {form.processing ? "Menyimpan..." : "Simpan Pengaturan Situs"}
                    </button>
                )}
            </form>
        </AdminLayout>
    );
}
