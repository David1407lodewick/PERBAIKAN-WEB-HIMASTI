import { cn } from "@/lib/utils";

/**
 * Jaringan simpul yang dibangun dari motif logo HIMASTI.
 *
 * Geometri di bawah ini hasil pengukuran langsung pada berkas logo, bukan
 * karangan: satu hub besar bercabang ke kanan-atas dan kanan-bawah, lalu
 * cabang bawah bercabang lagi menjadi dua. Pola itu diulang pada beberapa
 * skala dan sudut sehingga membentuk jaringan yang lebih padat namun tetap
 * terbaca sebagai motif yang sama.
 */

// [x, y, lebar kotak, rasio lubang] relatif kotak pembatas logo
const MOTIF = [
    [0.175, 0.525, 0.236, 0.42],
    [0.808, 0.112, 0.16, 0.46],
    [0.597, 0.799, 0.125, 0.45],
    [0.909, 0.594, 0.079, 0.44],
    [0.797, 0.928, 0.061, 0.42],
];
const RANTING = [
    [0, 1],
    [0, 2],
    [2, 3],
    [2, 4],
];

/** Menempatkan motif pada posisi, skala, dan sudut tertentu. */
function tempatkan({ x, y, skala, sudut }) {
    const r = (sudut * Math.PI) / 180;
    const cos = Math.cos(r);
    const sin = Math.sin(r);
    const hub = MOTIF[0];

    return MOTIF.map(([mx, my, sz, rl]) => {
        // diputar terhadap hub supaya hub selalu mendarat di (x, y)
        const dx = (mx - hub[0]) * skala;
        const dy = (my - hub[1]) * skala;

        return {
            x: x + dx * cos - dy * sin,
            y: y + dx * sin + dy * cos,
            s: sz * skala,
            rl,
        };
    });
}

// Tiga salinan motif. Posisinya dipilih agar tidak saling menimpa:
// yang utama di tengah, dua pendukung di sudut berlawanan.
const SALINAN = [
    { x: 140, y: 205, skala: 235, sudut: 0, utama: true },
    { x: 58, y: 62, skala: 88, sudut: 12, utama: false },
    { x: 296, y: 396, skala: 82, sudut: -18, utama: false },
];

const GUGUS = SALINAN.map((s) => ({ ...s, titik: tempatkan(s) }));

// Sambungan antar-hub: mengikat ketiga salinan jadi satu jaringan.
const ANTAR = [
    [0, 1],
    [0, 2],
];

// Simpul kecil sebagai derau latar, ditempatkan manual agar tidak terlihat acak.
const DERAU = [
    [36, 330],
    [398, 150],
    [52, 430],
    [390, 330],
    [196, 440],
    [372, 42],
];

export default function TechConstellation({ className = "" }) {
    return (
        <svg
            viewBox="0 0 420 460"
            fill="none"
            aria-hidden="true"
            className={cn("pointer-events-none h-auto w-full text-ink", className)}
        >
            {/* Busur orbit samar: memberi kedalaman */}
            <g stroke="currentColor" strokeOpacity="0.22" strokeWidth="1">
                <circle cx="150" cy="215" r="196" strokeDasharray="2 8" />
                <circle cx="150" cy="215" r="128" strokeDasharray="2 8" />
            </g>

            {/* Sumbu ukur */}
            <g stroke="currentColor" strokeOpacity="0.22" strokeWidth="1">
                <path d="M0 215h420" />
                <path d="M150 0v460" />
            </g>

            {/* Derau latar */}
            <g fill="currentColor" fillOpacity="0.45">
                {DERAU.map(([x, y], i) => (
                    <rect key={`d-${i}`} x={x - 2} y={y - 2} width="4" height="4" />
                ))}
            </g>

            {/* Sambungan antar salinan motif */}
            <g stroke="currentColor" strokeOpacity="0.38" strokeWidth="1" strokeDasharray="4 6">
                {ANTAR.map(([a, b]) => (
                    <line
                        key={`x-${a}-${b}`}
                        x1={GUGUS[a].titik[0].x}
                        y1={GUGUS[a].titik[0].y}
                        x2={GUGUS[b].titik[0].x}
                        y2={GUGUS[b].titik[0].y}
                    />
                ))}
            </g>

            {GUGUS.map((g, gi) => (
                <g key={`g-${gi}`}>
                    {/* Ranting motif */}
                    <g
                        stroke="currentColor"
                        strokeOpacity={g.utama ? 0.72 : 0.45}
                        strokeWidth={g.utama ? 1.6 : 1.1}
                    >
                        {RANTING.map(([a, b]) => (
                            <line
                                key={`r-${gi}-${a}-${b}`}
                                x1={g.titik[a].x}
                                y1={g.titik[a].y}
                                x2={g.titik[b].x}
                                y2={g.titik[b].y}
                            />
                        ))}
                    </g>

                    {/* Simpul: kotak berongga, sama seperti pada logo */}
                    {g.titik.map((t, i) => (
                        <rect
                            key={`n-${gi}-${i}`}
                            x={t.x - t.s / 2}
                            y={t.y - t.s / 2}
                            width={t.s}
                            height={t.s}
                            stroke="currentColor"
                            strokeWidth={g.utama ? (i === 0 ? 2.2 : 1.5) : 1.1}
                            strokeOpacity={g.utama ? (i === 0 ? 1 : 0.78) : 0.5}
                            fill="var(--background)"
                            className={g.utama && (i === 1 || i === 2) ? "tech-node-pulse" : undefined}
                            style={g.utama && i === 2 ? { animationDelay: "1.6s" } : undefined}
                        />
                    ))}
                </g>
            ))}

            {/* Ranting utama hub -> cabang atas disorot sebagai jalur aktif */}
            <line
                x1={GUGUS[0].titik[0].x}
                y1={GUGUS[0].titik[0].y}
                x2={GUGUS[0].titik[1].x}
                y2={GUGUS[0].titik[1].y}
                className="tech-trace"
                stroke="var(--color-volt)"
                strokeWidth="1.8"
                strokeDasharray="6 10"
            />

            {/* Inti hub */}
            <rect
                x={GUGUS[0].titik[0].x - 6}
                y={GUGUS[0].titik[0].y - 6}
                width="12"
                height="12"
                fill="var(--color-volt)"
            />

            <g
                fill="currentColor"
                fillOpacity="0.7"
                style={{ fontFamily: "var(--font-mono)", fontSize: "9.5px", letterSpacing: "0.14em" }}
            >
                <text x={GUGUS[0].titik[0].x - 22} y={GUGUS[0].titik[0].y - 42}>
                    HIMASTI
                </text>
                <text x="20" y="452">
                    NODE / 15 · LINK / 14
                </text>
            </g>
        </svg>
    );
}
