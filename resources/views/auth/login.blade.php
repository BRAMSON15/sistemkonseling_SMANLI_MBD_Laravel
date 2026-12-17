@extends('layouts.app')

@section('title', 'Masuk Sistem - Konseling SMA Negeri 5 MBD')

@section('content')
<main class="auth-page">
    <section class="auth-shell">
        <aside class="auth-aside">
            <div>
                <div class="brand-row">
                    <div class="brand-mark" aria-hidden="true">BK</div>
                    <div>
                        <strong style="display:block;font-size:15px;">SMA NEGERI 5 MBD</strong>
                        <small style="color:#c7d2fe;">Layanan Bimbingan &amp; Konseling</small>
                    </div>
                </div>

                <div style="margin-top:28px;">
                    <h2>Satu Portal untuk Deteksi Dini &amp; Pendampingan Siswa</h2>
                    <p>Masuk sesuai akun terdaftar untuk diarahkan otomatis ke portal Siswa, Guru BK, atau Administrator.</p>
                </div>

                <ul class="auth-flow-list">
                    <li><span>1</span> Siswa masuk dengan NISN atau email terdaftar</li>
                    <li><span>2</span> Isi kuesioner skrining &amp; ajukan jadwal konseling</li>
                    <li><span>3</span> Guru BK meninjau risiko &amp; mencatat tindak lanjut</li>
                </ul>
            </div>

            <div class="auth-aside-foot">
                Akses informasi dibatasi sesuai peran pengguna demi menjaga privasi konseling siswa.
            </div>
        </aside>

        <section class="auth-card">
            <div>
                <a class="back-link" href="{{ route('home') }}">&larr; Kembali ke Beranda</a>
            </div>
            <h1>Masuk ke Sistem Konseling</h1>
            <p>Gunakan NISN, NIP/ID, atau email sekolah Anda.</p>

            @if ($errors->any())
                <div class="alert error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="form-stack">
                @csrf
                <label>NISN / NIP / Email
                    <input type="text" name="username" value="{{ old('username') }}" placeholder="Contoh: 1234567890 atau nama@sman5mbd.sch.id" required autofocus>
                </label>
                <label>Password
                    <input type="password" name="password" placeholder="Masukkan password Anda" required>
                </label>
                <label class="check-label">
                    <input type="checkbox" name="remember" value="1"> Ingat sesi saya di perangkat ini
                </label>
                <button type="submit" class="primary-button">Masuk ke Portal</button>
            </form>

            <div class="demo-box">
                <small>Akun Demo (klik untuk isi cepat, password: <code>password</code>)</small>
                <div class="demo-grid">
                    <button type="button" class="demo-chip" data-demo-user="admin@sman5mbd.sch.id" data-demo-pass="password">
                        <strong>Admin</strong>
                        <span>admin@sman5mbd.sch.id</span>
                    </button>
                    <button type="button" class="demo-chip" data-demo-user="bk@sman5mbd.sch.id" data-demo-pass="password">
                        <strong>Guru BK</strong>
                        <span>bk@sman5mbd.sch.id</span>
                    </button>
                    <button type="button" class="demo-chip" data-demo-user="1234567890" data-demo-pass="password">
                        <strong>Siswa</strong>
                        <span>NISN: 1234567890</span>
                    </button>
                </div>
            </div>
        </section>
    </section>
</main>
@endsection
