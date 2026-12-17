
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistem Konseling - SMA Negeri 5 MBD</title>

    <link rel="stylesheet" href="{{ asset('home/css/style.css') }}">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">

</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">

        <div class="school-brand">

            <img src="{{ asset('home/assets/logo-sekolah.png') }}"
                 alt="Logo SMA Negeri 5 MBD">

            <div class="school-info">
                <h2>SMA NEGERI 5 MBD</h2>
                <p>Berprestasi, Berkarakter, dan Peduli</p>
            </div>

        </div>

        <nav class="navigation" id="navigation">

            <a href="#beranda" class="active">Beranda</a>
            <a href="#tentang">Tentang</a>
            <a href="#fitur">Layanan</a>
            <a href="#informasi">Informasi</a>

            <a href="login.php" class="login-btn">
                Login
            </a>

        </nav>

        <button class="menu-toggle" id="menuToggle">
            ☰
        </button>

    </header>


    <!-- HERO SECTION -->
    <section class="hero" id="beranda">

        <div class="hero-content">

            <span class="hero-label">
                👥 Sistem Konseling
            </span>

            <h1>
                Sistem Konseling
                Berbasis Website untuk

                <span>
                    Deteksi Dini Permasalahan
                    Akademik dan Psikososial
                </span>

                pada SMA Negeri 5 MBD
            </h1>

            <p class="hero-description">

                Solusi cerdas untuk mengenali, memahami,
                dan mendapatkan pendampingan terbaik dalam
                menghadapi permasalahan belajar maupun
                kehidupan sosial di sekolah.

            </p>


            <!-- FITUR SINGKAT -->
            <div class="hero-features">

                <div class="feature-card">

                    <div class="feature-icon purple-icon">
                        ⌕
                    </div>

                    <h4>Deteksi Dini</h4>
                    <p>Permasalahan</p>

                </div>


                <div class="feature-card">

                    <div class="feature-icon blue-icon">
                        ☏
                    </div>

                    <h4>Konsultasi</h4>
                    <p>Online</p>

                </div>


                <div class="feature-card">

                    <div class="feature-icon orange-icon">
                        ▤
                    </div>

                    <h4>Laporan</h4>
                    <p>Konseling</p>

                </div>


                <div class="feature-card">

                    <div class="feature-icon green-icon">
                        ✓
                    </div>

                    <h4>Privasi</h4>
                    <p>Terjaga</p>

                </div>

            </div>


            <!-- BUTTON -->
            <div class="hero-buttons">

                <a href="login.php" class="primary-btn">
                    Mulai Konseling
                    <span>→</span>
                </a>

            </div>

        </div>


        <!-- HERO IMAGE -->
        <div class="hero-image">

            <img
                src="assets/ilustrasi-konseling.png"
                alt="Ilustrasi siswa sedang berkonsultasi dengan guru BK">

        </div>

    </section>


    <!-- TENTANG SISTEM -->
    <section class="about" id="tentang">

        <div class="section-heading">

            <span>TENTANG SISTEM</span>

            <h2>Mengenal Sistem Konseling Sekolah</h2>

            <p>
                Mendukung perkembangan akademik dan psikososial
                siswa melalui layanan bimbingan dan konseling
                yang lebih mudah diakses.
            </p>

        </div>


        <div class="about-grid">

            <div class="about-card">
                <div class="about-icon">🎓</div>
                <h3>Permasalahan Akademik</h3>
                <p>
                    Membantu mengenali kesulitan belajar,
                    penurunan prestasi, motivasi belajar,
                    dan permasalahan akademik lainnya.
                </p>
            </div>


            <div class="about-card">
                <div class="about-icon">💜</div>
                <h3>Permasalahan Psikososial</h3>
                <p>
                    Membantu siswa mengenali permasalahan
                    emosional, hubungan sosial, dan
                    lingkungan pertemanan.
                </p>
            </div>


            <div class="about-card">
                <div class="about-icon">🤝</div>
                <h3>Pendampingan Siswa</h3>
                <p>
                    Menyediakan sarana pendampingan melalui
                    guru Bimbingan dan Konseling.
                </p>
            </div>

        </div>

    </section>


    <!-- FITUR LAYANAN -->
    <section class="services" id="fitur">

        <div class="section-heading">

            <span>LAYANAN KAMI</span>

            <h2>Fitur Sistem Konseling</h2>

            <p>
                Berbagai fasilitas yang dirancang untuk
                mendukung pelayanan konseling di sekolah.
            </p>

        </div>


        <div class="service-grid">

            <div class="service-card">

                <div class="service-icon purple-icon">
                    ⌕
                </div>

                <h3>Deteksi Dini</h3>

                <p>
                    Mengidentifikasi indikasi permasalahan
                    akademik dan psikososial melalui
                    pengisian kuesioner.
                </p>

            </div>


            <div class="service-card">

                <div class="service-icon blue-icon">
                    ☏
                </div>

                <h3>Konsultasi Online</h3>

                <p>
                    Memudahkan siswa untuk menyampaikan
                    permasalahan kepada guru BK.
                </p>

            </div>


            <div class="service-card">

                <div class="service-icon orange-icon">
                    ▤
                </div>

                <h3>Laporan Konseling</h3>

                <p>
                    Mendukung pencatatan dan pemantauan
                    perkembangan layanan konseling siswa.
                </p>

            </div>


            <div class="service-card">

                <div class="service-icon green-icon">
                    ✓
                </div>

                <h3>Privasi Terjaga</h3>

                <p>
                    Membatasi akses informasi konseling
                    sesuai hak akses pengguna.
                </p>

            </div>

        </div>

    </section>


    <!-- INFORMASI -->
    <section class="information" id="informasi">

        <div class="information-content">

            <span>INFORMASI SEKOLAH</span>

            <h2>
                Bersama Membangun Lingkungan
                Sekolah yang Sehat dan Peduli
            </h2>

            <p>
                SMA Negeri 5 MBD mendukung terciptanya
                lingkungan pendidikan yang nyaman,
                aman, dan mendukung perkembangan
                setiap peserta didik.
            </p>

            <a href="#fitur" class="secondary-btn">
                Pelajari Layanan →
            </a>

        </div>

        <div class="information-image">
            <img
                src="assets/ilustrasi-konseling.png"
                alt="Ilustrasi layanan konseling sekolah">
        </div>

    </section>


    <!-- FOOTER -->
    <footer class="footer">

        <div class="footer-content">

            <div>
                <h3>SMA NEGERI 5 MBD</h3>
                <p>Sistem Konseling Berbasis Website</p>
            </div>

            <div>
                <h4>Navigasi</h4>
                <a href="#beranda">Beranda</a>
                <a href="#tentang">Tentang</a>
                <a href="#fitur">Layanan</a>
            </div>

            <div>
                <h4>Layanan</h4>
                <p>Deteksi Dini</p>
                <p>Konsultasi</p>
                <p>Laporan Konseling</p>
            </div>

        </div>

        <div class="copyright">
            © 2026 SMA Negeri 5 MBD.
            Sistem Konseling Berbasis Website.
        </div>

    </footer>


    <script src="{{ asset('home/js/script.js') }}"></script>

</body>
</html>
