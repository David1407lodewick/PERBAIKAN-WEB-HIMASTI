import React from "react";
import { Link, usePage } from "@inertiajs/react";
import PublicLayout from "../../../himasti/layouts/PublicLayout";

const LOWONGAN_DIVISI = [
    {
        divisi: "Pendidikan",
        bidang: "Pengembangan Sumber Daya Mahasiswa",
        deskripsi: "Kaderisasi, pengembangan soft skill, dan menjaga keakraban anggota lintas angkatan.",
        kuota: "Kuota: 6 anggota",
    },
    {
        divisi: "Riset & Teknologi",
        bidang: "Akademik & Riset Teknologi",
        deskripsi: "Mendukung prestasi akademik dan teknis: study club, bank soal, tutor sebaya, dan pendampingan lomba.",
        kuota: "Kuota: 8 anggota",
    },
    {
        divisi: "Kominfo",
        bidang: "Komunikasi & Informasi",
        deskripsi: "Mengelola media sosial, website, desain, dokumentasi, dan publikasi seluruh kegiatan.",
        kuota: "Kuota: 8 anggota",
    },
    {
        divisi: "Humas",
        bidang: "Hubungan Masyarakat & Luar",
        deskripsi: "Menjalin relasi dengan himpunan kampus lain, alumni, industri, dan media partner.",
        kuota: "Kuota: 6 anggota",
    },
    {
        divisi: "Humas",
        bidang: "Kajian Strategis & Advokasi",
        deskripsi: "Menampung aspirasi, mengkaji isu kampus, dan mengadvokasi kebutuhan mahasiswa ke prodi dan fakultas.",
        kuota: "Kuota: 6 anggota",
    },
    {
        divisi: "Minat & Bakat",
        bidang: "Minat & Bakat",
        deskripsi: "Mewadahi olahraga, seni, dan e-sport anggota, termasuk perayaan ulang tahun himpunan.",
        kuota: "Kuota: 6 anggota",
    },
    {
        divisi: "Dana & Usaha",
        bidang: "Kewirausahaan",
        deskripsi: "Mengelola usaha himpunan: merchandise, dana usaha kegiatan, dan pelatihan wirausaha digital.",
        kuota: "Kuota: 6 anggota",
    },
    {
        divisi: "Humas",
        bidang: "Pengabdian Masyarakat",
        deskripsi: "Membawa ilmu informatika ke masyarakat melalui pelatihan, pendampingan, dan bakti sosial.",
        kuota: "Kuota: 6 anggota",
    },
];

const SYARAT_LIST = [
    "Mahasiswa aktif S1 Informatika angkatan 2023–2025",
    "Tidak sedang menjabat pengurus inti di organisasi lain",
    "Bersedia mengikuti seluruh tahap seleksi",
    "Bersedia aktif selama satu periode",
];

const BENEFIT_LIST = [
    "Pengalaman kepanitiaan event nasional",
    "Pelatihan kepemimpinan & manajemen proyek",
    "Relasi dengan alumni dan industri",
    "Sertifikat kepengurusan & poin SKPI",
];

