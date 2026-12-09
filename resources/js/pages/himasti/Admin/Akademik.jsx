import React, { useState } from "react";
import { router, useForm } from "@inertiajs/react";
import AdminLayout from "../../../himasti/layouts/AdminLayout";
import { generalStatusBadge } from "../../../himasti/lib/format";

function BankSoalRow({ b }) {
    const [alasan, setAlasan] = useState("");
    return (
        <tr>
            <td>
                <strong>{b.mata_kuliah}</strong>
                <div className="muted text-sm">Semester {b.semester} &middot; Tahun {b.tahun} &middot; Oleh: {b.pengunggah}</div>
            </td>
            <td><span className={`badge ${generalStatusBadge(b.status)}`}>{b.status}</span></td>
            <td><a href={b.download_url} className="btn btn-outline btn-sm">Unduh PDF</a></td>
            <td>
                <div className="row">
                    <button
                        type="button"
                        className="btn btn-primary btn-sm"
                        onClick={() => router.post(`/admin/akademik/bank-soal/${b.id}/moderasi`, { keputusan: "Disetujui" }, { preserveScroll: true })}
                    >
                        Setujui
                    </button>
                    <input
                        type="text"
                        placeholder="Alasan tolak..."
                        value={alasan}
                        onChange={(e) => setAlasan(e.target.value)}
                        style={{ padding: "7px 10px", borderRadius: "10px", border: "1.5px solid var(--line)" }}
                    />
                    <button
                        type="button"
                        className="btn btn-danger btn-sm"
                        onClick={() => router.post(`/admin/akademik/bank-soal/${b.id}/moderasi`, { keputusan: "Ditolak", alasan_tolak: alasan }, { preserveScroll: true })}
                    >
                        Tolak
                    </button>
                </div>
            </td>
        </tr>
    );
}

function TutorCard({ t, anggotas }) {
    const [status, setStatus] = useState(t.status);
    const [tutorId, setTutorId] = useState(t.tutor_id ? String(t.tutor_id) : "");
    const [jadwal, setJadwal] = useState(t.jadwal || "");
    const [tempat, setTempat] = useState(t.tempat_atau_tautan || "");
    const [alasan, setAlasan] = useState(t.alasan_tolak || "");
    const [pengumuman, setPengumuman] = useState(t.isi_pengumuman || "");

    return (
        <div className="card stack" style={{ background: "var(--surface)", gap: "14px" }}>
            <div className="row-between">
                <div>
                    <strong>{t.mata_kuliah} — {t.topik}</strong>
                    <div className="muted text-sm">
                        Pemohon: {t.pemohon_nama} ({t.pemohon_nim}) &middot; Mode: {t.mode} &middot; Waktu luang: {t.waktu_luang}
                    </div>
                </div>
                <span className={`badge ${generalStatusBadge(t.status)}`}>{t.status}</span>
            </div>

            <div className="grid-4">
                <div className="field">
                    <label>Status</label>
                    <select value={status} onChange={(e) => setStatus(e.target.value)}>
                        <option value="Menunggu">Menunggu</option>
                        <option value="Mencari Tutor">Mencari Tutor</option>
                        <option value="Disetujui">Disetujui</option>
                        <option value="Selesai">Selesai</option>
                        <option value="Ditolak">Ditolak</option>
                    </select>
                </div>
                <div className="field">
                    <label>Pilih Tutor (Anggota Aktif)</label>
                    <select value={tutorId} onChange={(e) => setTutorId(e.target.value)}>
                        <option value="">Belum ditetapkan</option>
                        {anggotas.map((a) => <option key={a.id} value={a.id}>{a.nama} ({a.nim})</option>)}
                    </select>
                </div>
                <div className="field">
                    <label>Jadwal</label>
                    <input type="text" placeholder="Jumat 19.00 WIB" value={jadwal} onChange={(e) => setJadwal(e.target.value)} />
                </div>
                <div className="field">
                    <label>Ruang / Tautan</label>
                    <input type="text" placeholder="GD 512 / Zoom" value={tempat} onChange={(e) => setTempat(e.target.value)} />
                </div>
            </div>

            <div className="row">
                <input
                    type="text"
                    placeholder="Alasan penolakan (jika ditolak)"
                    value={alasan}
                    onChange={(e) => setAlasan(e.target.value)}
                    style={{ flex: 1, padding: "9px 12px", borderRadius: "10px", border: "1.5px solid var(--line)" }}
                />
                <button
                    type="button"
                    className="btn btn-primary btn-sm"
                    onClick={() =>
                        router.post(`/admin/akademik/tutor/${t.id}/proses`, {
                            status,
                            tutor_id: tutorId || null,
                            jadwal,
                            tempat_atau_tautan: tempat,
                            alasan_tolak: alasan,
                        }, { preserveScroll: true })
                    }
                >
                    Simpan Proses Tutor
                </button>
            </div>

            {t.boleh_pengumuman && (
                <div className="row" style={{ paddingTop: "10px", borderTop: "1px solid var(--line)" }}>
                    <input
                        type="text"
                        placeholder="Isi pengumuman sesi tutor sebaya untuk Portal Anggota..."
                        value={pengumuman}
                        onChange={(e) => setPengumuman(e.target.value)}
                        style={{ flex: 1, padding: "9px 12px", borderRadius: "10px", border: "1.5px solid var(--line)" }}
                    />
                    <button
                        type="button"
                        className="btn btn-outline btn-sm"
                        onClick={() => router.post(`/admin/akademik/tutor/${t.id}/pengumuman`, { isi_pengumuman: pengumuman }, { preserveScroll: true })}
                    >
                        Terbitkan Pengumuman
                    </button>
                </div>
            )}
        </div>
    );
}

