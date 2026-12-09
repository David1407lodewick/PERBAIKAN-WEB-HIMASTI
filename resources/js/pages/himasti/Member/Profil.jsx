import React from "react";
import { useForm, usePage } from "@inertiajs/react";
import MemberLayout from "../../../himasti/layouts/MemberLayout";
import { MediaImage } from "../../../himasti/components/SharedUI";
import { anggotaStatusBadge } from "../../../himasti/lib/format";

export default function Profil() {
    const { currentAnggota } = usePage().props;

    const form = useForm({
        no_hp: currentAnggota?.no_hp || "",
        bio: currentAnggota?.bio || "",
        foto: null,
    });

    const submit = (e) => {
        e.preventDefault();
        form.post("/portal/profil", {
            forceFormData: true,
            onSuccess: () => form.setData("foto", null),
        });
    };

    return (
        <MemberLayout title="Profil Saya" pageTitle="Profil Anggota (Data SDI & Tambahan)">
            <div className="grid-2" style={{ alignItems: "start" }}>
                <div className="card stack">
                    <h2>Data Akademik SDI (Terkunci)</h2>
                    <p className="muted text-sm">
                        Data pokok berasal dari sistem SDI Institut Teknologi Del dan tidak dapat diubah secara manual.
                    </p>
                    <MediaImage src={currentAnggota?.image_url} alt={currentAnggota?.nama} label="Foto Profil" height={220} />
                    <div className="row">
                        <span className={`badge ${anggotaStatusBadge(currentAnggota?.status)}`}>Status: {currentAnggota?.status}</span>
                        {currentAnggota?.kelas && <span className="badge badge-info">Kelas {currentAnggota.kelas}</span>}
                    </div>
                    <div className="stack" style={{ gap: "10px", paddingTop: "8px", borderTop: "1px solid var(--line)" }}>
                        <div className="row-between"><span className="muted">NIM</span><strong>{currentAnggota?.nim}</strong></div>
                        <div className="row-between"><span className="muted">Nama Lengkap</span><strong>{currentAnggota?.nama}</strong></div>
                        <div className="row-between"><span className="muted">Program Studi</span><strong>{currentAnggota?.program_studi}</strong></div>
                        <div className="row-between"><span className="muted">Angkatan</span><strong>{currentAnggota?.angkatan}</strong></div>
                        <div className="row-between"><span className="muted">Email SDI</span><strong>{currentAnggota?.email}</strong></div>
                    </div>
                </div>

                <form onSubmit={submit} className="card stack">
                    <h2>Perbarui Data Tambahan &amp; Foto Profil</h2>
                    <div className="field">
                        <label htmlFor="no_hp">Nomor HP / WhatsApp</label>
                        <input id="no_hp" type="text" value={form.data.no_hp} onChange={(e) => form.setData("no_hp", e.target.value)} />
                    </div>
                    <div className="field">
                        <label htmlFor="bio">Bio / Minat Bidang</label>
                        <textarea id="bio" rows={4} value={form.data.bio} onChange={(e) => form.setData("bio", e.target.value)} />
                    </div>
                    <div className="field">
                        <label htmlFor="foto">Ganti Foto Profil (JPG/PNG/WEBP, Maks. 2 MB)</label>
                        <input id="foto" type="file" accept=".jpg,.jpeg,.png,.webp" onChange={(e) => form.setData("foto", e.target.files[0])} />
                    </div>
                    <button type="submit" className="btn btn-primary" disabled={form.processing} style={{ alignSelf: "flex-start" }}>
                        {form.processing ? "Menyimpan..." : "Simpan Perubahan Profil"}
                    </button>
                </form>
            </div>
        </MemberLayout>
    );
}
