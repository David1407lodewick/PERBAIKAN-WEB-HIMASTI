import React, { useState } from "react";
import { router } from "@inertiajs/react";
import { ExternalLink } from "lucide-react";
import AdminLayout from "../../../himasti/layouts/AdminLayout";
import { Pagination } from "../../../himasti/components/SharedUI";
import { generalStatusBadge } from "../../../himasti/lib/format";

function PrestasiPendingRow({ pr }) {
    const [alasan, setAlasan] = useState("");
    const [linkBukti, setLinkBukti] = useState(pr.link_bukti || "");

    return (
        <div className="card stack" style={{ background: "var(--surface)", gap: "12px" }}>
            <div className="row-between">
                <div>
                    <strong>{pr.nama_lomba}</strong> — <span className="badge badge-ok">{pr.capaian}</span>
                    <div className="muted text-sm">
                        {pr.nama_peraih} &middot; {pr.tingkat} &middot; {pr.tanggal}
                    </div>
                </div>
                <div className="row">
                    {pr.bukti_url && (
                        <a href={pr.bukti_url} target="_blank" rel="noopener noreferrer" className="btn btn-outline btn-sm">
                            Lihat Berkas Bukti
                        </a>
                    )}
                    {pr.link_bukti && (
                        <a href={pr.link_bukti} target="_blank" rel="noopener noreferrer" className="btn btn-outline btn-sm">
                            Link Bukti <ExternalLink size={14} />
                        </a>
                    )}
                </div>
            </div>

            <div className="grid-2">
                <div className="field">
                    <label>Link Bukti Publik (Opsional — tampil di halaman Prestasi publik)</label>
                    <input
                        type="url"
                        placeholder="https://pengumuman-resmi-lomba..."
                        value={linkBukti}
                        onChange={(e) => setLinkBukti(e.target.value)}
                    />
                </div>
                <div className="field">
                    <label>Alasan Penolakan (wajib jika ditolak)</label>
                    <input
                        type="text"
                        placeholder="Tuliskan alasan jika ditolak..."
                        value={alasan}
                        onChange={(e) => setAlasan(e.target.value)}
                    />
                </div>
            </div>

            <div className="row">
                <button
                    type="button"
                    className="btn btn-primary btn-sm"
                    onClick={() => router.post(`/admin/prestasi/${pr.id}/verifikasi`, { keputusan: "Disetujui", link_bukti: linkBukti || null })}
                >
                    Setujui &amp; Publikasikan
                </button>
                <button
                    type="button"
                    className="btn btn-danger btn-sm"
                    onClick={() => router.post(`/admin/prestasi/${pr.id}/verifikasi`, { keputusan: "Ditolak", alasan_tolak: alasan })}
                >
                    Tolak
                </button>
            </div>
        </div>
    );
}

export default function Prestasi({ pending = [], semua }) {
    return (
        <AdminLayout title="Verifikasi Prestasi" pageTitle="Verifikasi Pengajuan Prestasi Mahasiswa">
            <div className="stack" style={{ gap: "24px" }}>
                <div className="card stack">
                    <h2>Menunggu Verifikasi ({pending.length})</h2>
                    {pending.length === 0 ? (
                        <div className="empty">Tidak ada pengajuan prestasi baru saat ini.</div>
                    ) : (
                        pending.map((pr) => <PrestasiPendingRow key={pr.id} pr={pr} />)
                    )}
                </div>

                <div className="card stack">
                    <h2>Arsip Prestasi Diverifikasi</h2>
                    <div className="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Peraih</th>
                                    <th>Lomba</th>
                                    <th>Capaian</th>
                                    <th>Tingkat</th>
                                    <th>Link Bukti</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                {(semua?.data || []).map((s) => (
                                    <tr key={s.id}>
                                        <td><strong>{s.nama_peraih}</strong></td>
                                        <td>{s.nama_lomba}</td>
                                        <td>{s.capaian}</td>
                                        <td><span className="badge badge-info">{s.tingkat}</span></td>
                                        <td>
                                            {s.link_bukti ? (
                                                <a href={s.link_bukti} target="_blank" rel="noopener noreferrer" className="btn btn-outline btn-sm" style={{ minHeight: "34px", padding: "4px 10px", fontSize: "13.5px" }}>
                                                    Buka <ExternalLink size={13} />
                                                </a>
                                            ) : (
                                                <span className="muted text-sm">-</span>
                                            )}
                                        </td>
                                        <td><span className={`badge ${generalStatusBadge(s.status)}`}>{s.status}</span></td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                    <Pagination meta={semua} />
                </div>
            </div>
        </AdminLayout>
    );
}
