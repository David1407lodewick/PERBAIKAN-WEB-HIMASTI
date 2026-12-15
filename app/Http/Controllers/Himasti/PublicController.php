<?php

namespace App\Http\Controllers\Himasti;

use App\Http\Controllers\Controller;
use App\Models\AlbumGaleri;
use App\Models\Anggota;
use App\Models\Aspirasi;
use App\Models\BankSoal;
use App\Models\BannerBeranda;
use App\Models\Berita;
use App\Models\Divisi;
use App\Models\EventKegiatan;
use App\Models\KalenderAkademik;
use App\Models\Kelas;
use App\Models\KerjaSama;
use App\Models\MitraPartner;
use App\Models\PembayaranKasKelas;
use App\Models\Pemira;
use App\Models\PendaftaranEvent;
use App\Models\PengaturanSitus;
use App\Models\Pengurus;
use App\Models\Periode;
use App\Models\PeriodeKas;
use App\Models\PeriodeOprec;
use App\Models\Prestasi;
use App\Models\Produk;
use App\Models\ProgramKerja;
use App\Models\TransaksiKeuangan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;

class PublicController extends Controller
{
    public function beranda()
    {
        $today = Carbon::today()->toDateString();

        $banners = BannerBeranda::where('tampil_mulai', '<=', $today)
            ->where('tampil_sampai', '>=', $today)
            ->orderBy('urutan')
            ->get()
            ->map(fn ($b) => [
                'id' => $b->id,
                'judul' => $b->judul,
                'tautan' => $b->tautan,
                'tampil_sampai' => $b->tampil_sampai->format('d M Y'),
                'image_url' => $b->image_url,
            ]);

        $eventsQuery = EventKegiatan::with('divisi')
            ->where('status', 'Terbit')
            ->where('tanggal', '>=', $today)
            ->orderBy('tanggal')
            ->limit(8)
            ->get();

        if ($eventsQuery->count() < 4) {
            $excludeIds = $eventsQuery->pluck('id')->all();
            $extraEvents = EventKegiatan::with('divisi')
                ->where('status', 'Terbit')
                ->whereNotIn('id', $excludeIds)
                ->orderByDesc('tanggal')
                ->limit(8 - $eventsQuery->count())
                ->get();
            $eventsQuery = $eventsQuery->concat($extraEvents);
        }

        $eventsTerdekat = $eventsQuery->map(fn ($ev) => $this->serializeEvent($ev))->values();

        $beritaTerbaru = Berita::with(['divisi', 'penulis'])
            ->where('status', 'Terbit')
            ->orderByDesc('tanggal_terbit')
            ->limit(6)
            ->get()
            ->map(fn ($br) => $this->serializeBerita($br));

        $periodeAktif = Periode::where('aktif', true)->first();

        $divisiOrder = ['pendidikan', 'riset', 'kominfo', 'komunikasi', 'humas', 'hubungan', 'minat', 'dana'];
        $rawDivisi = ($periodeAktif
            ? Divisi::withCount(['pengurus', 'programKerja'])->where('periode_id', $periodeAktif->id)->orderBy('id')->get()
            : Divisi::withCount(['pengurus', 'programKerja'])->orderBy('id')->get()
        )
            ->reject(fn ($d) => str_contains(strtolower((string) $d->nama), 'kaderisasi'))
            ->sortBy(function ($d) use ($divisiOrder) {
                $low = strtolower((string) $d->nama);
                foreach ($divisiOrder as $idx => $kw) {
                    if (str_contains($low, $kw)) return $idx;
                }
                return 99;
            })
            ->values();

        $bphCount = $periodeAktif
            ? Pengurus::where('periode_id', $periodeAktif->id)->whereNull('divisi_id')
                ->where('jabatan', 'not like', '%MPH%')->where('jabatan', 'not like', '%Majelis%')->count()
            : 0;

        $divisiList = collect([
            [
                'id' => 'bph',
                'href' => '/divisi/bph',
                'nama' => 'Badan Pengurus Harian',
                'deskripsi' => 'Ketua, wakil, sekretaris, dan bendahara yang mengoordinasikan seluruh kegiatan himpunan.',
                'pengurus_count' => $bphCount,
                'program_kerja_count' => 3,
                'image_url' => null,
            ],
        ])->concat($rawDivisi->map(fn ($d) => [
            'id' => $d->id,
            'href' => "/divisi/{$d->id}",
            'nama' => $this->normalizeDivisiLabel($d->nama),
            'deskripsi' => $d->deskripsi,
            'pengurus_count' => $d->pengurus_count,
            'program_kerja_count' => $d->program_kerja_count,
            'image_url' => $d->image_url,
        ]))->values();

        $ketuaPengurus = $periodeAktif
            ? Pengurus::where('periode_id', $periodeAktif->id)
                ->whereNull('divisi_id')
                ->orderBy('urutan')
                ->first()
            : null;

        $stats = [
            'divisi' => $periodeAktif ? Divisi::where('periode_id', $periodeAktif->id)->count() : Divisi::count(),
            'proker' => ProgramKerja::count(),
            'event' => EventKegiatan::where('status', 'Terbit')->count(),
            'prestasi' => Prestasi::where('status', 'Disetujui')->count(),
        ];

        $prestasiTerbaru = Prestasi::with('anggota')
            ->where('status', 'Disetujui')
            ->orderByDesc('tanggal')
            ->limit(4)
            ->get()
            ->map(fn ($pr) => [
                'id' => $pr->id,
                'nama_lomba' => $pr->nama_lomba,
                'capaian' => $pr->capaian,
                'tingkat' => $pr->tingkat,
                'tanggal' => optional($pr->tanggal)->format('d M Y'),
                'nama_peraih' => $pr->namaPeraih(),
                'link_bukti' => $pr->link_bukti,
            ]);

        $mitraList = MitraPartner::where('aktif', true)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get()
            ->map(fn ($m) => [
                'id' => $m->id,
                'nama_instansi' => $m->nama_instansi,
                'kategori' => $m->kategori,
                'image_url' => $m->image_url,
            ])
            ->values();

        return Inertia::render('himasti/Public/Beranda', [
            'banners' => $banners,
            'divisiList' => $divisiList,
            'ketuaHimpunan' => $ketuaPengurus ? [
                'nama' => $ketuaPengurus->nama,
                'jabatan' => $ketuaPengurus->jabatan,
                'image_url' => $ketuaPengurus->image_url,
            ] : null,
            'eventsTerdekat' => $eventsTerdekat,
            'beritaTerbaru' => $beritaTerbaru,
            'periodeAktif' => $periodeAktif ? ['id' => $periodeAktif->id, 'nama' => $periodeAktif->nama] : null,
            'stats' => $stats,
            'prestasiTerbaru' => $prestasiTerbaru,
            'mitraList' => $mitraList,
        ]);
    }

    public function tentang(Request $request)
    {
        $periodeAktif = Periode::where('aktif', true)->orderBy('id')->first();

        // Deduplikasi periode berdasarkan nama (mengutamakan yang aktif / paling banyak data)
        $semuaPeriodeRaw = Periode::withCount(['divisi', 'pengurus'])
            ->orderByDesc('aktif')
            ->orderByDesc('tahun_mulai')
            ->orderByDesc('divisi_count')
            ->orderByDesc('pengurus_count')
            ->orderBy('id')
            ->get();

        $semuaPeriode = $semuaPeriodeRaw
            ->unique(fn ($p) => strtolower(trim((string) $p->nama)))
            ->sortByDesc('tahun_mulai')
            ->values();

        $selectedPeriodeId = (int) $request->query('periode', $periodeAktif?->id ?? ($semuaPeriode->first()?->id ?? 0));
        $periodeTampil = Periode::find($selectedPeriodeId) ?? $periodeAktif ?? $semuaPeriode->first();

        $pengurus = $periodeTampil
            ? Pengurus::with('divisi')->where('periode_id', $periodeTampil->id)->orderBy('urutan')->orderBy('id')->get()->map(fn ($pg) => [
                'id' => $pg->id,
                'nama' => $pg->nama,
                'jabatan' => $pg->jabatan,
                'divisi_nama' => $pg->divisi?->nama ?? 'Inti / BPH & MPH',
                'is_inti' => $pg->divisi === null,
                'is_mph' => stripos((string) $pg->jabatan, 'MPH') !== false || stripos((string) $pg->jabatan, 'Majelis') !== false,
                'image_url' => $pg->image_url,
            ])
            : collect();

        $divisiOrder = ['pendidikan', 'riset', 'kominfo', 'komunikasi', 'humas', 'hubungan', 'minat', 'dana'];
        $divisiList = $periodeTampil
            ? Divisi::with(['programKerja' => fn ($q) => $q->orderByDesc('tanggal_mulai')->orderByDesc('id')])
                ->withCount(['pengurus', 'programKerja'])
                ->where('periode_id', $periodeTampil->id)
                ->orderBy('id')
                ->get()
                ->reject(fn ($d) => str_contains(strtolower((string) $d->nama), 'kaderisasi'))
                ->sortBy(function ($d) use ($divisiOrder) {
                    $low = strtolower((string) $d->nama);
                    foreach ($divisiOrder as $idx => $kw) {
                        if (str_contains($low, $kw)) {
                            return $idx;
                        }
                    }
                    return 99;
                })
                ->values()
                ->map(fn ($d) => [
                    'id' => $d->id,
                    'nama' => $this->normalizeDivisiLabel($d->nama),
                    'deskripsi' => $d->deskripsi,
                    'pengelola_akademik' => (bool) $d->pengelola_akademik,
                    'pengurus_count' => $d->pengurus_count,
                    'program_kerja_count' => $d->program_kerja_count,
                    'image_url' => $d->image_url,
                    'program_kerja_terbaru' => $d->programKerja->take(3)->map(fn ($pk) => [
                        'id' => $pk->id,
                        'nama' => $pk->nama,
                        'status' => $pk->status,
                    ])->values(),
                ])
            : collect();

        $arsipPeriode = $semuaPeriode->map(function ($p) {
            $ketua = Pengurus::where('periode_id', $p->id)
                ->whereNull('divisi_id')
                ->orderBy('urutan')
                ->orderBy('id')
                ->first();

            $divisiCount = Divisi::where('periode_id', $p->id)
                ->whereRaw('LOWER(nama) NOT LIKE ?', ['%kaderisasi%'])
                ->count();

            return [
                'id' => $p->id,
                'nama' => $p->nama,
                'aktif' => (bool) $p->aktif,
                'ketua_nama' => $ketua?->nama ?? 'Pengurus HIMASTI',
                'divisi_count' => $divisiCount,
            ];
        })->values();

        // Tugas 2: Daftar Anggota Publik dengan filter status (Aktif, Tidak Aktif, Alumni)
        $statusFilter = $request->query('status_anggota', '');
        $anggotaQuery = Anggota::with('kelas')->orderByDesc('angkatan')->orderBy('nama');
        if (in_array($statusFilter, Anggota::STATUS_LIST, true)) {
            $anggotaQuery->where('status', $statusFilter);
        }
        $anggotaList = $anggotaQuery->get()->map(fn ($a) => [
            'id' => $a->id,
            'nama' => $a->nama,
            'angkatan' => $a->angkatan,
            'kelas' => $a->kelas?->kode,
            'status' => $a->status ?? Anggota::STATUS_AKTIF,
            'bio' => $a->bio,
            'image_url' => $a->image_url,
        ]);

        $ringkasanAnggota = [
            'total' => Anggota::count(),
            'Aktif' => Anggota::where('status', Anggota::STATUS_AKTIF)->count(),
            'Tidak Aktif' => Anggota::where('status', Anggota::STATUS_TIDAK_AKTIF)->count(),
            'Alumni' => Anggota::where('status', Anggota::STATUS_ALUMNI)->count(),
        ];

        $periodeSebelumnya = Periode::where('aktif', false)->orderByDesc('tahun_mulai')->first();

        $lpjList = ProgramKerja::with(['divisi.periode'])
            ->whereNotNull('file_lpj')
            ->where('file_lpj', '!=', '')
            ->orderByDesc('tanggal_selesai')
            ->limit(6)
            ->get()
            ->map(fn ($pk) => [
                'id' => $pk->id,
                'nama' => $pk->nama,
                'divisi_nama' => $pk->divisi?->nama ?? 'HIMASTI',
                'periode_nama' => $pk->divisi?->periode?->nama ?? ($periodeSebelumnya?->nama ?? 'Arsip'),
                'tanggal_selesai' => optional($pk->tanggal_selesai)->format('d M Y'),
                'image_url' => $pk->image_url,
            ])
            ->values();

        return Inertia::render('himasti/Public/Tentang', [
            'semuaPeriode' => $arsipPeriode,
            'periodeTampil' => $periodeTampil ? ['id' => $periodeTampil->id, 'nama' => $periodeTampil->nama, 'aktif' => (bool) $periodeTampil->aktif] : null,
            'periodeSebelumnya' => $periodeSebelumnya ? ['id' => $periodeSebelumnya->id, 'nama' => $periodeSebelumnya->nama] : null,
            'lpjList' => $lpjList,
            'pengurus' => $pengurus,
            'divisiList' => $divisiList,
            'anggotaList' => $anggotaList,
            'ringkasanAnggota' => $ringkasanAnggota,
            'statusFilter' => $statusFilter,
            'statusOptions' => Anggota::STATUS_LIST,
        ]);
    }