export default function Oprec({ periodeOprecAktif }) {
    const { currentAnggota } = usePage().props;

    return (
        <PublicLayout title="Open Recruitment Pengurus">
            {/* 1. HERO OPEN RECRUITMENT + Sub-Tab 5 Item di atas + Poster Kanan persis Figma */}
            <section className="figma-oprec-hero">
                <div className="figma-evd-hero-wave-right" aria-hidden="true">
                    <svg viewBox="0 0 760 440" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="oprecWaveNavy" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stopColor="#6D95CE" />
                                <stop offset="48%" stopColor="#355F9F" />
                                <stop offset="100%" stopColor="#162D68" />
                            </linearGradient>
                        </defs>
                        <path
                            d="M175,0 C75,85 52,210 132,310 C175,365 110,410 120,440 L760,440 L760,0 Z"
                            fill="#CFE0F5"
                            opacity="0.95"
                        />
                        <path
                            d="M235,0 C140,85 120,210 200,315 C242,368 182,412 192,440 L760,440 L760,0 Z"
                            fill="url(#oprecWaveNavy)"
                        />
                        <circle
                            cx="655"
                            cy="95"
                            r="118"
                            fill="none"
                            stroke="#3B68D6"
                            strokeWidth="26"
                            opacity="0.58"
                        />
                    </svg>
                </div>

                {/* Sub-Tab Pill Switcher 5 Item persis Figma: Open Recruitment | Aspirasi | Pemira | Store | Pusat Akademik */}
                <div className="container figma-oprec-hero-tabs">
                    <div className="figma-subtabs" role="tablist" aria-label="Subbagian Layanan">
                        <span className="figma-subtab active" role="tab" aria-selected="true">
                            Open Recruitment
                        </span>
                        <Link href="/aspirasi" className="figma-subtab" style={{ textDecoration: "none" }}>
                            Aspirasi
                        </Link>
                        <Link href="/pemira" className="figma-subtab" style={{ textDecoration: "none" }}>
                            Pemira
                        </Link>
                        <Link href="/store" className="figma-subtab" style={{ textDecoration: "none" }}>
                            Store
                        </Link>
                        <Link href="/akademik" className="figma-subtab" style={{ textDecoration: "none" }}>
                            Pusat Akademik
                        </Link>
                    </div>
                </div>

                <div className="container figma-evd-hero-grid">
                    <div>
                        <h1>
                            Siap jadi bagian
                            <br />
                            dari <span className="accent">HIMASTI</span> <span className="accent">?</span>
                        </h1>
                        <p className="figma-evd-hero-desc">
                            Kami mencari staf untuk 8 divisi. Terbuka untuk mahasiswa aktif S1 Informatika angkatan 2023–2025.
                        </p>
                        <Link
                            href={currentAnggota ? "/portal/oprec" : "/login?tab=anggota"}
                            className="figma-evd-cta"
                        >
                            {currentAnggota ? "Daftar Sekarang" : "Masuk untuk Mendaftar"}
                        </Link>
                    </div>

                    <div className="figma-oprec-poster">
                        {periodeOprecAktif?.poster_url ? (
                            <img src={periodeOprecAktif.poster_url} alt={periodeOprecAktif.nama || "Poster Oprec"} />
                        ) : (
                            <span>[Poster oprec]</span>
                        )}
                    </div>
                </div>

                <svg className="figma-event-banner-wave-bot" viewBox="0 0 1440 28" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,12 C280,0 560,26 920,14 C1180,5 1340,18 1440,10 L1440,28 L0,28 Z" fill="#FAFBFD" />
                </svg>
            </section>

            <div style={{ background: "#FAFBFD" }}>
                {/* 2. DIVISI YANG MEMBUKA LOWONGAN — 8 Kartu (4x2) Persis Figma */}
                <section className="section" style={{ paddingTop: "32px", paddingBottom: "28px" }}>
                    <div className="container stack" style={{ gap: "22px" }}>
                        <h2 style={{ color: "#0F1B4C", fontSize: "clamp(21px, 2.2vw, 26px)", fontWeight: 800 }}>
                            Divisi yang Membuka Lowongan
                        </h2>

                        <div className="figma-oprec-div-grid">
                            {LOWONGAN_DIVISI.map((item) => (
                                <article key={`${item.divisi}-${item.bidang}`} className="figma-oprec-div-card">
                                    <div className="figma-oprec-div-inner">
                                        <div className="figma-oprec-div-kicker">{item.divisi}</div>
                                        <div className="figma-oprec-div-title">{item.bidang}</div>
                                        <p className="figma-oprec-div-desc">{item.deskripsi}</p>
                                        <div className="figma-oprec-div-quota">{item.kuota}</div>
                                    </div>
                                </article>
                            ))}
                        </div>
                    </div>
                </section>

                {/* 3. SYARAT & YANG KAMU DAPATKAN — 2 Kartu Putih Sejajar Persis Figma */}
                <section className="section" style={{ paddingTop: "8px", paddingBottom: "68px" }}>
                    <div className="container">
                        <div className="grid-2" style={{ gap: "22px" }}>
                            <div className="figma-oprec-info-card">
                                <h2>Syarat</h2>
                                <ul className="figma-oprec-info-list">
                                    {SYARAT_LIST.map((s) => (
                                        <li key={s}>{s}</li>
                                    ))}
                                </ul>
                            </div>
                            <div className="figma-oprec-info-card">
                                <h2>Yang kamu dapatkan</h2>
                                <ul className="figma-oprec-info-list">
                                    {BENEFIT_LIST.map((b) => (
                                        <li key={b}>{b}</li>
                                    ))}
                                </ul>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </PublicLayout>
    );
}