export default function Akademik({ tab = "bank-soal", bankSoals = [], tutors = [], anggotas = [], agendas = [] }) {
    const [activeTab, setActiveTab] = useState(tab);

    const calForm = useForm({
        judul: "",
        jenis: "Akademik",
        tanggal_mulai: "",
        tanggal_selesai: "",
        keterangan: "",
    });

    return (
        <AdminLayout title="Modul Akademik" pageTitle="Moderasi Bank Soal, Tutor Sebaya & Kalender Akademik">
            <div className="stack" style={{ gap: "24px" }}>
                <div className="tabs">
                    <button type="button" className={`tab ${activeTab === "bank-soal" ? "active" : ""}`} onClick={() => setActiveTab("bank-soal")}>
                        Bank Soal ({bankSoals.length})
                    </button>
                    <button type="button" className={`tab ${activeTab === "tutor" ? "active" : ""}`} onClick={() => setActiveTab("tutor")}>
                        Tutor Sebaya ({tutors.length})
                    </button>
                    <button type="button" className={`tab ${activeTab === "kalender" ? "active" : ""}`} onClick={() => setActiveTab("kalender")}>
                        Kalender Akademik ({agendas.length})
                    </button>
                </div>

                {activeTab === "bank-soal" && (
                    <div className="card table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Mata Kuliah</th>
                                    <th>Status</th>
                                    <th>Berkas</th>
                                    <th>Moderasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {bankSoals.map((b) => <BankSoalRow key={b.id} b={b} />)}
                            </tbody>
                        </table>
                    </div>
                )}

                {activeTab === "tutor" && (
                    <div className="stack">
                        {tutors.length === 0 ? (
                            <div className="card empty">Belum ada permintaan tutor sebaya.</div>
                        ) : (
                            tutors.map((t) => <TutorCard key={t.id} t={t} anggotas={anggotas} />)
                        )}
                    </div>
                )}

                {activeTab === "kalender" && (
                    <div className="stack" style={{ gap: "24px" }}>
                        <form
                            onSubmit={(e) => {
                                e.preventDefault();
                                calForm.post("/admin/akademik/kalender", { onSuccess: () => calForm.reset("judul", "tanggal_mulai", "tanggal_selesai", "keterangan") });
                            }}
                            className="card stack"
                        >
                            <h2>Tambah Agenda Kalender Akademik</h2>
                            <div className="grid-4">
                                <div className="field">
                                    <label>Judul Agenda</label>
                                    <input type="text" required value={calForm.data.judul} onChange={(e) => calForm.setData("judul", e.target.value)} />
                                </div>
                                <div className="field">
                                    <label>Jenis</label>
                                    <select value={calForm.data.jenis} onChange={(e) => calForm.setData("jenis", e.target.value)}>
                                        <option value="Akademik">Akademik</option>
                                        <option value="Ujian">Ujian</option>
                                        <option value="Libur">Libur</option>
                                        <option value="Organisasi">Organisasi</option>
                                        <option value="Deadline">Deadline</option>
                                    </select>
                                </div>
                                <div className="field">
                                    <label>Tanggal Mulai</label>
                                    <input type="date" required value={calForm.data.tanggal_mulai} onChange={(e) => calForm.setData("tanggal_mulai", e.target.value)} />
                                </div>
                                <div className="field">
                                    <label>Tanggal Selesai</label>
                                    <input type="date" required value={calForm.data.tanggal_selesai} onChange={(e) => calForm.setData("tanggal_selesai", e.target.value)} />
                                </div>
                            </div>
                            <div className="field">
                                <label>Keterangan</label>
                                <input type="text" value={calForm.data.keterangan} onChange={(e) => calForm.setData("keterangan", e.target.value)} />
                            </div>
                            <button type="submit" className="btn btn-primary btn-sm" style={{ alignSelf: "flex-start" }}>Tambah Agenda</button>
                        </form>

                        <div className="card table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Agenda</th>
                                        <th>Jenis</th>
                                        <th>Jadwal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {agendas.map((a) => (
                                        <tr key={a.id}>
                                            <td><strong>{a.judul}</strong></td>
                                            <td><span className="badge badge-info">{a.jenis}</span></td>
                                            <td className="muted">{a.tanggal_mulai} – {a.tanggal_selesai}</td>
                                            <td>
                                                <button
                                                    type="button"
                                                    className="btn btn-danger btn-sm"
                                                    onClick={() => confirm(`Hapus agenda "${a.judul}"?`) && router.delete(`/admin/akademik/kalender/${a.id}`)}
                                                >
                                                    Hapus
                                                </button>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </div>
                )}
            </div>
        </AdminLayout>
    );
}