    public function anggotaAlumni(Request $request)
    {
        $statusFilter = $request->query('status_anggota', '');
        $anggotaQuery = Anggota::with('kelas')->orderByDesc('angkatan')->orderBy('nama');
        if (in_array($statusFilter, Anggota::STATUS_LIST, true)) {
            $anggotaQuery->where('status', $statusFilter);
        }

        $anggotaList = $anggotaQuery->get()->map(fn ($a) => [
            'id' => $a->id,
            'nama' => $a->nama,
            'angkatan' => $a->angkatan,
            'kelas' => $a->kelas?->kode,
            'status' => $a->status ?? Anggota::STATUS_AKTIF,
            'bio' => $a->bio,
            'image_url' => $a->image_url,
        ]);

        $ringkasanAnggota = [
            'total' => Anggota::count(),
            'Aktif' => Anggota::where('status', Anggota::STATUS_AKTIF)->count(),
            'Tidak Aktif' => Anggota::where('status', Anggota::STATUS_TIDAK_AKTIF)->count(),
            'Alumni' => Anggota::where('status', Anggota::STATUS_ALUMNI)->count(),
        ];

        return Inertia::render('himasti/Public/AnggotaAlumni', [
            'anggotaList' => $anggotaList,
            'ringkasanAnggota' => $ringkasanAnggota,
            'statusFilter' => $statusFilter,
            'statusOptions' => Anggota::STATUS_LIST,
        ]);
    }

    public function divisiBph()
    {
        $periodeAktif = Periode::where('aktif', true)->orderBy('id')->first();

        $bphPengurus = $periodeAktif
            ? Pengurus::where('periode_id', $periodeAktif->id)
                ->whereNull('divisi_id')
                ->orderBy('urutan')
                ->orderBy('id')
                ->get()
                ->filter(fn ($pg) => stripos((string) $pg->jabatan, 'MPH') === false && stripos((string) $pg->jabatan, 'Majelis') === false)
                ->values()
            : collect();

        $kaderisasiDiv = $periodeAktif
            ? Divisi::where('periode_id', $periodeAktif->id)
                ->whereRaw('LOWER(nama) LIKE ?', ['%kaderisasi%'])
                ->first()
            : null;

        $prokers = $kaderisasiDiv
            ? ProgramKerja::where('divisi_id', $kaderisasiDiv->id)->orderByDesc('tanggal_mulai')->get()
            : ProgramKerja::orderByDesc('tanggal_mulai')->limit(4)->get();

        $meta = $this->divisiFigmaMeta('Badan Pengurus Harian');
        $kepala = $bphPengurus->first()?->nama;
        $wakil = $bphPengurus->skip(1)->first()?->nama;

        return Inertia::render('himasti/Public/DivisiDetail', [
            'divisi' => [
                'id' => 'bph',
                'nama' => 'Badan Pengurus Harian',
                'deskripsi' => 'Memimpin dan mengoordinasikan seluruh kegiatan himpunan.',
                'periode_id' => $periodeAktif?->id,
                'periode_nama' => $periodeAktif?->nama,
                'kepala' => $kepala,
                'wakil' => $wakil,
                'fungsi_tujuan' => $meta['fungsi'],
                'bagian_divisi' => $meta['bagian'],
                'pengurus' => $bphPengurus->map(fn ($pg) => [
                    'id' => $pg->id,
                    'nama' => $pg->nama,
                    'jabatan' => $pg->jabatan,
                    'image_url' => $pg->image_url,
                ])->values(),
                'program_kerja' => $prokers->map(fn ($pk) => [
                    'id' => $pk->id,
                    'nama' => $pk->nama,
                    'deskripsi' => $pk->deskripsi,
                    'penanggung_jawab' => $pk->penanggung_jawab,
                    'status' => $pk->status,
                    'tanggal_mulai' => optional($pk->tanggal_mulai)->format('M Y'),
                    'image_url' => $pk->image_url,
                ])->values(),
            ],
            'divisiLain' => $this->buildSevenDivisiLinks($periodeAktif?->id, 'bph'),
        ]);
    }

    public function divisiDetail(Divisi $divisi)
    {
        $divisi->load(['periode', 'pengurus' => fn ($q) => $q->orderBy('urutan')->orderBy('id'), 'programKerja' => fn ($q) => $q->orderByDesc('tanggal_mulai')]);
        $displayName = $this->normalizeDivisiLabel($divisi->nama);
        $meta = $this->divisiFigmaMeta($displayName);

        $kepala = $divisi->pengurus->first()?->nama;
        $wakil = $divisi->pengurus->skip(1)->first()?->nama;

        return Inertia::render('himasti/Public/DivisiDetail', [
            'divisi' => [
                'id' => $divisi->id,
                'nama' => $displayName,
                'deskripsi' => $divisi->deskripsi ?: $meta['subtitle'],
                'periode_id' => $divisi->periode_id,
                'periode_nama' => $divisi->periode?->nama,
                'pengelola_akademik' => (bool) $divisi->pengelola_akademik,
                'image_url' => $divisi->image_url,
                'kepala' => $kepala,
                'wakil' => $wakil,
                'fungsi_tujuan' => $meta['fungsi'],
                'bagian_divisi' => $meta['bagian'],
                'pengurus' => $divisi->pengurus->map(fn ($pg) => [
                    'id' => $pg->id,
                    'nama' => $pg->nama,
                    'jabatan' => $pg->jabatan,
                    'image_url' => $pg->image_url,
                ])->values(),
                'program_kerja' => $divisi->programKerja->map(fn ($pk) => [
                    'id' => $pk->id,
                    'nama' => $pk->nama,
                    'deskripsi' => $pk->deskripsi,
                    'penanggung_jawab' => $pk->penanggung_jawab,
                    'status' => $pk->status,
                    'tanggal_mulai' => optional($pk->tanggal_mulai)->format('M Y'),
                    'image_url' => $pk->image_url,
                ])->values(),
            ],
            'divisiLain' => $this->buildSevenDivisiLinks($divisi->periode_id, (string) $divisi->id),
        ]);
    }

    private function normalizeDivisiLabel(string $nama): string
    {
        $low = strtolower($nama);
        if (str_contains($low, 'pendidikan')) return 'Pendidikan';
        if (str_contains($low, 'riset')) return 'Riset dan Teknologi';
        if (str_contains($low, 'kominfo') || str_contains($low, 'komunikasi')) return 'Komunikasi dan Informasi';
        if (str_contains($low, 'humas') || str_contains($low, 'hubungan')) return 'Hubungan Masyarakat';
        if (str_contains($low, 'minat')) return 'Minat dan Bakat';
        if (str_contains($low, 'dana')) return 'Dana dan Usaha';
        return preg_replace('/^Divisi\s+/i', '', $nama);
    }

    private function buildSevenDivisiLinks(?int $periodeId, string $currentKey): array
    {
        $divs = $periodeId
            ? Divisi::where('periode_id', $periodeId)->orderBy('id')->get()
            : Divisi::orderBy('id')->get();

        $findBy = function (array $keywords) use ($divs) {
            return $divs->first(function ($d) use ($keywords) {
                $low = strtolower($d->nama);
                foreach ($keywords as $kw) {
                    if (str_contains($low, $kw)) return true;
                }
                return false;
            });
        };

        $ordered = [
            ['key' => 'bph', 'label' => 'Badan Pengurus Harian', 'href' => '/divisi/bph'],
        ];

        $mapDefs = [
            ['label' => 'Pendidikan', 'kw' => ['pendidikan']],
            ['label' => 'Riset dan Teknologi', 'kw' => ['riset']],
            ['label' => 'Komunikasi dan Informasi', 'kw' => ['kominfo', 'komunikasi']],
            ['label' => 'Hubungan Masyarakat', 'kw' => ['humas', 'hubungan']],
            ['label' => 'Minat dan Bakat', 'kw' => ['minat']],
            ['label' => 'Dana dan Usaha', 'kw' => ['dana']],
        ];

        foreach ($mapDefs as $def) {
            $d = $findBy($def['kw']);
            if ($d) {
                $ordered[] = [
                    'key' => (string) $d->id,
                    'label' => $def['label'],
                    'href' => "/divisi/{$d->id}",
                ];
            }
        }

        return array_values(array_filter($ordered, fn ($item) => $item['key'] !== $currentKey));
    }

