@extends('himasti.layouts.admin')
@section('title', 'Pengaturan Kontak & Media Sosial — Panel Pengurus')
@section('page_title', 'Pengaturan Kontak & Media Sosial')

@section('content')
<div class="alert alert-info">
    Data yang Anda simpan di sini otomatis ditampilkan pada <strong>Footer Website</strong> dan halaman <strong>Kontak</strong>. Jika suatu kolom dikosongkan, ikon atau informasi tersebut tidak akan ditampilkan di halaman publik.
</div>

<div class="card" style="max-width:860px">
    <h2 style="font-size:20px">Alamat Sekretariat, Kontak Resmi &amp; Tautan Media Sosial</h2>
    <p class="muted" style="font-size:13.5px">
        Semua kolom bersifat opsional (boleh dikosongkan). Kolom tautan media sosial dan situs eksternal wajib diawali dengan <code>https://</code>.
    </p>

    <form method="POST" action="{{ route('admin.pengaturan_kontak.update') }}" class="stack" style="margin-top:8px">
        @csrf

        <div class="stack" style="gap:14px">
            <h3 style="font-size:16px;padding-bottom:6px;border-bottom:1px solid var(--line)">Informasi Kontak Sekretariat</h3>
            @foreach($fields as $key => $meta)
                @if($meta['group'] === 'kontak')
                    <div class="field">
                        <label for="setting_{{ $key }}">{{ $meta['label'] }}</label>
                        @if($meta['type'] === 'textarea')
                            <textarea id="setting_{{ $key }}" name="{{ $key }}" class="textarea" style="min-height:84px" placeholder="{{ $meta['placeholder'] }}">{{ old($key, $values[$key] ?? '') }}</textarea>
                        @else
                            <input id="setting_{{ $key }}" name="{{ $key }}" type="{{ $meta['type'] }}" class="input" value="{{ old($key, $values[$key] ?? '') }}" placeholder="{{ $meta['placeholder'] }}">
                        @endif
                    </div>
                @endif
            @endforeach
        </div>

        <div class="stack" style="gap:14px;margin-top:8px">
            <h3 style="font-size:16px;padding-bottom:6px;border-bottom:1px solid var(--line)">Media Sosial &amp; Tautan Eksternal</h3>
            <div class="grid-2">
                @foreach($fields as $key => $meta)
                    @if($meta['group'] !== 'kontak')
                        <div class="field">
                            <label for="setting_{{ $key }}">{{ $meta['label'] }}</label>
                            <input id="setting_{{ $key }}" name="{{ $key }}" type="url" class="input" value="{{ old($key, $values[$key] ?? '') }}" placeholder="{{ $meta['placeholder'] }}">
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

        <div class="row" style="margin-top:6px">
            <button type="submit" class="btn btn-primary">Simpan Pengaturan Kontak &amp; Media Sosial</button>
        </div>
    </form>
</div>
@endsection
