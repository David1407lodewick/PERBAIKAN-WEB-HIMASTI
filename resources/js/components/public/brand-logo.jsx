import { cn } from "@/lib/utils";
import { usePage } from "@inertiajs/react";

/**
 * Logo HIMASTI dengan latar transparan.
 *
 * Tersedia dua bentuk:
 * - `lockup` : logo penuh (simbol + wordmark), dipakai di footer.
 * - `mark`   : simbol node saja, dipakai bila ruang sempit.
 *
 * Masing-masing punya varian gelap (untuk latar terang) dan terang
 * (untuk latar navy). Keduanya dirender sekaligus lalu di-crossfade
 * supaya pergantian navbar overlay -> solid tidak berkedip.
 */
const SOURCES = {
    lockup: { dark: "/img/himasti-logo.png", light: "/img/himasti-logo-light.png" },
    mark: { dark: "/img/himasti-mark.png", light: "/img/himasti-mark-light.png" },
};

export default function BrandLogo({
    variant = "lockup",
    tone = "dark",
    crossfade = false,
    className = "",
    imgClassName = "h-12 w-auto",
}) {
    const { publicIdentity } = usePage().props;
    const src = SOURCES[variant] ?? SOURCES.lockup;
    const alt = publicIdentity?.site_title ?? "HIMASTI";

    if (!crossfade) {
        return (
            <img
                src={tone === "light" ? src.light : src.dark}
                alt={alt}
                className={cn(imgClassName, className)}
            />
        );
    }

    return (
        <span className={cn("relative inline-block shrink-0", className)}>
            <img
                src={src.dark}
                alt={alt}
                className={cn(
                    imgClassName,
                    "transition-opacity duration-300",
                    tone === "light" ? "opacity-0" : "opacity-100"
                )}
            />
            <img
                src={src.light}
                alt=""
                aria-hidden="true"
                className={cn(
                    imgClassName,
                    "absolute inset-0 transition-opacity duration-300",
                    tone === "light" ? "opacity-100" : "opacity-0"
                )}
            />
        </span>
    );
}