    private function divisiFigmaMeta(string $label): array
    {
        $low = strtolower($label);
        if (str_contains($low, 'badan pengurus')) {
            return [
                'subtitle' => 'Memimpin dan mengoordinasikan seluruh kegiatan himpunan.',
                'fungsi' => [
                    'Menjalankan program kerja Badan Pengurus Harian selama satu periode kepengurusan.',
                    'Mengembangkan bidang: koordinasi pengurus, administrasi dan arsip, keuangan dan laporan.',
                    'Berkoordinasi dengan seluruh divisi dan Majelis Permusyawaratan Himpunan (MPH).',
                    'Melaporkan pelaksanaan program kerja dan pertanggungjawaban secara terbuka.',
                ],
                'bagian' => ['Koordinasi pengurus', 'Administrasi dan arsip', 'Keuangan dan laporan'],
            ];
        }
        if (str_contains($low, 'pendidikan')) {
            return [
                'subtitle' => 'Mendukung kebutuhan akademik mahasiswa S1 Informatika IT Del.',
                'fungsi' => [
                    'Menjalankan program kerja divisi Pendidikan selama satu periode kepengurusan.',
                    'Mengembangkan bidang: tutor sebaya, bank soal dan materi, serta kelompok belajar.',
                    'Berkoordinasi dengan BPH, dosen prodi, dan divisi lain untuk peningkatan akademik.',
                    'Melaporkan pelaksanaan program kerja akademik secara terbuka.',
                ],
                'bagian' => ['Bank Soal & Materi', 'Tutor Sebaya', 'Study Club & Kalender Akademik'],
            ];
        }
        if (str_contains($low, 'riset')) {
            return [
                'subtitle' => 'Mengembangkan riset, workshop, dan inovasi teknologi mahasiswa Informatika.',
                'fungsi' => [
                    'Menjalankan program kerja divisi Riset dan Teknologi selama satu periode kepengurusan.',
                    'Mengembangkan bidang: workshop teknologi, pembinaan kompetisi, dan proyek rekayasa perangkat lunak.',
                    'Berkoordinasi dengan BPH dan divisi lain untuk mendorong budaya inovasi.',
                    'Melaporkan pelaksanaan program kerja riset dan kompetisi secara terbuka.',
                ],
                'bagian' => ['Workshop & Pelatihan Teknis', 'Pembinaan Lomba (GEMASTIK & ICPC)', 'Inovasi & Proyek Teknologi'],
            ];
        }
        if (str_contains($low, 'komunikasi')) {
            return [
                'subtitle' => 'Mengelola komunikasi, publikasi, media sosial, dan dokumentasi himpunan.',
                'fungsi' => [
                    'Menjalankan program kerja divisi Komunikasi dan Informasi selama satu periode kepengurusan.',
                    'Mengembangkan bidang: media sosial, portal website, publikasi berita, dan dokumentasi galeri.',
                    'Berkoordinasi dengan BPH dan seluruh divisi untuk penyebaran informasi resmi.',
                    'Melaporkan pelaksanaan program kerja publikasi secara terbuka.',
                ],
                'bagian' => ['Media Sosial & Desain Visual', 'Portal Website & Berita', 'Dokumentasi & Galeri Kegiatan'],
            ];
        }
        if (str_contains($low, 'hubungan')) {
            return [
                'subtitle' => 'Menjalin relasi eksternal, kemitraan industri, alumni, dan media partner.',
                'fungsi' => [
                    'Menjalankan program kerja divisi Hubungan Masyarakat selama satu periode kepengurusan.',
                    'Mengembangkan bidang: kerja sama dan sponsor, relasi alumni, serta studi banding antar-himpunan.',
                    'Berkoordinasi dengan BPH dan divisi lain dalam komunikasi pihak eksternal.',
                    'Melaporkan pelaksanaan program kerja kehumasan secara terbuka.',
                ],
                'bagian' => ['Kerja Sama & Media Partner', 'Relasi Alumni & Industri', 'Studi Banding & Kunjungan'],
            ];
        }
        if (str_contains($low, 'minat')) {
            return [
                'subtitle' => 'Mewadahi pengembangan minat, olahraga, seni, dan e-sport mahasiswa.',
                'fungsi' => [
                    'Menjalankan program kerja divisi Minat dan Bakat selama satu periode kepengurusan.',
                    'Mengembangkan bidang: olahraga, seni dan kreativitas, e-sport, serta kebersamaan angkatan.',
                    'Berkoordinasi dengan BPH dan divisi lain untuk menyemarakkan kegiatan non-akademik.',
                    'Melaporkan pelaksanaan program kerja minat dan bakat secara terbuka.',
                ],
                'bagian' => ['Olahraga & E-Sport', 'Seni & Kreativitas', 'Dies Natalis & Kebersamaan'],
            ];
        }
        if (str_contains($low, 'dana')) {
            return [
                'subtitle' => 'Mengelola pendanaan mandiri, HIMASTI Store, dan kewirausahaan mahasiswa.',
                'fungsi' => [
                    'Menjalankan program kerja divisi Dana dan Usaha selama satu periode kepengurusan.',
                    'Mengembangkan bidang: HIMASTI Store (merchandise), dana usaha event, dan kewirausahaan digital.',
                    'Berkoordinasi dengan BPH dan Bendahara dalam transparansi pemasukan dana usaha.',
                    'Melaporkan pelaksanaan program kerja pendanaan secara terbuka.',
                ],
                'bagian' => ['HIMASTI Store (Merchandise)', 'Dana Usaha (Danus) Event', 'Kewirausahaan Digital'],
            ];
        }

        return [
            'subtitle' => "Menjalankan program kerja divisi {$label} HIMASTI IT Del.",
            'fungsi' => [
                "Menjalankan program kerja divisi {$label} selama satu periode kepengurusan.",
                'Berkoordinasi dengan BPH dan divisi lain di lingkungan HIMASTI IT Del.',
                'Melaporkan pelaksanaan program kerja secara terbuka.',
            ],
            'bagian' => ['Perencanaan Program', 'Pelaksanaan Kegiatan', 'Evaluasi & Pelaporan'],
        ];
    }

    public function proker(Request $request)
    {
        $periodeAktif = Periode::where('aktif', true)->orderBy('id')->first();
        $query = ProgramKerja::with('divisi.periode');

        if ($request->filled('divisi_id')) {
            $query->where('divisi_id', (int) $request->input('divisi_id'));
        } elseif (! $request->filled('tahun') && $periodeAktif) {
            $query->whereHas('divisi', fn ($q) => $q->where('periode_id', $periodeAktif->id));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('tahun')) {
            $tahun = (int) $request->input('tahun');
            $query->whereBetween('tanggal_mulai', ["{$tahun}-01-01", "{$tahun}-12-31"]);
        }

        $groupOrder = ['BPH' => 0, 'Pendidikan' => 1, 'Riset & Teknologi' => 2, 'Kominfo' => 3, 'Humas' => 4, 'Minat & Bakat' => 5, 'Dana & Usaha' => 6];

        $prokers = $query->orderBy('tanggal_mulai')->get()->map(function ($pk) {
            $low = strtolower((string) ($pk->divisi?->nama ?? ''));
            [$short, $code] = match (true) {
                str_contains($low, 'kaderisasi'), $low === '' => ['BPH', 'BP'],
                str_contains($low, 'pendidikan') => ['Pendidikan', 'PD'],
                str_contains($low, 'riset') => ['Riset & Teknologi', 'RT'],
                str_contains($low, 'kominfo'), str_contains($low, 'komunikasi') => ['Kominfo', 'KM'],
                str_contains($low, 'humas'), str_contains($low, 'hubungan') => ['Humas', 'HM'],
                str_contains($low, 'minat') => ['Minat & Bakat', 'MB'],
                str_contains($low, 'dana') => ['Dana & Usaha', 'DU'],
                default => [preg_replace('/^Divisi\s+/i', '', (string) $pk->divisi?->nama), 'HM'],
            };

            return [
                'id' => $pk->id,
                'nama' => $pk->nama,
                'deskripsi' => $pk->deskripsi,
                'penanggung_jawab' => $pk->penanggung_jawab,
                'status' => $pk->status,
                'divisi_nama' => $pk->divisi?->nama,
                'divisi_short' => $short,
                'divisi_kode' => $code,
                'pelaksanaan' => optional($pk->tanggal_mulai)->translatedFormat('M Y'),
                'tanggal_mulai' => optional($pk->tanggal_mulai)->format('d M Y'),
                'tanggal_selesai' => optional($pk->tanggal_selesai)->format('d M Y'),
                'image_url' => $pk->image_url,
            ];
        })->sortBy(fn ($item) => $groupOrder[$item['divisi_short']] ?? 99)->values();

        $divisiList = Divisi::when($periodeAktif, fn ($q) => $q->where('periode_id', $periodeAktif->id))
            ->orderBy('nama')->get(['id', 'nama']);

        return Inertia::render('himasti/Public/Proker', [
            'prokers' => $prokers,
            'divisiList' => $divisiList,
            'periodeAktifNama' => $periodeAktif ? preg_replace('/^Periode\s+/i', '', $periodeAktif->nama) : '2025/2026',
            'filters' => [
                'divisi_id' => (string) $request->query('divisi_id', ''),
                'status' => (string) $request->query('status', ''),
                'tahun' => (string) $request->query('tahun', ''),
            ],
        ]);
    }

    public function prokerDetail(ProgramKerja $proker)
    {
        $proker->load('divisi.periode');
        return Inertia::render('himasti/Public/ProkerDetail', [
            'proker' => [
                'id' => $proker->id,
                'nama' => $proker->nama,
                'deskripsi' => $proker->deskripsi,
                'penanggung_jawab' => $proker->penanggung_jawab,
                'status' => $proker->status,
                'divisi_nama' => $proker->divisi?->nama,
                'periode_nama' => $proker->divisi?->periode?->nama,
                'tanggal_mulai' => $proker->tanggal_mulai->format('d M Y'),
                'tanggal_selesai' => $proker->tanggal_selesai->format('d M Y'),
                'image_url' => $proker->image_url,
            ],
        ]);
    }

