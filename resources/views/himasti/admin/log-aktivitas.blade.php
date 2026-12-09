@extends('himasti.layouts.admin')
@section('title', 'Log Aktivitas — Panel Pengurus')
@section('page_title', 'Log Aktivitas Audit')

@section('content')
<div class="alert alert-info">
    <strong>Catatan Audit (Hanya Baca):</strong> Seluruh catatan aktivitas pengurus direkam otomatis oleh sistem dan <strong>tidak dapat diubah atau dihapus oleh siapa pun</strong>, termasuk Super Admin.
</div>

<form method="GET" action="{{ route('admin.log_aktivitas') }}" class="card" style="margin-bottom:20px">
    <div class="grid-4" style="align-items:end">
        <div class="field">
            <label>Pengurus</label>
            <select name="akun_id" class="select">
                <option value="">Semua Pengurus</option>
                @foreach($pengurusList as $pl)
                    <option value="{{ $pl->id }}" {{ (string)$akunId === (string)$pl->id ? 'selected' : '' }}>{{ $pl->nama }} ({{ $pl->peran }})</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label>Modul</label>
            <select name="modul" class="select">
                <option value="">Semua Modul</option>
                @foreach($modulList as $m)
                    <option value="{{ $m }}" {{ $modul === $m ? 'selected' : '' }}>{{ $m }}</option>
                @endforeach
            </select>
        </div>
        <div class="field"><label>Tanggal</label><input name="tanggal" type="date" class="input" value="{{ $tanggal }}"></div>
        <div class="row">
            <button class="btn btn-sm">Filter Log</button>
            <a href="{{ route('admin.log_aktivitas') }}" class="btn btn-outline btn-sm">Reset</a>
        </div>
    </div>
</form>

<div class="table-wrap">
    <table class="tbl">
        <thead><tr><th>Waktu</th><th>Pengurus</th><th>Modul</th><th>Aktivitas</th><th>Keterangan</th></tr></thead>
        <tbody>
            @forelse($logs as $lg)
                <tr>
                    <td class="mono" style="white-space:nowrap;font-size:12.5px">{{ optional($lg->waktu)->format('Y-m-d H:i:s') }}</td>
                    <td><strong>{{ $lg->akun?->nama ?? 'Sistem' }}</strong><div class="muted" style="font-size:12px">{{ $lg->akun?->peran }}</div></td>
                    <td><span class="badge badge-info">{{ $lg->modul }}</span></td>
                    <td><strong>{{ $lg->aktivitas }}</strong></td>
                    <td>{{ $lg->keterangan ?: '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="muted">Belum ada catatan aktivitas yang sesuai filter.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="pagination-wrap">{{ $logs->links() }}</div>
@endsection
