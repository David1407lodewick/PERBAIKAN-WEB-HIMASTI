<?php

namespace App\Http\Controllers\Himasti;

use App\Http\Controllers\Controller;
use App\Models\AkunPengurus;
use App\Models\BankSoal;
use App\Models\PendaftaranEvent;
use App\Models\Prestasi;
use App\Models\ProgramKerja;
use App\Models\TransaksiKeuangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Pengunduhan Berkas Privat Terotentikasi & Layanan Media Publik yang Andal.
 */
class FileDownloadController extends Controller
{
    /**
     * Menyajikan berkas gambar/media dari disk public secara aman (tetap berfungsi walau symlink storage tidak terbawa).
     */
    public function publicMedia(string $path)
    {
        $clean = ltrim(str_replace(['\\', '..'], ['/', ''], $path), '/');
        abort_if($clean === '' || ! Storage::disk('public')->exists($clean), 404);

        return Storage::disk('public')->response($clean);
    }

    public function bankSoal(Request $request, BankSoal $bankSoal)
    {
        $anggotaId = $request->session()->get('anggota_id');
        $pengurusId = $request->session()->get('pengurus_id');

        if (! $anggotaId && ! $pengurusId) {
            return redirect()->route('login', ['tab' => 'anggota'])
                ->with('error', 'Bank soal hanya dapat diunduh oleh anggota S1 Informatika yang telah masuk.');
        }

        if (! $pengurusId && $bankSoal->status !== 'Disetujui') {
            abort(403, 'Berkas bank soal ini belum disetujui.');
        }

        return $this->streamPrivate($bankSoal->file, 'BankSoal_' . str_replace(' ', '_', $bankSoal->mata_kuliah) . '_' . $bankSoal->tahun . '.pdf');
    }

    public function proker(Request $request, ProgramKerja $proker, string $jenis)
    {
        $akun = $this->requirePengurus($request, 'proker');
        if ($akun->peran === 'Ketua Divisi' && (int) $akun->divisi_id !== (int) $proker->divisi_id) {
            abort(403, 'Anda hanya dapat mengunduh berkas program kerja milik divisi Anda.');
        }

        $path = $jenis === 'lpj' ? $proker->file_lpj : $proker->file_proposal;
        abort_if(! $path, 404, 'Berkas belum diunggah.');

        return $this->streamPrivate($path, strtoupper($jenis) . '_' . $proker->id . '.pdf');
    }

    public function buktiBayar(Request $request, PendaftaranEvent $pendaftaran)
    {
        $anggotaId = $request->session()->get('anggota_id');
        $pengurusId = $request->session()->get('pengurus_id');

        $isOwner = $anggotaId && (int) $pendaftaran->anggota_id === (int) $anggotaId;
        $isPengurus = false;
        if ($pengurusId) {
            $akun = AkunPengurus::with('divisi')->find($pengurusId);
            $isPengurus = $akun && ($akun->bolehAkses('verifikasi_bayar') || $akun->bolehAkses('event'));
        }

        abort_if(! $isOwner && ! $isPengurus, 403, 'Akses berkas bukti bayar ditolak.');
        abort_if(! $pendaftaran->bukti_bayar, 404, 'Bukti bayar belum tersedia.');

        return $this->streamPrivate($pendaftaran->bukti_bayar, 'BuktiBayar_' . $pendaftaran->nomor . '.' . pathinfo($pendaftaran->bukti_bayar, PATHINFO_EXTENSION));
    }

    public function buktiKeuangan(Request $request, TransaksiKeuangan $transaksi)
    {
        $this->requirePengurus($request, 'keuangan');
        abort_if(! $transaksi->bukti, 404, 'Bukti transaksi belum diunggah.');

        return $this->streamPrivate($transaksi->bukti, 'BuktiKeuangan_' . $transaksi->id . '.' . pathinfo($transaksi->bukti, PATHINFO_EXTENSION));
    }

    public function buktiPrestasi(Request $request, Prestasi $prestasi)
    {
        $anggotaId = $request->session()->get('anggota_id');
        $pengurusId = $request->session()->get('pengurus_id');

        $isOwner = $anggotaId && (int) $prestasi->anggota_id === (int) $anggotaId;
        $isPengurus = false;
        if ($pengurusId) {
            $akun = AkunPengurus::with('divisi')->find($pengurusId);
            $isPengurus = $akun && $akun->bolehAkses('prestasi');
        }

        abort_if(! $isOwner && ! $isPengurus, 403, 'Akses bukti prestasi ditolak.');
        abort_if(! $prestasi->bukti, 404, 'Bukti prestasi belum tersedia.');

        return $this->streamPrivate($prestasi->bukti, 'BuktiPrestasi_' . $prestasi->id . '.' . pathinfo($prestasi->bukti, PATHINFO_EXTENSION));
    }

    public function gambarPrestasiPublik(Prestasi $prestasi)
    {
        abort_if($prestasi->status !== 'Disetujui', 404);

        if (! empty($prestasi->foto) && Storage::disk('public')->exists($prestasi->foto)) {
            return Storage::disk('public')->response($prestasi->foto);
        }

        if ($prestasi->isImageBukti() && Storage::disk('local')->exists($prestasi->bukti)) {
            return Storage::disk('local')->response($prestasi->bukti);
        }

        abort(404);
    }

    private function requirePengurus(Request $request, string $modul): AkunPengurus
    {
        $pid = $request->session()->get('pengurus_id');
        $akun = $pid ? AkunPengurus::with('divisi')->find($pid) : null;
        abort_if(! $akun || ! $akun->bolehAkses($modul), 403, 'Akses berkas privat hanya untuk pengurus berwenang.');
        return $akun;
    }

    private function streamPrivate(string $path, string $downloadName)
    {
        abort_if(! Storage::disk('local')->exists($path), 404, 'Berkas tidak ditemukan di penyimpanan.');
        return Storage::disk('local')->download($path, $downloadName);
    }
}