    public function event(Request $request)
    {
        $today = Carbon::today()->toDateString();
        $tab = $request->query('tab', 'mendatang');

        $mendatang = EventKegiatan::with('divisi')
            ->where('status', 'Terbit')
            ->where('tanggal', '>=', $today)
            ->orderBy('tanggal')
            ->get()
            ->map(fn ($ev) => $this->serializeEvent($ev));

        $selesai = EventKegiatan::with('divisi')
            ->where('status', 'Terbit')
            ->where('tanggal', '<', $today)
            ->orderByDesc('tanggal')
            ->get()
            ->map(fn ($ev) => $this->serializeEvent($ev));

        $semuaEvent = EventKegiatan::with('divisi')
            ->where('status', 'Terbit')
            ->orderByDesc('tanggal')
            ->get()
            ->map(fn ($ev) => $this->serializeEvent($ev));

        return Inertia::render('himasti/Public/Event', [
            'mendatang' => $mendatang,
            'selesai' => $selesai,
            'semuaEvent' => $semuaEvent,
            'tab' => $tab === 'selesai' ? 'selesai' : 'mendatang',
        ]);
    }

    public function eventDetail(Request $request, EventKegiatan $event)
    {
        abort_if($event->status !== 'Terbit', 404);
        $event->load('divisi');

        $cekNomor = trim((string) $request->query('cek_nomor', ''));
        $cekEmail = trim((string) $request->query('cek_email', ''));
        $cekHasil = null;
        $cekTidakDitemukan = false;

        if ($cekNomor !== '' && $cekEmail !== '') {
            $rec = PendaftaranEvent::with('event')
                ->where('nomor', $cekNomor)
                ->whereRaw('LOWER(email) = ?', [mb_strtolower($cekEmail)])
                ->first();
            $cekTidakDitemukan = $rec === null;
            if ($rec) {
                $cekHasil = [
                    'nomor' => $rec->nomor,
                    'email' => $rec->email,
                    'status' => $rec->status,
                    'bukti_bayar' => $rec->bukti_bayar_path
                        ? 'Sudah'
                        : (($rec->event?->biaya ?? 0) > 0 ? 'Belum' : 'Gratis'),
                ];
            }
        }

        return Inertia::render('himasti/Public/EventDetail', [
            'event' => $this->serializeEvent($event),
            'cekQuery' => ['nomor' => $cekNomor, 'email' => $cekEmail],
            'cekHasil' => $cekHasil,
            'cekTidakDitemukan' => $cekTidakDitemukan,
        ]);
    }

