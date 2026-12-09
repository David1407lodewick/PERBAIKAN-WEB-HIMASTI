import React from "react";
import { useForm } from "@inertiajs/react";
import { ExternalLink } from "lucide-react";
import MemberLayout from "../../../himasti/layouts/MemberLayout";
import { generalStatusBadge } from "../../../himasti/lib/format";

export default function Prestasi({ prestasis = [] }) {
    const form = useForm({
        nama_lomba: "",
        capaian: "",
        penyelenggara: "",
        tingkat: "Nasional",
        tanggal: "",
        link_bukti: "",
        bukti: null,
    });

    const submit = (e) => {
        e.preventDefault();
        form.post("/portal/prestasi", {
            forceFormData: true,
            onSuccess: () => form.reset(),
        });
    };

    return (
        <MemberLayout title="Prestasi Saya" pageTitle="Ajukan & Pantau Prestasi Saya">
            <div className="stack" style={{ gap: "24px" }}>
                <form onSubmit={submit} className="card stack">
                    <h2>Ajukan Prestasi Baru</h2>
                    <div className="grid-2">
                        <div className="field">
                            <label>Nama Lomba / Kompetisi</label>
                            <input type="text" required value={form.data.nama_lomba} onChange={(e) => form.setData("nama_lomba", e.target.value)} />
                        </div>
                        <div className="field">
                            <label>Capaian / Juara</label>
                            <input type="text" required placeholder="Contoh: Juara 1 / Finalis" value={form.data.capaian} onChange={(e) => form.setData("capaian", e.target.value)} />
                        </div>
                    </div>
                    <div className="grid-3">
                        <div className="field">
                            <label>Penyelenggara</label>
                            <input type="text" value={form.data.penyelenggara} onChange={(e) => form.setData("penyelenggara", e.target.value)} />
                        </div>
                        <div className="field">
                            <label>Tingkat</label>
                            <select value={form.data.tingkat} onChange={(e) => form.setData("tingkat", e.target.value)}>
                                <option value="Lokal/Institusi">Lokal/Institusi</option>
                                <option value="Regional/Provinsi">Regional/Provinsi</option>
                                <option value="Nasional">Nasional</option>
                                <option value="Internasional">Internasional</option>
                            </select>
                        </div>
                        <div className="field">
                            <label>Tanggal</label>
                            <input type="date" required value={form.data.tanggal} onChange={(e) => form.setData("tanggal", e.target.value)} />
                        </div>
                    </div>
                    <div className="grid-2">
                        <div className="field">
                            <label>Bukti Sertifikat / Piagam (JPG, PNG, WEBP, atau PDF · Maks. 2 MB)</label>
                            <input type="file" required accept=".jpg,.jpeg,.png,.webp,.pdf" onChange={(e) => form.setData("bukti", e.target.files[0])} />
                        </div>
                        <div className="field">
                            <label>Link Bukti Publik (Opsional — URL Sertifikat / Pengumuman Resmi)</label>
                            <input
                                type="url"
                                placeholder="https://contoh.com/pengumuman-pemenang"
                                value={form.data.link_bukti}
                                onChange={(e) => form.setData("link_bukti", e.target.value)}
                            />
                            <span className="help">Jika diisi, tautan ini akan ditampilkan di tabel Prestasi publik setelah disetujui BPH.</span>
                        </div>
                    </div>
                    <button type="submit" className="btn btn-primary" disabled={form.processing} style={{ alignSelf: "flex-start" }}>
                        {form.processing ? "Mengirim..." : "Ajukan Prestasi"}
                    </button>
                </form>

                <div className="card stack">
                    <h2>Daftar Pengajuan Prestasi Saya ({prestasis.length})</h2>
                    {prestasis.length === 0 ? (
                        <div className="empty">Anda belum mengajukan prestasi.</div>
                    ) : (
                        <div className="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Lomba</th>
                                        <th>Capaian</th>
                                        <th>Tingkat</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                        <th>Bukti &amp; Tautan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {prestasis.map((pr) => (
                                        <tr key={pr.id}>
                                            <td>
                                                <strong>{pr.nama_lomba}</strong>
                                                {pr.alasan_tolak && <div style={{ color: "#B42318", fontSize: "14px" }}>Ditolak: {pr.alasan_tolak}</div>}
                                            </td>
                                            <td>{pr.capaian}</td>
                                            <td><span className="badge badge-info">{pr.tingkat}</span></td>
                                            <td className="muted">{pr.tanggal}</td>
                                            <td><span className={`badge ${generalStatusBadge(pr.status)}`}>{pr.status}</span></td>
                                            <td>
                                                <div className="row">
                                                    {pr.bukti_url && (
                                                        <a href={pr.bukti_url} target="_blank" rel="noopener noreferrer" className="btn btn-outline btn-sm">
                                                            Berkas
                                                        </a>
                                                    )}
                                                    {pr.link_bukti && (
                                                        <a href={pr.link_bukti} target="_blank" rel="noopener noreferrer" className="btn btn-outline btn-sm">
                                                            Tautan <ExternalLink size={14} />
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
            </div>
        </MemberLayout>
    );
}
