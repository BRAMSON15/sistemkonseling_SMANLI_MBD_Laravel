@extends('layouts.app')

@section('title', 'Data Konseli - Guru BK')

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
                    <small>Pemantauan Siswa</small>
                    <h1>Data Konseli</h1>
                </div>
            </div>
            <div class="header-actions">
                <span class="role-pill">{{ $students->count() }} Konseli</span>
                <a href="{{ route('guru.screenings') }}" class="secondary-button">Riwayat Deteksi Dini</a>
            </div>
        </header>

        <section class="panel">
            <div class="filter-bar">
                <form method="GET" action="{{ route('guru.students') }}" class="filter-form">
                    <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Cari nama, NISN, atau email...">
                    <select name="class_id">
                        <option value="">Semua Kelas</option>
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}" @selected((string) $filters['class_id'] === (string) $class->id)>{{ $class->name }}</option>
                        @endforeach
                    </select>
                    <select name="risk">
                        <option value="">Semua Indikasi</option>
                        <option value="tinggi" @selected($filters['risk'] === 'tinggi')>Indikasi Tinggi</option>
                        <option value="sedang" @selected($filters['risk'] === 'sedang')>Indikasi Sedang</option>
                        <option value="rendah" @selected($filters['risk'] === 'rendah')>Indikasi Rendah</option>
                    </select>
                    <button type="submit" class="primary-button">Filter</button>
                    @if ($filters['search'] !== '' || $filters['class_id'] || $filters['risk'])
                        <a href="{{ route('guru.students') }}" class="secondary-button">Reset</a>
                    @endif
                </form>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Siswa</th>
                            <th>NISN / Email</th>
                            <th>Kelas</th>
                            <th>Skrining Terakhir</th>
                            <th>Total Aktivitas</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($students as $student)
                        @php $latest = $student->questionnaireSubmissions->first(); @endphp
                        <tr>
                            <td><strong>{{ $student->name }}</strong></td>
                            <td>
                                {{ $student->identifier }}
                                <br><small style="color:var(--muted);">{{ $student->email }}</small>
                            </td>
                            <td>{{ $student->schoolClass?->name ?? '-' }}</td>
                            <td>
                                @if ($latest)
                                    <span class="status {{ $latest->risk_level }}">{{ ucfirst($latest->risk_level) }} (Skor {{ $latest->total_score }})</span>
                                    <br><small style="color:var(--muted);">{{ $latest->created_at->format('d M Y') }}</small>
                                @else
                                    <span style="color:var(--muted);font-size:12.5px;">Belum skrining</span>
                                @endif
                            </td>
                            <td>
                                <span>{{ $student->questionnaire_submissions_count }} Skrining</span>
                                <br><small style="color:var(--muted);">{{ $student->appointments_count }} Pengajuan Konseling</small>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;color:var(--muted);padding:26px;">
                                Tidak ada data konseli yang sesuai filter pencarian.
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
