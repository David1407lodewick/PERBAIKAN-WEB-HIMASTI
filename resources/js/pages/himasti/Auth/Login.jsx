import React, { useState } from "react";
import { Head, Link, router, useForm } from "@inertiajs/react";
import { ArrowLeft, ShieldAlert } from "lucide-react";
import { FlashAlert } from "../../../himasti/components/SharedUI";

export default function Login({
    activeTab = "anggota",
    state = "normal",
    sisaPercobaan,
    sisaMenit,
    oldUsername = "",
    errorMsg = null,
    oidcEnabled = false,
}) {
    const [tab, setTab] = useState(activeTab === "pengurus" ? "pengurus" : "anggota");
    const [showForgotNote, setShowForgotNote] = useState(false);

    const anggotaForm = useForm({
        sdi_identifier: "",
        password: "",
    });

    const pengurusForm = useForm({
        username: oldUsername || "",
        password: "",
    });

    const submitAnggota = (e) => {
        e.preventDefault();
        anggotaForm.post("/login/anggota");
    };

    const submitPengurus = (e) => {
        e.preventDefault();
        pengurusForm.post("/login/pengurus");
    };

    const handleBack = () => {
        if (typeof window !== "undefined" && window.history.length > 1) {
            window.history.back();
        } else {
            router.visit("/");
        }
    };

    return (
        <>
            <Head title="Masuk — HIMASTI IT Del" />
            <div className="figma-login-shell">
                {/* Panel Kiri Navy Solid persis Figma */}
                <section className="figma-login-left">
                    <Link href="/" className="figma-login-brand">
                        <svg width="28" height="28" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                            <line x1="8" y1="18" x2="24" y2="9" stroke="#FFFFFF" strokeWidth="2.2" />
                            <line x1="8" y1="18" x2="24" y2="27" stroke="#FFFFFF" strokeWidth="2.2" />
                            <line x1="24" y1="9" x2="29" y2="18" stroke="#FFFFFF" strokeWidth="1.5" strokeDasharray="2 2" opacity="0.7" />
                            <line x1="24" y1="27" x2="29" y2="18" stroke="#FFFFFF" strokeWidth="1.5" strokeDasharray="2 2" opacity="0.7" />
                            <rect x="5" y="15" width="6" height="6" rx="1.2" fill="#0D1B4C" stroke="#FFFFFF" strokeWidth="2" />
                            <circle cx="24" cy="9" r="3" fill="#0D1B4C" stroke="#FFFFFF" strokeWidth="2" />
                            <circle cx="24" cy="27" r="3" fill="#0D1B4C" stroke="#FFFFFF" strokeWidth="2" />
                            <circle cx="29" cy="18" r="2.2" fill="#FFFFFF" />
                        </svg>
                        <span>HIMASTI</span>
                    </Link>

                    <div className="figma-login-hero">
                        <h1>
                            Masuk ke
                            <br />
                            HIMASTI untuk
                            <br />
                            mengakses layanan.
                        </h1>
                        <p>
                            Masuk dengan akun kampus atau akun pengurus untuk mengakses portal anggota dan panel pengelolaan HIMASTI.
                        </p>
                    </div>

                    <div aria-hidden="true" />
                </section>

                {/* Panel Kanan Kartu Login Putih persis Figma */}
                <section className="figma-login-right">
                    <div className="figma-login-right-wrap">
                        <button type="button" className="adm-back-btn figma-login-back" onClick={handleBack}>
                            <ArrowLeft size={14} /> Kembali
                        </button>
                        <div className="figma-login-card">
                        <h2>Masuk</h2>
                        <div className="figma-login-sub">Pilih peran masuk Anda.</div>

                        <div className="figma-login-tabs" role="tablist" aria-label="Pilih peran masuk">
                            <button
                                type="button"
                                role="tab"
                                aria-selected={tab === "anggota"}
                                className={`figma-login-tab ${tab === "anggota" ? "active" : ""}`}
                                onClick={() => {
                                    setTab("anggota");
                                    setShowForgotNote(false);
                                }}
                            >
                                Anggota (akun SDI)
                            </button>
                            <button
                                type="button"
                                role="tab"
                                aria-selected={tab === "pengurus"}
                                className={`figma-login-tab ${tab === "pengurus" ? "active" : ""}`}
                                onClick={() => {
                                    setTab("pengurus");
                                    setShowForgotNote(false);
                                }}
                            >
                                Pengurus
                            </button>
                        </div>

                        <FlashAlert />

                        {errorMsg && (
                            <div
                                className={`alert ${state === "expired" ? "alert-warn" : "alert-err"}`}
                                role="alert"
                                style={{ marginBottom: "16px", fontSize: "13px" }}
                            >
                                <div className="row" style={{ gap: "8px", alignItems: "flex-start" }}>
                                    <ShieldAlert size={18} style={{ flexShrink: 0, marginTop: "2px" }} />
                                    <div>
                                        <strong>
                                            {state === "dikunci"
                                                ? "Akun Terkunci Sementara"
                                                : state === "expired"
                                                ? "Sesi Login Berakhir"
                                                : "Gagal Masuk"}
                                        </strong>
                                        <div style={{ marginTop: "3px" }}>{errorMsg}</div>
                                        {state === "gagal" && sisaPercobaan !== null && sisaPercobaan !== undefined && (
                                            <div style={{ marginTop: "3px" }}>
                                                Sisa percobaan: <strong>{sisaPercobaan} dari 5</strong>
                                            </div>
                                        )}
                                        {state === "dikunci" && sisaMenit && (
                                            <div style={{ marginTop: "3px" }}>
                                                Coba lagi dalam <strong>{sisaMenit} menit</strong>.
                                            </div>
                                        )}
                                    </div>
                                </div>
                            </div>
                        )}

                        {tab === "anggota" ? (
                            oidcEnabled ? (
                                <div className="stack" style={{ gap: "16px" }}>
                                    <div
                                        style={{
                                            fontSize: "13px",
                                            lineHeight: 1.55,
                                            color: "#334155",
                                            background: "#F8FAFC",
                                            border: "1px solid #E2E8F0",
                                            borderRadius: "10px",
                                            padding: "12px 14px",
                                        }}
                                    >
                                        Autentikasi anggota menggunakan Single Sign-On <strong>SDI Institut Teknologi Del</strong> khusus mahasiswa aktif <strong>S1 Informatika</strong>.
                                    </div>
                                    <button
                                        type="button"
                                        className="figma-login-submit"
                                        onClick={() => {
                                            window.location.assign("/auth/openid/redirect");
                                        }}
                                    >
                                        Masuk dengan Akun SDI IT Del
                                    </button>
                                </div>
                            ) : (
                                <form onSubmit={submitAnggota} className="stack" style={{ gap: "16px" }}>
                                    <div className="figma-login-field">
                                        <label htmlFor="sdi_identifier">Email / NIM</label>
                                        <input
                                            id="sdi_identifier"
                                            type="text"
                                            required
                                            autoComplete="username"
                                            className="figma-login-input"
                                            placeholder="nama@del.ac.id"
                                            value={anggotaForm.data.sdi_identifier}
                                            onChange={(e) => anggotaForm.setData("sdi_identifier", e.target.value)}
                                        />
                                    </div>
                                    <div className="figma-login-field">
                                        <label htmlFor="anggota_password">Kata sandi</label>
                                        <input
                                            id="anggota_password"
                                            type="password"
                                            required
                                            autoComplete="current-password"
                                            className="figma-login-input"
                                            placeholder="••••••••"
                                            value={anggotaForm.data.password}
                                            onChange={(e) => anggotaForm.setData("password", e.target.value)}
                                        />
                                    </div>

                                    <button
                                        type="button"
                                        className="figma-login-forgot"
                                        onClick={() => setShowForgotNote((v) => !v)}
                                    >
                                        Lupa kata sandi?
                                    </button>

                                    {showForgotNote && (
                                        <div style={{ fontSize: "12.5px", color: "#475569", background: "#F1F5F9", padding: "10px 12px", borderRadius: "8px" }}>
                                            Hubungi layanan SDI Institut Teknologi Del untuk pemulihan kata sandi akun kampus Anda.
                                        </div>
                                    )}

                                    <button
                                        type="submit"
                                        className="figma-login-submit"
                                        disabled={anggotaForm.processing}
                                    >
                                        {anggotaForm.processing ? "Memproses..." : "Masuk"}
                                    </button>
                                </form>
                            )
                        ) : (
                            <form onSubmit={submitPengurus} className="stack" style={{ gap: "16px" }}>
                                <div className="figma-login-field">
                                    <label htmlFor="pengurus_username">Username</label>
                                    <input
                                        id="pengurus_username"
                                        type="text"
                                        required
                                        autoComplete="username"
                                        className="figma-login-input"
                                        placeholder="username pengurus"
                                        value={pengurusForm.data.username}
                                        onChange={(e) => pengurusForm.setData("username", e.target.value)}
                                    />
                                </div>
                                <div className="figma-login-field">
                                    <label htmlFor="pengurus_password">Kata sandi</label>
                                    <input
                                        id="pengurus_password"
                                        type="password"
                                        required
                                        autoComplete="current-password"
                                        className="figma-login-input"
                                        placeholder="••••••••"
                                        value={pengurusForm.data.password}
                                        onChange={(e) => pengurusForm.setData("password", e.target.value)}
                                    />
                                </div>

                                <button
                                    type="button"
                                    className="figma-login-forgot"
                                    onClick={() => setShowForgotNote((v) => !v)}
                                >
                                    Lupa kata sandi?
                                </button>

                                {showForgotNote && (
                                    <div style={{ fontSize: "12.5px", color: "#475569", background: "#F1F5F9", padding: "10px 12px", borderRadius: "8px" }}>
                                        Hubungi Super Admin atau BPH HIMASTI untuk pengaturan ulang kata sandi akun pengurus.
                                    </div>
                                )}

                                <button
                                    type="submit"
                                    className="figma-login-submit"
                                    disabled={pengurusForm.processing || state === "dikunci"}
                                >
                                    {pengurusForm.processing ? "Memproses..." : "Masuk"}
                                </button>
                            </form>
                        )}
                        </div>
                    </div>
                </section>
            </div>
        </>
    );
}
