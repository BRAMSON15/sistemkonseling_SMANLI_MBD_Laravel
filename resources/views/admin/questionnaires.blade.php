@extends('layouts.app')

@section('title', 'Kelola Instrumen Deteksi - Admin')

@section('content')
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
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.users') }}">Kelola Pengguna</a>
            <a href="{{ route('admin.classes') }}">Kelola Kelas</a>
            <a class="active" href="{{ route('admin.questionnaires') }}">Instrumen Deteksi</a>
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
                    <small>Administrasi</small>
                    <h1>Kelola Instrumen Deteksi Dini</h1>
                </div>
            </div>
            <div class="header-actions">
                <span class="role-pill">{{ $questionnaires->count() }} Instrumen</span>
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

        <section class="section-grid">
            <div class="panel table-wrap">
                <div class="panel-head">
                    <h2>Daftar Instrumen Skrining</h2>
                </div>
                <table>
                    <thead>
                        <tr><th>Judul &amp; Deskripsi</th><th>Pertanyaan</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                    @forelse ($questionnaires as $questionnaire)
                        <tr>
                            <td>
                                <strong>{{ $questionnaire->title }}</strong>
                                @if ($questionnaire->description)
                                    <br><small style="color:var(--muted);">{{ $questionnaire->description }}</small>
                                @endif
                            </td>
                            <td>{{ $questionnaire->questions_count }} Butir</td>
                            <td>
                                <span class="status {{ $questionnaire->is_active ? 'disetujui' : 'ditolak' }}">
                                    {{ $questionnaire->is_active ? 'Aktif' : 'Tidak aktif' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" style="text-align:center;color:var(--muted);padding:24px;">Belum ada instrumen skrining.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <form method="POST" action="{{ route('admin.questionnaires.store') }}" class="panel form-stack">
                @csrf
                <div class="panel-head" style="margin-bottom:4px;">
                    <h2>Tambah Instrumen Baru</h2>
                </div>
                <label>Judul instrumen
                    <input name="title" value="{{ old('title') }}" placeholder="Contoh: Skrining Semester Genap" required>
                </label>
                <label>Deskripsi
                    <textarea name="description" rows="5" placeholder="Deskripsi singkat tujuan kuesioner...">{{ old('description') }}</textarea>
                </label>
                <button type="submit" class="primary-button">Tambah Instrumen</button>
            </form>
        </section>
    </section>
</main>
@endsection
