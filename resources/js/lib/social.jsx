import { Instagram, Youtube } from "lucide-react";

/**
 * Sumber tunggal ikon brand media sosial.
 *
 * Dipakai bersama oleh footer publik dan form admin (Pengaturan serta
 * Profil Organisasi) supaya ikon dan penamaannya tidak berbeda-beda.
 */
export const SOCIAL_BRANDS = {
    instagram_url: { label: "Instagram", Icon: Instagram },
    youtube_url: { label: "YouTube", Icon: Youtube },
};

export function getSocialBrand(key) {
    return SOCIAL_BRANDS[key] ?? null;
}
