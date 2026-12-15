@extends('layouts.app')

@section('title', 'Masuk · Catatan Belajarku')

@section('content')
<main class="auth-shell">
    <section class="auth-story" aria-label="Tentang Catatan Belajarku">
        <a class="wordmark" href="{{ route('login') }}"><span class="wordmark-mark" aria-hidden="true">C</span> Catatan Belajarku</a>
        <div class="story-copy">
            <p class="story-note">Ruang belajar milikmu</p>
            <h1>Satu tempat untuk semua yang kamu pelajari.</h1>
            <p>Simpan ide, rangkuman, dan hal-hal kecil yang ingin kamu ingat.</p>
        </div>
        <div class="paper-stack" aria-hidden="true"><span></span><span></span><span></span></div>
        <p class="story-footer">Belajar sedikit demi sedikit, setiap hari.</p>
    </section>
    <section class="auth-panel">
        <div class="auth-form-wrap">
            <h2>Selamat datang kembali</h2>
            <p class="form-intro">Masuk untuk melanjutkan catatan belajarmu.</p>
            @include('partials.messages')
            <form method="POST" action="{{ route('login.store') }}" class="form-stack">
                @csrf
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus aria-describedby="email-error">
                    @error('email')<p class="field-error" id="email-error">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required aria-describedby="password-error">
                    @error('password')<p class="field-error" id="password-error">{{ $message }}</p>@enderror
                </div>
                <button class="button button-primary" type="submit">Masuk</button>
            </form>
            <p class="auth-switch">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
        </div>
    </section>
</main>
@endsection
