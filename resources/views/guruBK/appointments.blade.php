@extends('layouts.app')

@section('title', 'Jadwal & Sesi Konseling - Guru BK')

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
                    <small>Manajemen Konseling</small>
                    <h1>Pengajuan, Jadwal &amp; Tindak Lanjut Sesi</h1>
                </div>
            </div>
            <div class="header-actions">
                <span class="role-pill">{{ $appointments->count() }} Ditampilkan</span>
                <a href="{{ route('guru.reports') }}" class="secondary-button">Lihat Laporan</a>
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

        <div class="filter-bar">
            <div class="filter-pills">
                <a href="{{ route('guru.appointments') }}" class="filter-pill {{ !$activeStatus ? 'is-active' : '' }}">Semua ({{ $statusCounts['all'] }})</a>
                <a href="{{ route('guru.appointments', ['status' => 'menunggu']) }}" class="filter-pill {{ $activeStatus === 'menunggu' ? 'is-active' : '' }}">Menunggu ({{ $statusCounts['menunggu'] }})</a>
                <a href="{{ route('guru.appointments', ['status' => 'disetujui']) }}" class="filter-pill {{ $activeStatus === 'disetujui' ? 'is-active' : '' }}">Disetujui ({{ $statusCounts['disetujui'] }})</a>
                <a href="{{ route('guru.appointments', ['status' => 'reschedule']) }}" class="filter-pill {{ $activeStatus === 'reschedule' ? 'is-active' : '' }}">Reschedule ({{ $statusCounts['reschedule'] }})</a>
                <a href="{{ route('guru.appointments', ['status' => 'selesai']) }}" class="filter-pill {{ $activeStatus === 'selesai' ? 'is-active' : '' }}">Selesai ({{ $statusCounts['selesai'] }})</a>
            </div>
        </div>

        <section class="panel">
            <div class="panel-head">
                <h2>Daftar Pengajuan Konseling Siswa</h2>
                <span style="font-size:13px;color:var(--muted);">Setujui / Reschedule jadwal, lalu catat ringkasan sesi setelah konseling selesai.</span>
            </div>

            @forelse ($appointments as $appointment)
                <article class="appointment-card">
                    <div class="appointment-card-top">
                        <div>
                            <strong style="font-size:16px;">{{ $appointment->student->name }}</strong>
                            <div class="appointment-meta">
                                <span>NISN: {{ $appointment->student->identifier }}</span>
                                <span>Kelas: {{ $appointment->student->schoolClass?->name ?? '-' }}</span>
                                <span>Bidang: <strong>{{ ucfirst($appointment->type) }}</strong></span>
                                <span>Jadwal: <strong>{{ $appointment->scheduled_at->format('d M Y H:i') }}</strong></span>
                            </div>
                        </div>
                        <span class="status {{ $appointment->status }}">{{ ucfirst($appointment->status) }}</span>
                    </div>

                    <p style="margin:0 0 12px;font-size:14px;color:var(--text);">
                        <strong>Alasan Siswa:</strong> {{ $appointment->reason }}
                    </p>

                    @if ($appointment->staff_note)
                        <p style="margin:0 0 14px;font-size:13.5px;color:var(--primary-dark);">
                            <strong>Catatan Staf Sebelumnya:</strong> {{ $appointment->staff_note }}
                        </p>
                    @endif

                    @if ($appointment->status !== 'selesai')
                        <form method="POST" action="{{ route('guru.appointments.update', $appointment) }}" class="form-stack">
                            @csrf
                            @method('PATCH')
                            <div class="appointment-actions-grid">
                                <label>Keputusan Status
                                    <select name="status">
                                        <option value="disetujui" @selected($appointment->status === 'disetujui')>Setujui</option>
                                        <option value="reschedule" @selected($appointment->status === 'reschedule')>Reschedule</option>
                                        <option value="ditolak" @selected($appointment->status === 'ditolak')>Tolak</option>
                                    </select>
                                </label>
                                <label>Ubah Waktu (opsional)
                                    <input type="datetime-local" name="scheduled_at">
                                </label>
                                <label>Catatan Guru BK
                                    <input type="text" name="staff_note" value="{{ $appointment->staff_note }}" placeholder="Contoh: Ruang BK pukul 10.00">
                                </label>
                                <button type="submit" class="secondary-button">Perbarui Status</button>
                            </div>
                        </form>
                    @endif

                    @if ($appointment->status === 'disetujui')
                        <div class="session-complete-box">
                            <strong style="display:block;margin-bottom:10px;font-size:14.5px;">Catat Hasil Sesi &amp; Tindak Lanjut</strong>
                            <form method="POST" action="{{ route('guru.appointments.complete', $appointment) }}" class="form-stack">
                                @csrf
                                <label>Ringkasan / catatan konseling
                                    <textarea name="summary" rows="3" placeholder="Tuliskan ringkasan hasil konseling (minimal 10 karakter)..." required></textarea>
                                </label>
                                <label>Rencana tindak lanjut (opsional)
                                    <textarea name="follow_up" rows="2" placeholder="Langkah tindak lanjut atau jadwal pemantauan berikutnya..."></textarea>
                                </label>
                                <div>
                                    <button type="submit" class="primary-button">Selesaikan Sesi Konseling</button>
                                </div>
                            </form>
                        </div>
                    @endif

                    @if ($appointment->status === 'selesai' && $appointment->session)
                        <div class="session-summary-box">
                            <div><strong>Ringkasan Sesi:</strong> {{ $appointment->session->summary }}</div>
                            @if ($appointment->session->follow_up)
                                <div style="margin-top:6px;"><strong>Tindak Lanjut:</strong> {{ $appointment->session->follow_up }}</div>
                            @endif
                        </div>
                    @endif
                </article>
            @empty
                <div style="text-align:center;color:var(--muted);padding:30px;">
                    Tidak ada pengajuan konseling yang sesuai filter saat ini.
                </div>
            @endforelse
        </section>
    </section>
</main>
@endsection
