@extends('layouts.app')

@section('title', 'Dashboard Guru BK - Sistem Konseling')

@section('content')
@php
    $totalSubmissions = max(1, array_sum($riskBreakdown));
    $lowPct = round(($riskBreakdown['rendah'] / $totalSubmissions) * 100);
    $midPct = round(($riskBreakdown['sedang'] / $totalSubmissions) * 100);
    $highPct = round(($riskBreakdown['tinggi'] / $totalSubmissions) * 100);
@endphp
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<main class="portal-shell">
    @include('guruBK.partials.sidebar')

    <section class="portal-main">
        <header class="portal-header">
            <div class="header-left">
                <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-expanded="false" aria-controls="portalSidebar" aria-label="Buka menu">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
                <div>
                    <small>Dashboard Guru BK</small>
                    <h1>Selamat datang, {{ auth()->user()->name }}</h1>
                </div>
            </div>
            <div class="header-actions">
                <span class="role-pill">Guru BK</span>
                <a href="{{ route('guru.appointments') }}" class="primary-button">Kelola Jadwal Konseling</a>
            </div>
        </header>

        <section class="stats-grid">
            <article class="stat-card">
                <div class="stat-icon purple">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <div class="stat-meta">
                    <strong>{{ $studentCount }}</strong>
                    <span>Total Siswa Terdaftar</span>
                </div>
            </article>

            <article class="stat-card">
                <div class="stat-icon amber">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                </div>
                <div class="stat-meta">
                    <strong>{{ $riskCount }}</strong>
                    <span>Skrining Sedang / Tinggi</span>
                </div>
            </article>

            <article class="stat-card">
                <div class="stat-icon blue">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </div>
                <div class="stat-meta">
                    <strong>{{ $activeAppointmentCount }}</strong>
                    <span>Konseling Aktif</span>
                </div>
            </article>

            <article class="stat-card">
                <div class="stat-icon green">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
                </div>
                <div class="stat-meta">
                    <strong>{{ $completedSessionCount }}</strong>
                    <span>Sesi Selesai</span>
                </div>
            </article>
        </section>

        <section class="panel">
            <div class="panel-head">
                <h2>Akses Cepat Layanan Guru BK</h2>
            </div>
            <div class="quick-links" style="grid-template-columns:repeat(auto-fit,minmax(210px,1fr));">
                <a href="{{ route('guru.students') }}" class="quick-link-card">
                    <div class="stat-icon purple" style="width:42px;height:42px;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                    </div>
                    <div>
                        <strong>Data Konseli</strong>
                        <span>{{ $studentCount }} siswa &amp; status skrining</span>
                    </div>
                </a>

                <a href="{{ route('guru.screenings') }}" class="quick-link-card">
                    <div class="stat-icon amber" style="width:42px;height:42px;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                    </div>
                    <div>
                        <strong>Deteksi Dini</strong>
                        <span>Tinjau skor &amp; jawaban siswa</span>
                    </div>
                </a>

                <a href="{{ route('guru.appointments') }}" class="quick-link-card">
                    <div class="stat-icon blue" style="width:42px;height:42px;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    </div>
                    <div>
                        <strong>Jadwal &amp; Sesi</strong>
                        <span>Verifikasi &amp; catatan konseling</span>
                    </div>
                </a>

                <a href="{{ route('guru.reports') }}" class="quick-link-card">
                    <div class="stat-icon green" style="width:42px;height:42px;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    </div>
                    <div>
                        <strong>Laporan Konseling</strong>
                        <span>{{ $completedSessionCount }} sesi terdokumentasi</span>
                    </div>
                </a>
            </div>
        </section>

        <div class="section-grid">
            <section id="hasil-skrining" class="panel">
                <div class="panel-head">
                    <h2>Hasil Deteksi Dini Terbaru</h2>
                    <a href="{{ route('guru.screenings') }}">Lihat Semua &rarr;</a>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Siswa</th>
                                <th>Instrumen</th>
                                <th>Skor</th>
                                <th>Indikasi</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse ($submissions as $submission)
                            <tr>
                                <td>
                                    <strong>{{ $submission->student->name }}</strong>
                                    <br><small style="color:var(--muted);">{{ $submission->student->identifier }} &middot; {{ $submission->student->schoolClass?->name ?? '-' }}</small>
                                </td>
                                <td>
                                    {{ $submission->questionnaire->title }}
                                    <br><small style="color:var(--muted);">{{ $submission->created_at->format('d M Y H:i') }}</small>
                                </td>
                                <td><strong>{{ $submission->total_score }}</strong></td>
                                <td><span class="status {{ $submission->risk_level }}">{{ ucfirst($submission->risk_level) }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align:center;color:var(--muted);padding:24px;">
                                    Belum ada pengisian kuesioner deteksi dini dari siswa.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <div class="form-stack">
                <section class="panel" style="margin-bottom:0;">
                    <div class="panel-head">
                        <h2>Pengajuan Menunggu Tindakan</h2>
                        <a href="{{ route('guru.appointments', ['status' => 'menunggu']) }}">Lihat Semua &rarr;</a>
                    </div>
                    <div class="item-list">
                        @forelse ($pendingAppointments as $appointment)
                            <div class="item-row">
                                <div>
                                    <strong>{{ $appointment->student->name }}</strong>
                                    <small>{{ ucfirst($appointment->type) }} &middot; {{ $appointment->scheduled_at->format('d M Y H:i') }}</small>
                                    <small style="margin-top:4px;color:var(--text);">{{ \Illuminate\Support\Str::limit($appointment->reason, 65) }}</small>
                                </div>
                                <span class="status menunggu">Menunggu</span>
                            </div>
                        @empty
                            <div class="item-row">
                                <div>
                                    <strong>Antrean bersih</strong>
                                    <small>Tidak ada pengajuan baru berstatus menunggu saat ini.</small>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </section>

                <section id="distribusi-risiko" class="panel" style="margin-bottom:0;">
                    <div class="panel-head">
                        <h2>Distribusi Indikasi Skrining</h2>
                    </div>
                    <div class="risk-bars">
                        <div class="risk-bar-row">
                            <div class="risk-bar-label">
                                <span>Indikasi Rendah (&lt; 12)</span>
                                <span>{{ $riskBreakdown['rendah'] }} ({{ $lowPct }}%)</span>
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill fill-green" style="width: {{ $lowPct }}%;"></div>
                            </div>
                        </div>
                        <div class="risk-bar-row">
                            <div class="risk-bar-label">
                                <span>Indikasi Sedang (12–23)</span>
                                <span>{{ $riskBreakdown['sedang'] }} ({{ $midPct }}%)</span>
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill fill-amber" style="width: {{ $midPct }}%;"></div>
                            </div>
                        </div>
                        <div class="risk-bar-row">
                            <div class="risk-bar-label">
                                <span>Indikasi Tinggi (&ge; 24)</span>
                                <span>{{ $riskBreakdown['tinggi'] }} ({{ $highPct }}%)</span>
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill fill-red" style="width: {{ $highPct }}%;"></div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </section>
</main>
@endsection
