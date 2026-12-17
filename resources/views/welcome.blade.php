@extends('layouts.app')

@section('title', 'Sistem Konseling & Deteksi Dini - SMA Negeri 5 MBD')
@section('body_class', 'landing-body')

@push('head')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('counseling/landing.css') }}">
@endpush

@section('content')
<header class="site-header" id="siteHeader">
    <div class="ld-container site-nav">
        <a href="#beranda" class="brand-lockup">
            <span class="brand-badge" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                    <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                </svg>
            </span>
            <span class="brand-text">
                <strong>SMA NEGERI 5 MBD</strong>
                <span>Sistem Konseling &amp; Deteksi Dini</span>
            </span>
        </a>

        <nav class="nav-links" id="primaryNav" aria-label="Navigasi utama">
            <a href="#beranda">Beranda</a>
            <a href="#alur-sistem">Alur Sistem</a>
            <a href="#deteksi-dini">Deteksi Dini</a>
            <a href="#layanan">Layanan</a>
            <a href="#peran-pengguna">Peran</a>
            <a href="#faq">FAQ</a>
        </nav>

        <div class="nav-actions">
            <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Masuk Sistem</a>
            <button type="button" class="menu-btn" id="menuToggle" aria-expanded="false" aria-controls="primaryNav" aria-label="Buka menu navigasi">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                    <path d="M4 7h16M4 12h16M4 17h16"/>
                </svg>
            </button>
        </div>
    </div>
</header>

