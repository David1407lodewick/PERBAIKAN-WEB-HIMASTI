import React, { useState } from "react";
import { router } from "@inertiajs/react";
import AdminLayout from "../../../himasti/layouts/AdminLayout";
import { Pagination } from "../../../himasti/components/SharedUI";

export default function LogAktivitas({ logs, pengurusList = [], modulList = [], filters = {} }) {
    const [akunId, setAkunId] = useState(filters.akun_id || "");
    const [modul, setModul] = useState(filters.modul || "");
    const [tanggal, setTanggal] = useState(filters.tanggal || "");

    const applyFilter = (e) => {
        e.preventDefault();
        router.get("/admin/log-aktivitas", {
            akun_id: akunId || undefined,
            modul: modul || undefined,
            tanggal: tanggal || undefined,
        }, { preserveState: true });
    };

    return (
        <AdminLayout title="Log Aktivitas" pageTitle="Audit Log Aktivitas Pengurus">
            <div className="stack" style={{ gap: "24px" }}>
                <form onSubmit={applyFilter} className="card grid-4" style={{ alignItems: "end" }}>
                    <div className="field">
                        <label>Pengurus</label>
                        <select value={akunId} onChange={(e) => setAkunId(e.target.value)}>
                            <option value="">Semua Pengurus</option>
                            {pengurusList.map((p) => (
                                <option key={p.id} value={p.id}>{p.nama} ({p.peran})</option>
                            ))}
                        </select>
                    </div>
                    <div className="field">
                        <label>Modul</label>
                        <select value={modul} onChange={(e) => setModul(e.target.value)}>
                            <option value="">Semua Modul</option>
                            {modulList.map((m) => <option key={m} value={m}>{m}</option>)}
                        </select>
                    </div>
                    <div className="field">
                        <label>Tanggal</label>
                        <input type="date" value={tanggal} onChange={(e) => setTanggal(e.target.value)} />
                    </div>
                    <div className="row">
                        <button type="submit" className="btn btn-primary btn-sm">Filter</button>
                        <button
                            type="button"
                            className="btn btn-outline btn-sm"
                            onClick={() => {
                                setAkunId("");
                                setModul("");
                                setTanggal("");
                                router.get("/admin/log-aktivitas");
                            }}
                        >
                            Reset
                        </button>
                    </div>
                </form>

                <div className="card stack">
                    <div className="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Waktu</th>
                                    <th>Pengurus</th>
                                    <th>Modul</th>
                                    <th>Aktivitas</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                {(logs?.data || []).map((l) => (
                                    <tr key={l.id}>
                                        <td className="muted">{l.waktu}</td>
                                        <td>
                                            <strong>{l.pengurus}</strong>
                                            {l.peran && <div className="muted text-sm">{l.peran}</div>}
                                        </td>
                                        <td><span className="badge badge-info">{l.modul}</span></td>
                                        <td><strong>{l.aktivitas}</strong></td>
                                        <td className="muted">{l.keterangan}</td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                    <Pagination meta={logs} />
                </div>
            </div>
        </AdminLayout>
    );
}
