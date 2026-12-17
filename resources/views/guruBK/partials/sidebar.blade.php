<aside class="portal-sidebar" id="portalSidebar">
    <div class="sidebar-brand">
        <div class="brand-mark">BK</div>
        <div class="sidebar-brand-text">
            <strong>SMA NEGERI 5 MBD</strong>
            <span>Portal Guru BK</span>
        </div>
    </div>

    <div class="sidebar-user-card">
        <strong>{{ auth()->user()->name }}</strong>
        <small>Guru Bimbingan &amp; Konseling &middot; {{ auth()->user()->identifier }}</small>
    </div>

    <nav aria-label="Menu Guru BK">
        <a class="{{ request()->routeIs('guru.dashboard') ? 'active' : '' }}" href="{{ route('guru.dashboard') }}">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>
            <span>Dashboard</span>
        </a>
        <a class="{{ request()->routeIs('guru.students') ? 'active' : '' }}" href="{{ route('guru.students') }}">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            <span>Data Konseli</span>
        </a>
        <a class="{{ request()->routeIs('guru.screenings') ? 'active' : '' }}" href="{{ route('guru.screenings') }}">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            <span>Deteksi Dini</span>
        </a>
        <a class="{{ request()->routeIs('guru.appointments') ? 'active' : '' }}" href="{{ route('guru.appointments') }}">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            <span>Jadwal &amp; Sesi</span>
        </a>
        <a class="{{ request()->routeIs('guru.reports') ? 'active' : '' }}" href="{{ route('guru.reports') }}">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
            <span>Laporan Konseling</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-button">Keluar Sistem</button>
        </form>
    </div>
</aside>
