@extends('layouts.app')

@section('title', 'Laporan Konseling - Guru BK')

@section('content')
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
                    <small>Dokumentasi BK</small>
                    <h1>Laporan Sesi &amp; Tindak Lanjut Konseling</h1>
                </div>
            </div>
            <div class="header-actions">
                <span class="role-pill">{{ $sessions->count() }} Sesi Selesai</span>
                <button type="button" class="primary-button" onclick="window.print()">Cetak Laporan</button>
            </div>
        </header>

        <section class="stats-grid">
            <article class="stat-card">
                <div class="stat-icon purple">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                </div>
                <div class="stat-meta">
                    <strong>{{ $typeCounts['akademik'] }}</strong>
                    <span>Bidang Akademik</span>
                </div>
            </article>

            <article class="stat-card">
                <div class="stat-icon blue">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                </div>
                <div class="stat-meta">
                    <strong>{{ $typeCounts['psikososial'] }}</strong>
                    <span>Bidang Psikososial</span>
                </div>
            </article>

            <article class="stat-card">
                <div class="stat-icon amber">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M20 21a8 8 0 0 0-16 0"/></svg>
                </div>
                <div class="stat-meta">
                    <strong>{{ $typeCounts['pribadi'] }}</strong>
                    <span>Bidang Pribadi</span>
                </div>
            </article>

            <article class="stat-card">
                <div class="stat-icon red">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/></svg>
                </div>
                <div class="stat-meta">
                    <strong>{{ $riskCounts['sedang'] + $riskCounts['tinggi'] }}</strong>
                    <span>Kasus Risiko Sedang/Tinggi</span>
                </div>
            </article>
        </section>

        <div class="filter-bar">
            <div class="filter-pills">
                <a href="{{ route('guru.reports') }}" class="filter-pill {{ !$activeType ? 'is-active' : '' }}">Semua Bidang</a>
                <a href="{{ route('guru.reports', ['type' => 'akademik']) }}" class="filter-pill {{ $activeType === 'akademik' ? 'is-active' : '' }}">Akademik</a>
                <a href="{{ route('guru.reports', ['type' => 'psikososial']) }}" class="filter-pill {{ $activeType === 'psikososial' ? 'is-active' : '' }}">Psikososial</a>
                <a href="{{ route('guru.reports', ['type' => 'pribadi']) }}" class="filter-pill {{ $activeType === 'pribadi' ? 'is-active' : '' }}">Pribadi</a>
                <a href="{{ route('guru.reports', ['type' => 'lainnya']) }}" class="filter-pill {{ $activeType === 'lainnya' ? 'is-active' : '' }}">Lainnya</a>
            </div>
        </div>

        <section class="panel">
            <div class="panel-head">
                <h2>Catatan Sesi Konseling Selesai</h2>
                <span style="font-size:13px;color:var(--muted);">SMA Negeri 5 Maluku Barat Daya</span>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal Sesi</th>
                            <th>Konseli</th>
                            <th>Bidang</th>
                            <th>Ringkasan &amp; Tindak Lanjut</th>
                            <th>Konselor</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($sessions as $session)
                        <tr>
                            <td>{{ $session->created_at->format('d M Y H:i') }}</td>
                            <td>
                                <strong>{{ $session->student->name }}</strong>
                                <br><small style="color:var(--muted);">{{ $session->student->identifier }} &middot; {{ $session->student->schoolClass?->name ?? '-' }}</small>
                            </td>
                            <td><span class="status menunggu">{{ ucfirst($session->appointment?->type ?? '-') }}</span></td>
                            <td>
                                <div><strong>Ringkasan:</strong> {{ $session->summary }}</div>
                                @if ($session->follow_up)
                                    <div style="margin-top:4px;color:var(--text);"><strong>Tindak Lanjut:</strong> {{ $session->follow_up }}</div>
                                @endif
                            </td>
                            <td>{{ $session->counselor->name }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;color:var(--muted);padding:26px;">
                                Belum ada sesi konseling selesai untuk kategori ini. Selesaikan sesi dari menu <strong>Jadwal &amp; Sesi</strong> untuk mencatat laporan.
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
