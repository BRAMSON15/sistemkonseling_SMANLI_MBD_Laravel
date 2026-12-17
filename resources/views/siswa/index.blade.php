@extends('layouts.app')

@section('title', 'Dashboard Siswa - Sistem Konseling')

@section('content')
@php
    $pendingTotal = $appointments->where('status', 'menunggu')->count();
    $completedTotal = $appointments->where('status', 'selesai')->count();
@endphp
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<main class="portal-shell">
    <aside class="portal-sidebar" id="portalSidebar">
        <div class="sidebar-brand">
            <div class="brand-mark">BK</div>
            <div class="sidebar-brand-text">
                <strong>SMA NEGERI 5 MBD</strong>
                <span>Portal Siswa</span>
            </div>
        </div>

        <div class="sidebar-user-card">
            <strong>{{ auth()->user()->name }}</strong>
            <small>NISN: {{ auth()->user()->identifier }} &middot; {{ auth()->user()->schoolClass?->name ?? 'Belum ada kelas' }}</small>
        </div>

        <nav>
            <a class="active" href="{{ route('student.dashboard') }}">Dashboard</a>
            <a href="#skrining">Kuesioner Deteksi Dini</a>
            <a href="#jadwal">Ajukan Konseling</a>
            <a href="#riwayat">Riwayat &amp; Tindak Lanjut</a>
        </nav>

        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-button">Keluar Sistem</button>
            </form>
        </div>
    </aside>

    <section class="portal-main">
        <header class="portal-header">
            <div class="header-left">
                <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-expanded="false" aria-controls="portalSidebar" aria-label="Buka menu">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
                <div>
                    <small>Dashboard Siswa</small>
                    <h1>Selamat datang, {{ auth()->user()->name }}</h1>
                </div>
            </div>
            <div class="header-actions">
                <span class="role-pill">{{ auth()->user()->schoolClass?->name ?? 'Siswa Aktif' }}</span>
                <a href="#jadwal" class="secondary-button">Ajukan Konseling</a>
            </div>
        </header>

        @if (session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <section class="stats-grid">
            <article class="stat-card">
                <div class="stat-icon purple">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                </div>
                <div class="stat-meta">
                    <strong>{{ $submissionCount }}</strong>
                    <span>Skrining Tersimpan</span>
                </div>
            </article>

            <article class="stat-card">
                <div class="stat-icon {{ $latestResult?->risk_level === 'tinggi' ? 'red' : ($latestResult?->risk_level === 'sedang' ? 'amber' : 'green') }}">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <div class="stat-meta">
                    <strong>{{ $latestResult ? ucfirst($latestResult->risk_level) : 'Belum Ada' }}</strong>
                    <span>Indikasi Terakhir</span>
                </div>
            </article>

            <article class="stat-card">
                <div class="stat-icon blue">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                </div>
                <div class="stat-meta">
                    <strong>{{ $pendingTotal }}</strong>
                    <span>Menunggu Jadwal</span>
                </div>
            </article>

            <article class="stat-card">
                <div class="stat-icon green">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
                </div>
                <div class="stat-meta">
                    <strong>{{ $completedTotal }}</strong>
                    <span>Sesi Selesai</span>
                </div>
            </article>
        </section>

        @if ($latestResult)
            <section class="risk-card {{ $latestResult->risk_level }}">
                <div>
                    <small>Hasil Skrining Terakhir &middot; {{ $latestResult->created_at->format('d M Y H:i') }}</small>
                    <strong>Indikasi {{ strtoupper($latestResult->risk_level) }} (Skor {{ $latestResult->total_score }})</strong>
                    <p>
                        @if ($latestResult->risk_level === 'tinggi')
                            Hasil menunjukkan indikasi tinggi. Sangat disarankan segera mengajukan jadwal konseling agar Guru BK dapat mendampingi Anda.
                        @elseif ($latestResult->risk_level === 'sedang')
                            Terdapat beberapa tanda hambatan akademik atau psikososial. Anda dapat mengajukan sesi konsultasi bersama Guru BK.
                        @else
                            Kondisi terpantau stabil. Tetap jaga pola belajar dan jangan ragu berkonsultasi kapan pun dibutuhkan.
                        @endif
                    </p>
                </div>
                <a href="#jadwal" class="primary-button">Ajukan Konseling</a>
            </section>
        @endif

        <div class="section-grid">
            <section id="skrining" class="panel">
                <div class="panel-head">
                    <h2>Kuesioner Deteksi Dini</h2>
                    @if ($questionnaire)
                        <span class="status menunggu">{{ $questionnaire->questions->count() }} Pertanyaan</span>
                    @endif
                </div>
                @if ($questionnaire)
                    <p class="panel-subtitle">{{ $questionnaire->title }} &mdash; {{ $questionnaire->description }}</p>
                    <form method="POST" action="{{ route('student.screening.store') }}" class="form-stack">
                        @csrf
                        <input type="hidden" name="questionnaire_id" value="{{ $questionnaire->id }}">
                        @foreach ($questionnaire->questions as $question)
                            <fieldset>
                                <legend>{{ $loop->iteration }}. {{ $question->text }}</legend>
                                <div class="radio-grid">
                                    @foreach ($question->answers as $answer)
                                        <label class="radio-option">
                                            <input type="radio" name="answers[{{ $question->id }}]" value="{{ $answer->id }}" required>
                                            <span>{{ $answer->text }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </fieldset>
                        @endforeach
                        <button type="submit" class="primary-button">Simpan &amp; Hitung Hasil Skrining</button>
                    </form>
                @else
                    <p>Belum ada instrumen skrining yang aktif saat ini.</p>
                @endif
            </section>

            <section id="jadwal" class="panel">
                <div class="panel-head">
                    <h2>Ajukan Jadwal Konseling</h2>
                </div>
                <p class="panel-subtitle">Pilih waktu yang diinginkan dan jelaskan topik permasalahan untuk ditinjau Guru BK.</p>
                <form method="POST" action="{{ route('student.appointments.store') }}" class="form-stack">
                    @csrf
                    <label>Waktu yang diinginkan
                        <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at') }}" required>
                    </label>
                    <label>Bidang konseling
                        <select name="type" required>
                            <option value="akademik" @selected(old('type') === 'akademik')>Akademik (belajar, konsentrasi, nilai)</option>
                            <option value="psikososial" @selected(old('type') === 'psikososial')>Psikososial (emosional, pertemanan)</option>
                            <option value="pribadi" @selected(old('type') === 'pribadi')>Pribadi (kebiasaan, kepercayaan diri)</option>
                            <option value="lainnya" @selected(old('type') === 'lainnya')>Lainnya</option>
                        </select>
                    </label>
                    <label>Alasan / keluhan singkat
                        <textarea name="reason" rows="5" placeholder="Ceritakan singkat hal yang ingin Anda konsultasikan (minimal 10 karakter)..." required>{{ old('reason') }}</textarea>
                    </label>
                    <button type="submit" class="primary-button">Kirim Pengajuan Konseling</button>
                </form>
            </section>
        </div>

        <section id="riwayat" class="panel">
            <div class="panel-head">
                <h2>Riwayat Pengajuan &amp; Tindak Lanjut Konseling</h2>
                <span class="role-pill">{{ $appointments->count() }} Pengajuan</span>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Waktu Jadwal</th>
                            <th>Bidang</th>
                            <th>Alasan &amp; Catatan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($appointments as $appointment)
                        <tr>
                            <td>
                                <strong>{{ $appointment->scheduled_at->format('d M Y, H:i') }}</strong>
                                @if ($appointment->counselor)
                                    <br><small style="color:var(--muted);">Konselor: {{ $appointment->counselor->name }}</small>
                                @endif
                            </td>
                            <td>{{ ucfirst($appointment->type) }}</td>
                            <td>
                                <div>{{ $appointment->reason }}</div>
                                @if ($appointment->staff_note)
                                    <div style="margin-top:6px;font-size:12.5px;color:var(--primary-dark);">
                                        <strong>Catatan Guru BK:</strong> {{ $appointment->staff_note }}
                                    </div>
                                @endif
                                @if ($appointment->session)
                                    <div class="session-summary-box">
                                        <strong>Ringkasan Sesi:</strong> {{ $appointment->session->summary }}
                                        @if ($appointment->session->follow_up)
                                            <div style="margin-top:4px;"><strong>Tindak Lanjut:</strong> {{ $appointment->session->follow_up }}</div>
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td><span class="status {{ $appointment->status }}">{{ ucfirst($appointment->status) }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center;color:var(--muted);padding:26px;">
                                Belum ada pengajuan konseling. Gunakan formulir di atas jika Anda membutuhkan pendampingan Guru BK.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </section>
</main>
@endsection
