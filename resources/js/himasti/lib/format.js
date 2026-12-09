export function formatRupiah(value) {
    const num = Number(value || 0);
    const abs = Math.abs(Math.round(num));
    const formatted = abs.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    return `${num < 0 ? "- " : ""}Rp ${formatted}`;
}

export function anggotaStatusBadge(status) {
    switch (status) {
        case "Aktif":
            return "badge-ok";
        case "Alumni":
            return "badge-info";
        case "Tidak Aktif":
            return "badge-gray";
        default:
            return "badge-info";
    }
}

export function kasStatusBadge(status) {
    return status === "Sudah Bayar" ? "badge-ok" : "badge-danger";
}

export function generalStatusBadge(status) {
    if (["Terdaftar", "Disetujui", "Selesai", "Tersedia", "Diterima", "Aktif", "Terbit", "Sudah Bayar"].includes(status)) {
        return "badge-ok";
    }
    if (["Ditolak", "Dibatalkan", "Habis", "Tidak Diterima", "Nonaktif", "Batal", "Perlu Revisi", "Belum Bayar"].includes(status)) {
        return "badge-danger";
    }
    if (["Menunggu Pembayaran", "Menunggu Verifikasi", "Menunggu Persetujuan", "Menunggu", "Mencari Tutor", "Diproses", "Wawancara", "Berjalan", "Draf", "Dihubungi"].includes(status)) {
        return "badge-warn";
    }
    return "badge-info";
}
