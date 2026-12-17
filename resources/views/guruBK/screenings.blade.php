@extends('layouts.app')

@section('title', 'Deteksi Dini - Guru BK')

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
                    <small>Hasil Skrining</small>
                    <h1>Pemantauan Deteksi Dini Siswa</h1>
                </div>
            </div>
            <div class="header-actions">
                <span class="role-pill">{{ $submissions->count() }} Hasil Ditampilkan</span>
            </div>
        </header>

        <div class="filter-bar">
            <div class="filter-pills">
                <a href="{{ route('guru.screenings') }}" class="filter-pill {{ !$filters['risk'] ? 'is-active' : '' }}">Semua ({{ $counts['all'] }})</a>
                <a href="{{ route('guru.screenings', ['risk' => 'tinggi', 'search' => $filters['search']]) }}" class="filter-pill {{ $filters['risk'] === 'tinggi' ? 'is-active' : '' }}">Tinggi ({{ $counts['tinggi'] }})</a>
                <a href="{{ route('guru.screenings', ['risk' => 'sedang', 'search' => $filters['search']]) }}" class="filter-pill {{ $filters['risk'] === 'sedang' ? 'is-active' : '' }}">Sedang ({{ $counts['sedang'] }})</a>
                <a href="{{ route('guru.screenings', ['risk' => 'rendah', 'search' => $filters['search']]) }}" class="filter-pill {{ $filters['risk'] === 'rendah' ? 'is-active' : '' }}">Rendah ({{ $counts['rendah'] }})</a>
            </div>

            <form method="GET" action="{{ route('guru.screenings') }}" class="filter-form">
                @if ($filters['risk'])
                    <input type="hidden" name="risk" value="{{ $filters['risk'] }}">
                @endif
                <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Cari nama / NISN siswa...">
                <button type="submit" class="secondary-button">Cari</button>
            </form>
        </div>

        <section class="panel">
            <div class="panel-head">
                <h2>Rekap Pengisian Kuesioner</h2>
                <span style="font-size:13px;color:var(--muted);">Klik rincian jawaban untuk melihat skor tiap butir pertanyaan.</span>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Siswa</th>
                            <th>Instrumen &amp; Rincian</th>
                            <th>Skor Total</th>
                            <th>Tingkat Indikasi</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($submissions as $submission)
                        @php $questionMap = $submission->questionnaire?->questions?->keyBy('id') ?? collect(); @endphp
                        <tr>
                            <td>
                                <strong>{{ $submission->student->name }}</strong>
                                <br><small style="color:var(--muted);">{{ $submission->student->identifier }} &middot; {{ $submission->student->schoolClass?->name ?? '-' }}</small>
                            </td>
                            <td>
                                <strong>{{ $submission->questionnaire?->title ?? '-' }}</strong>
                                @if (!empty($submission->answers))
                                    <details class="answer-details">
                                        <summary>Lihat rincian jawaban ({{ count($submission->answers) }} butir)</summary>
                                        <ol class="answer-list">
                                            @foreach ($submission->answers as $questionId => $detail)
                                                <li>
                                                    {{ $questionMap->get((int) $questionId)?->text ?? 'Pertanyaan #'.$questionId }}
                                                    &mdash; <strong>{{ $detail['answer'] ?? '-' }}</strong> (skor {{ $detail['score'] ?? 0 }})
                                                </li>
                                            @endforeach
                                        </ol>
                                    </details>
                                @endif
                            </td>
                            <td><strong>{{ $submission->total_score }}</strong></td>
                            <td><span class="status {{ $submission->risk_level }}">{{ ucfirst($submission->risk_level) }}</span></td>
                            <td>{{ $submission->created_at->format('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;color:var(--muted);padding:26px;">
                                Belum ada hasil skrining deteksi dini yang sesuai filter.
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
