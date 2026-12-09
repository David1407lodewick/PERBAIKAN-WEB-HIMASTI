import React from "react";
import { Link } from "@inertiajs/react";
import MemberLayout from "../../../himasti/layouts/MemberLayout";
import { generalStatusBadge } from "../../../himasti/lib/format";

export default function EventSaya({ pendaftarans = [] }) {
    return (
        <MemberLayout title="Event Saya" pageTitle="Riwayat Pendaftaran Event Saya">
            <div className="card stack">
                <div className="row-between">
                    <h2>Daftar Event yang Diikuti</h2>
                    <Link href="/event" className="btn btn-primary btn-sm">Jelajahi Event Baru</Link>
                </div>

                {pendaftarans.length === 0 ? (
                    <div className="empty">Anda belum terdaftar pada event apa pun.</div>
                ) : (
                    <div className="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nomor</th>
                                    <th>Event</th>
                                    <th>Jadwal &amp; Tempat</th>
                                    <th>Status</th>
                                    <th>Tindakan</th>
                                </tr>
                            </thead>
                            <tbody>
                                {pendaftarans.map((p) => (
                                    <tr key={p.id}>
                                        <td><strong>{p.nomor}</strong></td>
                                        <td>
                                            <strong>{p.event_judul}</strong>
                                            {p.alasan_tolak && (
                                                <div style={{ color: "#B42318", fontSize: "14px", marginTop: "4px" }}>
                                                    Alasan ditolak: {p.alasan_tolak}
                                                </div>
                                            )}
                                        </td>
                                        <td className="muted">
                                            {p.event_tanggal} &middot; {p.event_waktu}
                                            <div>{p.event_tempat}</div>
                                        </td>
                                        <td><span className={`badge ${generalStatusBadge(p.status)}`}>{p.status}</span></td>
                                        <td>
                                            <div className="row">
                                                {["Menunggu Pembayaran", "Ditolak"].includes(p.status) && (
                                                    <Link href={`/event/cek-status?nomor=${encodeURIComponent(p.nomor)}&email=${encodeURIComponent(p.email)}`} className="btn btn-primary btn-sm">
                                                        Unggah Bukti Bayar
                                                    </Link>
                                                )}
                                                {p.bukti_url && (
                                                    <a href={p.bukti_url} target="_blank" rel="noopener noreferrer" className="btn btn-outline btn-sm">
                                                        Lihat Bukti
                                                    </a>
                                                )}
                                            </div>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                )}
            </div>
        </MemberLayout>
    );
}
