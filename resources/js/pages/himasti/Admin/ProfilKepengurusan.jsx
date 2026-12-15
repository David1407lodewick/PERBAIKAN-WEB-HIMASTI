import React, { useState } from "react";
import { router, useForm, usePage } from "@inertiajs/react";
import AdminLayout from "../../../himasti/layouts/AdminLayout";
import { MediaImage } from "../../../himasti/components/SharedUI";

export default function ProfilKepengurusan({
    tab = "profil",
    profilForm = {},
    periodeAktifId,
    periodes = [],
    divisis = [],
    pengurusList = [],
    banners = [],
}) {
    const { currentPengurus } = usePage().props;
    const canEdit = (currentPengurus?.editable_modules || []).includes("profil_kepengurusan");
    const [activeTab, setActiveTab] = useState(tab);
    const activeDivisis = divisis.filter((d) => d.periode_aktif);

    const pForm = useForm({
        tentang: profilForm.tentang || "",
        visi: profilForm.visi || "",
        misi: profilForm.misi || "",
    });

    const perForm = useForm({
        nama: "",
        tahun_mulai: String(new Date().getFullYear()),
        tahun_selesai: String(new Date().getFullYear() + 1),
        aktif: false,
    });

    const divForm = useForm({
        periode_id: periodeAktifId || periodes[0]?.id || "",
        nama: "",
        deskripsi: "",
        pengelola_akademik: false,
        foto: null,
    });

    const pgForm = useForm({
        periode_id: periodeAktifId || periodes[0]?.id || "",
        divisi_id: "",
        nama: "",
        jabatan: "",
        urutan: "10",
        foto: null,
    });

    const banForm = useForm({
        judul: "",
        tautan: "",
        tampil_mulai: "",
        tampil_sampai: "",
        urutan: "1",
        gambar: null,
    });

    const replacePhoto = (url, fieldName, file) => {
        if (!file) return;
        router.post(url, { [fieldName]: file }, { forceFormData: true, preserveScroll: true });
    };

    return (
        <AdminLayout title="Profil & Kepengurusan" pageTitle="Profil Organisasi, Periode, Divisi, Pengurus & Banner">
            <div className="stack" style={{ gap: "24px" }}>
                <div className="tabs">
                    {[
                        ["profil", "Profil & Visi Misi"],
                        ["periode", "Periode & Arsip"],
                        ["divisi", "Divisi"],
                        ["pengurus", "Struktur Pengurus"],
                        ["banner", "Banner Beranda"],
                    ].map(([key, label]) => (
                        <button key={key} type="button" className={`tab ${activeTab === key ? "active" : ""}`} onClick={() => setActiveTab(key)}>
                            {label}
                        </button>
                    ))}
                </div>

                {activeTab === "profil" && (
                    <form
                        onSubmit={(e) => {
                            e.preventDefault();
                            pForm.post("/admin/profil-organisasi");
                        }}
                        className="card stack"
                    >
                        <h2>Profil, Visi &amp; Misi HIMASTI</h2>
                        <div className="field">
                            <label>Profil / Tentang HIMASTI</label>
                            <textarea rows={5} required disabled={!canEdit} value={pForm.data.tentang} onChange={(e) => pForm.setData("tentang", e.target.value)} />
                        </div>
                        <div className="field">
                            <label>Visi</label>
                            <textarea rows={3} required disabled={!canEdit} value={pForm.data.visi} onChange={(e) => pForm.setData("visi", e.target.value)} />
                        </div>
                        <div className="field">
                            <label>Misi</label>
                            <textarea rows={5} required disabled={!canEdit} value={pForm.data.misi} onChange={(e) => pForm.setData("misi", e.target.value)} />
                        </div>
                        {canEdit && (
                            <button type="submit" className="btn btn-primary" disabled={pForm.processing} style={{ alignSelf: "flex-start" }}>
                                Simpan Profil Organisasi
                            </button>
                        )}
                    </form>
                )}

                {activeTab === "periode" && (
                    <div className={canEdit ? "grid-2" : "stack"} style={{ alignItems: "start" }}>
                        {canEdit && (
                        <form
                            onSubmit={(e) => {
                                e.preventDefault();
                                perForm.post("/admin/periode", { onSuccess: () => perForm.reset("nama", "aktif") });
                            }}
                            className="card stack"
                        >
                            <h2>Tambah Periode Kepengurusan</h2>
                            <div className="field">
                                <label>Nama Periode</label>
                                <input type="text" required placeholder="Contoh: 2026/2027" value={perForm.data.nama} onChange={(e) => perForm.setData("nama", e.target.value)} />
                            </div>
                            <div className="grid-2">
                                <div className="field">
                                    <label>Tahun Mulai</label>
                                    <input type="number" required value={perForm.data.tahun_mulai} onChange={(e) => perForm.setData("tahun_mulai", e.target.value)} />
                                </div>
                                <div className="field">
                                    <label>Tahun Selesai</label>
                                    <input type="number" required value={perForm.data.tahun_selesai} onChange={(e) => perForm.setData("tahun_selesai", e.target.value)} />
                                </div>
                            </div>
                            <label className="row" style={{ cursor: "pointer", fontWeight: 700 }}>
                                <input type="checkbox" checked={perForm.data.aktif} onChange={(e) => perForm.setData("aktif", e.target.checked)} style={{ width: "18px", height: "18px" }} />
                                Langsung jadikan periode aktif
                            </label>
                            <button type="submit" className="btn btn-primary btn-sm" style={{ alignSelf: "flex-start" }}>
                                Simpan Periode
                            </button>
                        </form>
                        )}

                        <div className="card stack">
                            <h2>Daftar Periode &amp; Arsip</h2>
                            <div className="table-wrap">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Periode</th>
                                            <th>Divisi / Pengurus</th>
                                            <th>Status</th>
                                            {canEdit && <th>Aksi</th>}
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {periodes.map((p) => (
                                            <tr key={p.id}>
                                                <td><strong>{p.nama}</strong></td>
                                                <td className="muted">{p.divisi_count} divisi &middot; {p.pengurus_count} pengurus</td>
                                                <td>
                                                    <span className={`badge ${p.aktif ? "badge-ok" : "badge-gray"}`}>
                                                        {p.aktif ? "Periode Aktif" : "Arsip (Hanya Baca)"}
                                                    </span>
                                                </td>
                                                {canEdit && (
                                                    <td>
                                                        {!p.aktif && (
                                                            <button
                                                                type="button"
                                                                className="btn btn-outline btn-sm"
                                                                onClick={() => router.post(`/admin/periode/${p.id}/aktifkan`)}
                                                            >
                                                                Aktifkan
                                                            </button>
                                                        )}
                                                    </td>
                                                )}
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                )}

                {activeTab === "divisi" && (
                    <div className="stack" style={{ gap: "24px" }}>
                        {canEdit && (
                        <form
                            onSubmit={(e) => {
                                e.preventDefault();
                                divForm.post("/admin/divisi", {
                                    forceFormData: true,
                                    onSuccess: () => divForm.reset("nama", "deskripsi", "pengelola_akademik", "foto"),
                                });
                            }}
                            className="card stack"
                        >
                            <h2>Tambah Divisi (Periode Aktif)</h2>
                            <div className="grid-2">
                                <div className="field">
                                    <label>Nama Divisi</label>
                                    <input type="text" required value={divForm.data.nama} onChange={(e) => divForm.setData("nama", e.target.value)} />
                                </div>
                                <div className="field">
                                    <label>Foto / Sampul Divisi (JPG/PNG/WEBP, Maks. 2 MB)</label>
                                    <input type="file" accept=".jpg,.jpeg,.png,.webp" onChange={(e) => divForm.setData("foto", e.target.files[0])} />
                                </div>
                            </div>
                            <div className="field">
                                <label>Deskripsi Singkat</label>
                                <textarea rows={3} value={divForm.data.deskripsi} onChange={(e) => divForm.setData("deskripsi", e.target.value)} />
                            </div>
                            <label className="row" style={{ cursor: "pointer", fontWeight: 700 }}>
                                <input
                                    type="checkbox"
                                    checked={divForm.data.pengelola_akademik}
                                    onChange={(e) => divForm.setData("pengelola_akademik", e.target.checked)}
                                    style={{ width: "18px", height: "18px" }}
                                />
                                <span>
                                    Divisi Pengelola Akademik{" "}
                                    <span className="muted" style={{ fontWeight: 500, fontSize: "14px" }}>
                                        (Ketua Divisi dapat mengelola modul Bank Soal, Tutor Sebaya, dan Kalender Akademik)
                                    </span>
                                </span>
                            </label>
                            <button type="submit" className="btn btn-primary btn-sm" style={{ alignSelf: "flex-start" }}>
                                Tambah Divisi
                            </button>
                        </form>
                        )}

                        <div className="grid-3">
                            {divisis.map((d) => (
                                <div key={d.id} className="card stack" style={{ justifyContent: "space-between", gap: "12px" }}>
                                    <div className="stack" style={{ gap: "10px" }}>
                                        <MediaImage src={d.image_url} alt={d.nama} label={d.nama} height={155} />
                                        <div className="row">
                                            <span className={`badge ${d.periode_aktif ? "badge-ok" : "badge-gray"}`}>{d.periode_nama}</span>
                                            {d.pengelola_akademik && <span className="badge badge-info">Pengelola Akademik</span>}
                                        </div>
                                        <h3 style={{ fontSize: "19px" }}>{d.nama}</h3>
                                        <p className="muted text-sm">{d.deskripsi || "-"}</p>
                                    </div>
                                    {canEdit && d.periode_aktif && (
                                        <div className="row-between" style={{ paddingTop: "10px", borderTop: "1px solid var(--line)" }}>
                                            <label className="btn btn-outline btn-sm" style={{ cursor: "pointer" }}>
                                                Ganti Foto
                                                <input
                                                    type="file"
                                                    hidden
                                                    accept=".jpg,.jpeg,.png,.webp"
                                                    onChange={(e) => replacePhoto(`/admin/divisi/${d.id}/foto`, "foto", e.target.files[0])}
                                                />
                                            </label>
                                            <button
                                                type="button"
                                                className="btn btn-danger btn-sm"
                                                onClick={() => confirm(`Hapus divisi ${d.nama}?`) && router.delete(`/admin/divisi/${d.id}`)}
                                            >
                                                Hapus
                                            </button>
                                        </div>
                                    )}
                                </div>
                            ))}
                        </div>
                    </div>
                )}

                {activeTab === "pengurus" && (
                    <div className="stack" style={{ gap: "24px" }}>
                        {canEdit && (
                        <form
                            onSubmit={(e) => {
                                e.preventDefault();
                                pgForm.post("/admin/pengurus", {
                                    forceFormData: true,
                                    onSuccess: () => pgForm.reset("nama", "jabatan", "foto"),
                                });
                            }}
                            className="card stack"
                        >
                            <h2>Tambah Pengurus (Periode Aktif)</h2>
                            <div className="grid-3">
                                <div className="field">
                                    <label>Nama Lengkap</label>
                                    <input type="text" required value={pgForm.data.nama} onChange={(e) => pgForm.setData("nama", e.target.value)} />
                                </div>
                                <div className="field">
                                    <label>Jabatan</label>
                                    <input type="text" required placeholder="Contoh: Ketua HIMASTI / Kepala Divisi" value={pgForm.data.jabatan} onChange={(e) => pgForm.setData("jabatan", e.target.value)} />
                                </div>
                                <div className="field">
                                    <label>Divisi (kosongkan jika BPH/MPH Inti)</label>
                                    <select value={pgForm.data.divisi_id} onChange={(e) => pgForm.setData("divisi_id", e.target.value)}>
                                        <option value="">Inti (BPH / MPH)</option>
                                        {activeDivisis.map((d) => (
                                            <option key={d.id} value={d.id}>{d.nama}</option>
                                        ))}
                                    </select>
                                </div>
                            </div>
                            <div className="grid-2">
                                <div className="field">
                                    <label>Urutan Tampil</label>
                                    <input type="number" min="1" value={pgForm.data.urutan} onChange={(e) => pgForm.setData("urutan", e.target.value)} />
                                </div>
                                <div className="field">
                                    <label>Foto Pengurus (JPG/PNG/WEBP, Maks. 2 MB)</label>
                                    <input type="file" accept=".jpg,.jpeg,.png,.webp" onChange={(e) => pgForm.setData("foto", e.target.files[0])} />
                                </div>
                            </div>
                            <button type="submit" className="btn btn-primary btn-sm" style={{ alignSelf: "flex-start" }}>
                                Tambah Pengurus
                            </button>
                        </form>
                        )}

                        <div className="card table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Foto</th>
                                        <th>Nama &amp; Jabatan</th>
                                        <th>Divisi / Periode</th>
                                        {canEdit && <th>Aksi</th>}
                                    </tr>
                                </thead>
                                <tbody>
                                    {pengurusList.map((pg) => (
                                        <tr key={pg.id}>
                                            <td style={{ width: "86px" }}>
                                                <MediaImage src={pg.image_url} alt={pg.nama} label="" height={62} />
                                            </td>
                                            <td>
                                                <strong>{pg.nama}</strong>
                                                <div className="muted text-sm">{pg.jabatan}</div>
                                            </td>
                                            <td>
                                                <span className="badge badge-info">{pg.divisi_nama}</span>{" "}
                                                <span className={`badge ${pg.periode_aktif ? "badge-ok" : "badge-gray"}`}>{pg.periode_nama}</span>
                                            </td>
                                            {canEdit && (
                                                <td>
                                                    {pg.periode_aktif ? (
                                                        <div className="row">
                                                            <label className="btn btn-outline btn-sm" style={{ cursor: "pointer" }}>
                                                                Ganti Foto
                                                                <input
                                                                    type="file"
                                                                    hidden
                                                                    accept=".jpg,.jpeg,.png,.webp"
                                                                    onChange={(e) => replacePhoto(`/admin/pengurus/${pg.id}/foto`, "foto", e.target.files[0])}
                                                                />
                                                            </label>
                                                            <button
                                                                type="button"
                                                                className="btn btn-danger btn-sm"
                                                                onClick={() => confirm(`Hapus pengurus ${pg.nama}?`) && router.delete(`/admin/pengurus/${pg.id}`)}
                                                            >
                                                                Hapus
                                                            </button>
                                                        </div>
                                                    ) : (
                                                        <span className="muted text-sm">Arsip</span>
                                                    )}
                                                </td>
                                            )}
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </div>
                )}

                {activeTab === "banner" && (
                    <div className={canEdit ? "grid-2" : "stack"} style={{ alignItems: "start" }}>
                        {canEdit && (
                        <form
                            onSubmit={(e) => {
                                e.preventDefault();
                                banForm.post("/admin/banner", {
                                    forceFormData: true,
                                    onSuccess: () => banForm.reset(),
                                });
                            }}
                            className="card stack"
                        >
                            <h2>Tambah Banner Beranda Terjadwal</h2>
                            <div className="field">
                                <label>Judul Banner</label>
                                <input type="text" required value={banForm.data.judul} onChange={(e) => banForm.setData("judul", e.target.value)} />
                            </div>
                            <div className="field">
                                <label>Tautan Tujuan (opsional)</label>
                                <input type="text" placeholder="/event atau https://..." value={banForm.data.tautan} onChange={(e) => banForm.setData("tautan", e.target.value)} />
                            </div>
                            <div className="grid-2">
                                <div className="field">
                                    <label>Tampil Mulai</label>
                                    <input type="date" required value={banForm.data.tampil_mulai} onChange={(e) => banForm.setData("tampil_mulai", e.target.value)} />
                                </div>
                                <div className="field">
                                    <label>Tampil Sampai</label>
                                    <input type="date" required value={banForm.data.tampil_sampai} onChange={(e) => banForm.setData("tampil_sampai", e.target.value)} />
                                </div>
                            </div>
                            <div className="grid-2">
                                <div className="field">
                                    <label>Urutan</label>
                                    <input type="number" min="1" value={banForm.data.urutan} onChange={(e) => banForm.setData("urutan", e.target.value)} />
                                </div>
                                <div className="field">
                                    <label>Gambar (JPG/PNG/WEBP, Maks. 2 MB)</label>
                                    <input type="file" accept=".jpg,.jpeg,.png,.webp" onChange={(e) => banForm.setData("gambar", e.target.files[0])} />
                                </div>
                            </div>
                            <button type="submit" className="btn btn-primary btn-sm" style={{ alignSelf: "flex-start" }}>
                                Simpan Banner
                            </button>
                        </form>
                        )}

                        <div className="card stack">
                            <h2>Daftar Banner Terjadwal</h2>
                            {banners.length === 0 ? (
                                <div className="empty">Belum ada banner terjadwal.</div>
                            ) : (
                                banners.map((b) => (
                                    <div key={b.id} className="card stack" style={{ background: "var(--surface)", gap: "10px", padding: "16px" }}>
                                        <MediaImage src={b.image_url} alt={b.judul} label={b.judul} height={150} />
                                        <strong>{b.judul}</strong>
                                        <div className="muted text-sm">{b.tampil_mulai} s.d. {b.tampil_sampai} {b.tautan ? `· ${b.tautan}` : ""}</div>
                                        {canEdit && (
                                            <div className="row">
                                                <label className="btn btn-outline btn-sm" style={{ cursor: "pointer" }}>
                                                    Ganti Gambar
                                                    <input
                                                        type="file"
                                                        hidden
                                                        accept=".jpg,.jpeg,.png,.webp"
                                                        onChange={(e) => replacePhoto(`/admin/banner/${b.id}/foto`, "gambar", e.target.files[0])}
                                                    />
                                                </label>
                                                <button
                                                    type="button"
                                                    className="btn btn-danger btn-sm"
                                                    onClick={() => confirm(`Hapus banner "${b.judul}"?`) && router.delete(`/admin/banner/${b.id}`)}
                                                >
                                                    Hapus
                                                </button>
                                            </div>
                                        )}
                                    </div>
                                ))
                            )}
                        </div>
                    </div>
                )}
            </div>
        </AdminLayout>
    );
}
