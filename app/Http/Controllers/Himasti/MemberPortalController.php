<?php

namespace App\Http\Controllers\Himasti;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Aspirasi;
use App\Models\BankSoal;
use App\Models\Divisi;
use App\Models\EventKegiatan;
use App\Models\KalenderAkademik;
use App\Models\PendaftarOprec;
use App\Models\PendaftaranEvent;
use App\Models\Periode;
use App\Models\PeriodeOprec;
use App\Models\PermintaanTutor;
use App\Models\Prestasi;
use App\Services\ImageUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Inertia\Inertia;

class MemberPortalController extends Controller
{
    private function anggota(Request $request): Anggota
    {
        return $request->attributes->get('anggota');
    }

    public function dashboard(Request $request)
    {
        $anggota = $this->anggota($request);

        $eventSaya = PendaftaranEvent::with('event')
            ->where('anggota_id', $anggota->id)
            ->orderByDesc('dibuat_pada')->limit(5)->get()
            ->map(fn ($pe) => [
                'id' => $pe->id,
                'nomor' => $pe->nomor,
                'status' => $pe->status,
                'event_judul' => $pe->event?->judul,
            ]);

        $aspirasiSaya = Aspirasi::withCount('tanggapan')
            ->where('anggota_id', $anggota->id)
            ->orderByDesc('dibuat_pada')->limit(5)->get()
            ->map(fn ($a) => [
                'id' => $a->id,
                'judul' => $a->judul,
                'kategori' => $a->kategori,
                'status' => $a->status,
                'tanggapan_count' => $a->tanggapan_count,
            ]);

        $tutorSaya = PermintaanTutor::with('tutor')
            ->where('anggota_id', $anggota->id)
            ->orderByDesc('created_at')->limit(5)->get()
            ->map(fn ($t) => [
                'id' => $t->id,
                'mata_kuliah' => $t->mata_kuliah,
                'topik' => $t->topik,
                'status' => $t->status,
            ]);

        $pengumumanTutor = PermintaanTutor::with('tutor')
            ->where('status', 'Disetujui')
            ->whereNotNull('isi_pengumuman')
            ->orderByDesc('diumumkan_pada')->limit(3)->get()
            ->map(fn ($t) => [
                'id' => $t->id,
                'mata_kuliah' => $t->mata_kuliah,
                'mode' => $t->mode,
                'isi_pengumuman' => $t->isi_pengumuman,
                'tutor_nama' => $t->tutor?->nama ?? '-',
                'jadwal' => $t->jadwal,
                'tempat_atau_tautan' => $t->tempat_atau_tautan,
            ]);

        $oprecAktif = PeriodeOprec::orderByDesc('tanggal_buka')->first();

        return Inertia::render('himasti/Member/Dashboard', [
            'eventSaya' => $eventSaya,
            'aspirasiSaya' => $aspirasiSaya,
            'tutorSaya' => $tutorSaya,
            'pengumumanTutor' => $pengumumanTutor,
            'prestasiSayaCount' => Prestasi::where('anggota_id', $anggota->id)->count(),
            'oprecAktif' => ($oprecAktif && $oprecAktif->sedangDibuka()) ? [
                'nama' => $oprecAktif->nama,
                'tanggal_tutup' => $oprecAktif->tanggal_tutup->format('d M Y'),
            ] : null,
        ]);
    }

    public function profil(Request $request)
    {
        return Inertia::render('himasti/Member/Profil');
    }

