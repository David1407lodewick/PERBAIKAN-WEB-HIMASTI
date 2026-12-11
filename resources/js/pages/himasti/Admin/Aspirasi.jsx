import React, { useState } from "react";
import { router, usePage } from "@inertiajs/react";
import AdminLayout from "../../../himasti/layouts/AdminLayout";
import { generalStatusBadge } from "../../../himasti/lib/format";

function AspirasiCard({ a, canEdit }) {
    const [isi, setIsi] = useState("");
    const [status, setStatus] = useState(a.status);

    const submit = (e) => {
        e.preventDefault();
        router.post(`/admin/aspirasi/${a.id}/tanggapi`, { isi, status }, {
            preserveScroll: true,
            onSuccess: () => setIsi(""),
        });
    };

    return (
        <div className="card stack" style={{ gap: "12px" }}>
            <div className="row-between">
                <div className="row">
                    <span className={`badge ${a.kategori_class || "badge-info"}`}>{a.kategori}</span>
                    <span className="muted text-sm">{a.dibuat_pada}</span>
                </div>
                <span className={`badge ${a.status_class || generalStatusBadge(a.status)}`}>{a.status}</span>
            </div>
            <h3 style={{ fontSize: "20px" }}>{a.judul}</h3>
            <div className="muted text-sm">Pengirim: <strong>{a.pengirim}</strong></div>
            <p style={{ whiteSpace: "pre-line", color: "var(--ink-soft)" }}>{a.isi}</p>

            {a.tanggapan?.length > 0 && (
                <div className="stack" style={{ gap: "8px", padding: "14px", background: "var(--surface)", borderRadius: "14px" }}>
                    <strong>Riwayat Tanggapan MPH:</strong>
                    {a.tanggapan.map((t) => (
                        <div key={t.id}>
                            <p>{t.isi}</p>
                            <div className="muted text-sm">{t.oleh} &middot; {t.waktu}</div>
                        </div>
                    ))}
                </div>
            )}

            {canEdit && (
                <form onSubmit={submit} className="stack" style={{ gap: "10px", paddingTop: "10px", borderTop: "1px solid var(--line)" }}>
                    <textarea
                        rows={2}
                        required
                        placeholder="Tulis tanggapan resmi MPH atas aspirasi ini..."
                        value={isi}
                        onChange={(e) => setIsi(e.target.value)}
                        style={{ width: "100%", padding: "10px 14px", borderRadius: "12px", border: "1.5px solid var(--line)", fontSize: "15.5px" }}
                    />
                    <div className="row">
                        <select
                            value={status}
                            onChange={(e) => setStatus(e.target.value)}
                            style={{ padding: "9px 12px", borderRadius: "10px", border: "1.5px solid var(--line)" }}
                        >
                            <option value="Baru">Status: Baru</option>
                            <option value="Diproses">Status: Diproses</option>
                            <option value="Selesai">Status: Selesai</option>
                        </select>
                        <button type="submit" className="btn btn-primary btn-sm">Kirim Tanggapan &amp; Simpan Status</button>
                    </div>
                </form>
            )}
        </div>
    );
}

export default function Aspirasi({ aspirasis = [], filters = {} }) {
    const { currentPengurus } = usePage().props;
    const canEdit = (currentPengurus?.editable_modules || []).includes("aspirasi");
    const [kategori, setKategori] = useState(filters.kategori || "");
    const [status, setStatus] = useState(filters.status || "");

    const applyFilter = (e) => {
        e.preventDefault();
        router.get("/admin/aspirasi", { kategori: kategori || undefined, status: status || undefined }, { preserveState: true });
    };

    return (
        <AdminLayout title="Aspirasi Anggota" pageTitle="Kelola Aspirasi Mahasiswa (MPH)">
            <div className="stack" style={{ gap: "20px" }}>
                <div className="alert alert-info" style={{ marginBottom: 0 }}>
                    <strong>Proteksi Privasi:</strong> Nama dan NIM pengirim aspirasi yang memilih opsi <strong>Anonim</strong> disembunyikan secara ketat oleh sistem dari siapa pun, termasuk MPH dan Super Admin.
                </div>

                <form onSubmit={applyFilter} className="card grid-3" style={{ alignItems: "end" }}>
                    <div className="field">
                        <label>Kategori</label>
                        <select value={kategori} onChange={(e) => setKategori(e.target.value)}>
                            <option value="">Semua Kategori</option>
                            <option value="Akademik">Akademik</option>
                            <option value="Fasilitas">Fasilitas</option>
                            <option value="Organisasi">Organisasi</option>
                            <option value="Kesejahteraan">Kesejahteraan</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div className="field">
                        <label>Status</label>
                        <select value={status} onChange={(e) => setStatus(e.target.value)}>
                            <option value="">Semua Status</option>
                            <option value="Baru">Baru</option>
                            <option value="Diproses">Diproses</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                    </div>
                    <div className="row">
                        <button type="submit" className="btn btn-primary btn-sm">Filter</button>
                        <button
                            type="button"
                            className="btn btn-outline btn-sm"
                            onClick={() => {
                                setKategori("");
                                setStatus("");
                                router.get("/admin/aspirasi");
                            }}
                        >
                            Reset
                        </button>
                    </div>
                </form>

                {aspirasis.length === 0 ? (
                    <div className="card empty">Belum ada aspirasi masuk.</div>
                ) : (
                    aspirasis.map((a) => <AspirasiCard key={a.id} a={a} canEdit={canEdit} />)
                )}
            </div>
        </AdminLayout>
    );
}
