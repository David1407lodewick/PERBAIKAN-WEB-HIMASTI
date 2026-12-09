import React from "react";
import { Link, usePage } from "@inertiajs/react";
import MemberLayout from "../../../himasti/layouts/MemberLayout";
import { generalStatusBadge } from "../../../himasti/lib/format";

export default function Dashboard({
    eventSaya = [],
    aspirasiSaya = [],
    tutorSaya = [],
    pengumumanTutor = [],
    prestasiSayaCount = 0,
    oprecAktif = null,
}) {
    const { currentAnggota } = usePage().props;

    return (
        <MemberLayout title="Dashboard Anggota" pageTitle={`Selamat Datang, ${currentAnggota?.nama || "Anggota"}`}>
            <div className="stack" style={{ gap: "24px" }}>
                {oprecAktif && (
                    <div className="alert alert-info row-between" style={{ marginBottom: 0 }}>
                        <div>
                            <strong>Open Recruitment Sedang Dibuka: {oprecAktif.nama}</strong>
                            <div style={{ marginTop: "4px" }}>Batas pendaftaran: {oprecAktif.tanggal_tutup}</div>
                        </div>
                        <Link href="/portal/oprec" className="btn btn-primary btn-sm">
                            Daftar Oprec &rarr;
                        </Link>
                    </div>
                )}

                <div className="kpi-grid">
                    <div className="kpi-card">
                        <span className="kpi-label">Event Diikuti</span>
                        <span className="kpi-value">{eventSaya.length}</span>
                    </div>
                    <div className="kpi-card">
                        <span className="kpi-label">Aspirasi Dikirim</span>
                        <span className="kpi-value">{aspirasiSaya.length}</span>
                    </div>
                    <div className="kpi-card">
                        <span className="kpi-label">Permintaan Tutor</span>
                        <span className="kpi-value">{tutorSaya.length}</span>
                    </div>
                    <div className="kpi-card">
                        <span className="kpi-label">Prestasi Diajukan</span>
                        <span className="kpi-value">{prestasiSayaCount}</span>
                    </div>
                </div>

                {pengumumanTutor.length > 0 && (
                    <div className="card stack">
                        <div className="row-between">
                            <h2>Jadwal Tutor Sebaya Terbuka</h2>
                            <Link href="/portal/akademik?tab=tutor" className="btn btn-outline btn-sm">Lihat Semua</Link>
                        </div>
                        <div className="grid-3">
                            {pengumumanTutor.map((pt) => (
                                <div key={pt.id} className="card stack" style={{ background: "var(--surface)", gap: "8px", padding: "16px" }}>
                                    <div className="row">
                                        <span className="badge badge-ok">{pt.mode}</span>
                                        <span className="badge badge-info">{pt.mata_kuliah}</span>
                                    </div>
                                    <p style={{ fontSize: "15px" }}>{pt.isi_pengumuman}</p>
                                    <div className="muted text-sm">
                                        Tutor: <strong>{pt.tutor_nama}</strong> &middot; {pt.jadwal || "-"} &middot; {pt.tempat_atau_tautan || "-"}
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                )}

                <div className="grid-2">
                    <div className="card stack">
                        <div className="row-between">
                            <h3>Event Saya Terbaru</h3>
                            <Link href="/portal/event-saya" className="btn btn-outline btn-sm">Semua</Link>
                        </div>
                        {eventSaya.length === 0 ? (
                            <div className="empty">Belum mendaftar event.</div>
                        ) : (
                            <div className="stack" style={{ gap: "10px" }}>
                                {eventSaya.map((e) => (
                                    <div key={e.id} className="row-between" style={{ paddingBottom: "10px", borderBottom: "1px solid var(--line)" }}>
                                        <div>
                                            <strong>{e.event_judul}</strong>
                                            <div className="muted text-sm">{e.nomor}</div>
                                        </div>
                                        <span className={`badge ${generalStatusBadge(e.status)}`}>{e.status}</span>
                                    </div>
                                ))}
                            </div>
                        )}
                    </div>

                    <div className="card stack">
                        <div className="row-between">
                            <h3>Aspirasi Terbaru</h3>
                            <Link href="/portal/aspirasi" className="btn btn-outline btn-sm">Semua</Link>
                        </div>
                        {aspirasiSaya.length === 0 ? (
                            <div className="empty">Belum mengirim aspirasi.</div>
                        ) : (
                            <div className="stack" style={{ gap: "10px" }}>
                                {aspirasiSaya.map((a) => (
                                    <div key={a.id} className="row-between" style={{ paddingBottom: "10px", borderBottom: "1px solid var(--line)" }}>
                                        <div>
                                            <strong>{a.judul}</strong>
                                            <div className="muted text-sm">{a.kategori} &middot; {a.tanggapan_count} tanggapan</div>
                                        </div>
                                        <span className={`badge ${generalStatusBadge(a.status)}`}>{a.status}</span>
                                    </div>
                                ))}
                            </div>
                        )}
                    </div>
                </div>
            </div>
        </MemberLayout>
    );
}