<main>
    {{-- HERO SECTION --}}
    <section class="hero-section" id="beranda">
        <div class="ld-container hero-grid">
            <div class="hero-copy">
                <span class="eyebrow-pill">
                    <span class="pulse-dot" aria-hidden="true"></span>
                    LAYANAN BIMBINGAN &amp; KONSELING · SMA NEGERI 5 MBD
                </span>

                <h1>
                    Deteksi dini permasalahan <span class="text-gradient">akademik dan psikososial</span> siswa secara terarah
                </h1>

                <p class="hero-lead">
                    Platform terintegrasi untuk pengisian kuesioner skrining siswa, klasifikasi tingkat indikasi risiko secara otomatis, pengajuan jadwal konseling, hingga pencatatan tindak lanjut oleh Guru BK.
                </p>

                <div class="hero-cta-row">
                    <a href="{{ route('login') }}" class="btn btn-primary">
                        Mulai Skrining &amp; Masuk
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                        </svg>
                    </a>
                    <a href="#alur-sistem" class="btn btn-secondary">Pelajari Alur Sistem</a>
                </div>

                <div class="hero-highlights">
                    <div class="highlight-chip">
                        <strong>Login Terpusat</strong>
                        <span>NISN untuk siswa &amp; Email/ID staf</span>
                    </div>
                    <div class="highlight-chip">
                        <strong>3 Tingkat Risiko</strong>
                        <span>Rendah, Sedang, dan Tinggi</span>
                    </div>
                    <div class="highlight-chip">
                        <strong>4 Bidang Konseling</strong>
                        <span>Akademik, Psikososial, Pribadi, Lainnya</span>
                    </div>
                </div>
            </div>

            <div class="hero-visual">
                <div class="system-board" aria-label="Pratinjau alur sistem konseling">
                    <div class="board-top">
                        <div class="board-title">
                            <div class="board-dots" aria-hidden="true"><i></i><i></i><i></i></div>
                            <span>Ringkasan Alur Sistem BK</span>
                        </div>
                        <span class="board-badge">Terintegrasi</span>
                    </div>

                    <div class="flow-mini-list">
                        <article class="flow-mini-card">
                            <div class="flow-mini-icon icon-purple">01</div>
                            <div>
                                <h4>Kuesioner Deteksi Dini</h4>
                                <p>10 butir skrining akademik &amp; psikososial (skor 0–3)</p>
                            </div>
                            <span class="mini-pill pill-purple">Siswa</span>
                        </article>

                        <article class="flow-mini-card">
                            <div class="flow-mini-icon icon-amber">02</div>
                            <div>
                                <h4>Klasifikasi Indikasi Otomatis</h4>
                                <p>Skor dihitung langsung saat kuesioner dikirim</p>
                            </div>
                            <span class="mini-pill pill-amber">Sedang / Tinggi</span>
                        </article>

                        <article class="flow-mini-card">
                            <div class="flow-mini-icon icon-blue">03</div>
                            <div>
                                <h4>Pengajuan Jadwal Konseling</h4>
                                <p>Pilih waktu, kategori layanan, dan alasan konseling</p>
                            </div>
                            <span class="mini-pill pill-blue">Menunggu</span>
                        </article>

                        <article class="flow-mini-card">
                            <div class="flow-mini-icon icon-green">04</div>
                            <div>
                                <h4>Verifikasi &amp; Tindak Lanjut</h4>
                                <p>Guru BK menyetujui jadwal &amp; mencatat hasil sesi</p>
                            </div>
                            <span class="mini-pill pill-green">Selesai</span>
                        </article>
                    </div>

                    <div class="risk-meter-preview">
                        <div class="risk-meter-head">
                            <strong>Ambang Skor Skrining Sistem</strong>
                            <span>Skala Total 0 – 30</span>
                        </div>
                        <div class="risk-segments">
                            <div class="risk-seg low">
                                <b>Rendah</b>
                                <span>Skor &lt; 12</span>
                            </div>
                            <div class="risk-seg mid">
                                <b>Sedang</b>
                                <span>Skor 12 – 23</span>
                            </div>
                            <div class="risk-seg high">
                                <b>Tinggi</b>
                                <span>Skor &ge; 24</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="floating-note">
                    <div class="floating-note-icon" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                    </div>
                    <div>
                        <strong>Privasi Terjaga per Peran</strong>
                        <span>Data siswa hanya diakses Siswa terkait, Guru BK, dan Admin.</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ALUR SISTEM 5 TAHAP --}}
    <section class="section-block section-white" id="alur-sistem">
        <div class="ld-container">
            <header class="section-head reveal">
                <span class="section-tag">Alur Sistem</span>
                <h2>5 Tahap Layanan Konseling dari Skrining hingga Tindak Lanjut</h2>
                <p>Setiap proses di dalam platform dirancang runtut agar permasalahan siswa terdeteksi lebih cepat dan ditangani secara terdokumentasi.</p>
            </header>

            <div class="workflow-track">
                <article class="workflow-step reveal">
                    <div class="step-top">
                        <span class="step-num">Tahap 01</span>
                        <span class="step-actor">Semua Peran</span>
                    </div>
                    <h3>Masuk Portal Sesuai Peran</h3>
                    <p>Pengguna masuk melalui halaman login menggunakan NISN (Siswa) atau Email/ID (Guru BK &amp; Admin), lalu diarahkan otomatis ke dashboard masing-masing.</p>
                    <div class="step-output">Akses aman berbasis peran</div>
                </article>

                <article class="workflow-step reveal">
                    <div class="step-top">
                        <span class="step-num">Tahap 02</span>
                        <span class="step-actor">Siswa</span>
                    </div>
                    <h3>Isi Kuesioner Deteksi Dini</h3>
                    <p>Siswa menjawab instrumen skrining aktif dengan pilihan frekuensi: <em>Tidak pernah</em>, <em>Kadang-kadang</em>, <em>Sering</em>, atau <em>Selalu</em>.</p>
                    <div class="step-output">Instrumen aktif sekolah</div>
                </article>

                <article class="workflow-step reveal">
                    <div class="step-top">
                        <span class="step-num">Tahap 03</span>
                        <span class="step-actor">Sistem &amp; BK</span>
                    </div>
                    <h3>Klasifikasi Indikasi Risiko</h3>
                    <p>Sistem menjumlahkan skor jawaban secara otomatis menjadi indikasi <strong>Rendah</strong>, <strong>Sedang</strong>, atau <strong>Tinggi</strong> dan menampilkannya pada pemantauan Guru BK.</p>
                    <div class="step-output">Prioritas pendampingan cepat</div>
                </article>

                <article class="workflow-step reveal">
                    <div class="step-top">
                        <span class="step-num">Tahap 04</span>
                        <span class="step-actor">Siswa &amp; Guru BK</span>
                    </div>
                    <h3>Pengajuan &amp; Verifikasi Jadwal</h3>
                    <p>Siswa mengajukan waktu, bidang konseling, dan keluhan. Guru BK meninjau pengajuan untuk <strong>Disetujui</strong>, <strong>Reschedule</strong>, atau <strong>Ditolak</strong>.</p>
                    <div class="step-output">Jadwal &amp; catatan staf jelas</div>
                </article>

                <article class="workflow-step reveal">
                    <div class="step-top">
                        <span class="step-num">Tahap 05</span>
                        <span class="step-actor">Guru BK</span>
                    </div>
                    <h3>Sesi Konseling &amp; Tindak Lanjut</h3>
                    <p>Setelah jadwal disetujui, Guru BK melaksanakan konseling, menyimpan ringkasan sesi serta rencana tindak lanjut, lalu menandai status <strong>Selesai</strong>.</p>
                    <div class="step-output">Riwayat konseling terekam</div>
                </article>
            </div>
        </div>
    </section>

    {{-- DETEKSI DINI & SIMULATOR INDIKASI --}}
    <section class="section-block section-tinted" id="deteksi-dini">
        <div class="ld-container">
            <header class="section-head reveal">
                <span class="section-tag">Deteksi Dini</span>
                <h2>Fokus Aspek Skrining &amp; Penilaian Skor Otomatis</h2>
                <p>Instrumen deteksi dini memetakan dua ranah utama kehidupan siswa di sekolah dan mengonversi skor menjadi tingkat indikasi yang mudah dipahami.</p>
            </header>

            <div class="detection-layout">
                <div class="domain-stack">
                    <article class="domain-card reveal">
                        <div class="domain-head">
                            <span class="domain-icon icon-purple" aria-hidden="true">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
                                </svg>
                            </span>
                            <h3>Aspek Permasalahan Akademik</h3>
                        </div>
                        <p>Mengidentifikasi hambatan belajar sedini mungkin sebelum berdampak pada penurunan hasil belajar maupun kehadiran siswa.</p>
                        <div class="indicator-tags">
                            <span>Pemahaman materi</span>
                            <span>Konsentrasi belajar</span>
                            <span>Beban tugas &amp; ujian</span>
                            <span>Semangat sekolah</span>
                        </div>
                    </article>

                    <article class="domain-card reveal">
                        <div class="domain-head">
                            <span class="domain-icon icon-blue" aria-hidden="true">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                    <circle cx="9" cy="7" r="4"/>
                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                </svg>
                            </span>
                            <h3>Aspek Permasalahan Psikososial</h3>
                        </div>
                        <p>Membantu siswa mengenali kondisi emosional, relasi sosial dengan teman sebaya, serta kenyamanan mencari dukungan di lingkungan sekolah.</p>
                        <div class="indicator-tags">
                            <span>Kecemasan berlebih</span>
                            <span>Risiko perundungan</span>
                            <span>Interaksi pertemanan</span>
                            <span>Kualitas tidur</span>
                            <span>Keterbukaan pada guru/BK</span>
                        </div>
                    </article>
                </div>

                <div class="simulator-card reveal">
                    <div class="simulator-head">
                        <div>
                            <h3>Simulasi Klasifikasi Skor Sistem</h3>
                            <p>Geser total skor untuk melihat bagaimana sistem mengelompokkan tingkat indikasi berdasarkan 10 butir pertanyaan (skor 0–3).</p>
                        </div>
                        <div class="score-badge">
                            <small>Total Skor</small>
                            <strong id="simScoreValue">14 / 30</strong>
                        </div>
                    </div>

                    <div class="slider-wrap">
                        <div class="slider-labels">
                            <span>0 (Tidak pernah)</span>
                            <span>15</span>
                            <span>30 (Selalu)</span>
                        </div>
                        <input
                            type="range"
                            id="scoreSimulator"
                            class="score-range"
                            min="0"
                            max="30"
                            value="14"
                            aria-label="Simulasi total skor kuesioner deteksi dini"
                        >
                    </div>

                    <div class="sim-result-box is-sedang" id="simResultBox" aria-live="polite">
                        <div class="sim-result-top">
                            <strong id="simRiskTitle">Indikasi Risiko: Sedang</strong>
                            <span class="mini-pill pill-amber" id="simRiskBadge">SEDANG</span>
                        </div>
                        <p id="simRiskDesc">Terdeteksi gejala awal hambatan belajar atau psikososial. Disarankan mengajukan jadwal konseling agar Guru BK memberi pendampingan terarah.</p>
                    </div>

                    <div class="risk-matrix">
                        <div class="matrix-item low">
                            <strong>Rendah (0 – 11)</strong>
                            <span>Pemantauan berkala &amp; konsultasi sukarela</span>
                        </div>
                        <div class="matrix-item mid">
                            <strong>Sedang (12 – 23)</strong>
                            <span>Direkomendasikan ajukan jadwal konseling</span>
                        </div>
                        <div class="matrix-item high">
                            <strong>Tinggi (24 – 30)</strong>
                            <span>Prioritas penjadwalan &amp; tindak lanjut BK</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- LAYANAN & SIKLUS JADWAL --}}
    <section class="section-block section-white" id="layanan">
        <div class="ld-container">
            <header class="section-head reveal">
                <span class="section-tag">Layanan Konseling</span>
                <h2>Empat Bidang Konseling &amp; Alur Status Penjadwalan</h2>
                <p>Siswa dapat mengajukan sesi sesuai kebutuhan permasalahan, lalu memantau pembaruan status langsung dari Guru BK.</p>
            </header>

            <div class="services-grid">
                <article class="service-card reveal">
                    <div class="service-icon icon-purple" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                        </svg>
                    </div>
                    <h3>Konseling Akademik</h3>
                    <p>Pendampingan strategi belajar, manajemen waktu tugas dan ujian, serta peningkatan motivasi akademik.</p>
                </article>

                <article class="service-card reveal">
                    <div class="service-icon icon-blue" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                        </svg>
                    </div>
                    <h3>Konseling Psikososial</h3>
                    <p>Ruang aman membahas relasi pertemanan, adaptasi lingkungan sekolah, stres emosional, dan pencegahan perundungan.</p>
                </article>

                <article class="service-card reveal">
                    <div class="service-icon icon-amber" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M20 21a8 8 0 0 0-16 0"/>
                        </svg>
                    </div>
                    <h3>Konseling Pribadi</h3>
                    <p>Konsultasi masalah personal, kepercayaan diri, kebiasaan istirahat, serta pengambilan keputusan diri siswa.</p>
                </article>

                <article class="service-card reveal">
                    <div class="service-icon icon-green" aria-hidden="true">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                        </svg>
                    </div>
                    <h3>Konseling Lainnya</h3>
                    <p>Kebutuhan pendampingan khusus di luar tiga kategori utama yang tetap tercatat rapi pada riwayat konseling siswa.</p>
                </article>
            </div>

            <div class="status-banner reveal">
                <div class="status-banner-copy">
                    <h3>Siklus Status Pengajuan Konseling</h3>
                    <p>Transparansi proses dari pengajuan awal hingga sesi dinyatakan selesai.</p>
                </div>
                <div class="status-pills" aria-label="Urutan status pengajuan konseling">
                    <span class="mini-pill pill-blue">Menunggu</span>
                    <span class="status-arrow">&rarr;</span>
                    <span class="mini-pill pill-green">Disetujui</span>
                    <span class="status-arrow">/</span>
                    <span class="mini-pill pill-amber">Reschedule</span>
                    <span class="status-arrow">/</span>
                    <span class="mini-pill pill-red">Ditolak</span>
                    <span class="status-arrow">&rarr;</span>
                    <span class="mini-pill pill-purple">Selesai + Tindak Lanjut</span>
                </div>
            </div>
        </div>
    </section>

    {{-- PERAN PENGGUNA --}}
    <section class="section-block section-tinted" id="peran-pengguna">
        <div class="ld-container">
            <header class="section-head reveal">
                <span class="section-tag">Portal Pengguna</span>
                <h2>Alur Akses Disesuaikan untuk Setiap Peran di Sekolah</h2>
                <p>Pilih peran di bawah untuk melihat aktivitas yang tersedia setelah masuk ke dalam sistem.</p>
            </header>

            <div class="role-tabs-wrap reveal">
                <div class="role-tab-buttons" role="tablist" aria-label="Pilih peran pengguna">
                    <button type="button" class="role-tab-btn is-active" role="tab" aria-selected="true" data-role-tab="siswa">Siswa</button>
                    <button type="button" class="role-tab-btn" role="tab" aria-selected="false" data-role-tab="guru">Guru BK</button>
                    <button type="button" class="role-tab-btn" role="tab" aria-selected="false" data-role-tab="admin">Administrator</button>
                </div>

                <div class="role-panel is-active" role="tabpanel" data-role-panel="siswa">
                    <div class="role-summary">
                        <span class="mini-pill pill-purple">Portal Siswa</span>
                        <h3>Skrining Mandiri &amp; Pengajuan Konseling</h3>
                        <p>Siswa dapat mengetahui tingkat indikasi akademik maupun psikososial lebih awal serta mengajukan jadwal pertemuan dengan Guru BK secara privat.</p>
                        <div class="role-login-note">Login menggunakan: <strong>NISN atau Email terdaftar</strong></div>
                        <div>
                            <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Masuk sebagai Siswa</a>
                        </div>
                    </div>
                    <ul class="role-checklist">
                        <li>
                            <span class="check-badge">1</span>
                            <div>
                                <strong>Lihat Status Skrining Terakhir</strong>
                                <span>Menampilkan tingkat indikasi (Rendah, Sedang, Tinggi), skor total, dan tanggal pengisian.</span>
                            </div>
                        </li>
                        <li>
                            <span class="check-badge">2</span>
                            <div>
                                <strong>Isi Kuesioner Deteksi Dini</strong>
                                <span>Menjawab instrumen aktif secara langsung dari dashboard siswa.</span>
                            </div>
                        </li>
                        <li>
                            <span class="check-badge">3</span>
                            <div>
                                <strong>Ajukan Jadwal &amp; Pantau Riwayat</strong>
                                <span>Memilih tanggal/jam, jenis konseling, alasan, serta memantau status pengajuan secara real-time.</span>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="role-panel" role="tabpanel" data-role-panel="guru" hidden>
                    <div class="role-summary">
                        <span class="mini-pill pill-blue">Portal Guru BK</span>
                        <h3>Pemantauan Risiko &amp; Manajemen Sesi Konseling</h3>
                        <p>Guru BK memperoleh gambaran siswa berisiko dari hasil deteksi dini dan menindaklanjuti seluruh pengajuan konseling secara terstruktur.</p>
                        <div class="role-login-note">Login menggunakan: <strong>NIP / ID BK atau Email terdaftar</strong></div>
                        <div>
                            <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Masuk sebagai Guru BK</a>
                        </div>
                    </div>
                    <ul class="role-checklist">
                        <li>
                            <span class="check-badge">1</span>
                            <div>
                                <strong>Pantau Siswa Terindikasi Risiko</strong>
                                <span>Melihat ringkasan jumlah siswa, hasil skrining berisiko Sedang/Tinggi, dan daftar pengajuan menunggu.</span>
                            </div>
                        </li>
                        <li>
                            <span class="check-badge">2</span>
                            <div>
                                <strong>Kelola Persetujuan &amp; Reschedule</strong>
                                <span>Menyetujui jadwal, mengusulkan waktu baru (reschedule), atau memberi catatan staf kepada siswa.</span>
                            </div>
                        </li>
                        <li>
                            <span class="check-badge">3</span>
                            <div>
                                <strong>Dokumentasi Sesi &amp; Tindak Lanjut</strong>
                                <span>Mencatat ringkasan hasil sesi konseling serta rencana tindak lanjut hingga sesi berstatus Selesai.</span>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="role-panel" role="tabpanel" data-role-panel="admin" hidden>
                    <div class="role-summary">
                        <span class="mini-pill pill-green">Portal Administrator</span>
                        <h3>Pengelolaan Akun, Kelas, &amp; Instrumen Skrining</h3>
                        <p>Administrator menjaga kesiapan operasional sistem, mulai dari struktur kelas sekolah hingga pengelolaan instrumen kuesioner deteksi dini.</p>
                        <div class="role-login-note">Login menggunakan: <strong>ID Admin atau Email terdaftar</strong></div>
                        <div>
                            <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Masuk sebagai Admin</a>
                        </div>
                    </div>
                    <ul class="role-checklist">
                        <li>
                            <span class="check-badge">1</span>
                            <div>
                                <strong>Ringkasan Statistik Sistem</strong>
                                <span>Memantau total siswa, jumlah Guru BK, kasus berisiko, dan total jadwal konseling.</span>
                            </div>
                        </li>
                        <li>
                            <span class="check-badge">2</span>
                            <div>
                                <strong>Manajemen Pengguna &amp; Kelas</strong>
                                <span>Menambahkan akun Siswa (lengkap dengan NISN &amp; kelas), Guru BK, Admin, serta daftar kelas sekolah.</span>
                            </div>
                        </li>
                        <li>
                            <span class="check-badge">3</span>
                            <div>
                                <strong>Kelola Instrumen Deteksi Dini</strong>
                                <span>Mengatur instrumen kuesioner aktif yang digunakan siswa pada proses skrining.</span>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="section-block section-white" id="faq">
        <div class="ld-container">
            <header class="section-head reveal">
                <span class="section-tag">Pertanyaan Umum</span>
                <h2>Informasi Penting Penggunaan Sistem</h2>
                <p>Penjelasan singkat mengenai cara masuk, kerahasiaan data, dan tindak lanjut hasil deteksi dini.</p>
            </header>

            <div class="faq-list reveal">
                <article class="faq-item is-open">
                    <button type="button" class="faq-trigger" aria-expanded="true">
                        <span>Bagaimana cara siswa masuk ke dalam sistem konseling?</span>
                        <span class="faq-icon" aria-hidden="true">+</span>
                    </button>
                    <div class="faq-answer">
                        Siswa cukup membuka halaman <strong>Masuk Sistem</strong> lalu mengisi <strong>NISN</strong> (atau email sekolah yang terdaftar) beserta password yang telah dibuatkan oleh Administrator sekolah. Sistem otomatis mengarahkan ke Dashboard Siswa.
                    </div>
                </article>

                <article class="faq-item">
                    <button type="button" class="faq-trigger" aria-expanded="false">
                        <span>Apakah jawaban kuesioner dan keluhan konseling siswa dijaga kerahasiaannya?</span>
                        <span class="faq-icon" aria-hidden="true">+</span>
                    </button>
                    <div class="faq-answer">
                        Ya. Sistem menerapkan pembatasan hak akses berbasis peran. Siswa hanya dapat melihat hasil skrining dan riwayat konseling miliknya sendiri, sedangkan peninjauan dan catatan sesi dikelola oleh Guru BK berwenang.
                    </div>
                </article>

                <article class="faq-item">
                    <button type="button" class="faq-trigger" aria-expanded="false">
                        <span>Apa yang harus dilakukan jika hasil skrining menunjukkan indikasi Sedang atau Tinggi?</span>
                        <span class="faq-icon" aria-hidden="true">+</span>
                    </button>
                    <div class="faq-answer">
                        Siswa dapat langsung menggunakan formulir <strong>Ajukan Jadwal Konseling</strong> di halaman dashboard dengan memilih waktu, bidang konseling, dan alasan. Selain itu, hasil skrining juga muncul pada pemantauan Guru BK agar tindak lanjut dapat diprioritaskan.
                    </div>
                </article>

                <article class="faq-item">
                    <button type="button" class="faq-trigger" aria-expanded="false">
                        <span>Bagaimana jika jadwal konseling yang diajukan siswa berbenturan dengan agenda Guru BK?</span>
                        <span class="faq-icon" aria-hidden="true">+</span>
                    </button>
                    <div class="faq-answer">
                        Guru BK dapat memperbarui pengajuan ke status <strong>Reschedule</strong> sambil menyertakan waktu alternatif dan catatan staf, sehingga siswa dapat langsung melihat perubahan jadwal terbaru pada tabel riwayatnya.
                    </div>
                </article>
            </div>
        </div>
    </section>

    {{-- CTA BANNER --}}
    <section class="cta-section">
        <div class="ld-container">
            <div class="cta-box reveal">
                <div class="cta-copy">
                    <span>SMA Negeri 5 Maluku Barat Daya</span>
                    <h2>Siap Memulai Skrining dan Layanan Konseling Sekolah?</h2>
                    <p>Masuk menggunakan akun Siswa, Guru BK, atau Admin untuk mengakses layanan deteksi dini dan pendampingan terintegrasi.</p>
                </div>
                <div class="cta-actions">
                    <a href="{{ route('login') }}" class="btn btn-light">Masuk ke Portal</a>
                    <a href="#alur-sistem" class="btn btn-outline-light">Tinjau Alur Sistem</a>
                </div>
            </div>
        </div>
    </section>
