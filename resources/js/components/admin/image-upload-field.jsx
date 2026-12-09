import MediaPreview from "@/components/media-preview";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { cn } from "@/lib/utils";
import { useCallback, useEffect, useRef, useState } from "react";
import { toast } from "sonner";

/** Rasio umum, dipakai hanya untuk menamai rasio gambar yang dipilih. */
const RASIO_UMUM = [
    ["16:9", 16 / 9],
    ["3:2", 3 / 2],
    ["4:3", 4 / 3],
    ["5:4", 5 / 4],
    ["1:1", 1],
    ["4:5", 4 / 5],
    ["3:4", 3 / 4],
    ["2:3", 2 / 3],
    ["9:16", 9 / 16],
];

function describeRatio(value) {
    const cocok = RASIO_UMUM.find(([, r]) => Math.abs(value - r) / r <= 0.04);

    return cocok ? cocok[0] : `${value.toFixed(2)}:1`;
}

/** "16:9" -> 1.777…  null bila format tidak dikenali. */
function parseRatio(text) {
    const m = /^(\d+(?:\.\d+)?)\s*:\s*(\d+(?:\.\d+)?)$/.exec(String(text).trim());
    if (!m) {
        return null;
    }

    const w = Number(m[1]);
    const h = Number(m[2]);

    return h > 0 ? w / h : null;
}

/** Lebar maksimum hasil pemotongan, supaya file tidak membengkak. */
const MAX_OUTPUT_WIDTH = 1920;

/**
 * Memotong gambar sesuai kotak rasio target dan posisi yang dipilih admin.
 *
 * `posX`/`posY` memakai satuan persen yang sama dengan CSS `object-position`,
 * sehingga hasil potongan identik dengan yang terlihat di kotak pratinjau.
 */
async function cropToRatio(file, imageEl, targetRatio, posX, posY) {
    const iw = imageEl.naturalWidth;
    const ih = imageEl.naturalHeight;
    const actual = iw / ih;

    let sx = 0;
    let sy = 0;
    let sw = iw;
    let sh = ih;

    if (actual >= targetRatio) {
        sw = ih * targetRatio;
        sx = (iw - sw) * (posX / 100);
    } else {
        sh = iw / targetRatio;
        sy = (ih - sh) * (posY / 100);
    }

    const outW = Math.min(Math.round(sw), MAX_OUTPUT_WIDTH);
    const outH = Math.round(outW / targetRatio);

    const canvas = document.createElement("canvas");
    canvas.width = outW;
    canvas.height = outH;

    const ctx = canvas.getContext("2d");
    const tipe = file.type === "image/png" || file.type === "image/webp" ? file.type : "image/jpeg";

    if (tipe === "image/jpeg") {
        // JPEG tidak punya alpha; beri dasar putih agar PNG transparan tidak jadi hitam.
        ctx.fillStyle = "#ffffff";
        ctx.fillRect(0, 0, outW, outH);
    }

    ctx.drawImage(imageEl, sx, sy, sw, sh, 0, 0, outW, outH);

    const blob = await new Promise((resolve) => canvas.toBlob(resolve, tipe, 0.92));
    if (!blob) {
        return file;
    }

    const ext = tipe === "image/png" ? "png" : tipe === "image/webp" ? "webp" : "jpg";
    const nama = file.name.replace(/\.[^.]+$/, "") + "." + ext;

    return new File([blob], nama, { type: tipe, lastModified: Date.now() });
}

