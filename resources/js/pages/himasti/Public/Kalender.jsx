import React from "react";
import { Link, router } from "@inertiajs/react";
import { ChevronLeft, ChevronRight } from "lucide-react";
import PublicLayout from "../../../himasti/layouts/PublicLayout";
import { PageBanner } from "../../../himasti/components/SharedUI";

const HARI = ["Sen", "Sel", "Rab", "Kam", "Jum", "Sab", "Min"];

export default function Kalender({ mode = "bulan", refDate, prevDate, nextDate, labelPeriode, cells = [], semuaAgenda = [] }) {
    const go = (nextMode, date) => {
        router.get("/kalender", { mode: nextMode, tanggal: date }, { preserveScroll: true });
    };

    return (
        <PublicLayout title="Kalender Akademik & Kegiatan">
            <div className="figma-subtabs-wrap">
                <div className="figma-subtabs" role="tablist" aria-label="Subbagian Kegiatan">
                    <Link href="/proker" className="figma-subtab" style={{ textDecoration: "none" }}>
                        Program Kerja
                    </Link>
                    <Link href="/event" className="figma-subtab" style={{ textDecoration: "none" }}>
                        Event
                    </Link>
                    <span className="figma-subtab active" role="tab" aria-selected="true">
                        Kalender Akademik
                    </span>
                </div>
            </div>

            <PageBanner
                eyebrow="Jadwal Terpadu"
                title="Kalender Akademik &amp; Event HIMASTI"
                subtitle="Pantau jadwal akademik kampus dan agenda kegiatan HIMASTI IT Del dalam tampilan bulanan atau mingguan."
            />

            <section className="section">
                <div className="container stack" style={{ gap: "24px" }}>
                    <div className="card stack">
                        <div className="row-between">
                            <div className="row">
                                <button type="button" className="btn btn-outline btn-sm" onClick={() => go(mode, prevDate)}>
                                    <ChevronLeft size={17} /> Sebelumnya
                                </button>
                                <h2 style={{ fontSize: "24px", margin: "0 8px" }}>{labelPeriode}</h2>
                                <button type="button" className="btn btn-outline btn-sm" onClick={() => go(mode, nextDate)}>
                                    Berikutnya <ChevronRight size={17} />
                                </button>
                            </div>
                            <div className="tabs">
                                <button type="button" className={`tab ${mode === "bulan" ? "active" : ""}`} onClick={() => go("bulan", refDate)}>
                                    Bulanan
                                </button>
                                <button type="button" className={`tab ${mode === "minggu" ? "active" : ""}`} onClick={() => go("minggu", refDate)}>
                                    Mingguan
                                </button>
                            </div>
                        </div>

                        <div style={{ overflowX: "auto" }}>
                            <div style={{ minWidth: "720px" }}>
                                <div className="cal-grid" style={{ marginBottom: "8px" }}>
                                    {HARI.map((h) => (
                                        <div key={h} style={{ textAlign: "center", fontWeight: 800, color: "var(--muted)", fontSize: "14px", padding: "6px 0" }}>
                                            {h}
                                        </div>
                                    ))}
                                </div>
                                <div className="cal-grid">
                                    {cells.map((c) => (
                                        <div key={c.date} className={`cal-cell ${c.outOfMonth ? "out" : ""} ${c.isToday ? "today" : ""}`}>
                                            <div style={{ fontWeight: 800, fontSize: "14.5px", color: c.isToday ? "var(--primary)" : "var(--ink)", marginBottom: "6px" }}>
                                                {c.day}
                                            </div>
                                            {c.agendas?.map((a) => (
                                                <div key={`ag-${a.id}`} className="cal-chip" title={a.judul}>
                                                    {a.judul}
                                                </div>
                                            ))}
                                            {c.events?.map((ev) => (
                                                <Link key={`ev-${ev.id}`} href={`/event/${ev.id}`} className="cal-chip event" style={{ textDecoration: "none" }} title={ev.judul}>
                                                    {ev.judul}
                                                </Link>
                                            ))}
                                        </div>
                                    ))}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="card stack">
                        <h2>Daftar Agenda Akademik</h2>
                        {semuaAgenda.length === 0 ? (
                            <div className="empty">Belum ada agenda akademik tercatat.</div>
                        ) : (
                            <div className="table-wrap">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Agenda</th>
                                            <th>Jenis</th>
                                            <th>Tanggal</th>
                                            <th>Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {semuaAgenda.map((a) => (
                                            <tr key={a.id}>
                                                <td><strong>{a.judul}</strong></td>
                                                <td><span className="badge badge-info">{a.jenis}</span></td>
                                                <td>{a.sama ? a.tanggal_mulai : `${a.tanggal_mulai} – ${a.tanggal_selesai}`}</td>
                                                <td className="muted">{a.keterangan || "-"}</td>
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                        )}
                    </div>
                </div>
            </section>
        </PublicLayout>
    );
}
