export default function EmptyPublicState({
    title = "Belum ada data",
    description = "Konten akan tampil di sini setelah tersedia.",
}) {
    // `col-span-full` agar tetap melebar penuh saat dipakai di dalam grid dua
    // kolom; tidak berpengaruh bila komponen dipakai di luar grid.
    return (
        <div
            className="relative col-span-full overflow-hidden rounded-sm border border-line bg-mist px-5 py-8 text-center sm:px-6 sm:py-10"
            data-reveal
        >
            <span aria-hidden="true" className="absolute inset-x-0 top-0 h-1 bg-linear-to-r from-volt via-aqua to-flare" />
            <p className="font-editorial text-xl font-semibold text-ink sm:text-3xl">
                {title}
            </p>
            <p className="mx-auto mt-3 max-w-xl text-xs leading-6 text-slate-600 sm:text-sm sm:leading-7">
                {description}
            </p>
        </div>
    );
}
