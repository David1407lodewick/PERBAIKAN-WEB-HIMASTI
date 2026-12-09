/**
 * Sumber tunggal rasio gambar.
 *
 * Dipakai bersama oleh dua sisi yang sebelumnya menentukan rasio sendiri-sendiri
 * dan akhirnya melenceng:
 *   1. Form admin  -> mengisi badge info dan toast di `ImageUploadField`.
 *   2. Halaman publik -> menentukan kelas `aspect-*` kotak gambar.
 *
 * Karena keduanya membaca tabel yang sama, saran untuk admin dijamin selalu
 * sama dengan rasio yang benar-benar dipakai saat menampilkan.
 *
 * CATATAN TAILWIND: nilai `aspect` di bawah harus berupa string literal utuh
 * (bukan dirangkai) supaya kelasnya ikut terdeteksi saat build.
 */

const LANDSCAPE_16_9 = {
    ratio: "16:9",
    name: "Lanskap",
    recommendedSize: "1600×900 px",
    aspect: "aspect-[16/9]",
};

const SQUARE_1_1 = {
    ratio: "1:1",
    name: "Persegi",
    recommendedSize: "800×800 px",
    aspect: "aspect-square",
};

const PORTRAIT_3_4 = {
    ratio: "3:4",
    name: "Potret",
    recommendedSize: "600×800 px",
    aspect: "aspect-[3/4]",
};

const PORTRAIT_3_4_BESAR = {
    ratio: "3:4",
    name: "Potret",
    recommendedSize: "900×1200 px",
    aspect: "aspect-[3/4]",
};

export const MEDIA_RATIO = {
    // Sampul editorial: foto kegiatan hampir selalu lanskap.
    banner: LANDSCAPE_16_9,
    news: LANDSCAPE_16_9,
    event: LANDSCAPE_16_9,
    workProgram: LANDSCAPE_16_9,
    documentation: LANDSCAPE_16_9,

    // Divisi memakai bingkai potret: kartu divisi tampil tegak, berbeda dari
    // kartu berita/kegiatan yang lanskap.
    divisionCover: PORTRAIT_3_4_BESAR,
    divisionLogo: PORTRAIT_3_4,

    // Logo: ditampilkan utuh (object-contain), tidak pernah dipotong.
    serviceLogo: SQUARE_1_1,
    organizationLogo: SQUARE_1_1,

    // Unggahan Instagram mengikuti kebiasaan feed persegi.
    instagramPost: SQUARE_1_1,

    // Foto orang lebih pas tegak.
    divisionMember: PORTRAIT_3_4,
};

/**
 * Teks yang tampil di badge bawah input dan di dalam toast `ImageUploadField`.
 * Contoh hasil: "16:9 (Lanskap) — disarankan 1600×900 px".
 */
export function ratioHint(entry) {
    return `${entry.ratio} (${entry.name}) — disarankan ${entry.recommendedSize}`;
}

/** Batas ukuran unggahan, disamakan dengan `ConstHelper::MAX_IMAGE_UPLOAD_KB` (10 MB). */
export const MAX_IMAGE_UPLOAD_MB = 10;