</main>

<footer class="site-footer">
    <div class="ld-container">
        <div class="footer-grid">
            <div class="footer-brand">
                <strong>SMA NEGERI 5 MBD</strong>
                <p>Sistem Konseling Berbasis Website untuk Deteksi Dini Permasalahan Akademik dan Psikososial Siswa.</p>
            </div>

            <div class="footer-col">
                <h4>Navigasi</h4>
                <ul>
                    <li><a href="#beranda">Beranda</a></li>
                    <li><a href="#alur-sistem">Alur Sistem</a></li>
                    <li><a href="#deteksi-dini">Deteksi Dini</a></li>
                    <li><a href="#layanan">Layanan</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Alur Layanan</h4>
                <ul>
                    <li>Kuesioner Skrining</li>
                    <li>Klasifikasi Risiko</li>
                    <li>Penjadwalan Konseling</li>
                    <li>Catatan Tindak Lanjut</li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Akses Sistem</h4>
                <ul>
                    <li><a href="{{ route('login') }}">Masuk Portal</a></li>
                    <li><a href="#peran-pengguna">Panduan Siswa</a></li>
                    <li><a href="#peran-pengguna">Panduan Guru BK</a></li>
                    <li><a href="#faq">Pertanyaan Umum</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} Sistem Konseling SMA Negeri 5 Maluku Barat Daya.</span>
            <span>Bimbingan dan Konseling Terintegrasi</span>
        </div>
    </div>
</footer>
@endsection

@push('scripts')
    <script src="{{ asset('counseling/landing.js') }}" defer></script>
@endpush
