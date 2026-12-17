@extends('layouts.app')

@section('title', 'Dashboard Admin - Sistem Konseling')

@section('content')
@php
    $totalSubmissions = max(1, array_sum($riskBreakdown));
    $lowPct = round(($riskBreakdown['rendah'] / $totalSubmissions) * 100);
    $midPct = round(($riskBreakdown['sedang'] / $totalSubmissions) * 100);
    $highPct = round(($riskBreakdown['tinggi'] / $totalSubmissions) * 100);
@endphp
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<main class="portal-shell">
    <aside class="portal-sidebar" id="portalSidebar">
        <div class="sidebar-brand">
            <div class="brand-mark">BK</div>
            <div class="sidebar-brand-text">
                <strong>SMA NEGERI 5 MBD</strong>
                <span>Portal Administrator</span>
            </div>
        </div>

        <div class="sidebar-user-card">
            <strong>{{ auth()->user()->name }}</strong>
            <small>Administrator &middot; {{ auth()->user()->identifier }}</small>
        </div>

        <nav>
            <a class="active" href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.users') }}">Kelola Pengguna</a>
            <a href="{{ route('admin.classes') }}">Kelola Kelas</a>
            <a href="{{ route('admin.questionnaires') }}">Instrumen Deteksi</a>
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
                    <small>Administrasi Sistem</small>
                    <h1>Dashboard Admin</h1>
                </div>
            </div>
            <div class="header-actions">
                <span class="role-pill">Administrator</span>
                <a href="{{ route('admin.users') }}" class="primary-button">Kelola Pengguna</a>
            </div>
        </header>

        <section class="stats-grid">
            <article class="stat-card">
                <div class="stat-icon purple">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <div class="stat-meta">
                    <strong>{{ $studentCount }}</strong>
                    <span>Total Siswa</span>
                </div>
            </article>

            <article class="stat-card">
                <div class="stat-icon blue">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </div>
                <div class="stat-meta">
                    <strong>{{ $counselorCount }}</strong>
                    <span>Guru BK Aktif</span>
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
                <div class="stat-icon green">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </div>
                <div class="stat-meta">
                    <strong>{{ $appointmentCount }}</strong>
                    <span>Total Jadwal Konseling</span>
                </div>
            </article>
        </section>

        <div class="two-col-grid">
            <section class="panel">
                <div class="panel-head">
                    <h2>Akses Cepat Administrasi</h2>
                </div>
                <div class="quick-links">
                    <a href="{{ route('admin.users') }}" class="quick-link-card">
                        <div class="stat-icon purple" style="width:42px;height:42px;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                        </div>
                        <div>
                            <strong>Kelola Pengguna</strong>
                            <span>{{ $studentCount + $counselorCount }} akun siswa &amp; BK</span>
                        </div>
                    </a>

                    <a href="{{ route('admin.classes') }}" class="quick-link-card">
                        <div class="stat-icon blue" style="width:42px;height:42px;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                        </div>
                        <div>
                            <strong>Kelola Kelas</strong>
                            <span>{{ $classCount }} kelas terdaftar</span>
                        </div>
                    </a>

                    <a href="{{ route('admin.questionnaires') }}" class="quick-link-card">
                        <div class="stat-icon green" style="width:42px;height:42px;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                        </div>
                        <div>
                            <strong>Instrumen Deteksi</strong>
                            <span>{{ $questionnaireCount }} instrumen aktif</span>
                        </div>
                    </a>

                    <div class="quick-link-card">
                        <div class="stat-icon amber" style="width:42px;height:42px;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                        </div>
                        <div>
                            <strong>Antrean Menunggu</strong>
                            <span>{{ $pendingCount }} jadwal belum diproses</span>
                        </div>
                    </div>
                </div>
            </section>

            <section class="panel">
                <div class="panel-head">
                    <h2>Rekapitulasi Indikasi Deteksi Dini</h2>
                </div>
                <div class="risk-bars">
                    <div class="risk-bar-row">
                        <div class="risk-bar-label">
                            <span>Rendah (&lt; 12)</span>
                            <span>{{ $riskBreakdown['rendah'] }} ({{ $lowPct }}%)</span>
                        </div>
                        <div class="progress-track">
                            <div class="progress-fill fill-green" style="width: {{ $lowPct }}%;"></div>
                        </div>
                    </div>
                    <div class="risk-bar-row">
                        <div class="risk-bar-label">
                            <span>Sedang (12–23)</span>
                            <span>{{ $riskBreakdown['sedang'] }} ({{ $midPct }}%)</span>
                        </div>
                        <div class="progress-track">
                            <div class="progress-fill fill-amber" style="width: {{ $midPct }}%;"></div>
                        </div>
                    </div>
                    <div class="risk-bar-row">
                        <div class="risk-bar-label">
                            <span>Tinggi (&ge; 24)</span>
                            <span>{{ $riskBreakdown['tinggi'] }} ({{ $highPct }}%)</span>
                        </div>
                        <div class="progress-track">
                            <div class="progress-fill fill-red" style="width: {{ $highPct }}%;"></div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <div class="two-col-grid">
            <section class="panel">
                <div class="panel-head">
                    <h2>Skrining Terbaru</h2>
                    <a href="{{ route('admin.questionnaires') }}">Instrumen &rarr;</a>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr><th>Siswa</th><th>Skor</th><th>Indikasi</th></tr>
                        </thead>
                        <tbody>
                        @forelse ($recentSubmissions as $submission)
                            <tr>
                                <td>
                                    <strong>{{ $submission->student->name }}</strong>
                                    <br><small style="color:var(--muted);">{{ $submission->student->schoolClass?->name ?? '-' }} &middot; {{ $submission->created_at->format('d M Y') }}</small>
                                </td>
                                <td><strong>{{ $submission->total_score }}</strong></td>
                                <td><span class="status {{ $submission->risk_level }}">{{ ucfirst($submission->risk_level) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" style="text-align:center;color:var(--muted);padding:20px;">Belum ada data skrining.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="panel">
                <div class="panel-head">
                    <h2>Pengajuan Konseling Terbaru</h2>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr><th>Siswa</th><th>Bidang &amp; Jadwal</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                        @forelse ($recentAppointments as $appointment)
                            <tr>
                                <td>
                                    <strong>{{ $appointment->student->name }}</strong>
                                    <br><small style="color:var(--muted);">{{ $appointment->student->schoolClass?->name ?? '-' }}</small>
                                </td>
                                <td>
                                    {{ ucfirst($appointment->type) }}
                                    <br><small style="color:var(--muted);">{{ $appointment->scheduled_at->format('d M Y H:i') }}</small>
                                </td>
                                <td><span class="status {{ $appointment->status }}">{{ ucfirst($appointment->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" style="text-align:center;color:var(--muted);padding:20px;">Belum ada pengajuan konseling.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </section>
</main>
@endsection
