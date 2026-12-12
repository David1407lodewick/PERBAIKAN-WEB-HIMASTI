import React from "react";
import { router, useForm, usePage } from "@inertiajs/react";
import AdminLayout from "../../../himasti/layouts/AdminLayout";
import { generalStatusBadge } from "../../../himasti/lib/format";

export default function AkunPengurus({ akuns = [], divisiList = [], isSuperAdmin = false }) {
    const { currentPengurus } = usePage().props;
    const canEdit = (currentPengurus?.editable_modules || []).includes("akun_pengurus");
    const form = useForm({
        nama: "",
        username: "",
        password: "",
        peran: "BPH",
        divisi_id: "",
    });

    return (
        <AdminLayout title="Akun Pengurus" pageTitle="Kelola Akun Pengurus & Hak Akses">
            <div className="stack" style={{ gap: "24px" }}>
                {canEdit && (
                <form
                    onSubmit={(e) => {
                        e.preventDefault();
                        form.post("/admin/akun-pengurus", { onSuccess: () => form.reset("nama", "username", "password", "divisi_id") });
                    }}
                    className="card stack"
                >
                    <h2>Tambah Akun Pengurus Baru</h2>
                    <div className="grid-3">
                        <div className="field">
                            <label>Nama Lengkap</label>
                            <input type="text" required value={form.data.nama} onChange={(e) => form.setData("nama", e.target.value)} />
                        </div>
                        <div className="field">
                            <label>Username</label>
                            <input type="text" required value={form.data.username} onChange={(e) => form.setData("username", e.target.value)} />
                        </div>
                        <div className="field">
                            <label>Kata Sandi (min. 8 karakter)</label>
                            <input type="password" minLength={8} required value={form.data.password} onChange={(e) => form.setData("password", e.target.value)} />
                        </div>
                    </div>
                    <div className="grid-2">
                        <div className="field">
                            <label>Peran</label>
                            <select value={form.data.peran} onChange={(e) => form.setData("peran", e.target.value)}>
                                {isSuperAdmin && <option value="Super Admin">Super Admin</option>}
                                <option value="BPH">BPH</option>
                                <option value="Ketua Divisi">Ketua Divisi</option>
                                <option value="Bendahara">Bendahara</option>
                                <option value="Panitia Pemira">Panitia Pemira</option>
                                <option value="MPH">MPH</option>
                            </select>
                        </div>
                        {form.data.peran === "Ketua Divisi" && (
                            <div className="field">
                                <label>Divisi yang Dikelola (wajib untuk Ketua Divisi)</label>
                                <select required value={form.data.divisi_id} onChange={(e) => form.setData("divisi_id", e.target.value)}>
                                    <option value="">Pilih Divisi...</option>
                                    {divisiList.map((d) => (
                                        <option key={d.id} value={d.id}>
                                            {d.nama} {d.pengelola_akademik ? "(Pengelola Akademik)" : ""}
                                        </option>
                                    ))}
                                </select>
                            </div>
                        )}
                    </div>
                    <button type="submit" className="btn btn-primary btn-sm" style={{ alignSelf: "flex-start" }}>Buat Akun Pengurus</button>
                </form>
                )}

                <div className="card table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama &amp; Username</th>
                                <th>Peran</th>
                                <th>Divisi</th>
                                <th>Status</th>
                                {canEdit && <th>Aksi</th>}
                            </tr>
                        </thead>
                        <tbody>
                            {akuns.map((a) => (
                                <tr key={a.id}>
                                    <td>
                                        <strong>{a.nama}</strong>
                                        <div className="muted text-sm">@{a.username}</div>
                                    </td>
                                    <td><span className="badge badge-info">{a.peran}</span></td>
                                    <td className="muted">{a.divisi_nama || "-"}</td>
                                    <td><span className={`badge ${generalStatusBadge(a.status)}`}>{a.status}</span></td>
                                    {canEdit && (
                                        <td>
                                            {a.is_self ? (
                                                <span className="muted text-sm">Akun Anda</span>
                                            ) : a.locked_superadmin ? (
                                                <span className="muted text-sm">Dilindungi</span>
                                            ) : (
                                                <button
                                                    type="button"
                                                    className="btn btn-outline btn-sm"
                                                    onClick={() => router.post(`/admin/akun-pengurus/${a.id}/toggle`, {}, { preserveScroll: true })}
                                                >
                                                    {a.status === "Aktif" ? "Nonaktifkan" : "Aktifkan"}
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
        </AdminLayout>
    );
}
