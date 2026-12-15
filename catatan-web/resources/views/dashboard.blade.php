@extends('layouts.app')

@section('title', 'Catatanku · Catatan Belajarku')

@section('content')
<div class="dashboard-shell">
    <header class="topbar">
        <a class="wordmark" href="{{ route('dashboard') }}"><span class="wordmark-mark" aria-hidden="true">C</span> Catatan Belajarku</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="button button-quiet" type="submit">Logout</button>
        </form>
    </header>
    <main class="dashboard-main">
        <div class="welcome-block">
            <p class="story-note">Ruang belajarmu</p>
            <h1>Halo, {{ $user['name'] ?? 'teman belajar' }}</h1>
            <p>Tulis apa yang ingin kamu ingat.</p>
        </div>
        @include('partials.messages')
        @if ($loadError)
            <p class="notice notice-error" role="alert">{{ $loadError }}</p>
        @endif
        <div class="workspace">
            <section class="compose-panel" aria-labelledby="compose-heading">
                <h2 id="compose-heading">Tulis catatan</h2>
                <form method="POST" action="{{ route('catatan.store') }}" class="form-stack">
                    @csrf
                    <div class="field">
                        <label for="judul">Judul</label>
                        <input id="judul" name="judul" type="text" value="{{ old('judul') }}" maxlength="100" required aria-describedby="judul-error">
                        @error('judul')<p class="field-error" id="judul-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="field">
                        <label for="isi">Isi catatan</label>
                        <textarea id="isi" name="isi" rows="8" required aria-describedby="isi-error">{{ old('isi') }}</textarea>
                        @error('isi')<p class="field-error" id="isi-error">{{ $message }}</p>@enderror
                    </div>
                    <button class="button button-primary" type="submit">Simpan catatan</button>
                </form>
            </section>
            <section class="notes-panel" aria-labelledby="notes-heading">
                <div class="section-heading">
                    <h2 id="notes-heading">Catatanku</h2>
                    <span class="note-count">{{ $notesAvailable ? count($catatan).' catatan' : 'Tidak tersedia' }}</span>
                </div>
                @if (! $notesAvailable)
                    <div class="empty-state">
                        <h3>Daftar catatan tidak tersedia</h3>
                        <p>Periksa koneksi API, lalu muat ulang halaman.</p>
                    </div>
                @elseif (empty($catatan))
                    <div class="empty-state">
                        <span class="empty-mark" aria-hidden="true">✳</span>
                        <h3>Belum ada catatan</h3>
                        <p>Catatan pertamamu bisa dimulai dari hal yang kamu pelajari hari ini.</p>
                    </div>
                @else
                    <div class="notes-list">
                        @foreach ($catatan as $note)
                            <article class="note-entry">
                                <p class="note-date">{{ \Illuminate\Support\Carbon::parse($note['created_at'])->locale('id')->translatedFormat('d F Y') }}</p>
                                <h3>{{ $note['judul'] }}</h3>
                                <p class="note-body">{!! nl2br(e($note['isi'])) !!}</p>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </main>
</div>
@endsection
