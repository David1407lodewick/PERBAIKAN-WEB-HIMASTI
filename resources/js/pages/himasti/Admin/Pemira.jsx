import React, { useState } from "react";
import { router, useForm, usePage } from "@inertiajs/react";
import AdminLayout from "../../../himasti/layouts/AdminLayout";
import { MediaImage } from "../../../himasti/components/SharedUI";

function PemiraBlock({ pm, canEdit }) {
    const kandForm = useForm({
        nomor_urut: String((pm.kandidat?.length || 0) + 1),
        nama: "",
        visi: "",
        misi: "",
        foto: null,
    });

    return (
        <div className="card stack" style={{ gap: "18px" }}>
            <div className="row-between">
                <div>
                    <h2>{pm.nama}</h2>
                    <div className="muted text-sm">{pm.tanggal_mulai} s.d. {pm.tanggal_selesai}</div>
                </div>
                <div className="row">
                    <span className={`badge ${pm.hasil_diumumkan ? "badge-ok" : "badge-warn"}`}>
                        {pm.hasil_diumumkan ? "Hasil Diumumkan" : "Belum Diumumkan"}
                    </span>
                    {canEdit && !pm.hasil_diumumkan && (
                        <button
                            type="button"
                            className="btn btn-primary btn-sm"
                            disabled={!pm.boleh_umumkan}
                            onClick={() => router.post(`/admin/pemira/${pm.id}/umumkan`)}
                        >
                            Umumkan Hasil Resmi
                        </button>
                    )}
                </div>
            </div>

            {pm.kandidat?.length > 0 && (
                <div className="grid-2">
                    {pm.kandidat.map((k) => (
                        <KandidatCard key={k.id} k={k} canEdit={canEdit} />
                    ))}
                </div>
            )}

            {canEdit && (
            <form
                onSubmit={(e) => {
                    e.preventDefault();
                    kandForm.post(`/admin/pemira/${pm.id}/kandidat`, {
                        forceFormData: true,
                        onSuccess: () => kandForm.reset("nama", "visi", "misi", "foto"),
                    });
                }}
                className="card stack"
                style={{ background: "var(--surface)" }}
            >
                <h3>Tambah Kandidat pada {pm.nama}</h3>
                <div className="grid-3">
                    <div className="field">
                        <label>Nomor Urut</label>
                        <input type="number" min="1" required value={kandForm.data.nomor_urut} onChange={(e) => kandForm.setData("nomor_urut", e.target.value)} />
                    </div>
                    <div className="field">
                        <label>Nama Pasangan / Kandidat</label>
                        <input type="text" required value={kandForm.data.nama} onChange={(e) => kandForm.setData("nama", e.target.value)} />
                    </div>
                    <div className="field">
                        <label>Foto Kandidat (JPG/PNG/WEBP)</label>
                        <input type="file" accept=".jpg,.jpeg,.png,.webp" onChange={(e) => kandForm.setData("foto", e.target.files[0])} />
                    </div>
                </div>
                <div className="grid-2">
                    <div className="field">
                        <label>Visi</label>
                        <textarea rows={2} required value={kandForm.data.visi} onChange={(e) => kandForm.setData("visi", e.target.value)} />
                    </div>
                    <div className="field">
                        <label>Misi</label>
                        <textarea rows={2} required value={kandForm.data.misi} onChange={(e) => kandForm.setData("misi", e.target.value)} />
                    </div>
                </div>
                <button type="submit" className="btn btn-primary btn-sm" style={{ alignSelf: "flex-start" }}>Tambah Kandidat</button>
            </form>
            )}
        </div>
    );
}

function KandidatCard({ k, canEdit }) {
    const [suara, setSuara] = useState(String(k.perolehan_suara ?? 0));
    return (
        <div className="card stack" style={{ background: "var(--surface)", gap: "10px" }}>
            <MediaImage src={k.image_url} alt={k.nama} label={`Kandidat #${k.nomor_urut}`} height={160} />
            <strong>#{k.nomor_urut} — {k.nama}</strong>
            <div className="muted text-sm">{k.visi}</div>
            {canEdit ? (
                <div className="row">
                    <input
                        type="number"
                        min="0"
                        value={suara}
                        onChange={(e) => setSuara(e.target.value)}
                        style={{ width: "120px", padding: "8px 10px", borderRadius: "10px", border: "1.5px solid var(--line)" }}
                    />
                    <button
                        type="button"
                        className="btn btn-outline btn-sm"
                        onClick={() => router.post(`/admin/pemira/kandidat/${k.id}/suara`, { perolehan_suara: Number(suara) }, { preserveScroll: true })}
                    >
                        Simpan Suara
                    </button>
                </div>
            ) : (
                <div className="muted text-sm">Perolehan suara: <strong>{k.perolehan_suara ?? 0}</strong></div>
            )}
        </div>
    );
}

export default function Pemira({ pemiraList = [] }) {
    const { currentPengurus } = usePage().props;
    const canEdit = (currentPengurus?.editable_modules || []).includes("pemira");
    const form = useForm({ nama: "", tanggal_mulai: "", tanggal_selesai: "" });

    return (
        <AdminLayout title="Pemira" pageTitle="Kelola Pemilihan Raya (PEMIRA) HIMASTI">
            <div className="stack" style={{ gap: "24px" }}>
                {canEdit && (
                <form
                    onSubmit={(e) => {
                        e.preventDefault();
                        form.post("/admin/pemira", { onSuccess: () => form.reset() });
                    }}
                    className="card stack"
                >
                    <h2>Buat Jadwal Pemira Baru</h2>
                    <div className="grid-3">
                        <div className="field">
                            <label>Nama Pemira</label>
                            <input type="text" required value={form.data.nama} onChange={(e) => form.setData("nama", e.target.value)} />
                        </div>
                        <div className="field">
                            <label>Tanggal Mulai</label>
                            <input type="date" required value={form.data.tanggal_mulai} onChange={(e) => form.setData("tanggal_mulai", e.target.value)} />
                        </div>
                        <div className="field">
                            <label>Tanggal Selesai</label>
                            <input type="date" required value={form.data.tanggal_selesai} onChange={(e) => form.setData("tanggal_selesai", e.target.value)} />
                        </div>
                    </div>
                    <button type="submit" className="btn btn-primary btn-sm" style={{ alignSelf: "flex-start" }}>Simpan Jadwal Pemira</button>
                </form>
                )}

                {pemiraList.map((pm) => <PemiraBlock key={pm.id} pm={pm} canEdit={canEdit} />)}
            </div>
        </AdminLayout>
    );
}
