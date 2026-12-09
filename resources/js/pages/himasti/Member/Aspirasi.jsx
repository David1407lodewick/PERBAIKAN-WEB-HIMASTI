import React from "react";
import { useForm } from "@inertiajs/react";
import MemberLayout from "../../../himasti/layouts/MemberLayout";
import { generalStatusBadge } from "../../../himasti/lib/format";

export default function Aspirasi({ aspirasis = [] }) {
    const form = useForm({
        kategori: "Akademik",
        judul: "",
        isi: "",
        anonim: false,
    });

    const submit = (e) => {
        e.preventDefault();
        form.post("/portal/aspirasi", {
            onSuccess: () => form.reset("judul", "isi", "anonim"),
        });
    };

    return (
        <MemberLayout title="Aspirasi ke MPH" pageTitle="Sampaikan Aspirasi ke MPH">
            <div className="stack" style={{ gap: "24px" }}>
                <form onSubmit={submit} className="card stack">
                    <h2>Kirim Aspirasi Baru</h2>
                    <div className="grid-2">
                        <div className="field">
                            <label htmlFor="kategori">Kategori Aspirasi</label>
                            <select id="kategori" value={form.data.kategori} onChange={(e) => form.setData("kategori", e.target.value)}>
                                <option value="Akademik">Akademik</option>
                                <option value="Fasilitas">Fasilitas</option>
                                <option value="Organisasi">Organisasi</option>
                                <option value="Kesejahteraan">Kesejahteraan</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div className="field">
                            <label htmlFor="judul">Judul Singkat</label>
                            <input id="judul" type="text" required value={form.data.judul} onChange={(e) => form.setData("judul", e.target.value)} />
                        </div>
                    </div>
                    <div className="field">
                        <label htmlFor="isi">Isi Aspirasi / Masukan</label>
                        <textarea id="isi" rows={4} required value={form.data.isi} onChange={(e) => form.setData("isi", e.target.value)} />
                    </div>
                    <label className="row" style={{ cursor: "pointer", fontWeight: 700 }}>
                        <input
                            type="checkbox"
                            checked={form.data.anonim}
                            onChange={(e) => form.setData("anonim", e.target.checked)}
                            style={{ width: "18px", height: "18px" }}
                        />
                        Kirim secara Anonim (Identitas Anda disembunyikan dari MPH dan Super Admin)
                    </label>
                    <button type="submit" className="btn btn-primary" disabled={form.processing} style={{ alignSelf: "flex-start" }}>
                        {form.processing ? "Mengirim..." : "Kirim Aspirasi"}
                    </button>
                </form>

                <div className="card stack">
                    <h2>Riwayat Aspirasi Saya ({aspirasis.length})</h2>
                    {aspirasis.length === 0 ? (
                        <div className="empty">Anda belum mengirim aspirasi.</div>
                    ) : (
                        <div className="stack">
                            {aspirasis.map((a) => (
                                <div key={a.id} className="card stack" style={{ background: "var(--surface)", gap: "10px" }}>
                                    <div className="row-between">
                                        <div className="row">
                                            <span className="badge badge-info">{a.kategori}</span>
                                            {a.anonim && <span className="badge badge-gray">Anonim</span>}
                                            <span className="muted text-sm">{a.dibuat_pada}</span>
                                        </div>
                                        <span className={`badge ${generalStatusBadge(a.status)}`}>{a.status}</span>
                                    </div>
                                    <h3 style={{ fontSize: "19px" }}>{a.judul}</h3>
                                    <p style={{ whiteSpace: "pre-line" }}>{a.isi}</p>
                                    {a.tanggapan?.length > 0 && (
                                        <div className="stack" style={{ gap: "8px", paddingTop: "10px", borderTop: "1px solid var(--line)" }}>
                                            <strong style={{ fontSize: "15px" }}>Tanggapan Resmi MPH:</strong>
                                            {a.tanggapan.map((t) => (
                                                <div key={t.id} style={{ background: "#FFFFFF", border: "1px solid var(--line)", borderRadius: "12px", padding: "12px" }}>
                                                    <p>{t.isi}</p>
                                                    <div className="muted text-sm" style={{ marginTop: "4px" }}>
                                                        {t.oleh} &middot; {t.waktu}
                                                    </div>
                                                </div>
                                            ))}
                                        </div>
                                    )}
                                </div>
                            ))}
                        </div>
                    )}
                </div>
            </div>
        </MemberLayout>
    );
}
