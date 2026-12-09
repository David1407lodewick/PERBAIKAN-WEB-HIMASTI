import React from "react";
import { Head, Link, usePage } from "@inertiajs/react";
import { ShieldOff } from "lucide-react";

export default function Forbidden({ pesan }) {
    const { currentPengurus } = usePage().props;

    return (
        <>
            <Head title="Akses Ditolak (403)" />
            <div style={{ minHeight: "100vh", display: "grid", placeItems: "center", padding: "32px", background: "var(--surface)" }}>
                <div className="card" style={{ maxWidth: "560px", width: "100%", textAlign: "center", padding: "40px 32px" }}>
                    <div
                        style={{
                            width: "72px",
                            height: "72px",
                            borderRadius: "20px",
                            background: "#FEE2E2",
                            color: "#991B1B",
                            display: "inline-flex",
                            alignItems: "center",
                            justifyContent: "center",
                            marginBottom: "20px",
                        }}
                    >
                        <ShieldOff size={36} />
                    </div>
                    <span className="badge badge-danger" style={{ marginBottom: "12px" }}>
                        Kode 403 · Akses Ditolak
                    </span>
                    <h1 style={{ fontSize: "30px", marginBottom: "12px" }}>Anda Tidak Memiliki Izin Akses</h1>
                    <p className="muted" style={{ fontSize: "16.5px", marginBottom: "28px" }}>
                        {pesan || "Halaman atau modul ini dibatasi sesuai hak akses peran pengurus Anda."}
                    </p>
                    <div className="row" style={{ justifyContent: "center" }}>
                        {currentPengurus ? (
                            <Link href="/admin/dashboard" className="btn btn-primary">
                                Kembali ke Dashboard Admin
                            </Link>
                        ) : (
                            <Link href="/" className="btn btn-primary">
                                Kembali ke Beranda
                            </Link>
                        )}
                        <Link href="/" className="btn btn-outline">
                            Ke Halaman Publik
                        </Link>
                    </div>
                </div>
            </div>
        </>
    );
}
