document.addEventListener('DOMContentLoaded', () => {
    document.documentElement.classList.add('js-ready');

    const header = document.getElementById('siteHeader');
    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('primaryNav');

    const syncHeaderState = () => {
        if (!header) {
            return;
        }
        header.classList.toggle('is-scrolled', window.scrollY > 12);
    };

    syncHeaderState();
    window.addEventListener('scroll', syncHeaderState, { passive: true });

    if (menuToggle && navLinks) {
        menuToggle.addEventListener('click', () => {
            const isOpen = navLinks.classList.toggle('is-open');
            menuToggle.setAttribute('aria-expanded', String(isOpen));
        });

        navLinks.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('is-open');
                menuToggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    // Simulasi skor deteksi dini (10 butir pertanyaan x skor 0-3 = 0-30)
    const scoreSlider = document.getElementById('scoreSimulator');
    const scoreValue = document.getElementById('simScoreValue');
    const simResultBox = document.getElementById('simResultBox');
    const simRiskTitle = document.getElementById('simRiskTitle');
    const simRiskBadge = document.getElementById('simRiskBadge');
    const simRiskDesc = document.getElementById('simRiskDesc');

    const riskRules = [
        {
            max: 11,
            level: 'Rendah',
            badgeClass: 'pill-green',
            boxClass: '',
            title: 'Indikasi Risiko: Rendah',
            desc: 'Kondisi akademik dan psikososial terpantau stabil. Siswa tetap dapat memantau perkembangan atau berkonsultasi secara sukarela.',
        },
        {
            max: 23,
            level: 'Sedang',
            badgeClass: 'pill-amber',
            boxClass: 'is-sedang',
            title: 'Indikasi Risiko: Sedang',
            desc: 'Terdeteksi gejala awal hambatan belajar atau psikososial. Disarankan mengajukan jadwal konseling agar Guru BK memberi pendampingan terarah.',
        },
        {
            max: 30,
            level: 'Tinggi',
            badgeClass: 'pill-red',
            boxClass: 'is-tinggi',
            title: 'Indikasi Risiko: Tinggi',
            desc: 'Memerlukan perhatian prioritas. Sistem menandai hasil untuk pemantauan Guru BK dan penjadwalan sesi konseling beserta tindak lanjut.',
        },
    ];

    const updateSimulator = (rawScore) => {
        if (!scoreValue || !simResultBox || !simRiskTitle || !simRiskBadge || !simRiskDesc) {
            return;
        }
        const score = Math.max(0, Math.min(30, Number(rawScore) || 0));
        scoreValue.textContent = `${score} / 30`;

        const rule = riskRules.find((item) => score <= item.max) || riskRules[2];
        simResultBox.classList.remove('is-sedang', 'is-tinggi');
        if (rule.boxClass) {
            simResultBox.classList.add(rule.boxClass);
        }

        simRiskTitle.textContent = rule.title;
        simRiskBadge.className = `mini-pill ${rule.badgeClass}`;
        simRiskBadge.textContent = rule.level.toUpperCase();
        simRiskDesc.textContent = rule.desc;
    };

    if (scoreSlider) {
        updateSimulator(scoreSlider.value);
        scoreSlider.addEventListener('input', (event) => {
            updateSimulator(event.target.value);
        });
    }

    // Tab Peran Pengguna (Siswa, Guru BK, Admin)
    const tabButtons = document.querySelectorAll('[data-role-tab]');
    const rolePanels = document.querySelectorAll('[data-role-panel]');

    tabButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const target = button.getAttribute('data-role-tab');

            tabButtons.forEach((btn) => {
                const active = btn === button;
                btn.classList.toggle('is-active', active);
                btn.setAttribute('aria-selected', String(active));
            });

            rolePanels.forEach((panel) => {
                const active = panel.getAttribute('data-role-panel') === target;
                panel.classList.toggle('is-active', active);
                panel.hidden = !active;
            });
        });
    });

    // Accordion FAQ
    const faqItems = document.querySelectorAll('.faq-item');
    faqItems.forEach((item) => {
        const trigger = item.querySelector('.faq-trigger');
        if (!trigger) {
            return;
        }

        trigger.addEventListener('click', () => {
            const willOpen = !item.classList.contains('is-open');
            faqItems.forEach((other) => {
                other.classList.remove('is-open');
                const otherBtn = other.querySelector('.faq-trigger');
                if (otherBtn) {
                    otherBtn.setAttribute('aria-expanded', 'false');
                }
            });

            if (willOpen) {
                item.classList.add('is-open');
                trigger.setAttribute('aria-expanded', 'true');
            }
        });
    });

    // Reveal animations on scroll
    const revealEls = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window && revealEls.length > 0) {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12 }
        );

        revealEls.forEach((el) => observer.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }
});
