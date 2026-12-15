@extends('layouts.app')

@section('title', 'Daftar · Catatan Belajarku')

@section('content')
<main class="auth-shell">
    <section class="auth-story" aria-label="Tentang Catatan Belajarku">
        <a class="wordmark" href="{{ route('login') }}"><span class="wordmark-mark" aria-hidden="true">C</span> Catatan Belajarku</a>
        <div class="story-copy">
            <p class="story-note">Mulai dari satu catatan</p>
            <h1>Ruang kecil untuk ide-ide besarmu.</h1>
            <p>Buat akun dan kumpulkan semua yang sedang kamu pelajari.</p>
        </div>
        <div class="paper-stack" aria-hidden="true"><span></span><span></span><span></span></div>
        <p class="story-footer">Belajar sedikit demi sedikit, setiap hari.</p>
    </section>
    <section class="auth-panel">
        <div class="auth-form-wrap">
            <h2>Buat akunmu</h2>
            <p class="form-intro">Mulai menulis catatan belajarmu hari ini.</p>
            @include('partials.messages')
            <form method="POST" action="{{ route('register.store') }}" class="form-stack">
                @csrf
                <div class="field">
                    <label for="name">Nama</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" maxlength="255" required autofocus aria-describedby="name-error">
                    @error('name')<p class="field-error" id="name-error">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required aria-describedby="email-error">
                    @error('email')<p class="field-error" id="email-error">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label for="password">Password <span class="label-hint">(minimal 8 karakter)</span></label>
                    <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required aria-describedby="password-error">
                    @error('password')<p class="field-error" id="password-error">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label for="password_confirmation">Ulangi password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required>
                </div>
                <button class="button button-primary" type="submit">Buat akun</button>
            </form>
            <p class="auth-switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
        </div>
    </section>
</main>
@endsection