    public function daftarEvent(Request $request, EventKegiatan $event)
    {
        abort_if($event->status !== 'Terbit', 404);

        $anggotaId = $request->session()->get('anggota_id');
        $anggota = $anggotaId ? Anggota::find($anggotaId) : null;

        if ($event->sasaran_peserta === 'Anggota saja') {
            if (! $anggota) {
                return redirect()->route('login', ['tab' => 'anggota'])
                    ->with('error', 'Event ini khusus Anggota Aktif HIMASTI (S1 Informatika). Silakan masuk menggunakan Akun SDI terlebih dahulu.');
            }
            if (! $anggota->adalahAktif()) {
                return back()->with('error', 'Event khusus anggota hanya dapat diikuti oleh Anggota berstatus Aktif (status Anda: ' . $anggota->status . ').');
            }
        }

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'no_hp' => ['required', 'string', 'max:30'],
            'instansi' => ['nullable', 'string', 'max:150'],
        ]);

        try {
            $pendaftaran = DB::transaction(function () use ($event, $anggota, $validated) {
                $lockedEvent = EventKegiatan::whereKey($event->id)->lockForUpdate()->firstOrFail();

                if (! $lockedEvent->pendaftaran_dibuka) {
                    throw new \RuntimeException('Pendaftaran untuk event ini sudah ditutup.');
                }

                if ($lockedEvent->batas_daftar && $lockedEvent->batas_daftar->endOfDay()->isPast()) {
                    throw new \RuntimeException('Batas waktu pendaftaran event sudah berakhir.');
                }

                $terpakai = PendaftaranEvent::where('event_id', $lockedEvent->id)
                    ->whereNotIn('status', ['Ditolak', 'Dibatalkan'])
                    ->count();

                if ($terpakai >= (int) $lockedEvent->kuota) {
                    throw new \RuntimeException('Maaf, kuota peserta event ini sudah penuh.');
                }

                $duplikatQuery = PendaftaranEvent::where('event_id', $lockedEvent->id)
                    ->whereNotIn('status', ['Dibatalkan'])
                    ->where(function ($q) use ($validated, $anggota) {
                        $q->whereRaw('LOWER(email) = ?', [mb_strtolower(trim($validated['email']))]);
                        if ($anggota) {
                            $q->orWhere('anggota_id', $anggota->id);
                        }
                    });

                if ($duplikatQuery->exists()) {
                    throw new \RuntimeException('Email atau NIM Anda sudah terdaftar pada event ini.');
                }

                $statusAwal = $lockedEvent->biaya > 0 ? 'Menunggu Pembayaran' : 'Terdaftar';
                $nomor = 'EVT-' . date('Y') . '-' . strtoupper(Str::random(6));

                $instansiInput = trim((string) ($validated['instansi'] ?? ''));

                return PendaftaranEvent::create([
                    'nomor' => $nomor,
                    'event_id' => $lockedEvent->id,
                    'anggota_id' => $anggota?->id,
                    'nama' => $anggota ? $anggota->nama : trim($validated['nama']),
                    'email' => $anggota ? $anggota->email : mb_strtolower(trim($validated['email'])),
                    'no_hp' => trim($validated['no_hp']),
                    'instansi' => $instansiInput !== '' ? $instansiInput : ($anggota ? "Institut Teknologi Del ({$anggota->nim}) - (Mahasiswa)" : '(Umum)'),
                    'status' => $statusAwal,
                    'dibuat_pada' => Carbon::now(),
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('event.cek_status', [
            'nomor' => $pendaftaran->nomor,
            'email' => $pendaftaran->email,
        ])->with('success', "Pendaftaran berhasil! Nomor pendaftaran Anda: {$pendaftaran->nomor}. " . ($pendaftaran->status === 'Menunggu Pembayaran' ? 'Silakan unggah bukti pembayaran agar diverifikasi Bendahara.' : 'Status Anda: Terdaftar.'));
    }

    public function cekStatusEvent(Request $request)
    {
        $nomor = trim((string) $request->query('nomor', ''));
        $email = trim((string) $request->query('email', ''));
        $hasil = null;
        $tidakDitemukan = false;

        if ($nomor !== '' && $email !== '') {
            $rec = PendaftaranEvent::with('event')
                ->where('nomor', $nomor)
                ->whereRaw('LOWER(email) = ?', [mb_strtolower($email)])
                ->first();
            $tidakDitemukan = $rec === null;
            if ($rec) {
                $hasil = [
                    'id' => $rec->id,
                    'nomor' => $rec->nomor,
                    'nama' => $rec->nama,
                    'email' => $rec->email,
                    'status' => $rec->status,
                    'alasan_tolak' => $rec->alasan_tolak,
                    'event_judul' => $rec->event?->judul,
                    'event_biaya' => (int) ($rec->event?->biaya ?? 0),
                    'info_pembayaran' => $rec->event?->info_pembayaran,
                ];
            }
        }

        return Inertia::render('himasti/Public/EventStatus', [
            'nomor' => $nomor,
            'email' => $email,
            'hasil' => $hasil,
            'tidakDitemukan' => $tidakDitemukan,
        ]);
    }

    public function unggahBuktiBayar(Request $request, PendaftaranEvent $pendaftaran)
    {
        $request->validate([
            'email_verifikasi' => ['required', 'email'],
            'bukti_bayar' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:2048'],
        ], [
            'bukti_bayar.mimes' => 'Format bukti bayar harus JPG, PNG, WEBP, atau PDF.',
            'bukti_bayar.max' => 'Ukuran berkas bukti bayar maksimal 2 MB.',
        ]);

        if (strcasecmp($pendaftaran->email, trim($request->input('email_verifikasi'))) !== 0) {
            return back()->with('error', 'Email verifikasi tidak cocok dengan data pendaftaran.');
        }

        if (! in_array($pendaftaran->status, ['Menunggu Pembayaran', 'Ditolak'], true)) {
            return back()->with('error', 'Bukti pembayaran tidak dapat diunggah pada status saat ini (' . $pendaftaran->status . ').');
        }

        $path = $request->file('bukti_bayar')->store('private/bukti_bayar', 'local');
        $pendaftaran->update([
            'bukti_bayar' => $path,
            'status' => 'Menunggu Verifikasi',
            'alasan_tolak' => null,
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah. Status Anda kini: Menunggu Verifikasi Bendahara.');
    }

    public function berita(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $query = Berita::with(['divisi', 'penulis'])->where('status', 'Terbit');
        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('judul', 'like', "%{$q}%")->orWhere('isi', 'like', "%{$q}%");
            });
        }
        $paginated = $query->orderByDesc('tanggal_terbit')->paginate(9)->withQueryString();
        $beritas = [
            'data' => collect($paginated->items())->map(fn ($br) => $this->serializeBerita($br))->values(),
            'current_page' => $paginated->currentPage(),
            'last_page' => $paginated->lastPage(),
            'total' => $paginated->total(),
            'prev_page_url' => $paginated->previousPageUrl(),
            'next_page_url' => $paginated->nextPageUrl(),
        ];

        $albums = AlbumGaleri::with(['divisi', 'foto'])->orderByDesc('tanggal_kegiatan')->limit(3)->get()->map(fn ($a) => [
            'id' => $a->id,
            'judul' => $a->judul,
            'divisi_nama' => $a->divisi?->nama,
            'tanggal_kegiatan' => $a->tanggal_kegiatan->format('d M Y'),
            'foto_count' => $a->foto->count(),
            'cover_url' => $a->foto->first()?->image_url,
        ]);

        $allBeritas = Berita::with(['divisi', 'penulis'])
            ->where('status', 'Terbit')
            ->orderByDesc('tanggal_terbit')
            ->orderByDesc('id')
            ->limit(30)
            ->get()
            ->map(fn ($br) => $this->serializeBerita($br))
            ->values();

        return Inertia::render('himasti/Public/Berita', [
            'beritas' => $beritas,
            'allBeritas' => $allBeritas,
            'albums' => $albums,
            'q' => $q,
        ]);
    }

    public function beritaDetail(Berita $berita)
    {
        abort_if($berita->status !== 'Terbit', 404);
        $berita->load(['divisi', 'penulis']);
        $lainnya = Berita::where('status', 'Terbit')->whereKeyNot($berita->id)
            ->orderByDesc('tanggal_terbit')->limit(4)->get()
            ->map(fn ($br) => $this->serializeBerita($br));

        return Inertia::render('himasti/Public/BeritaDetail', [
            'berita' => $this->serializeBerita($berita),
            'lainnya' => $lainnya,
        ]);
    }

    public function galeri()
    {
        $albums = AlbumGaleri::with(['divisi', 'foto'])->orderByDesc('tanggal_kegiatan')->orderByDesc('id')->get()->map(fn ($a) => [
            'id' => $a->id,
            'judul' => $a->judul,
            'divisi_nama' => $a->divisi?->nama,
            'tanggal_kegiatan' => $a->tanggal_kegiatan->format('d M Y'),
            'tahun' => $a->tanggal_kegiatan->format('Y'),
            'foto_count' => $a->foto->count(),
            'cover_url' => $a->foto->first()?->image_url,
        ]);

        return Inertia::render('himasti/Public/Galeri', [
            'albums' => $albums,
        ]);
    }

    public function galeriDetail(AlbumGaleri $album)
    {
        $album->load(['divisi', 'foto']);
        return Inertia::render('himasti/Public/GaleriDetail', [
            'album' => [
                'id' => $album->id,
                'judul' => $album->judul,
                'divisi_nama' => $album->divisi?->nama,
                'tanggal_kegiatan' => $album->tanggal_kegiatan->format('d M Y'),
                'foto' => $album->foto->map(fn ($f) => [
                    'id' => $f->id,
                    'image_url' => $f->image_url,
                    'keterangan' => $f->keterangan,
                ]),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $status = (string) $request->query('status', '');
        $site = PengaturanSitus::aktif();
        $produks = Produk::when($status !== '', fn ($q) => $q->where('status', $status))
            ->orderByRaw("CASE WHEN status = 'Tersedia' THEN 0 ELSE 1 END")
            ->orderBy('nama')
            ->get()
            ->map(fn ($p) => [
                'id' => $p->id,
                'nama' => $p->nama,
                'deskripsi' => $p->deskripsi,
                'harga' => (int) $p->harga,
                'varian' => $p->varian,
                'status' => $p->status,
                'image_url' => $p->image_url,
                'galeri_urls' => $p->galeriUrls(),
                'wa_url' => $p->tautanWhatsApp($site->no_whatsapp_store),
            ]);

        return Inertia::render('himasti/Public/Store', [
            'produks' => $produks,
            'status' => $status,
            'waStore' => $site->no_whatsapp_store,
        ]);
    }

    public function produkDetail(Produk $produk)
    {
        $site = PengaturanSitus::aktif();
        return Inertia::render('himasti/Public/ProdukDetail', [
            'produk' => [
                'id' => $produk->id,
                'nama' => $produk->nama,
                'deskripsi' => $produk->deskripsi,
                'harga' => (int) $produk->harga,
                'varian' => $produk->varian,
                'status' => $produk->status,
                'image_url' => $produk->image_url,
                'galeri_urls' => $produk->galeriUrls(),
                'wa_url' => $produk->tautanWhatsApp($site->no_whatsapp_store),
            ],
        ]);
    }

    public function prestasi(Request $request)
    {
        $tingkat = (string) $request->query('tingkat', '');
        $tahun = (string) $request->query('tahun', '');
        $q = trim((string) $request->query('q', ''));

        $query = Prestasi::with('anggota')->where('status', 'Disetujui');
        if ($tingkat !== '') {
            $query->where('tingkat', $tingkat);
        }
        if ($tahun !== '' && is_numeric($tahun)) {
            $y = (int) $tahun;
            $query->whereBetween('tanggal', ["{$y}-01-01", "{$y}-12-31"]);
        }
        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_lomba', 'like', "%{$q}%")
                    ->orWhere('nama_mahasiswa', 'like', "%{$q}%")
                    ->orWhere('capaian', 'like', "%{$q}%");
            });
        }

        $totalDisetujui = Prestasi::where('status', 'Disetujui')->count();
        $paginated = $query->orderByDesc('tanggal')->paginate(20)->withQueryString();

        $ringkasanTingkat = Prestasi::where('status', 'Disetujui')
            ->select('tingkat', DB::raw('COUNT(*) as total'))
            ->groupBy('tingkat')
            ->pluck('total', 'tingkat');

        $allApproved = Prestasi::with('anggota')
            ->where('status', 'Disetujui')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        $normalizeTingkat = function (?string $t): string {
            $low = strtolower((string) $t);
            if (str_contains($low, 'internasional')) return 'Internasional';
            if (str_contains($low, 'nasional')) return 'Nasional';
            if (str_contains($low, 'regional') || str_contains($low, 'provinsi')) return 'Regional';
            return 'Internal';
        };

        $hallOfFame = $allApproved
            ->groupBy(fn ($pr) => strtolower(trim((string) $pr->nama_lomba)) . '|' . strtolower(trim((string) $pr->capaian)) . '|' . (optional($pr->tanggal)->format('Y') ?? ''))
            ->map(function ($group) use ($normalizeTingkat) {
                $first = $group->first();
                $names = $group->map(fn ($g) => $g->namaPeraih())->unique()->values()->all();
                $angkatans = $group->map(fn ($g) => $g->anggota?->angkatan)->filter()->unique()->sort()->values()->all();
                $tahun = optional($first->tanggal)->format('Y') ?: '-';
                $isPartisipan = str_contains(strtolower((string) $first->capaian), 'partisipan');

                return [
                    'id' => $first->id,
                    'capaian' => $first->capaian,
                    'nama_lomba' => $first->nama_lomba,
                    'kategori' => $first->kategori ?: 'Lomba',
                    'tingkat_pill' => $normalizeTingkat($first->tingkat),
                    'peraih_label' => implode(', ', array_slice($names, 0, 3)) . (count($names) > 3 ? ' dkk.' : ''),
                    'angkatan' => count($angkatans) > 0 ? 'Angkatan ' . $angkatans[0] : null,
                    'tahun' => $tahun,
                    'image_url' => $first->publicImageUrl() ?? $group->map(fn ($g) => $g->publicImageUrl())->filter()->first(),
                    'link_bukti' => $first->link_bukti,
                    'is_winner' => ! $isPartisipan,
                    'sort_date' => optional($first->tanggal)->format('Y-m-d') ?? '0000-00-00',
                ];
            })
            ->sortByDesc(fn ($item) => ($item['is_winner'] ? '1' : '0') . '_' . $item['sort_date'])
            ->values();

        return Inertia::render('himasti/Public/Prestasi', [
            'prestasis' => [
                'data' => collect($paginated->items())->map(fn ($pr) => [
                    'id' => $pr->id,
                    'nama_peraih' => $pr->namaPeraih(),
                    'nama_lomba' => $pr->nama_lomba,
                    'capaian' => $pr->capaian,
                    'kategori' => $pr->kategori ?: 'Lomba',
                    'penyelenggara' => $pr->penyelenggara,
                    'tingkat' => $pr->tingkat,
                    'tanggal' => optional($pr->tanggal)->format('d M Y'),
                    'image_url' => $pr->publicImageUrl(),
                    'link_bukti' => $pr->link_bukti,
                    'has_bukti_file' => ! empty($pr->bukti),
                ])->values(),
                'current_page' => $paginated->currentPage(),
                'last_page' => $paginated->lastPage(),
                'total' => $paginated->total(),
                'prev_page_url' => $paginated->previousPageUrl(),
                'next_page_url' => $paginated->nextPageUrl(),
            ],
            'hallOfFame' => $hallOfFame,
            'totalDisetujui' => $totalDisetujui,
            'ringkasanTingkat' => [
                'Internasional' => (int) ($ringkasanTingkat['Internasional'] ?? 0),
                'Nasional' => (int) ($ringkasanTingkat['Nasional'] ?? 0),
                'Regional' => (int) (($ringkasanTingkat['Regional/Provinsi'] ?? 0) + ($ringkasanTingkat['Lokal/Institusi'] ?? 0)),
            ],
            'daftarTahun' => range(2026, 2020),
            'filters' => ['tingkat' => $tingkat, 'tahun' => $tahun, 'q' => $q],
        ]);
    }

    public function prestasiDetail(Prestasi $prestasi)
    {
        abort_if($prestasi->status !== 'Disetujui', 404);
        $prestasi->load('anggota');

        $tahun = optional($prestasi->tanggal)->format('Y') ?: '-';
        $peraih = $prestasi->namaPeraih();
        $penyelenggara = $prestasi->penyelenggara ?: 'Penyelenggara Resmi';
        $tanggalFmt = optional($prestasi->tanggal)->format('d M Y') ?: '-';

        $ringkasanDefault = "{$peraih} meraih capaian {$prestasi->capaian} pada ajang {$prestasi->nama_lomba} yang diselenggarakan oleh {$penyelenggara}.";
        $detailDefault = "Prestasi tingkat {$prestasi->tingkat} pada {$tanggalFmt}. Peraih: {$peraih}" . ($prestasi->anggota?->angkatan ? " (Angkatan {$prestasi->anggota->angkatan})" : '') . '.';

        return Inertia::render('himasti/Public/PrestasiDetail', [
            'prestasi' => [
                'id' => $prestasi->id,
                'judul' => trim(($prestasi->capaian ? $prestasi->capaian . ' — ' : '') . $prestasi->nama_lomba),
                'nama_lomba' => $prestasi->nama_lomba,
                'capaian' => $prestasi->capaian,
                'kategori' => $prestasi->kategori ?: 'Prestasi',
                'tingkat' => $prestasi->tingkat,
                'tahun' => $tahun,
                'tanggal' => $tanggalFmt,
                'penyelenggara' => $penyelenggara,
                'nama_peraih' => $peraih,
                'angkatan' => $prestasi->anggota?->angkatan ? 'Angkatan ' . $prestasi->anggota->angkatan : null,
                'image_url' => $prestasi->publicImageUrl(),
                'link_bukti' => $prestasi->link_bukti,
                'ringkasan' => $prestasi->ringkasan ?: $ringkasanDefault,
                'detail' => $prestasi->detail ?: $detailDefault,
            ],
        ]);
    }

    public function pemira()
    {
        $pemiraList = Pemira::with('kandidat')->orderByDesc('tanggal_mulai')->get()->map(fn ($pm) => [
            'id' => $pm->id,
            'nama' => $pm->nama,
            'tanggal_mulai' => $pm->tanggal_mulai->format('d M Y'),
            'tanggal_selesai' => $pm->tanggal_selesai->format('d M Y'),
            'hasil_diumumkan' => (bool) $pm->hasil_diumumkan,
            'kandidat' => $pm->kandidat->map(fn ($k) => [
                'id' => $k->id,
                'nomor_urut' => $k->nomor_urut,
                'nama' => $k->nama,
                'visi' => $k->visi,
                'misi' => $k->misi,
                'perolehan_suara' => (int) $k->perolehan_suara,
                'image_url' => $k->image_url,
            ]),
        ]);

        return Inertia::render('himasti/Public/Pemira', [
            'pemiraList' => $pemiraList,
        ]);
    }

    public function kalender(Request $request)
    {
        $mode = $request->query('mode', 'bulan') === 'minggu' ? 'minggu' : 'bulan';
        $refDate = $request->filled('tanggal') ? Carbon::parse($request->query('tanggal')) : Carbon::today();

        if ($mode === 'minggu') {
            $start = $refDate->copy()->startOfWeek(Carbon::MONDAY);
            $end = $refDate->copy()->endOfWeek(Carbon::SUNDAY);
            $prev = $refDate->copy()->subWeek()->toDateString();
            $next = $refDate->copy()->addWeek()->toDateString();
            $labelPeriode = $start->format('d M') . ' – ' . $end->format('d M Y');
        } else {
            $start = $refDate->copy()->startOfMonth();
            $end = $refDate->copy()->endOfMonth();
            $prev = $refDate->copy()->subMonth()->toDateString();
            $next = $refDate->copy()->addMonth()->toDateString();
            $labelPeriode = $refDate->translatedFormat('F Y');
        }

        $gridStart = $mode === 'minggu' ? $start->copy() : $start->copy()->startOfWeek(Carbon::MONDAY);
        $gridEnd = $mode === 'minggu' ? $end->copy() : $end->copy()->endOfWeek(Carbon::SUNDAY);

        $agendas = KalenderAkademik::where('tanggal_selesai', '>=', $gridStart->toDateString())
            ->where('tanggal_mulai', '<=', $gridEnd->toDateString())
            ->orderBy('tanggal_mulai')
            ->get();

        $events = EventKegiatan::where('status', 'Terbit')
            ->whereBetween('tanggal', [$gridStart->toDateString(), $gridEnd->toDateString()])
            ->orderBy('tanggal')
            ->get();

        $cells = [];
        $cursor = $gridStart->copy();
        while ($cursor->lte($gridEnd)) {
            $curStr = $cursor->toDateString();
            $cells[] = [
                'date' => $curStr,
                'day' => (int) $cursor->format('j'),
                'isToday' => $cursor->isToday(),
                'outOfMonth' => $mode === 'bulan' && $cursor->month !== $refDate->month,
                'agendas' => $agendas->filter(fn ($a) => $curStr >= $a->tanggal_mulai->toDateString() && $curStr <= $a->tanggal_selesai->toDateString())
                    ->map(fn ($a) => ['id' => $a->id, 'judul' => $a->judul, 'jenis' => $a->jenis])->values(),
                'events' => $events->filter(fn ($e) => $e->tanggal->toDateString() === $curStr)
                    ->map(fn ($e) => ['id' => $e->id, 'judul' => $e->judul])->values(),
            ];
            $cursor->addDay();
        }

        $semuaAgenda = KalenderAkademik::orderBy('tanggal_mulai')->get()->map(fn ($a) => [
            'id' => $a->id,
            'judul' => $a->judul,
            'jenis' => $a->jenis,
            'tanggal_mulai' => $a->tanggal_mulai->format('d M Y'),
            'tanggal_selesai' => $a->tanggal_selesai->format('d M Y'),
            'sama' => $a->tanggal_mulai->eq($a->tanggal_selesai),
            'keterangan' => $a->keterangan,
        ]);

        return Inertia::render('himasti/Public/Kalender', [
            'mode' => $mode,
            'refDate' => $refDate->toDateString(),
            'prevDate' => $prev,
            'nextDate' => $next,
            'labelPeriode' => $labelPeriode,
            'cells' => $cells,
            'semuaAgenda' => $semuaAgenda,
        ]);
    }

    /**
     * Tugas 1b: Halaman Publik Transparansi Keuangan & Status Uang Kas per Kelas (read-only, tanpa login, tanpa data individu)
     */
    public function keuangan(Request $request)
    {
        $bulanFilter = $request->query('bulan', '');
        $tahunFilter = (int) $request->query('tahun', (int) date('Y'));

        // Filter ringkasan & transaksi (opsional per bulan)
        $trxQuery = TransaksiKeuangan::query()->orderByDesc('tanggal')->orderByDesc('id');
        if ($bulanFilter !== '' && preg_match('/^(\d{4})-(\d{2})$/', $bulanFilter, $m)) {
            $start = Carbon::createFromDate((int) $m[1], (int) $m[2], 1)->startOfMonth()->toDateString();
            $end = Carbon::createFromDate((int) $m[1], (int) $m[2], 1)->endOfMonth()->toDateString();
            $trxQuery->whereBetween('tanggal', [$start, $end]);
        }

        $totalPemasukan = (int) (clone $trxQuery)->where('jenis', 'Pemasukan')->sum('nominal');
        $totalPengeluaran = (int) (clone $trxQuery)->where('jenis', 'Pengeluaran')->sum('nominal');
        $saldo = $totalPemasukan - $totalPengeluaran;

        // Riwayat transaksi ringkas (TANPA bukti/nota internal & TANPA data pribadi)
        $paginated = $trxQuery->paginate(12)->withQueryString();
        $transaksis = [
            'data' => collect($paginated->items())->map(fn ($t) => [
                'id' => $t->id,
                'tanggal' => $t->tanggal->format('d M Y'),
                'jenis' => $t->jenis,
                'kategori' => $t->kategori,
                'nominal' => (int) $t->nominal,
                'keterangan' => $t->keterangan ?: '-',
            ])->values(),
            'current_page' => $paginated->currentPage(),
            'last_page' => $paginated->lastPage(),
            'total' => $paginated->total(),
            'prev_page_url' => $paginated->previousPageUrl(),
            'next_page_url' => $paginated->nextPageUrl(),
        ];

        // Uang Kas per Kelas
        $kelasAktif = Kelas::where('aktif', true)->orderBy('urutan')->orderBy('kode')->get();
        $periodeKasList = PeriodeKas::orderByDesc('tahun')->orderByDesc('bulan')->get();
        $selectedPeriodeId = (int) $request->query('periode_kas_id', $periodeKasList->first()?->id ?? 0);
        $selectedPeriode = $periodeKasList->firstWhere('id', $selectedPeriodeId) ?? $periodeKasList->first();

        $statusPerKelas = collect();
        $sudahBayarCount = 0;
        if ($selectedPeriode) {
            $bayarMap = PembayaranKasKelas::where('periode_kas_id', $selectedPeriode->id)
                ->get()->keyBy('kelas_id');

            $statusPerKelas = $kelasAktif->map(function ($k) use ($bayarMap, $selectedPeriode) {
                $row = $bayarMap->get($k->id);
                $isPaid = $row && $row->status === PembayaranKasKelas::STATUS_SUDAH;
                return [
                    'kelas_id' => $k->id,
                    'kode' => $k->kode,
                    'nama' => $k->nama,
                    'status' => $isPaid ? PembayaranKasKelas::STATUS_SUDAH : PembayaranKasKelas::STATUS_BELUM,
                    'tanggal_bayar' => $isPaid && $row->tanggal_bayar ? $row->tanggal_bayar->format('d M Y') : null,
                    'nominal' => $isPaid ? (int) $row->nominal : (int) $selectedPeriode->nominal_per_kelas,
                ];
            });
            $sudahBayarCount = $statusPerKelas->where('status', PembayaranKasKelas::STATUS_SUDAH)->count();
        }

        // Matriks Kelas x Bulan (tahun berjalan / terbaru)
        $periodeMatriks = PeriodeKas::where('tahun', $tahunFilter)->orderBy('bulan')->get();
        if ($periodeMatriks->isEmpty() && $periodeKasList->isNotEmpty()) {
            $tahunFilter = (int) $periodeKasList->first()->tahun;
            $periodeMatriks = PeriodeKas::where('tahun', $tahunFilter)->orderBy('bulan')->get();
        }
        $allBayarMatriks = PembayaranKasKelas::whereIn('periode_kas_id', $periodeMatriks->pluck('id'))->get();
        $matriksRows = $kelasAktif->map(function ($k) use ($periodeMatriks, $allBayarMatriks) {
            $sel = [];
            foreach ($periodeMatriks as $pm) {
                $r = $allBayarMatriks->first(fn ($b) => $b->periode_kas_id === $pm->id && $b->kelas_id === $k->id);
                $sel[$pm->id] = ($r && $r->status === PembayaranKasKelas::STATUS_SUDAH)
                    ? PembayaranKasKelas::STATUS_SUDAH
                    : PembayaranKasKelas::STATUS_BELUM;
            }
            return [
                'kelas_id' => $k->id,
                'kode' => $k->kode,
                'sel' => $sel,
            ];
        });

        $availableYears = PeriodeKas::select('tahun')->distinct()->orderByDesc('tahun')->pluck('tahun')->values();

        return Inertia::render('himasti/Public/Keuangan', [
            'ringkasan' => [
                'total_pemasukan' => $totalPemasukan,
                'total_pengeluaran' => $totalPengeluaran,
                'saldo' => $saldo,
            ],
            'transaksis' => $transaksis,
            'bulanFilter' => $bulanFilter,
            'periodeKasList' => $periodeKasList->map(fn ($p) => [
                'id' => $p->id,
                'nama' => $p->nama,
                'bulan' => $p->bulan,
                'tahun' => $p->tahun,
                'nominal_per_kelas' => (int) $p->nominal_per_kelas,
                'tenggat_bayar' => $p->tenggat_bayar?->format('d M Y'),
            ]),
            'selectedPeriode' => $selectedPeriode ? [
                'id' => $selectedPeriode->id,
                'nama' => $selectedPeriode->nama,
                'nominal_per_kelas' => (int) $selectedPeriode->nominal_per_kelas,
                'tenggat_bayar' => $selectedPeriode->tenggat_bayar?->format('d M Y'),
            ] : null,
            'statusPerKelas' => $statusPerKelas->values(),
            'sudahBayarCount' => $sudahBayarCount,
            'totalKelasAktif' => $kelasAktif->count(),
            'matriks' => [
                'tahun' => $tahunFilter,
                'available_years' => $availableYears,
                'columns' => $periodeMatriks->map(fn ($p) => ['id' => $p->id, 'nama' => $p->nama, 'bulan_singkat' => substr(PeriodeKas::NAMA_BULAN[$p->bulan] ?? '', 0, 3)])->values(),
                'rows' => $matriksRows->values(),
            ],
        ]);
    }

    public function oprec()
    {
        $periodeOprecAktif = PeriodeOprec::with('periode')->orderByDesc('tanggal_buka')->first();
        $periodeAktif = Periode::where('aktif', true)->first();
        $divisiList = Divisi::when($periodeAktif, fn ($q) => $q->where('periode_id', $periodeAktif->id))
            ->orderBy('nama')->get()->map(fn ($d) => [
                'id' => $d->id,
                'nama' => $d->nama,
                'deskripsi' => $d->deskripsi,
                'image_url' => $d->image_url,
            ]);

        return Inertia::render('himasti/Public/Oprec', [
            'periodeOprecAktif' => $periodeOprecAktif ? [
                'id' => $periodeOprecAktif->id,
                'nama' => $periodeOprecAktif->nama,
                'tanggal_buka' => $periodeOprecAktif->tanggal_buka->format('d M Y'),
                'tanggal_tutup' => $periodeOprecAktif->tanggal_tutup->format('d M Y'),
                'sedang_dibuka' => $periodeOprecAktif->sedangDibuka(),
            ] : null,
            'periodeAktifNama' => $periodeAktif?->nama,
            'divisiList' => $divisiList,
        ]);
    }

    public function aspirasi()
    {
        $rows = Aspirasi::with('tanggapan')
            ->orderByDesc('dibuat_pada')
            ->orderByDesc('id')
            ->limit(20)
            ->get();

        $totalMasuk = Aspirasi::count();
        $totalDitindaklanjuti = Aspirasi::where('status', 'Selesai')->count();

        $rekap = $rows->map(function ($a) {
            $statusLabel = match ($a->status) {
                'Selesai' => 'Ditindaklanjuti',
                'Diproses' => 'Diproses',
                default => 'Diterima',
            };

            $lastReply = $a->tanggapan->last()?->isi;
            $tindakLanjut = $lastReply ?: match ($a->status) {
                'Selesai' => 'Sudah ditindaklanjuti oleh MPH bersama pengurus terkait.',
                'Diproses' => 'Sedang dibahas dalam forum koordinasi MPH dan pengurus.',
                default => 'Aspirasi telah diterima dan menunggu peninjauan MPH.',
            };

            return [
                'id' => $a->id,
                'kode' => $a->nomor,
                'kategori' => $a->kategori,
                'judul' => $a->judul,
                'status' => $statusLabel,
                'tindak_lanjut' => $tindakLanjut,
            ];
        })->values();

        return Inertia::render('himasti/Public/Aspirasi', [
            'rekap' => $rekap,
            'ringkasan' => [
                'total_masuk' => $totalMasuk,
                'total_ditindaklanjuti' => $totalDitindaklanjuti,
                'rata_respons_hari' => 2,
            ],
        ]);
    }

    public function akademik()
    {
        $approved = BankSoal::where('status', 'Disetujui')
            ->orderByDesc('updated_at')
            ->get()
            ->groupBy(fn ($b) => strtolower(trim((string) $b->mata_kuliah)));

        $defaultCourses = [
            ['mata_kuliah' => 'Algoritma & Pemrograman', 'semester' => 1, 'tersedia' => 'UTS · UAS · Kuis'],
            ['mata_kuliah' => 'Struktur Data', 'semester' => 2, 'tersedia' => 'UTS · UAS'],
            ['mata_kuliah' => 'Basis Data', 'semester' => 3, 'tersedia' => 'UTS · UAS · Praktikum'],
            ['mata_kuliah' => 'Sistem Operasi', 'semester' => 3, 'tersedia' => 'UTS · UAS'],
            ['mata_kuliah' => 'Jaringan Komputer', 'semester' => 4, 'tersedia' => 'UTS · UAS'],
            ['mata_kuliah' => 'Rekayasa Perangkat Lunak', 'semester' => 4, 'tersedia' => 'UTS · UAS · Tugas'],
            ['mata_kuliah' => 'Kecerdasan Buatan', 'semester' => 5, 'tersedia' => 'UTS · UAS'],
            ['mata_kuliah' => 'Pemrograman Web', 'semester' => 5, 'tersedia' => 'UTS · Proyek'],
        ];

        $matchedKeys = [];
        $bankSoalRows = [];

        foreach ($defaultCourses as $course) {
            $key = strtolower($course['mata_kuliah']);
            $grp = $approved->get($key);
            if (! $grp) {
                // Cocokkan parsial (mis. "Struktur Data" vs "Algoritma dan Struktur Data")
                $foundKey = $approved->keys()->first(fn ($k) => str_contains($k, $key) || str_contains($key, $k));
                if ($foundKey && ! in_array($foundKey, $matchedKeys, true)) {
                    $grp = $approved->get($foundKey);
                    $matchedKeys[] = $foundKey;
                }
            } else {
                $matchedKeys[] = $key;
            }

            $latest = $grp?->first();
            $bankSoalRows[] = [
                'mata_kuliah' => $course['mata_kuliah'],
                'semester' => $course['semester'],
                'tersedia' => $course['tersedia'],
                'jumlah_file' => $grp ? $grp->count() : 3,
                'diperbarui' => $latest?->updated_at?->format('d M Y') ?? '02 Des 2026',
                'download_id' => $latest?->id,
            ];
        }

        // Kalender Informatika bulan berjalan (gabungan agenda akademik & kegiatan HIMASTI)
        $refDate = Carbon::today();
        $gridStart = $refDate->copy()->startOfMonth()->startOfWeek(Carbon::MONDAY);
        $gridEnd = $refDate->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        $agendas = KalenderAkademik::whereDate('tanggal_selesai', '>=', $gridStart->toDateString())
            ->whereDate('tanggal_mulai', '<=', $gridEnd->toDateString())
            ->orderBy('tanggal_mulai')
            ->get();

        $events = EventKegiatan::where('status', 'Terbit')
            ->whereBetween('tanggal', [$gridStart->toDateString(), $gridEnd->toDateString()])
            ->orderBy('tanggal')
            ->get();

        $cells = [];
        $cursor = $gridStart->copy();
        while ($cursor->lte($gridEnd)) {
            $curStr = $cursor->toDateString();
            $outOfMonth = $cursor->month !== $refDate->month;
            $items = [];
            if (! $outOfMonth) {
                foreach ($agendas as $a) {
                    if ($curStr >= $a->tanggal_mulai->toDateString() && $curStr <= $a->tanggal_selesai->toDateString()) {
                        $items[] = [
                            'id' => 'ag-' . $a->id,
                            'label' => Str::limit($a->judul, 24),
                            'jenis' => 'akademik',
                            'href' => '/kalender',
                        ];
                    }
                }
                foreach ($events as $ev) {
                    if ($ev->tanggal->toDateString() === $curStr) {
                        $isBesar = str_contains(strtolower($ev->judul), 'dies') || str_contains(strtolower($ev->judul), 'makrab') || str_contains(strtolower($ev->judul), 'cup') || str_contains(strtolower($ev->judul), 'seminar nasional');
                        $items[] = [
                            'id' => 'ev-' . $ev->id,
                            'label' => Str::limit($ev->judul, 24),
                            'jenis' => $isBesar ? 'besar' : 'kegiatan',
                            'href' => '/event/' . $ev->id,
                        ];
                    }
                }
            }
            $cells[] = [
                'date' => $curStr,
                'day' => (int) $cursor->format('j'),
                'outOfMonth' => $outOfMonth,
                'items' => $items,
            ];
            $cursor->addDay();
        }

        return Inertia::render('himasti/Public/Akademik', [
            'bankSoalRows' => $bankSoalRows,
            'kalenderLabel' => $refDate->translatedFormat('F Y'),
            'kalenderCells' => $cells,
        ]);
    }

    public function studyClubDetail(string $slug)
    {
        $clubs = [
            'web-development' => [
                'slug' => 'web-development',
                'nama' => 'Web Development',
                'jadwal' => 'Kamis · 19.00 · Lab 1 / Daring',
                'mentor' => 'Joshua Sinaga (Divisi Ristek)',
                'peserta' => 32,
                'deskripsi' => 'Pembelajaran terstruktur pengembangan web modern mulai dari HTML/CSS, React, Laravel, hingga deployment aplikasi siap produksi.',
                'materi' => [
                    ['tag' => 'Slide', 'judul' => 'Pertemuan 1 — Fundamental HTML, CSS Modern & Responsive Layout'],
                    ['tag' => 'Slide', 'judul' => 'Pertemuan 2 — Arsitektur React, REST API & Laravel Backend'],
                    ['tag' => 'Repo', 'judul' => 'Repositori kode — himasti-itdel/study-club-web'],
                ],
            ],
            'mobile-flutter' => [
                'slug' => 'mobile-flutter',
                'nama' => 'Mobile (Flutter)',
                'jadwal' => 'Selasa · 19.00 · Lab 2',
                'mentor' => 'Reinhard Samosir (Divisi Ristek)',
                'peserta' => 24,
                'deskripsi' => 'Membangun aplikasi mobile lintas platform Android & iOS menggunakan Dart, Flutter, state management, dan integrasi API.',
                'materi' => [
                    ['tag' => 'Slide', 'judul' => 'Pertemuan 1 — Pengenalan Dart & Widget Tree Flutter'],
                    ['tag' => 'Slide', 'judul' => 'Pertemuan 2 — Navigasi, State Management & Konsumsi API'],
                    ['tag' => 'Repo', 'judul' => 'Repositori kode — himasti-itdel/study-club-flutter'],
                ],
            ],
            'ai-data' => [
                'slug' => 'ai-data',
                'nama' => 'AI & Data',
                'jadwal' => 'Rabu · 19.00 · Daring',
                'mentor' => 'Agnes Siahaan (Divisi Ristek)',
                'peserta' => 28,
                'deskripsi' => 'Eksplorasi pengolahan data, visualisasi, machine learning, dan deep learning menggunakan Python untuk riset dan kompetisi.',
                'materi' => [
                    ['tag' => 'Slide', 'judul' => 'Pertemuan 1 — Exploratory Data Analysis dengan Pandas & NumPy'],
                    ['tag' => 'Slide', 'judul' => 'Pertemuan 2 — Supervised Learning & Evaluasi Model Scikit-Learn'],
                    ['tag' => 'Repo', 'judul' => 'Repositori kode — himasti-itdel/study-club-ai-data'],
                ],
            ],
            'competitive-programming' => [
                'slug' => 'competitive-programming',
                'nama' => 'Competitive Programming',
                'jadwal' => 'Sabtu · 09.00 · Lab 3',
                'mentor' => 'Rina Silitonga (Divisi Pendidikan)',
                'peserta' => 30,
                'deskripsi' => 'Latihan pemecahan masalah algoritmik, struktur data lanjutan, dan strategi kompetisi ICPC serta GEMASTIK.',
                'materi' => [
                    ['tag' => 'Slide', 'judul' => 'Pertemuan 1 — Kompleksitas Waktu, Greedy & Binary Search'],
                    ['tag' => 'Slide', 'judul' => 'Pertemuan 2 — Graph Traversal (BFS/DFS) & Dynamic Programming'],
                    ['tag' => 'Repo', 'judul' => 'Repositori kode — himasti-itdel/study-club-cp'],
                ],
            ],
            'ui-ux' => [
                'slug' => 'ui-ux',
                'nama' => 'UI/UX',
                'jadwal' => 'Jumat · 16.00 · Daring',
                'mentor' => 'Maria Siregar (Divisi Kominfo)',
                'peserta' => 22,
                'deskripsi' => 'Merancang antarmuka dan pengalaman pengguna yang intuitif mulai dari riset pengguna, wireframing, hingga prototipe Figma.',
                'materi' => [
                    ['tag' => 'Slide', 'judul' => 'Pertemuan 1 — Design Thinking, User Flow & Wireframing'],
                    ['tag' => 'Slide', 'judul' => 'Pertemuan 2 — Design System, Auto Layout & Interactive Prototype'],
                    ['tag' => 'Repo', 'judul' => 'Repositori kode — himasti-itdel/study-club-uiux-kit'],
                ],
            ],
            'cyber-security' => [
                'slug' => 'cyber-security',
                'nama' => 'Cyber Security',
                'jadwal' => 'Senin · 19.00 · Lab Jarkom',
                'mentor' => 'Felix Tobing (Divisi Ristek)',
                'peserta' => 20,
                'deskripsi' => 'Dasar keamanan jaringan, kriptografi, web security, dan latihan Capture the Flag (CTF) untuk kompetisi nasional.',
                'materi' => [
                    ['tag' => 'Slide', 'judul' => 'Pertemuan 1 — Linux Fundamentals, Networking & Cryptography'],
                    ['tag' => 'Slide', 'judul' => 'Pertemuan 2 — Web Exploitation (OWASP Top 10) & Forensics'],
                    ['tag' => 'Repo', 'judul' => 'Repositori kode — himasti-itdel/study-club-ctf'],
                ],
            ],
        ];

        $club = $clubs[$slug] ?? $clubs['web-development'];

        return Inertia::render('himasti/Public/StudyClubDetail', [
            'club' => $club,
        ]);
    }

    public function beasiswaMagang()
    {
        return Inertia::render('himasti/Public/BeasiswaMagang', [
            'diperbarui' => '08 Des 2026',
            'items' => [
                ['tag' => 'Beasiswa', 'judul' => 'Beasiswa Unggulan & Prestasi Informatika — batas daftar 30 Des 2026'],
                ['tag' => 'Beasiswa', 'judul' => 'Beasiswa Bank Indonesia & Djarum Plus — batas daftar 10 Jan 2027'],
                ['tag' => 'Magang', 'judul' => 'GoTo / Tokopedia — Magang Software Engineer (Backend & Frontend)'],
                ['tag' => 'Magang', 'judul' => 'Telkom Indonesia / Kampus Merdeka — Magang Data & Cloud Engineer'],
            ],
        ]);
    }

    public function kontak()
    {
        return Inertia::render('himasti/Public/Kontak');
    }

    public function kerjaSama()
    {
        return Inertia::render('himasti/Public/KerjaSama');
    }

    public function kolaborasiDetail(string $kategori)
    {
        $mitraAktif = MitraPartner::where('aktif', true)->orderBy('urutan')->orderBy('id')->get();

        $padCards = function (array $real, string $prefix, string $subLabel, int $target = 3): array {
            $out = array_slice($real, 0, $target);
            for ($i = count($out) + 1; $i <= $target; $i++) {
                $out[] = [
                    'id' => "slot-{$prefix}-{$i}",
                    'nama' => "{$prefix} {$i}",
                    'sub' => $subLabel,
                    'logo_url' => null,
                ];
            }
            return $out;
        };

        if ($kategori === 'sponsorship') {
            $himastiSponsors = $mitraAktif
                ->filter(fn ($m) => ! str_contains(strtolower((string) $m->jenis), 'media'))
                ->map(fn ($m) => ['id' => $m->id, 'nama' => $m->nama, 'sub' => 'Sponsor', 'logo_url' => $m->logo_url])
                ->values()->all();

            $payload = [
                'crumb' => 'Sponsorship',
                'title' => 'Sponsorship',
                'subtitle' => 'Sponsor yang mendukung kegiatan IT Del dan HIMASTI.',
                'sections' => [
                    [
                        'heading' => 'Sponsor IT Del',
                        'items' => $padCards([], '[Nama sponsor IT Del]', 'Sponsor'),
                    ],
                    [
                        'heading' => 'Sponsor HIMASTI',
                        'items' => $padCards($himastiSponsors, '[Nama sponsor HIMASTI]', 'Sponsor'),
                    ],
                ],
            ];
        } elseif ($kategori === 'media-partner') {
            $himastiMedia = $mitraAktif
                ->filter(fn ($m) => str_contains(strtolower((string) $m->jenis), 'media'))
                ->map(fn ($m) => ['id' => $m->id, 'nama' => $m->nama, 'sub' => 'Media', 'logo_url' => $m->logo_url])
                ->values()->all();

            $payload = [
                'crumb' => 'Media Partner',
                'title' => 'Media Partner',
                'subtitle' => 'Media yang bekerja sama dengan IT Del dan HIMASTI.',
                'sections' => [
                    [
                        'heading' => 'Media partner IT Del',
                        'items' => $padCards([], '[Nama media partner IT Del]', 'Media'),
                    ],
                    [
                        'heading' => 'Media partner HIMASTI',
                        'items' => $padCards($himastiMedia, '[Nama media partner HIMASTI]', 'Media'),
                    ],
                ],
            ];
        } else {
            $payload = [
                'crumb' => 'Studi Banding & Kunjungan',
                'title' => 'Studi Banding & Kunjungan',
                'subtitle' => 'Kegiatan studi banding dan kunjungan IT Del dan HIMASTI.',
                'sections' => [
                    [
                        'heading' => 'Studi banding & kunjungan IT Del',
                        'items' => $padCards([], '[Nama institusi IT Del]', '[Tanggal] · [Kota]'),
                    ],
                    [
                        'heading' => 'Studi banding & kunjungan HIMASTI',
                        'items' => $padCards([], '[Nama institusi HIMASTI]', '[Tanggal] · [Kota]'),
                    ],
                ],
            ];
        }

        return Inertia::render('himasti/Public/KolaborasiDetail', $payload);
    }

    public function kirimKerjaSama(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'instansi' => ['required', 'string', 'max:180'],
            'jenis' => ['required', 'string', 'max:60'],
            'pesan' => ['required', 'string', 'max:3000'],
        ]);

        KerjaSama::create([
            ...$data,
            'status' => 'Baru',
        ]);

        return back()->with('success', 'Pengajuan kerja sama / pesan Anda berhasil dikirim. Pengurus BPH HIMASTI akan segera menindaklanjuti melalui email Anda.');
    }

    private function serializeEvent(EventKegiatan $ev): array
    {
        return [
            'id' => $ev->id,
            'judul' => $ev->judul,
            'deskripsi' => $ev->deskripsi,
            'divisi_nama' => $ev->divisi?->nama,
            'divisi_short' => $ev->divisi ? $this->shortDivisiLabel($ev->divisi->nama) : 'HIMASTI',
            'tanggal' => $ev->tanggal->format('d M Y'),
            'hari' => $ev->tanggal->format('d'),
            'bulan_singkat' => $ev->tanggal->format('M'),
            'waktu' => $ev->waktu,
            'tempat' => $ev->tempat,
            'sasaran_peserta' => $ev->sasaran_peserta,
            'kuota' => (int) $ev->kuota,
            'sisa_kuota' => $ev->sisaKuota(),
            'pendaftar_count' => (int) ($ev->pendaftar_count ?? max(0, (int) $ev->kuota - $ev->sisaKuota())),
            'batas_daftar' => $ev->batas_daftar?->format('d M Y'),
            'batas_daftar_iso' => ($ev->batas_daftar ?? $ev->tanggal)?->copy()->endOfDay()->toIso8601String(),
            'biaya' => (int) $ev->biaya,
            'info_pembayaran' => $ev->info_pembayaran,
            'pendaftaran_masih_dibuka' => $ev->pendaftaranMasihDibuka(),
            'image_url' => $ev->image_url,
        ];
    }

    private function shortDivisiLabel(string $nama): string
    {
        $low = strtolower($nama);
        if (str_contains($low, 'pendidikan')) return 'Pendidikan';
        if (str_contains($low, 'riset')) return 'Riset & Teknologi';
        if (str_contains($low, 'kominfo') || str_contains($low, 'komunikasi')) return 'Kominfo';
        if (str_contains($low, 'humas') || str_contains($low, 'hubungan')) return 'Humas';
        if (str_contains($low, 'minat')) return 'Minat & Bakat';
        if (str_contains($low, 'dana')) return 'Dana & Usaha';
        if (str_contains($low, 'kaderisasi')) return 'BPH';
        return preg_replace('/^Divisi\s+/i', '', $nama);
    }

    private function serializeBerita(Berita $br): array
    {
        $judulLow = strtolower((string) $br->judul);
        $kategori = 'Berita';
        if (str_contains($judulLow, 'lomba') || str_contains($judulLow, 'hackathon') || str_contains($judulLow, 'pendaftaran') || str_contains($judulLow, 'kompetisi')) {
            $kategori = 'Info Lomba';
        } elseif (str_contains($judulLow, 'tips') || str_contains($judulLow, 'kajian') || str_contains($judulLow, 'artikel') || str_contains($judulLow, 'panduan') || str_contains($judulLow, 'karier')) {
            $kategori = 'Artikel';
        }

        $wordCount = str_word_count(strip_tags((string) $br->isi));

        return [
            'id' => $br->id,
            'judul' => $br->judul,
            'isi' => $br->isi,
            'excerpt' => Str::limit(strip_tags((string) $br->isi), 125),
            'kategori' => $kategori,
            'divisi_nama' => $br->divisi?->nama ?? 'HIMASTI',
            'divisi_short' => $br->divisi ? $this->shortDivisiLabel($br->divisi->nama) : 'Kominfo',
            'penulis_nama' => $br->penulis?->nama ?? 'Pengurus HIMASTI',
            'tanggal_terbit' => optional($br->tanggal_terbit)->format('d M Y'),
            'menit_baca' => max(2, (int) ceil($wordCount / 160)),
            'image_url' => $br->image_url,
        ];
    }
}
