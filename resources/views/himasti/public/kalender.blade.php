@extends('himasti.layouts.public')
@section('title', 'Kalender Akademik & Event — HIMASTI IT Del')

@section('content')
<section class="page-banner">
    <div class="container">
        <span class="badge-accent-pill">Tampilan Bulan &amp; Minggu</span>
        <h1>Kalender Akademik &amp; Event HIMASTI</h1>
        <p>Agenda akademik Prodi S1 Informatika digabungkan dengan jadwal event HIMASTI yang telah terbit.</p>
    </div>
</section>

<section class="container" style="margin-top:26px">
    <div class="row-between" style="margin-bottom:20px">
        <div class="row">
            @php
                $prev = $mode === 'minggu' ? $refDate->copy()->subWeek()->toDateString() : $refDate->copy()->subMonth()->toDateString();
                $next = $mode === 'minggu' ? $refDate->copy()->addWeek()->toDateString() : $refDate->copy()->addMonth()->toDateString();
            @endphp
            <a href="{{ route('kalender', ['mode' => $mode, 'tanggal' => $prev]) }}" class="btn btn-outline btn-sm">&larr; Sebelumnya</a>
            <strong style="font-family:var(--display);font-size:20px;color:var(--ink);padding:0 8px">
                {{ $mode === 'minggu' ? $start->format('d M') . ' – ' . $end->format('d M Y') : $refDate->translatedFormat('F Y') }}
            </strong>
            <a href="{{ route('kalender', ['mode' => $mode, 'tanggal' => $next]) }}" class="btn btn-outline btn-sm">Berikutnya &rarr;</a>
        </div>
        <div class="tabs" style="margin-bottom:0;border-bottom:none;padding-bottom:0">
            <a href="{{ route('kalender', ['mode' => 'bulan', 'tanggal' => $refDate->toDateString()]) }}" class="tab-link {{ $mode === 'bulan' ? 'active' : '' }}">Per Bulan</a>
            <a href="{{ route('kalender', ['mode' => 'minggu', 'tanggal' => $refDate->toDateString()]) }}" class="tab-link {{ $mode === 'minggu' ? 'active' : '' }}">Per Minggu</a>
        </div>
    </div>

    {{-- Grid Kalender --}}
    <div class="cal-grid" style="margin-bottom:8px">
        @foreach(['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $hari)
            <div class="cal-head">{{ $hari }}</div>
        @endforeach
    </div>

    @php
        $gridStart = $mode === 'minggu' ? $start->copy() : $start->copy()->startOfWeek(\Illuminate\Support\Carbon::MONDAY);
        $gridEnd = $mode === 'minggu' ? $end->copy() : $end->copy()->endOfWeek(\Illuminate\Support\Carbon::SUNDAY);
        $cursor = $gridStart->copy();
    @endphp
    <div class="cal-grid" style="margin-bottom:32px">
        @while($cursor->lte($gridEnd))
            @php
                $curStr = $cursor->toDateString();
                $isToday = $cursor->isToday();
                $outOfMonth = $mode === 'bulan' && $cursor->month !== $refDate->month;
                $dayAgendas = $agendas->filter(fn($a) => $curStr >= $a->tanggal_mulai->toDateString() && $curStr <= $a->tanggal_selesai->toDateString());
                $dayEvents = $events->filter(fn($e) => $e->tanggal->toDateString() === $curStr);
            @endphp
            <div class="cal-cell {{ $isToday ? 'today' : '' }} {{ $outOfMonth ? 'out' : '' }}">
                <div class="cal-day">{{ $cursor->format('j') }}</div>
                @foreach($dayAgendas as $ag)
                    <div class="cal-pill {{ $ag->jenis === 'Ujian' || $ag->jenis === 'Deadline' ? 'cal-pill-ujian' : 'cal-pill-agenda' }}">
                        {{ $ag->judul }}
                    </div>
                @endforeach
                @foreach($dayEvents as $ev)
                    <a href="{{ route('event.detail', $ev) }}" class="cal-pill cal-pill-event" style="text-decoration:none">
                        Event: {{ $ev->judul }}
                    </a>
                @endforeach
            </div>
            @php $cursor->addDay(); @endphp
        @endwhile
    </div>

    {{-- Daftar Ringkas Agenda --}}
    <div class="card">
        <h2 style="font-size:20px">Daftar Lengkap Agenda Akademik</h2>
        <div class="table-wrap">
            <table class="tbl">
                <thead>
                    <tr><th>Tanggal</th><th>Jenis</th><th>Agenda</th><th>Keterangan</th></tr>
                </thead>
                <tbody>
                    @forelse($semuaAgenda as $a)
                        <tr>
                            <td style="white-space:nowrap">{{ $a->tanggal_mulai->format('d M Y') }}@if($a->tanggal_selesai->ne($a->tanggal_mulai)) – {{ $a->tanggal_selesai->format('d M Y') }}@endif</td>
                            <td><span class="badge {{ $a->jenis === 'Ujian' ? 'badge-danger' : 'badge-info' }}">{{ $a->jenis }}</span></td>
                            <td><strong>{{ $a->judul }}</strong></td>
                            <td>{{ $a->keterangan ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="muted">Belum ada agenda akademik.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
