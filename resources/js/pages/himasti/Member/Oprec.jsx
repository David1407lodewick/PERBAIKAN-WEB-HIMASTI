import React from "react";
import { useForm } from "@inertiajs/react";
import MemberLayout from "../../../himasti/layouts/MemberLayout";
import { generalStatusBadge } from "../../../himasti/lib/format";

export default function Oprec({ periodeOprecAktif, divisiList = [], sudahDaftarAktif = null, riwayatOprec = [] }) {
    const form = useForm({
        periode_oprec_id: periodeOprecAktif?.id || "",
        divisi_pilihan_id: divisiList[0]?.id || "",
        alasan: "",
    });

    const submit = (e) => {
        e.preventDefault();
        form.post("/portal/oprec");
    };

    return (
        <MemberLayout title="Open Recruitment" pageTitle="Open Recruitment Pengurus HIMASTI">
            <div className="stack" style={{ gap: "24px" }}>
                <div className="card stack">
                    <h2>Status Pendaftaran Periode Saat Ini</h2>
                    {!periodeOprecAktif ? (
                        <div className="empty">Belum ada periode Open Recruitment aktif saat ini.</div>
                    ) : sudahDaftarAktif ? (
                        <div className="alert alert-info" style={{ marginBottom: 0 }}>
                            <div className="row-between">
                                <div>
                                    <strong>Anda sudah mendaftar pada {periodeOprecAktif.nama}</strong>
                                    <div style={{ marginTop: "4px" }}>Divisi pilihan: <strong>{sudahDaftarAktif.divisi_nama}</strong></div>
                                    {sudahDaftarAktif.catatan && <div style={{ marginTop: "4px" }}>Catatan panitia: {sudahDaftarAktif.catatan}</div>}
                                </div>
                                <span className={`badge ${generalStatusBadge(sudahDaftarAktif.status)}`}>{sudahDaftarAktif.status}</span>
                            </div>
                        </div>
                    ) : !periodeOprecAktif.sedang_dibuka ? (
                        <div className="alert alert-warn" style={{ marginBottom: 0 }}>
                            Periode {periodeOprecAktif.nama} sedang ditutup ({periodeOprecAktif.tanggal_buka} s.d. {periodeOprecAktif.tanggal_tutup}).
                        </div>
                    ) : (
                        <form onSubmit={submit} className="stack">
                            <div className="alert alert-ok" style={{ marginBottom: 0 }}>
                                <strong>{periodeOprecAktif.nama}</strong> dibuka sampai <strong>{periodeOprecAktif.tanggal_tutup}</strong>.
                            </div>
                            <div className="field">
                                <label htmlFor="divisi_pilihan_id">Pilih Divisi Tujuan</label>
                                <select
                                    id="divisi_pilihan_id"
                                    required
                                    value={form.data.divisi_pilihan_id}
                                    onChange={(e) => form.setData("divisi_pilihan_id", e.target.value)}
                                >
                                    {divisiList.map((d) => (
                                        <option key={d.id} value={d.id}>{d.nama}</option>
                                    ))}
                                </select>
                            </div>
                            <div className="field">
                                <label htmlFor="alasan">Motivasi &amp; Alasan Bergabung (min. 15 karakter)</label>
                                <textarea
                                    id="alasan"
                                    rows={4}
                                    required
                                    value={form.data.alasan}
                                    onChange={(e) => form.setData("alasan", e.target.value)}
                                />
                            </div>
                            <button type="submit" className="btn btn-primary" disabled={form.processing} style={{ alignSelf: "flex-start" }}>
                                {form.processing ? "Mengirim..." : "Kirim Pendaftaran Oprec"}
                            </button>
                        </form>
                    )}
                </div>

                <div className="card stack">
                    <h2>Riwayat Pendaftaran Oprec Saya</h2>
                    {riwayatOprec.length === 0 ? (
                        <div className="empty">Belum ada riwayat pendaftaran.</div>
                    ) : (
                        <div className="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Periode</th>
                                        <th>Divisi Pilihan</th>
                                        <th>Status</th>
                                        <th>Catatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {riwayatOprec.map((r) => (
                                        <tr key={r.id}>
                                            <td><strong>{r.periode_nama}</strong></td>
                                            <td>{r.divisi_nama}</td>
                                            <td><span className={`badge ${generalStatusBadge(r.status)}`}>{r.status}</span></td>
                                            <td className="muted">{r.catatan || "-"}</td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    )}
                </div>
            </div>
        </MemberLayout>
    );
}