export default function ImageUploadField({
    id,
    label,
    file,
    onChange,
    fallbackPath = null,
    alt = "Preview gambar",
    emptyLabel = "Belum ada gambar",
    recommendedRatio = "16:9",
    ratioLabel = "16:9 (Lanskap)",
    maxSizeMB = 10,
    error = null,
    required = false,
    previewClassName = "",
    className = "",
    /** Logo ditampilkan utuh (object-contain) di web, jadi tidak perlu dipotong. */
    allowCrop = true,
}) {
    const [sumber, setSumber] = useState(null); // { file, url, w, h, ratio, sizeMB }
    const [pos, setPos] = useState({ x: 50, y: 50 });
    const kotakRef = useRef(null);
    const gambarRef = useRef(null);
    const geserRef = useRef(null);
    // Cermin `pos` yang selalu mutakhir, dipakai saat memotong supaya nilainya
    // tidak basi bila beberapa event geser terkumpul dalam satu render.
    const posRef = useRef(pos);

    const ubahPos = useCallback((next) => {
        posRef.current = next;
        setPos(next);
    }, []);

    const target = parseRatio(recommendedRatio) ?? 16 / 9;

    // Bersihkan object URL saat komponen dilepas atau file berganti.
    useEffect(() => () => {
        if (sumber?.url) {
            URL.revokeObjectURL(sumber.url);
        }
    }, [sumber?.url]);

    const terapkanPotongan = useCallback(
        async (next) => {
            if (!sumber || !gambarRef.current || !allowCrop) {
                return;
            }

            try {
                const hasil = await cropToRatio(sumber.file, gambarRef.current, target, next.x, next.y);
                onChange(hasil);
            } catch {
                onChange(sumber.file);
            }
        },
        [sumber, target, onChange, allowCrop]
    );

    const bersihkan = (input) => {
        if (input) {
            input.value = "";
        }
        setSumber(null);
        ubahPos({ x: 50, y: 50 });
        onChange(null);
    };

    const handleFileChange = (event) => {
        const dipilih = event.target.files?.[0] ?? null;
        if (!dipilih) {
            bersihkan(null);

            return;
        }

        const maxBytes = maxSizeMB * 1024 * 1024;
        if (dipilih.size > maxBytes) {
            const sizeMB = (dipilih.size / (1024 * 1024)).toFixed(2);
            toast.error(
                `Ukuran file "${dipilih.name}" (${sizeMB} MB) melebihi batas ${maxSizeMB} MB. Pilih gambar yang lebih kecil.`,
                { duration: 5000 }
            );
            bersihkan(event.target);

            return;
        }

        // SVG tidak dipotong: vektor tidak perlu dan hasil rasterisasinya buruk.
        if (dipilih.type === "image/svg+xml" || !allowCrop) {
            setSumber(null);
            onChange(dipilih);

            return;
        }

        const url = URL.createObjectURL(dipilih);
        const img = new Image();

        img.onload = () => {
            const berikut = {
                file: dipilih,
                url,
                w: img.naturalWidth,
                h: img.naturalHeight,
                ratio: img.naturalWidth / img.naturalHeight,
                sizeMB: (dipilih.size / (1024 * 1024)).toFixed(2),
            };
            setSumber(berikut);
            ubahPos({ x: 50, y: 50 });
        };

        img.onerror = () => {
            URL.revokeObjectURL(url);
            setSumber(null);
            onChange(dipilih);
        };

        img.src = url;
    };

    // Potong pertama kali begitu gambar sumber siap dirender.
    const handleImgLoad = () => {
        terapkanPotongan(posRef.current);
    };

    const mulaiGeser = (event) => {
        if (!sumber || !kotakRef.current) {
            return;
        }

        const kotak = kotakRef.current.getBoundingClientRect();
        const lebarTampil = sumber.ratio >= target ? kotak.height * sumber.ratio : kotak.width;
        const tinggiTampil = sumber.ratio >= target ? kotak.height : kotak.width / sumber.ratio;
        const lebihX = Math.max(0, lebarTampil - kotak.width);
        const lebihY = Math.max(0, tinggiTampil - kotak.height);

        if (lebihX < 1 && lebihY < 1) {
            return; // rasio sudah pas, tidak ada yang bisa digeser
        }

        event.currentTarget.setPointerCapture?.(event.pointerId);
        geserRef.current = { startX: event.clientX, startY: event.clientY, awal: pos, lebihX, lebihY };
    };

    const saatGeser = (event) => {
        const g = geserRef.current;
        if (!g) {
            return;
        }

        const dx = event.clientX - g.startX;
        const dy = event.clientY - g.startY;
        const x = g.lebihX > 0 ? g.awal.x - (dx / g.lebihX) * 100 : g.awal.x;
        const y = g.lebihY > 0 ? g.awal.y - (dy / g.lebihY) * 100 : g.awal.y;

        ubahPos({
            x: Math.min(100, Math.max(0, x)),
            y: Math.min(100, Math.max(0, y)),
        });
    };

    const selesaiGeser = (event) => {
        if (!geserRef.current) {
            return;
        }

        geserRef.current = null;
        event.currentTarget.releasePointerCapture?.(event.pointerId);
        terapkanPotongan(posRef.current);
    };

    const bisaDigeser = sumber ? Math.abs(sumber.ratio - target) / target > 0.01 : false;

    return (
        <div className={cn("grid gap-4 lg:grid-cols-[1fr_280px]", className)}>
            <div className="grid gap-2 self-start">
                <Label htmlFor={id}>
                    {label} {required ? <span className="text-red-500">*</span> : null}
                </Label>
                <Input id={id} type="file" accept="image/*" onChange={handleFileChange} />
                <div className="flex flex-wrap items-center gap-2 pt-1 text-xs">
                    <span className="inline-flex items-center gap-1 rounded bg-slate-100 px-2 py-0.5 font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                        Rasio: <strong>{ratioLabel}</strong>
                    </span>
                    <span className="inline-flex items-center gap-1 rounded bg-slate-100 px-2 py-0.5 font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                        Maks: <strong>{maxSizeMB} MB</strong>
                    </span>
                    <span className="text-muted-foreground">Format: JPG, PNG, WEBP, SVG</span>
                </div>
                {sumber ? (
                    <p className="text-xs text-muted-foreground">
                        {sumber.w}×{sumber.h} px (rasio {describeRatio(sumber.ratio)}) · {sumber.sizeMB} MB
                        {bisaDigeser ? " — geser gambar di samping untuk mengatur bagian yang tampil." : ""}
                    </p>
                ) : null}
                {error ? <p className="text-sm text-red-500">{error}</p> : null}
            </div>

            {sumber ? (
                <div className="space-y-2">
                    <div
                        ref={kotakRef}
                        onPointerDown={mulaiGeser}
                        onPointerMove={saatGeser}
                        onPointerUp={selesaiGeser}
                        onPointerCancel={selesaiGeser}
                        className={cn(
                            "relative w-full touch-none overflow-hidden rounded-lg border bg-slate-100 select-none dark:bg-slate-800",
                            bisaDigeser ? "cursor-grab active:cursor-grabbing" : "cursor-default"
                        )}
                        style={{ aspectRatio: String(target) }}
                    >
                        <img
                            ref={gambarRef}
                            src={sumber.url}
                            alt={alt}
                            draggable="false"
                            onLoad={handleImgLoad}
                            className="h-full w-full object-cover"
                            style={{ objectPosition: `${pos.x}% ${pos.y}%` }}
                        />
                        <span
                            aria-hidden="true"
                            className="pointer-events-none absolute inset-0 ring-1 ring-black/10 ring-inset"
                        />
                    </div>
                    <p className="text-center text-[0.7rem] text-muted-foreground">
                        {bisaDigeser
                            ? "Inilah bagian yang akan tampil di website."
                            : "Rasio sudah pas, gambar tampil utuh."}
                    </p>
                </div>
            ) : (
                <MediaPreview
                    file={file}
                    fallbackPath={fallbackPath}
                    alt={alt}
                    emptyLabel={emptyLabel}
                    className={previewClassName}
                />
            )}
        </div>
    );
}
