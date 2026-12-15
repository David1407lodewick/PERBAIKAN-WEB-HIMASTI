import React, { useState } from "react";
import { router, usePage } from "@inertiajs/react";
import AdminLayout from "../../../himasti/layouts/AdminLayout";
import { formatRupiah, generalStatusBadge } from "../../../himasti/lib/format";

function PendingRow({ p, canEdit }) {
    const [alasan, setAlasan] = useState("");
    return (
        <div className="card stack" style={{ background: "var(--surface)", gap: "12px" }}>
            <div className="row-between">
                <div>
                    <strong>{p.nama}</strong> ({p.nomor}) &middot; <span className="muted">{p.email}</span>
                    <div className="muted text-sm">
                        Event: <strong>{p.event_judul}</strong> &middot; Biaya: <strong>{formatRupiah(p.event_biaya)}</strong>
                    </div>
                </div>
                {p.bukti_url && (
                    <a href={p.bukti_url} target="_blank" rel="noopener noreferrer" className="btn btn-outline btn-sm">
                        Lihat Bukti Bayar
                    </a>
                )}
            </div>
            {canEdit && (
                <div className="row">
                    <button
                        type="button"
                        className="btn btn-primary btn-sm"
                        onClick={() => router.post(`/admin/verifikasi-bayar/${p.id}`, { keputusan: "setujui" })}
                    >
                        Setujui (Sah Terdaftar)
                    </button>
                    <input
                        type="text"
                        placeholder="Alasan penolakan (wajib jika ditolak)..."
                        value={alasan}
                        onChange={(e) => setAlasan(e.target.value)}
                        style={{ flex: 1, minWidth: "240px", padding: "9px 12px", borderRadius: "10px", border: "1.5px solid var(--line)" }}
                    />
                    <button
                        type="button"
                        className="btn btn-danger btn-sm"
                        onClick={() => router.post(`/admin/verifikasi-bayar/${p.id}`, { keputusan: "tolak", alasan_tolak: alasan })}
                    >
                        Tolak
                    </button>
                </div>
            )}
        </div>
    );
}

export default function VerifikasiBayar({ pending = [], riwayat = [] }) {
    const { currentPengurus } = usePage().props;
    const canEdit = (currentPengurus?.editable_modules || []).includes("verifikasi_bayar");

    return (
        <AdminLayout title="Verifikasi Pembayaran Event" pageTitle="Verifikasi Bukti Pembayaran Peserta Event">
            <div className="stack" style={{ gap: "24px" }}>
                <div className="card stack">
                    <h2>Menunggu Verifikasi ({pending.length})</h2>
                    {pending.length === 0 ? (
                        <div className="empty">Tidak ada bukti pembayaran yang menunggu verifikasi saat ini.</div>
                    ) : (
                        pending.map((p) => <PendingRow key={p.id} p={p} canEdit={canEdit} />)
                    )}
                </div>

                <div className="card stack">
                    <h2>Riwayat Verifikasi Terbaru</h2>
                    {riwayat.length === 0 ? (
                        <div className="empty">Belum ada riwayat verifikasi.</div>
                    ) : (
                        <div className="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Nomor</th>
                                        <th>Peserta</th>
                                        <th>Event</th>
                                        <th>Status</th>
                                        <th>Verifikator</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {riwayat.map((r) => (
                                        <tr key={r.id}>
                                            <td><strong>{r.nomor}</strong></td>
                                            <td>{r.nama}</td>
                                            <td>{r.event_judul}</td>
                                            <td><span className={`badge ${generalStatusBadge(r.status)}`}>{r.status}</span></td>
                                            <td className="muted">{r.verifikator}</td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    )}
                </div>
            </div>
        </AdminLayout>
    );
}