    public function updateProfil(Request $request)
    {
        $anggota = $this->anggota($request);

        $data = $request->validate([
            'no_hp' => ['nullable', 'string', 'max:30'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'foto' => ImageUploadService::imageRules(false, 2048),
        ], ImageUploadService::validationMessages('foto', 2));

        $updates = [
            'no_hp' => $data['no_hp'] ?? $anggota->no_hp,
            'bio' => $data['bio'] ?? $anggota->bio,
        ];

        if ($request->hasFile('foto')) {
            $updates['foto'] = ImageUploadService::replace($anggota->foto, $request->file('foto'), 'profil');
        }

        $anggota->update($updates);

        return back()->with('success', 'Data tambahan profil Anda berhasil diperbarui. Data SDI tetap terjaga sesuai sistem kampus.');
    }

    public function eventSaya(Request $request)
    {
        $anggota = $this->anggota($request);
        $pendaftarans = PendaftaranEvent::with('event')
            ->where(function ($q) use ($anggota) {
                $q->where('anggota_id', $anggota->id)
                    ->orWhereRaw('LOWER(email) = ?', [mb_strtolower($anggota->email)]);
            })
            ->orderByDesc('dibuat_pada')->get()
            ->map(fn ($pe) => [
                'id' => $pe->id,
                'nomor' => $pe->nomor,
                'email' => $pe->email,
                'status' => $pe->status,
                'alasan_tolak' => $pe->alasan_tolak,
                'has_bukti' => ! empty($pe->bukti_bayar),
                'bukti_url' => $pe->bukti_bayar ? route('file.bukti_bayar', $pe) : null,
                'event_judul' => $pe->event?->judul,
                'event_tanggal' => optional($pe->event?->tanggal)->format('d M Y'),
                'event_waktu' => $pe->event?->waktu,
                'event_tempat' => $pe->event?->tempat,
            ]);

        return Inertia::render('himasti/Member/EventSaya', [
            'pendaftarans' => $pendaftarans,
        ]);
    }

    public function aspirasi(Request $request)
    {
        $anggota = $this->anggota($request);
        $aspirasis = Aspirasi::with(['tanggapan.akun'])
            ->where('anggota_id', $anggota->id)
            ->orderByDesc('dibuat_pada')->get()
            ->map(fn ($a) => [
                'id' => $a->id,
                'kategori' => $a->kategori,
                'judul' => $a->judul,
                'isi' => $a->isi,
                'anonim' => (bool) $a->anonim,
                'status' => $a->status,
                'dibuat_pada' => optional($a->dibuat_pada)->format('d M Y, H:i'),
                'tanggapan' => $a->tanggapan->map(fn ($t) => [
                    'id' => $t->id,
                    'isi' => $t->isi,
                    'oleh' => $t->akun?->nama ?? 'MPH HIMASTI',
                    'waktu' => optional($t->dibuat_pada)->format('d M Y H:i'),
                ]),
            ]);

        return Inertia::render('himasti/Member/Aspirasi', [
            'aspirasis' => $aspirasis,
        ]);
    }

    public function kirimAspirasi(Request $request)
    {
        $anggota = $this->anggota($request);

        $data = $request->validate([
            'kategori' => ['required', 'string', 'max:60'],
            'judul' => ['required', 'string', 'max:200'],
            'isi' => ['required', 'string', 'max:4000'],
            'anonim' => ['nullable', 'boolean'],
        ]);

        Aspirasi::create([
            'nomor' => 'ASP-' . date('Y') . '-' . strtoupper(Str::random(5)),
            'anggota_id' => $anggota->id,
            'kategori' => $data['kategori'],
            'judul' => $data['judul'],
            'isi' => $data['isi'],
            'anonim' => $request->boolean('anonim'),
            'status' => 'Baru',
            'dibuat_pada' => Carbon::now(),
        ]);

        return back()->with('success', 'Aspirasi berhasil dikirim.' . ($request->boolean('anonim') ? ' Identitas Anda disembunyikan dari semua pihak termasuk MPH dan Super Admin.' : ''));
    }

    public function oprec(Request $request)
    {
        $anggota = $this->anggota($request);
        $periodeOprecAktif = PeriodeOprec::with('periode')->orderByDesc('tanggal_buka')->first();
        $periodeAktif = Periode::where('aktif', true)->first();
        $divisiList = Divisi::when($periodeAktif, fn ($q) => $q->where('periode_id', $periodeAktif->id))
            ->orderBy('nama')->get(['id', 'nama']);

        $riwayat = PendaftarOprec::with(['periodeOprec', 'divisiPilihan'])
            ->where('anggota_id', $anggota->id)
            ->orderByDesc('created_at')->get();

        $sudahDaftar = $periodeOprecAktif ? $riwayat->firstWhere('periode_oprec_id', $periodeOprecAktif->id) : null;

        return Inertia::render('himasti/Member/Oprec', [
            'periodeOprecAktif' => $periodeOprecAktif ? [
                'id' => $periodeOprecAktif->id,
                'nama' => $periodeOprecAktif->nama,
                'tanggal_buka' => $periodeOprecAktif->tanggal_buka->format('d M Y'),
                'tanggal_tutup' => $periodeOprecAktif->tanggal_tutup->format('d M Y'),
                'sedang_dibuka' => $periodeOprecAktif->sedangDibuka(),
            ] : null,
            'divisiList' => $divisiList,
            'sudahDaftarAktif' => $sudahDaftar ? [
                'divisi_nama' => $sudahDaftar->divisiPilihan?->nama,
                'status' => $sudahDaftar->status,
                'catatan' => $sudahDaftar->catatan,
            ] : null,
            'riwayatOprec' => $riwayat->map(fn ($r) => [
                'id' => $r->id,
                'periode_nama' => $r->periodeOprec?->nama,
                'divisi_nama' => $r->divisiPilihan?->nama,
                'alasan' => $r->alasan,
                'status' => $r->status,
                'catatan' => $r->catatan,
            ]),
        ]);
    }

    public function daftarOprec(Request $request)
    {
        $anggota = $this->anggota($request);

        $data = $request->validate([
            'periode_oprec_id' => ['required', 'exists:periode_oprec,id'],
            'divisi_pilihan_id' => ['required', 'exists:divisi,id'],
            'alasan' => ['required', 'string', 'min:15', 'max:2000'],
        ]);

        $periodeOprec = PeriodeOprec::findOrFail($data['periode_oprec_id']);
        if (! $periodeOprec->sedangDibuka()) {
            return back()->with('error', 'Periode Open Recruitment saat ini belum dibuka atau sudah ditutup.');
        }

        if (PendaftarOprec::where('periode_oprec_id', $periodeOprec->id)->where('anggota_id', $anggota->id)->exists()) {
            return back()->with('error', 'Anda sudah terdaftar pada periode Open Recruitment ini (maksimal 1 pendaftaran per periode).');
        }

        PendaftarOprec::create([
            'periode_oprec_id' => $periodeOprec->id,
            'anggota_id' => $anggota->id,
            'divisi_pilihan_id' => $data['divisi_pilihan_id'],
            'alasan' => $data['alasan'],
            'status' => 'Diproses',
        ]);

        return back()->with('success', 'Pendaftaran Open Recruitment Anda berhasil dikirim! Status awal: Diproses.');
    }

    public function akademik(Request $request)
    {
        $anggota = $this->anggota($request);
        $tab = $request->query('tab', 'bank-soal');
        $q = trim((string) $request->query('q', ''));
        $semester = (string) $request->query('semester', '');

        $bankSoalQuery = BankSoal::with('pengunggah')->where('status', 'Disetujui');
        if ($q !== '') {
            $bankSoalQuery->where('mata_kuliah', 'like', "%{$q}%");
        }
        if ($semester !== '') {
            $bankSoalQuery->where('semester', (int) $semester);
        }

        return Inertia::render('himasti/Member/Akademik', [
            'tab' => in_array($tab, ['bank-soal', 'tutor', 'kalender'], true) ? $tab : 'bank-soal',
            'filters' => ['q' => $q, 'semester' => $semester],
            'bankSoals' => $bankSoalQuery->orderByDesc('tahun')->orderBy('mata_kuliah')->get()->map(fn ($b) => [
                'id' => $b->id,
                'mata_kuliah' => $b->mata_kuliah,
                'semester' => $b->semester,
                'tahun' => $b->tahun,
                'pengunggah' => $b->pengunggah?->nama ?? 'Divisi Pendidikan',
                'download_url' => route('file.bank_soal', $b),
            ]),
            'unggahanSaya' => BankSoal::where('pengunggah_anggota_id', $anggota->id)->orderByDesc('created_at')->get()->map(fn ($u) => [
                'id' => $u->id,
                'mata_kuliah' => $u->mata_kuliah,
                'tahun' => $u->tahun,
                'status' => $u->status,
                'alasan_tolak' => $u->alasan_tolak,
            ]),
            'permintaanSaya' => PermintaanTutor::with('tutor')->where('anggota_id', $anggota->id)->orderByDesc('created_at')->get()->map(fn ($p) => [
                'id' => $p->id,
                'mata_kuliah' => $p->mata_kuliah,
                'topik' => $p->topik,
                'mode' => $p->mode,
                'status' => $p->status,
                'jadwal' => $p->jadwal,
                'tempat_atau_tautan' => $p->tempat_atau_tautan,
                'tutor_nama' => $p->tutor?->nama,
                'alasan_tolak' => $p->alasan_tolak,
            ]),
            'pengumumanTutor' => PermintaanTutor::with('tutor')
                ->where('status', 'Disetujui')
                ->whereNotNull('isi_pengumuman')
                ->orderByDesc('diumumkan_pada')->get()
                ->map(fn ($p) => [
                    'id' => $p->id,
                    'mata_kuliah' => $p->mata_kuliah,
                    'mode' => $p->mode,
                    'isi_pengumuman' => $p->isi_pengumuman,
                    'tutor_nama' => $p->tutor?->nama ?? '-',
                    'jadwal' => $p->jadwal,
                    'tempat_atau_tautan' => $p->tempat_atau_tautan,
                ]),
            'agendas' => KalenderAkademik::orderBy('tanggal_mulai')->get()->map(fn ($a) => [
                'id' => $a->id,
                'judul' => $a->judul,
                'jenis' => $a->jenis,
                'tanggal' => $a->tanggal_mulai->format('d M Y'),
                'keterangan' => $a->keterangan,
            ]),
            'events' => EventKegiatan::where('status', 'Terbit')->orderBy('tanggal')->get()->map(fn ($e) => [
                'id' => $e->id,
                'judul' => $e->judul,
                'tanggal' => $e->tanggal->format('d M Y'),
                'tempat' => $e->tempat,
                'waktu' => $e->waktu,
            ]),
        ]);
    }

    public function unggahBankSoal(Request $request)
    {
        $anggota = $this->anggota($request);

        $data = $request->validate([
            'mata_kuliah' => ['required', 'string', 'max:150'],
            'semester' => ['required', 'integer', 'min:1', 'max:8'],
            'tahun' => ['required', 'integer', 'min:2015', 'max:2030'],
            'file' => ['required', 'file', 'mimes:pdf', 'max:10240'],
        ], [
            'file.mimes' => 'Berkas bank soal wajib berformat PDF.',
            'file.max' => 'Ukuran berkas bank soal maksimal 10 MB.',
        ]);

        $path = $request->file('file')->store('private/bank_soal', 'local');

        BankSoal::create([
            'mata_kuliah' => $data['mata_kuliah'],
            'semester' => $data['semester'],
            'tahun' => $data['tahun'],
            'file' => $path,
            'status' => 'Menunggu Persetujuan',
            'pengunggah_anggota_id' => $anggota->id,
        ]);

        return redirect()->route('portal.akademik', ['tab' => 'bank-soal'])
            ->with('success', 'Berkas bank soal berhasil diunggah dan menunggu persetujuan BPH / Divisi Pendidikan.');
    }

    public function ajukanTutor(Request $request)
    {
        $anggota = $this->anggota($request);

        $data = $request->validate([
            'mata_kuliah' => ['required', 'string', 'max:150'],
            'topik' => ['required', 'string', 'max:200'],
            'waktu_luang' => ['required', 'string', 'max:150'],
            'mode' => ['required', 'in:Daring,Luring'],
        ]);

        PermintaanTutor::create([
            'anggota_id' => $anggota->id,
            ...$data,
            'status' => 'Menunggu',
        ]);

        return redirect()->route('portal.akademik', ['tab' => 'tutor'])
            ->with('success', 'Permintaan Tutor Sebaya berhasil diajukan. Status saat ini: Menunggu tindak lanjut Divisi Pendidikan.');
    }

    public function prestasi(Request $request)
    {
        $anggota = $this->anggota($request);
        $prestasis = Prestasi::where('anggota_id', $anggota->id)->orderByDesc('tanggal')->get()->map(fn ($pr) => [
            'id' => $pr->id,
            'nama_lomba' => $pr->nama_lomba,
            'capaian' => $pr->capaian,
            'tingkat' => $pr->tingkat,
            'tanggal' => optional($pr->tanggal)->format('d M Y'),
            'status' => $pr->status,
            'alasan_tolak' => $pr->alasan_tolak,
            'link_bukti' => $pr->link_bukti,
            'bukti_url' => $pr->bukti ? route('file.bukti_prestasi', $pr) : null,
        ]);

        return Inertia::render('himasti/Member/Prestasi', [
            'prestasis' => $prestasis,
        ]);
    }

    public function tambahPrestasi(Request $request)
    {
        $anggota = $this->anggota($request);

        $data = $request->validate([
            'nama_lomba' => ['required', 'string', 'max:255'],
            'capaian' => ['required', 'string', 'max:150'],
            'penyelenggara' => ['nullable', 'string', 'max:200'],
            'tingkat' => ['required', 'in:Lokal/Institusi,Regional/Provinsi,Nasional,Internasional'],
            'tanggal' => ['required', 'date'],
            'link_bukti' => ['nullable', 'url', 'max:500'],
            'bukti' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:2048'],
        ], [
            'link_bukti.url' => 'Tautan bukti prestasi harus berupa URL valid (diawali https://).',
            'bukti.mimes' => 'Bukti prestasi harus berformat JPG, PNG, WEBP, atau PDF.',
            'bukti.max' => 'Ukuran bukti prestasi maksimal 2 MB.',
        ]);

        $path = $request->file('bukti')->store('private/prestasi', 'local');

        Prestasi::create([
            'anggota_id' => $anggota->id,
            'nama_mahasiswa' => $anggota->nama,
            'nama_lomba' => $data['nama_lomba'],
            'capaian' => $data['capaian'],
            'penyelenggara' => $data['penyelenggara'] ?? 'Penyelenggara Resmi',
            'tingkat' => $data['tingkat'],
            'tanggal' => $data['tanggal'],
            'bukti' => $path,
            'link_bukti' => $data['link_bukti'] ?? null,
            'status' => 'Menunggu Verifikasi',
        ]);

        return back()->with('success', 'Prestasi Anda berhasil diajukan dan berstatus Menunggu Verifikasi BPH sebelum tampil di halaman publik.');
    }
}
