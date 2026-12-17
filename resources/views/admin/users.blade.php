@extends('layouts.app')

@section('title', 'Kelola Pengguna - Admin')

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
            <a class="active" href="{{ route('admin.users') }}">Kelola Pengguna</a>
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
                    <small>Administrasi</small>
                    <h1>Kelola Pengguna</h1>
                </div>
            </div>
            <div class="header-actions">
                <span class="role-pill">{{ $users->total() }} Pengguna</span>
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
                    <h2>Daftar Pengguna Terdaftar</h2>
                </div>
                <table>
                    <thead>
                        <tr><th>Nama &amp; Email</th><th>Identitas</th><th>Peran</th><th>Kelas</th></tr>
                    </thead>
                    <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <strong>{{ $user->name }}</strong>
                                <br><small style="color:var(--muted);">{{ $user->email }}</small>
                            </td>
                            <td>{{ $user->identifier }}</td>
                            <td>
                                <span class="status {{ $user->role === 'admin' ? 'disetujui' : ($user->role === 'guru_bk' ? 'menunggu' : 'reschedule') }}">
                                    {{ $user->role === 'guru_bk' ? 'Guru BK' : ucfirst($user->role) }}
                                </span>
                            </td>
                            <td>{{ $user->schoolClass?->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" style="text-align:center;color:var(--muted);padding:24px;">Belum ada pengguna terdaftar.</td></tr>
                    @endforelse
                    </tbody>
                </table>
                <div style="margin-top:16px;">{{ $users->links() }}</div>
            </div>

            <form method="POST" action="{{ route('admin.users.store') }}" class="panel form-stack">
                @csrf
                <div class="panel-head" style="margin-bottom:4px;">
                    <h2>Tambah Pengguna Baru</h2>
                </div>
                <label>Nama lengkap
                    <input name="name" value="{{ old('name') }}" placeholder="Nama lengkap pengguna" required>
                </label>
                <label>Email
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="email@sman5mbd.sch.id" required>
                </label>
                <label>NISN / NIP / ID
                    <input name="identifier" value="{{ old('identifier') }}" placeholder="Contoh: 1234567890" required>
                </label>
                <label>Password (min. 8 karakter)
                    <input type="password" name="password" minlength="8" required>
                </label>
                <label>Peran
                    <select name="role">
                        <option value="siswa" @selected(old('role') === 'siswa')>Siswa</option>
                        <option value="guru_bk" @selected(old('role') === 'guru_bk')>Guru BK</option>
                        <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                    </select>
                </label>
                <label>Kelas (khusus siswa)
                    <select name="class_id">
                        <option value="">-</option>
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}" @selected((string) old('class_id') === (string) $class->id)>{{ $class->name }}</option>
                        @endforeach
                    </select>
                </label>
                <button type="submit" class="primary-button">Tambah Pengguna</button>
            </form>
        </section>
    </section>
</main>
@endsection
