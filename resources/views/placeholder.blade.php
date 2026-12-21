@extends('layouts.app')

@section('title', $judul)

@section('content')
    <div class="card" style="padding: 32px; max-width: 680px;">
        <span class="badge badge-blue" style="margin-bottom: 12px;">Siap Dikerjakan</span>
        <h2 style="font-size: 18px; margin-bottom: 8px;">{{ $judul }}</h2>
        <p style="color: #64748B; line-height: 1.6; margin-bottom: 16px;">{{ $deskripsi }}</p>
        <div style="font-size: 13px; color: #334155;">
            Penanggung jawab: <strong>{{ $penanggungJawab }}</strong>
        </div>
    </div>
@endsection