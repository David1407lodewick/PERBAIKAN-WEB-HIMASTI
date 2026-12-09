import React, { useState } from "react";
import { router, useForm } from "@inertiajs/react";
import { Download } from "lucide-react";
import MemberLayout from "../../../himasti/layouts/MemberLayout";
import { generalStatusBadge } from "../../../himasti/lib/format";

export default function Akademik({
    tab = "bank-soal",
    filters = {},
    bankSoals = [],
    unggahanSaya = [],
    permintaanSaya = [],
    pengumumanTutor = [],
    agendas = [],
    events = [],
}) {
    const [activeTab, setActiveTab] = useState(tab);
    const [q, setQ] = useState(filters.q || "");
    const [semester, setSemester] = useState(filters.semester || "");

    const soalForm = useForm({
        mata_kuliah: "",
        semester: "1",
        tahun: String(new Date().getFullYear()),
        file: null,
    });

    const tutorForm = useForm({
        mata_kuliah: "",
        topik: "",
        waktu_luang: "",
        mode: "Luring",
    });

    const cariSoal = (e) => {
        e.preventDefault();
        router.get("/portal/akademik", { tab: "bank-soal", q: q || undefined, semester: semester || undefined }, { preserveState: true });
    };

    const unggahSoal = (e) => {
        e.preventDefault();
        soalForm.post("/portal/akademik/bank-soal", {
            forceFormData: true,
            onSuccess: () => soalForm.reset("mata_kuliah", "file"),
        });
    };

    const ajukanTutor = (e) => {
        e.preventDefault();
        tutorForm.post("/portal/akademik/tutor", {
            onSuccess: () => tutorForm.reset("mata_kuliah", "topik", "waktu_luang"),
        });
    };

    return (
        <MemberLayout title="Akademik Anggota" pageTitle="Layanan Akademik (Bank Soal & Tutor Sebaya)">
            <div className="stack" style={{ gap: "24px" }}>
                <div className="tabs">
                    <button type="button" className={`tab ${activeTab === "bank-soal" ? "active" : ""}`} onClick={() => setActiveTab("bank-soal")}>
                        Bank Soal ({bankSoals.length})
                    </button>
                    <button type="button" className={`tab ${activeTab === "tutor" ? "active" : ""}`} onClick={() => setActiveTab("tutor")}>
                        Tutor Sebaya ({permintaanSaya.length})
                    </button>
                    <button type="button" className={`tab ${activeTab === "kalender" ? "active" : ""}`} onClick={() => setActiveTab("kalender")}>
                        Kalender Akademik
                    </button>
                </div>

                {activeTab === "bank-soal" && (
                    <div className="stack" style={{ gap: "24px" }}>
                        <form onSubmit={cariSoal} className="card row">
                            <input
                                type="text"
                                placeholder="Cari mata kuliah..."
                                value={q}
                                onChange={(e) => setQ(e.target.value)}
                                style={{ flex: 1, minWidth: "200px", padding: "10px 14px", borderRadius: "12px", border: "1.5px solid var(--line)", fontSize: "15.5px" }}
                            />
                            <select
                                value={semester}
                                onChange={(e) => setSemester(e.target.value)}
                                style={{ padding: "10px 14px", borderRadius: "12px", border: "1.5px solid var(--line)", fontSize: "15.5px" }}
                            >
                                <option value="">Semua Semester</option>
                                {[1, 2, 3, 4, 5, 6, 7, 8].map((s) => (
                                    <option key={s} value={s}>Semester {s}</option>
                                ))}
                            </select>
                            <button type="submit" className="btn btn-primary btn-sm">Cari</button>
                        </form>

                        <div className="card stack">
                            <h2>Bank Soal Terverifikasi</h2>
                            {bankSoals.length === 0 ? (
                                <div className="empty">Belum ada bank soal sesuai pencarian.</div>
                            ) : (
                                <div className="table-wrap">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>Mata Kuliah</th>
                                                <th>Semester</th>
                                                <th>Tahun</th>
                                                <th>Pengunggah</th>
                                                <th>Unduh</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {bankSoals.map((b) => (
                                                <tr key={b.id}>
                                                    <td><strong>{b.mata_kuliah}</strong></td>
                                                    <td>Semester {b.semester}</td>
                                                    <td>{b.tahun}</td>
                                                    <td className="muted">{b.pengunggah}</td>
                                                    <td>
                                                        <a href={b.download_url} className="btn btn-primary btn-sm">
                                                            <Download size={16} /> PDF
                                                        </a>
                                                    </td>
                                                </tr>
                                            ))}
                                        </tbody>
                                    </table>
                                </div>
                            )}
                        </div>

                        <div className="grid-2" style={{ alignItems: "start" }}>
                            <form onSubmit={unggahSoal} className="card stack">
                                <h3>Kontribusi Unggah Bank Soal (PDF)</h3>
                                <div className="field">
                                    <label>Mata Kuliah</label>
                                    <input type="text" required value={soalForm.data.mata_kuliah} onChange={(e) => soalForm.setData("mata_kuliah", e.target.value)} />
                                </div>
                                <div className="grid-2">
                                    <div className="field">
                                        <label>Semester</label>
                                        <select value={soalForm.data.semester} onChange={(e) => soalForm.setData("semester", e.target.value)}>
                                            {[1, 2, 3, 4, 5, 6, 7, 8].map((s) => (
                                                <option key={s} value={s}>Semester {s}</option>
                                            ))}
                                        </select>
                                    </div>
                                    <div className="field">
                                        <label>Tahun</label>
                                        <input type="number" required value={soalForm.data.tahun} onChange={(e) => soalForm.setData("tahun", e.target.value)} />
                                    </div>
                                </div>
                                <div className="field">
                                    <label>Berkas PDF (Maks. 10 MB)</label>
                                    <input type="file" required accept=".pdf" onChange={(e) => soalForm.setData("file", e.target.files[0])} />
                                </div>
                                <button type="submit" className="btn btn-primary btn-sm" disabled={soalForm.processing} style={{ alignSelf: "flex-start" }}>
                                    {soalForm.processing ? "Mengunggah..." : "Unggah Bank Soal"}
                                </button>
                            </form>

                            <div className="card stack">
                                <h3>Riwayat Unggahan Saya</h3>
                                {unggahanSaya.length === 0 ? (
                                    <div className="empty">Belum pernah mengunggah bank soal.</div>
                                ) : (
                                    unggahanSaya.map((u) => (
                                        <div key={u.id} className="row-between" style={{ paddingBottom: "10px", borderBottom: "1px solid var(--line)" }}>
                                            <div>
                                                <strong>{u.mata_kuliah}</strong> ({u.tahun})
                                                {u.alasan_tolak && <div style={{ color: "#B42318", fontSize: "14px" }}>{u.alasan_tolak}</div>}
                                            </div>
                                            <span className={`badge ${generalStatusBadge(u.status)}`}>{u.status}</span>
                                        </div>
                                    ))
                                )}
                            </div>
                        </div>
                    </div>
                )}

                {activeTab === "tutor" && (
                    <div className="stack" style={{ gap: "24px" }}>
                        {pengumumanTutor.length > 0 && (
                            <div className="card stack">
                                <h2>Pengumuman Sesi Tutor Sebaya</h2>
                                <div className="grid-2">
                                    {pengumumanTutor.map((pt) => (
                                        <div key={pt.id} className="card stack" style={{ background: "var(--surface)", gap: "8px" }}>
                                            <div className="row">
                                                <span className="badge badge-ok">{pt.mode}</span>
                                                <span className="badge badge-info">{pt.mata_kuliah}</span>
                                            </div>
                                            <p>{pt.isi_pengumuman}</p>
                                            <div className="muted text-sm">
                                                Tutor: <strong>{pt.tutor_nama}</strong> &middot; {pt.jadwal || "-"} &middot; {pt.tempat_atau_tautan || "-"}
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        )}

                        <div className="grid-2" style={{ alignItems: "start" }}>
                            <form onSubmit={ajukanTutor} className="card stack">
                                <h3>Ajukan Permintaan Tutor Sebaya</h3>
                                <div className="field">
                                    <label>Mata Kuliah</label>
                                    <input type="text" required value={tutorForm.data.mata_kuliah} onChange={(e) => tutorForm.setData("mata_kuliah", e.target.value)} />
                                </div>
                                <div className="field">
                                    <label>Topik / Materi Kesulitan</label>
                                    <input type="text" required value={tutorForm.data.topik} onChange={(e) => tutorForm.setData("topik", e.target.value)} />
                                </div>
                                <div className="grid-2">
                                    <div className="field">
                                        <label>Waktu Luang</label>
                                        <input type="text" required placeholder="Contoh: Kamis 19.00 WIB" value={tutorForm.data.waktu_luang} onChange={(e) => tutorForm.setData("waktu_luang", e.target.value)} />
                                    </div>
                                    <div className="field">
                                        <label>Mode Belajar</label>
                                        <select value={tutorForm.data.mode} onChange={(e) => tutorForm.setData("mode", e.target.value)}>
                                            <option value="Luring">Luring (Tatap Muka)</option>
                                            <option value="Daring">Daring (Online)</option>
                                        </select>
                                    </div>
                                </div>
                                <button type="submit" className="btn btn-primary btn-sm" disabled={tutorForm.processing} style={{ alignSelf: "flex-start" }}>
                                    Ajukan Tutor
                                </button>
                            </form>

                            <div className="card stack">
                                <h3>Permintaan Tutor Saya</h3>
                                {permintaanSaya.length === 0 ? (
                                    <div className="empty">Belum ada permintaan tutor.</div>
                                ) : (
                                    permintaanSaya.map((p) => (
                                        <div key={p.id} className="card stack" style={{ background: "var(--surface)", gap: "6px", padding: "14px" }}>
                                            <div className="row-between">
                                                <strong>{p.mata_kuliah}</strong>
                                                <span className={`badge ${generalStatusBadge(p.status)}`}>{p.status}</span>
                                            </div>
                                            <div className="muted text-sm">{p.topik} &middot; {p.mode}</div>
                                            {p.tutor_nama && <div className="text-sm">Tutor: <strong>{p.tutor_nama}</strong> ({p.jadwal || "-"})</div>}
                                            {p.alasan_tolak && <div style={{ color: "#B42318", fontSize: "14px" }}>{p.alasan_tolak}</div>}
                                        </div>
                                    ))
                                )}
                            </div>
                        </div>
                    </div>
                )}

                {activeTab === "kalender" && (
                    <div className="grid-2">
                        <div className="card stack">
                            <h2>Agenda Akademik</h2>
                            {agendas.map((a) => (
                                <div key={a.id} style={{ paddingBottom: "10px", borderBottom: "1px solid var(--line)" }}>
                                    <span className="badge badge-info">{a.jenis}</span>
                                    <strong style={{ display: "block", marginTop: "6px" }}>{a.judul}</strong>
                                    <div className="muted text-sm">{a.tanggal} {a.keterangan ? `· ${a.keterangan}` : ""}</div>
                                </div>
                            ))}
                        </div>
                        <div className="card stack">
                            <h2>Event HIMASTI</h2>
                            {events.map((ev) => (
                                <div key={ev.id} style={{ paddingBottom: "10px", borderBottom: "1px solid var(--line)" }}>
                                    <strong>{ev.judul}</strong>
                                    <div className="muted text-sm">{ev.tanggal} &middot; {ev.waktu} &middot; {ev.tempat}</div>
                                </div>
                            ))}
                        </div>
                    </div>
                )}
            </div>
        </MemberLayout>
    );
}
