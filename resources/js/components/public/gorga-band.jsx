import { cn } from "@/lib/utils";

/**
 * Pembatas ornamen gorga Batak.
 *
 * PENTING: ornamen ini TIDAK BOLEH dibalik secara vertikal. Bagian "kepala"
 * (mahkota bergerigi di sisi atas) punya makna dalam ukiran Batak, sehingga
 * orientasinya harus selalu mengikuti aset aslinya. Karena itu komponen ini
 * sengaja tidak menyediakan opsi flip.
 *
 * Warna diambil dari `currentColor`, jadi atur lewat class warna teks
 * (mis. `text-white` di atas latar navy).
 *
 * @param {boolean} fade  Luruhkan ornamen ke latar. Bawaannya ornamen tampil utuh.
 */
export default function GorgaBand({
    className = "",
    size = "h-14 md:h-20",
    fade = false,
}) {
    return (
        <div
            aria-hidden="true"
            data-fade={fade ? "true" : "false"}
            className={cn("gorga-band pointer-events-none w-full", size, className)}
        />
    );
}
