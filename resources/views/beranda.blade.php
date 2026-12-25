<!DOCTYPE html><html lang="id" class="scroll-smooth"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sekolah Pascasarjana — Politeknik Negeri Banjarmasin</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config" data-stitch-original-src="fdd1e780d6fbcdf0===../../tailwind.config.js">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'gold-accent': '#C59B27',
        'gold-soft': '#F7F1E1',
        'status-upcoming': '#000E24',
        'status-upcoming-bg': '#D5E3FF',
        'status-ongoing': '#14532D',
        'status-ongoing-bg': '#DCFCE7',
        'status-completed': '#1B1B1E',
        'status-completed-bg': '#E4E2E5',
        'light-primary': '#000E24',
        'light-on-primary': '#FFFFFF',
        'light-primary-container': '#0F2440',
        'light-on-primary-container': '#D5E3FF',
        'light-secondary': '#585F6C',
        'light-on-secondary': '#FFFFFF',
        'light-secondary-container': '#DCE2F3',
        'light-on-secondary-container': '#1D314D',
        'light-tertiary': '#7A5731',
        'light-on-tertiary': '#FFFFFF',
        'light-tertiary-container': '#FFEEE0',
        'light-on-tertiary-container': '#462A08',
        'light-error': '#BA1A1A',
        'light-on-error': '#FFFFFF',
        'light-error-container': '#FFDAD6',
        'light-on-error-container': '#93000A',
        'light-background': '#FBF9FB',
        'light-on-background': '#1B1B1E',
        'light-surface': '#FBF9FB',
        'light-surface-dim': '#DBD9DC',
        'light-surface-bright': '#FFFFFF',
        'light-surface-container-lowest': '#FFFFFF',
        'light-surface-container-low': '#F5F3F6',
        'light-surface-container': '#EFEDF0',
        'light-surface-container-high': '#E9E7EA',
        'light-surface-container-highest': '#E4E2E5',
        'light-on-surface': '#1B1B1E',
        'light-surface-variant': '#E1E2EA',
        'light-on-surface-variant': '#44474D',
        'light-outline': '#74777E',
        'light-outline-variant': '#C4C6CE',
        'light-inverse-surface': '#303033',
        'light-inverse-on-surface': '#F2F0F3',
        'light-inverse-primary': '#B4C7EB',
        'light-shadow': '#000000',
        'light-scrim': '#000000',
        'dark-primary': '#B4C7EB',
        'dark-on-primary': '#1D314D',
        'dark-primary-container': '#0F2440',
        'dark-on-primary-container': '#D5E3FF',
        'dark-secondary': '#C0C7D6',
        'dark-on-secondary': '#2A313D',
        'dark-secondary-container': '#404754',
        'dark-on-secondary-container': '#DCE2F3',
        'dark-tertiary': '#ECBE90',
        'dark-on-tertiary': '#462A08',
        'dark-tertiary-container': '#371E00',
        'dark-on-tertiary-container': '#FFDCBB',
        'dark-error': '#FFB4AB',
        'dark-on-error': '#690005',
        'dark-error-container': '#93000A',
        'dark-on-error-container': '#FFDAD6',
        'dark-background': '#121315',
        'dark-on-background': '#E4E2E5',
        'dark-surface': '#121315',
        'dark-surface-dim': '#121315',
        'dark-surface-bright': '#39393B',
        'dark-surface-container-lowest': '#0D0E10',
        'dark-surface-container-low': '#1B1B1E',
        'dark-surface-container': '#1F1F22',
        'dark-surface-container-high': '#292A2C',
        'dark-surface-container-highest': '#343537',
        'dark-on-surface': '#E4E2E5',
        'dark-surface-variant': '#44474D',
        'dark-on-surface-variant': '#C4C6CE',
        'dark-outline': '#8E9098',
        'dark-outline-variant': '#44474D',
        'dark-inverse-surface': '#E4E2E5',
        'dark-inverse-on-surface': '#303033',
        'dark-inverse-primary': '#4C5F7E',
        'dark-shadow': '#000000',
        'dark-scrim': '#000000',
      },
      borderRadius: {
        'none': '0px',
        'sm': '6px',
        'DEFAULT': '8px',
        'md': '12px',
        'lg': '16px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section-sm': '48px',
        'section-lg': '72px',
        'page-margin': '16px',
      },
      fontFamily: {
        'display': ['"PT Serif"', 'sans-serif'],
        'headline': ['"PT Serif"', 'sans-serif'],
        'title': ['"PT Sans"', 'sans-serif'],
        'body': ['"PT Sans"', 'sans-serif'],
        'label': ['"PT Sans"', 'sans-serif'],
        'mono': ['"Source Code Pro"', 'monospace'],
      },
      fontSize: {
        'display-lg': ['44px', { lineHeight: '52px', letterSpacing: '-0.5px', fontWeight: '700' }],
        'display-lg-mobile': ['30px', { lineHeight: '38px', letterSpacing: '-0.25px', fontWeight: '700' }],
        'headline-lg': ['34px', { lineHeight: '42px', letterSpacing: '-0.25px', fontWeight: '700' }],
        'headline-lg-mobile': ['26px', { lineHeight: '34px', letterSpacing: '0px', fontWeight: '700' }],
        'headline-md': ['24px', { lineHeight: '32px', letterSpacing: '0px', fontWeight: '700' }],
        'title-lg': ['20px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '700' }],
        'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0.1px', fontWeight: '700' }],
        'body-lg': ['16px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '400' }],
        'body-md': ['14px', { lineHeight: '22px', letterSpacing: '0.1px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.2px', fontWeight: '700' }],
        'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.4px', fontWeight: '700' }],
        'mono-sm': ['12px', { lineHeight: '18px', letterSpacing: '0.2px', fontWeight: '500' }],
      },
      transitionDuration: {
        'state-change': '150ms',
        'surface-enter': '220ms',
      },
      transitionDelay: {
        'state-change': '0ms',
        'surface-enter': '0ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
</script>
  <link href="https://fonts.googleapis.com/css2?family=PT+Serif:wght@700&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=PT+Sans:wght@400;700&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Source+Code+Pro:wght@500&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons {
      display: inline-block;
      width: 1em;
      height: 1em;
      line-height: 1 !important;
      box-sizing: content-box;
      overflow: hidden;
      white-space: nowrap;
      direction: ltr;
      vertical-align: middle;
    }
    [hidden] { display: none !important; }
  </style>
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased selection:bg-light-primary selection:text-light-on-primary">
  <div class="min-h-screen flex flex-col">

    <!-- Top Institutional Bar -->
    <div class="bg-light-primary text-light-on-primary border-b border-gold-accent">
      <div class="max-w-7xl mx-auto px-page-margin lg:px-gutter-xl py-gutter-xs flex flex-wrap items-center justify-between gap-gutter-sm">
        <span class="font-mono text-mono-sm text-light-on-primary-container" data-design-text-token="mono-sm">
          PORTAL RESMI AKADEMIK • BANJARMASIN, KALIMANTAN SELATAN
        </span>
        <span class="font-mono text-mono-sm text-light-on-primary-container hidden sm:inline" data-design-text-token="mono-sm">
          pascasarjana@poliban.ac.id • (0511) 3305052
        </span>
      </div>
    </div>

    <!-- Header & Navigasi Responsif -->
    <header class="sticky top-0 z-40 bg-light-surface-container-lowest border-b border-light-outline-variant">
      <div class="max-w-7xl mx-auto px-page-margin lg:px-gutter-xl py-gutter-md flex items-center justify-between gap-gutter-md">
        <a href="#beranda" class="flex items-center gap-gutter-sm min-w-0">
          <!-- Emblem Institusi -->
          <div class="w-10 h-10 shrink-0 rounded-sm bg-light-primary border border-gold-accent flex items-center justify-center text-light-on-primary" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12 2L3 7V12C3 17.55 6.84 22.74 12 24C17.16 22.74 21 17.55 21 12V7L12 2Z" stroke="#C59B27" stroke-width="1.5"></path>
              <path d="M12 6L7 9V12.5C7 15.8 9.15 18.85 12 19.7C14.85 18.85 17 15.8 17 12.5V9L12 6Z" fill="#C59B27" fill-opacity="0.25" stroke="#FFFFFF" stroke-width="1.2"></path>
            </svg>
          </div>
          <div class="flex flex-col min-w-0">
            <span class="font-headline text-title-md text-light-primary leading-tight" data-design-text-token="title-md">Sekolah Pascasarjana</span>
            <span class="font-body text-label-md text-light-on-surface-variant leading-tight" data-design-text-token="label-md">Politeknik Negeri Banjarmasin</span>
          </div>
        </a>

        <!-- Navigasi Desktop (1366px) -->
        <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-gutter-lg">
          <a href="#beranda" class="font-label text-label-lg text-light-primary border-b-2 border-gold-accent py-gutter-xs" data-design-text-token="label-lg">Beranda</a>
          <a href="#visi-misi" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary py-gutter-xs transition-colors duration-state-change ease-state-change" data-design-text-token="label-lg">Visi &amp; Misi</a>
          <a href="#program-studi" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary py-gutter-xs transition-colors duration-state-change ease-state-change" data-design-text-token="label-lg">Program Studi</a>
          <a href="#jadwal-seminar" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary py-gutter-xs transition-colors duration-state-change ease-state-change" data-design-text-token="label-lg">Jadwal Seminar</a>
          <a href="#berita" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary py-gutter-xs transition-colors duration-state-change ease-state-change" data-design-text-token="label-lg">Berita</a>
          <a href="#fasilitas" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary py-gutter-xs transition-colors duration-state-change ease-state-change" data-design-text-token="label-lg">Fasilitas</a>
          <a href="#kontak" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary py-gutter-xs transition-colors duration-state-change ease-state-change" data-design-text-token="label-lg">Kontak</a>
          <a
    href="{{ route('admin.login') }}"
    class="inline-flex items-center gap-1.5 rounded-full bg-slate-900 px-4 py-2 text-xs font-semibold text-amber-400 shadow-sm ring-1 ring-slate-900/10 hover:bg-slate-800 hover:text-amber-300 transition whitespace-nowrap"
>
    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
    </svg>
    Login Admin
</a>
        </nav>

        <!-- Tombol Menu Mobile (360px) -->
        <button id="mobile-menu-toggle" data-component-id="button-icon" data-component-type="button" data-component-variant="icon" type="button" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobile-nav-drawer" class="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded-sm bg-light-surface-container-lowest text-light-primary border border-light-outline-variant hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-accent transition-colors duration-state-change ease-state-change">
          <span id="mobile-menu-icon" class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
        </button>
      </div>

      <!-- Drawer Menu Mobile (tampil saat tombol diklik pada lebar 360px) -->
      <nav id="mobile-nav-drawer" aria-label="Navigasi mobile" hidden class="lg:hidden bg-light-surface-container-lowest border-t border-light-outline-variant px-page-margin py-gutter-md flex flex-col gap-gutter-xs">
        <a href="#beranda" class="mobile-nav-link px-gutter-sm py-gutter-sm rounded-sm bg-light-surface-container-low font-label text-label-lg text-light-primary border-l-2 border-gold-accent" data-design-text-token="label-lg">Beranda</a>
        <a href="#visi-misi" class="mobile-nav-link px-gutter-sm py-gutter-sm rounded-sm font-label text-label-lg text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-primary" data-design-text-token="label-lg">Visi &amp; Misi</a>
        <a href="#program-studi" class="mobile-nav-link px-gutter-sm py-gutter-sm rounded-sm font-label text-label-lg text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-primary" data-design-text-token="label-lg">Program Studi S2 &amp; S3</a>
        <a href="#jadwal-seminar" class="mobile-nav-link px-gutter-sm py-gutter-sm rounded-sm font-label text-label-lg text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-primary" data-design-text-token="label-lg">Jadwal Seminar</a>
        <a href="#berita" class="mobile-nav-link px-gutter-sm py-gutter-sm rounded-sm font-label text-label-lg text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-primary" data-design-text-token="label-lg">Berita &amp; Pengumuman</a>
        <a href="#fasilitas" class="mobile-nav-link px-gutter-sm py-gutter-sm rounded-sm font-label text-label-lg text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-primary" data-design-text-token="label-lg">Fasilitas Kampus</a>
        <a href="#kontak" class="mobile-nav-link px-gutter-sm py-gutter-sm rounded-sm font-label text-label-lg text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-primary" data-design-text-token="label-lg">Kontak &amp; Lokasi</a>
      </nav>
    </header>

    <main class="flex-1">

      <!-- 1. Hero Section -->
      <section id="beranda" class="relative bg-light-primary text-light-on-primary overflow-hidden border-b-2 border-gold-accent">
        <div class="absolute inset-0">
          <img src="{{ asset('hero_campus.jpg') }}" alt="Gedung Sekolah Pascasarjana Politeknik Negeri Banjarmasin" class="w-full h-full object-cover opacity-25" data-stitch-original-src="f7979de3b6098a6d===../../images/hero_campus.jpg">
          <div class="absolute inset-0 bg-light-primary-container opacity-80"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-page-margin lg:px-gutter-xl py-section-lg">
          <div class="max-w-3xl flex flex-col gap-gutter-lg">
            <div class="inline-flex items-center gap-gutter-sm self-start border-b border-gold-accent pb-gutter-xs">
              <span class="font-label text-label-md text-light-on-primary-container uppercase tracking-wider" data-design-text-token="label-md">
                Magister Terapan (S2) &amp; Doktor Terapan (S3)
              </span>
            </div>

            <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-primary text-balance" data-design-text-token="display-lg">
              Pusat Pendidikan Pascasarjana Vokasi Unggul di Kalimantan
            </h1>

            <p class="font-body text-body-lg text-light-on-primary-container max-w-prose text-pretty" data-design-text-token="body-lg">
              Sekolah Pascasarjana Politeknik Negeri Banjarmasin menyelenggarakan pendidikan tinggi terapan jenjang S2 dan S3 yang berorientasi pada riset industri, inovasi teknologi lahan basah, dan tata kelola profesional.
            </p>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-md pt-gutter-xs">
              <a href="#program-studi" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[44px] rounded-sm bg-gold-accent text-light-primary hover:bg-gold-soft focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-on-primary transition-colors duration-state-change ease-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">school</span>
                <span class="font-label text-label-lg" data-design-text-token="label-lg">Jelajahi Program Studi</span>
              </a>

              <a href="#jadwal-seminar" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[44px] rounded-sm bg-light-primary-container text-light-on-primary border border-light-on-primary-container hover:bg-light-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-accent transition-colors duration-state-change ease-state-change">
                <span class="font-label text-label-lg" data-design-text-token="label-lg">Lihat Jadwal Seminar</span>
              </a>
            </div>
          </div>
        </div>
      </section>

      <!-- 1b. Kartu Sambutan Pimpinan (Terpisah rapi di bawah Hero tanpa tumpang tindih) -->
      <section id="sambutan-pimpinan" class="bg-light-surface py-section-lg border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin lg:px-gutter-xl">
          <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant rounded overflow-hidden flex flex-col">
            <div class="h-1 bg-gold-accent w-full"></div>
            <div class="p-gutter-lg lg:p-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
              <div class="lg:col-span-5 flex items-center gap-gutter-md">
                <img src="{{ asset('director_portrait.jpg') }}" alt="Prof. Dr. Ir. H. Ahmad Fauzi, M.T., Direktur Sekolah Pascasarjana Poliban" class="w-24 h-28 object-cover rounded-sm border border-light-outline-variant shrink-0" data-stitch-original-src="eaf40f8d39f5aea8===../../images/director_portrait.jpg">
                <div class="flex flex-col gap-gutter-xs min-w-0">
                  <span class="font-label text-label-md text-light-primary uppercase" data-design-text-token="label-md">Sambutan Pimpinan</span>
                  <h2 class="font-headline text-title-lg text-light-on-surface leading-snug" data-design-text-token="title-lg">
                    Prof. Dr. Ir. H. Ahmad Fauzi, M.T.
                  </h2>
                  <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                    Direktur Sekolah Pascasarjana Poliban
                  </p>
                </div>
              </div>

              <div class="lg:col-span-7">
                <blockquote class="border-l-2 border-gold-accent pl-gutter-md lg:pl-gutter-lg font-body text-body-lg text-light-on-surface-variant text-pretty" data-design-text-token="body-lg">
                  “Kami berkomitmen mencetak lulusan Magister dan Doktor Terapan yang tidak hanya kuat secara akademik, tetapi mampu menjawab tantangan nyata dunia industri dan pembangunan berkelanjutan di Kalimantan.”
                </blockquote>
              </div>
            </div>
          </article>
        </div>
      </section>

      <!-- 2. Visi dan Misi -->
      <section id="visi-misi" class="bg-light-surface-container-low py-section-lg border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin lg:px-gutter-xl">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <div class="lg:col-span-5 flex flex-col gap-gutter-md">
              <span class="font-label text-label-md text-light-primary uppercase tracking-wider border-b border-gold-accent pb-gutter-xs self-start" data-design-text-token="label-md">
                Arah Kelembagaan
              </span>
              <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary text-balance" data-design-text-token="headline-lg">
                Visi dan Misi Institusi
              </h2>

              <!-- Kartu Visi -->
              <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="bg-light-primary text-light-on-primary rounded p-gutter-lg border-t-2 border-gold-accent flex flex-col gap-gutter-sm mt-gutter-sm">
                <span class="font-label text-label-md text-light-on-primary-container uppercase" data-design-text-token="label-md">Visi 2035</span>
                <p class="font-headline text-title-lg text-light-on-primary text-pretty leading-relaxed" data-design-text-token="title-lg">
                  Menjadi Sekolah Pascasarjana vokasi rujukan nasional dalam pengembangan teknologi terapan, rekayasa lahan basah, dan tata kelola industri berkelanjutan.
                </p>
              </article>
            </div>

            <!-- Daftar Misi -->
            <div class="lg:col-span-7 bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg">
              <h3 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">Misi Utama</h3>
              <ol class="flex flex-col gap-gutter-md">
                <li class="flex items-start gap-gutter-md pb-gutter-md border-b border-light-outline-variant">
                  <span class="font-mono text-title-md text-light-primary shrink-0 tabular-nums" data-design-text-token="title-md">01</span>
                  <p class="font-body text-body-lg text-light-on-surface-variant text-pretty" data-design-text-token="body-lg">
                    Menyelenggarakan pendidikan pascasarjana terapan jenjang S2 dan S3 yang adaptif terhadap standar kompetensi industri dan perkembangan teknologi mutakhir.
                  </p>
                </li>
                <li class="flex items-start gap-gutter-md pb-gutter-md border-b border-light-outline-variant">
                  <span class="font-mono text-title-md text-light-primary shrink-0 tabular-nums" data-design-text-token="title-md">02</span>
                  <p class="font-body text-body-lg text-light-on-surface-variant text-pretty" data-design-text-token="body-lg">
                    Mengembangkan penelitian terapan dan inovasi produk yang memberikan solusi langsung bagi sektor infrastruktur, energi, dan ekonomi regional.
                  </p>
                </li>
                <li class="flex items-start gap-gutter-md pb-gutter-md border-b border-light-outline-variant">
                  <span class="font-mono text-title-md text-light-primary shrink-0 tabular-nums" data-design-text-token="title-md">03</span>
                  <p class="font-body text-body-lg text-light-on-surface-variant text-pretty" data-design-text-token="body-lg">
                    Memperluas jejaring kemitraan strategis dengan pemerintah daerah, BUMN, dunia usaha, serta institusi riset nasional dan internasional.
                  </p>
                </li>
                <li class="flex items-start gap-gutter-md">
                  <span class="font-mono text-title-md text-light-primary shrink-0 tabular-nums" data-design-text-token="title-md">04</span>
                  <p class="font-body text-body-lg text-light-on-surface-variant text-pretty" data-design-text-token="body-lg">
                    Menerapkan tata kelola akademik yang transparan, akuntabel, dan berorientasi pada penjaminan mutu berkelanjutan.
                  </p>
                </li>
              </ol>
            </div>
          </div>
        </div>
      </section>

            <!-- 3. Program Studi S2 dan S3 -->
      <section id="program-studi" class="bg-light-surface py-section-lg border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin lg:px-gutter-xl flex flex-col gap-gutter-xl">
          <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md text-light-primary uppercase tracking-wider border-b border-gold-accent pb-gutter-xs self-start" data-design-text-token="label-md">
                Akademik & Penerimaan
              </span>
              <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary" data-design-text-token="headline-lg">
                Program Studi S2 & S3
              </h2>
            </div>

            <!-- Filter Jenjang Tabs -->
            <div data-component-id="tabs-horizontal" data-component-type="tabs" data-component-variant="horizontal" class="self-start">
              <div role="tablist" aria-label="Filter jenjang program studi" class="flex flex-wrap items-center gap-gutter-xs border-b border-light-outline-variant">
                <button role="tab" type="button" data-prodi-filter="all" aria-selected="true" class="prodi-tab px-gutter-md py-gutter-sm min-h-[44px] border-b-2 border-gold-accent text-light-primary bg-light-surface-container-low rounded-t-sm transition-colors duration-state-change ease-state-change">
                  <span class="font-label text-label-lg" data-design-text-token="label-lg">Semua</span>
                </button>
                <button role="tab" type="button" data-prodi-filter="s2" aria-selected="false" class="prodi-tab px-gutter-md py-gutter-sm min-h-[44px] border-b-2 border-transparent text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change ease-state-change">
                  <span class="font-label text-label-lg" data-design-text-token="label-lg">Magister (S2)</span>
                </button>
                <button role="tab" type="button" data-prodi-filter="s3" aria-selected="false" class="prodi-tab px-gutter-md py-gutter-sm min-h-[44px] border-b-2 border-transparent text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change ease-state-change">
                  <span class="font-label text-label-lg" data-design-text-token="label-lg">Doktor (S3)</span>
                </button>
              </div>
            </div>
          </div>

          <!-- Grid Program Studi -->
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg lg:gap-gutter-xl items-stretch">
            @forelse ($programStudis as $prodi)
              @php
                $jenjangRaw = strtoupper((string) ($prodi->jenjang ?? ''));
                $isDoktor = str_contains($jenjangRaw, 'S3');
                $levelKey = $isDoktor ? 's3' : 's2';
              @endphp
              <article data-prodi-level="{{ $levelKey }}" data-component-id="card-action" data-component-type="card" data-component-variant="action" class="prodi-card h-full bg-light-surface-container-lowest border {{ $isDoktor ? 'border-gold-accent' : 'border-light-outline-variant' }} rounded p-gutter-lg flex flex-col justify-between gap-gutter-lg">
                <div class="flex flex-col gap-gutter-md">
                  <header class="flex flex-wrap items-start justify-between gap-gutter-sm">
                    <div class="flex flex-col gap-gutter-xs">
                      <span class="inline-flex items-center self-start px-gutter-sm py-gutter-xs rounded-full {{ $isDoktor ? 'bg-gold-soft text-light-primary' : 'bg-light-secondary-container text-light-on-secondary-container' }} font-label text-label-md" data-design-text-token="label-md">
                        Jenjang {{ $prodi->jenjang ?? '-' }} • Akreditasi {{ $prodi->akreditasi ?? '-' }}
                      </span>
                      <h3 class="font-headline text-headline-md text-light-primary" data-design-text-token="headline-md">
                        {{ $prodi->nama }}
                      </h3>
                    </div>
                  </header>

                  <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
                    {{ $prodi->deskripsi ?? 'Program pascasarjana terapan dengan kurikulum berbasis riset dan industri.' }}
                  </p>

                  <dl class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md pt-gutter-sm border-t border-light-outline-variant">
                    <div class="flex flex-col gap-gutter-xs">
                      <dt class="font-label text-label-md text-light-on-surface-variant uppercase" data-design-text-token="label-md">Kode Prodi</dt>
                      <dd class="font-title text-title-md text-light-on-surface tabular-nums" data-design-text-token="title-md">{{ $prodi->kode ?? '-' }}</dd>
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                      <dt class="font-label text-label-md text-light-on-surface-variant uppercase" data-design-text-token="label-md">Status Penerimaan</dt>
                      <dd class="font-body text-body-md text-light-primary font-bold tabular-nums" data-design-text-token="body-md">Gelombang Aktif</dd>
                    </div>
                  </dl>

                  <div class="bg-light-surface-container-low rounded-sm p-gutter-md flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-primary" data-design-text-token="label-md">Informasi Program</span>
                    <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                      Terdaftar di sistem akademik pascasarjana dengan akreditasi {{ $prodi->akreditasi ?? 'dalam proses' }}.
                    </p>
                  </div>
                </div>

                <footer class="pt-gutter-md border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
                  <span class="font-mono text-mono-sm text-light-on-surface-variant" data-design-text-token="mono-sm">Kode: {{ $prodi->kode ?? '-' }}</span>
                  <a href="#kontak" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline" data-design-text-token="label-lg">
                    <span>Hubungi Sekretariat PMB</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                  </a>
                </footer>
              </article>
            @empty
              <div class="col-span-full rounded border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg text-center font-body text-body-md text-light-on-surface-variant">
                Belum ada data program studi yang dipublikasikan.
              </div>
            @endforelse
          </div>
        </div>
      </section>

            <!-- 4. Modul Jadwal Seminar -->
      <section id="jadwal-seminar" class="bg-light-surface-container-low py-section-lg border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin lg:px-gutter-xl flex flex-col gap-gutter-xl">
          <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md text-light-primary uppercase tracking-wider border-b border-gold-accent pb-gutter-xs self-start" data-design-text-token="label-md">
                Forum Ilmiah & Kolokium
              </span>
              <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary" data-design-text-token="headline-lg">
                Jadwal Seminar Pascasarjana
              </h2>
            </div>

            <!-- Filter Status Seminar -->
            <div data-component-id="tabs-horizontal" data-component-type="tabs" data-component-variant="horizontal" class="self-start">
              <div role="tablist" aria-label="Filter status jadwal seminar" class="flex flex-wrap items-center gap-gutter-xs border-b border-light-outline-variant">
                <button role="tab" type="button" data-seminar-filter="all" aria-selected="true" class="seminar-tab px-gutter-md py-gutter-sm min-h-[44px] border-b-2 border-gold-accent text-light-primary bg-light-surface-container-lowest rounded-t-sm transition-colors duration-state-change ease-state-change">
                  <span class="font-label text-label-lg" data-design-text-token="label-lg">Semua</span>
                </button>
                <button role="tab" type="button" data-seminar-filter="ongoing" aria-selected="false" class="seminar-tab px-gutter-md py-gutter-sm min-h-[44px] border-b-2 border-transparent text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change ease-state-change">
                  <span class="font-label text-label-lg" data-design-text-token="label-lg">Sedang berlangsung</span>
                </button>
                <button role="tab" type="button" data-seminar-filter="upcoming" aria-selected="false" class="seminar-tab px-gutter-md py-gutter-sm min-h-[44px] border-b-2 border-transparent text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change ease-state-change">
                  <span class="font-label text-label-lg" data-design-text-token="label-lg">Akan datang</span>
                </button>
                <button role="tab" type="button" data-seminar-filter="completed" aria-selected="false" class="seminar-tab px-gutter-md py-gutter-sm min-h-[44px] border-b-2 border-transparent text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change ease-state-change">
                  <span class="font-label text-label-lg" data-design-text-token="label-lg">Selesai</span>
                </button>
              </div>
            </div>
          </div>

          <!-- Daftar Kartu Seminar -->
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg lg:gap-gutter-xl items-stretch">
            @forelse ($jadwalSeminars ?? collect() as $seminar)
              @php
                $statusRaw = strtolower((string) (data_get($seminar, 'status') ?? 'upcoming'));
                if (str_contains($statusRaw, 'ongoing') || str_contains($statusRaw, 'berlangsung')) {
                    $statusKey = 'ongoing';
                    $statusLabel = 'Sedang berlangsung';
                    $badgeClass = 'bg-status-ongoing text-light-on-primary border border-status-ongoing';
                } elseif (str_contains($statusRaw, 'completed') || str_contains($statusRaw, 'selesai')) {
                    $statusKey = 'completed';
                    $statusLabel = 'Selesai';
                    $badgeClass = 'bg-status-completed-bg text-status-completed border border-light-outline-variant';
                } else {
                    $statusKey = 'upcoming';
                    $statusLabel = 'Akan datang';
                    $badgeClass = 'bg-status-upcoming-bg text-status-upcoming border border-light-outline';
                }

                $tanggal = data_get($seminar, 'tanggal')
                    ?? data_get($seminar, 'tanggal_seminar')
                    ?? data_get($seminar, 'jadwal')
                    ?? '-';

                $judul = data_get($seminar, 'judul')
                    ?? data_get($seminar, 'nama')
                    ?? data_get($seminar, 'topik')
                    ?? 'Seminar Pascasarjana';

                $deskripsi = data_get($seminar, 'deskripsi')
                    ?? data_get($seminar, 'ringkasan')
                    ?? data_get($seminar, 'keterangan')
                    ?? '-';

                $pemateri = data_get($seminar, 'pemateri')
                    ?? data_get($seminar, 'narasumber')
                    ?? data_get($seminar, 'pembicara')
                    ?? '-';

                $waktu = data_get($seminar, 'waktu')
                    ?? data_get($seminar, 'jam')
                    ?? '-';

                $lokasi = data_get($seminar, 'lokasi')
                    ?? data_get($seminar, 'tempat')
                    ?? data_get($seminar, 'ruangan')
                    ?? '-';
              @endphp

              <article data-seminar-status="{{ $statusKey }}" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="seminar-card h-full bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-sm">
                  <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                    <span data-component-id="badge-status-{{ $statusKey }}" data-component-type="badge" data-component-variant="status" role="status" class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded-full {{ $badgeClass }}">
                      <span class="font-label text-label-md" data-design-text-token="label-md">{{ $statusLabel }}</span>
                    </span>
                    <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums" data-design-text-token="mono-sm">{{ $tanggal }}</span>
                  </div>

                  <h3 class="font-headline text-title-lg text-light-primary" data-design-text-token="title-lg">
                    {{ $judul }}
                  </h3>

                  <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
                    {{ $deskripsi }}
                  </p>
                </div>

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm pt-gutter-md border-t border-light-outline-variant">
                  <div class="flex items-start gap-gutter-xs">
                    <span class="material-symbols-outlined text-title-md text-light-primary shrink-0" aria-hidden="true">person</span>
                    <div class="flex flex-col">
                      <dt class="font-label text-label-md text-light-on-surface-variant" data-design-text-token="label-md">Pemateri</dt>
                      <dd class="font-body text-body-md text-light-on-surface font-bold" data-design-text-token="body-md">{{ $pemateri }}</dd>
                    </div>
                  </div>
                  <div class="flex items-start gap-gutter-xs">
                    <span class="material-symbols-outlined text-title-md text-light-primary shrink-0" aria-hidden="true">schedule</span>
                    <div class="flex flex-col">
                      <dt class="font-label text-label-md text-light-on-surface-variant" data-design-text-token="label-md">Waktu</dt>
                      <dd class="font-body text-body-md text-light-on-surface tabular-nums" data-design-text-token="body-md">{{ $waktu }}</dd>
                    </div>
                  </div>
                  <div class="flex items-start gap-gutter-xs sm:col-span-2">
                    <span class="material-symbols-outlined text-title-md text-light-primary shrink-0" aria-hidden="true">location_on</span>
                    <div class="flex flex-col">
                      <dt class="font-label text-label-md text-light-on-surface-variant" data-design-text-token="label-md">Lokasi</dt>
                      <dd class="font-body text-body-md text-light-on-surface" data-design-text-token="body-md">{{ $lokasi }}</dd>
                    </div>
                  </div>
                </dl>
              </article>
            @empty
              <div class="col-span-full rounded border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg text-center font-body text-body-md text-light-on-surface-variant">
                Belum ada jadwal seminar yang dipublikasikan.
              </div>
            @endforelse
          </div>
        </div>
      </section>


            <!-- 5. Berita dan Pengumuman -->
      <section id="berita" class="bg-light-surface py-section-lg border-b border-light-outline-variant">
        @php
          $beritaCollection = collect($beritas ?? []);

          $pengumumanItems = $beritaCollection->filter(function ($item) {
              $kategori = strtolower((string) (
                  data_get($item, 'kategori')
                  ?? data_get($item, 'jenis')
                  ?? data_get($item, 'tipe')
                  ?? ''
              ));
              return str_contains($kategori, 'pengumuman')
                  || str_contains($kategori, 'edaran')
                  || str_contains($kategori, 'ketetapan');
          });

          $beritaUtamaItems = $beritaCollection->reject(function ($item) use ($pengumumanItems) {
              return $pengumumanItems->contains($item);
          });

          if ($pengumumanItems->isEmpty() && $beritaCollection->count() > 2) {
              $beritaUtamaItems = $beritaCollection->take(2);
              $pengumumanItems = $beritaCollection->slice(2);
          }
        @endphp

        <div class="max-w-7xl mx-auto px-page-margin lg:px-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
          <!-- Berita Terbaru (Kartu Artikel Editorial) -->
          <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md text-light-primary uppercase tracking-wider border-b border-gold-accent pb-gutter-xs self-start" data-design-text-token="label-md">
                Kabar Kampus
              </span>
              <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary" data-design-text-token="headline-lg">
                Berita Terbaru
              </h2>
            </div>

            <div class="grid grid-cols-1 gap-gutter-lg">
              @forelse ($beritaUtamaItems as $item)
                @php
                  $tanggal = data_get($item, 'tanggal')
                      ?? data_get($item, 'tanggal_publikasi')
                      ?? data_get($item, 'published_at')
                      ?? data_get($item, 'created_at')
                      ?? '';
                  $kategori = data_get($item, 'kategori')
                      ?? data_get($item, 'jenis')
                      ?? 'Berita';
                  $judul = data_get($item, 'judul')
                      ?? data_get($item, 'title')
                      ?? 'Berita Kampus';
                  $ringkasan = data_get($item, 'ringkasan')
                      ?? data_get($item, 'excerpt')
                      ?? data_get($item, 'isi')
                      ?? data_get($item, 'konten')
                      ?? '-';
                @endphp
                <a href="#berita" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" class="bg-light-surface-container-lowest border border-light-outline-variant border-t-2 border-t-light-primary rounded p-gutter-lg flex flex-col gap-gutter-sm hover:border-light-primary transition-colors duration-state-change ease-state-change">
                  <div class="flex items-center justify-between gap-gutter-sm">
                    <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums" data-design-text-token="mono-sm">
                      {{ is_object($tanggal) && method_exists($tanggal, 'format') ? strtoupper($tanggal->translatedFormat('d M Y')) : strtoupper((string) $tanggal) }}
                    </span>
                    <span class="px-gutter-sm py-gutter-xs rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-md" data-design-text-token="label-md">
                      {{ $kategori }}
                    </span>
                  </div>
                  <h3 class="font-headline text-title-lg text-light-primary" data-design-text-token="title-lg">
                    {{ $judul }}
                  </h3>
                  <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
                    {{ \Illuminate\Support\Str::limit(strip_tags((string) $ringkasan), 220) }}
                  </p>
                </a>
              @empty
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg text-center font-body text-body-md text-light-on-surface-variant">
                  Belum ada berita terbaru yang dipublikasikan.
                </div>
              @endforelse
            </div>
          </div>

          <!-- Pengumuman Resmi (Papan Pengumuman Institusi Berlatar Header Navy) -->
          <div class="lg:col-span-5 flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md text-light-primary uppercase tracking-wider border-b border-gold-accent pb-gutter-xs self-start" data-design-text-token="label-md">
                Papan Informasi
              </span>
              <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary" data-design-text-token="headline-lg">
                Pengumuman Resmi
              </h2>
            </div>

            <div class="bg-light-surface-container-low border border-light-outline-variant rounded overflow-hidden flex flex-col">
              <div class="bg-light-primary text-light-on-primary px-gutter-lg py-gutter-md border-b-2 border-gold-accent flex items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-title-lg text-gold-accent" aria-hidden="true">campaign</span>
                <span class="font-label text-label-lg uppercase tracking-wider" data-design-text-token="label-lg">Surat Edaran & Ketetapan</span>
              </div>

              <div class="p-gutter-lg flex flex-col gap-gutter-md">
                @forelse ($pengumumanItems as $pengumuman)
                  @php
                    $nomor = data_get($pengumuman, 'nomor_surat')
                        ?? data_get($pengumuman, 'nomor')
                        ?? '';
                    $tglPengumuman = data_get($pengumuman, 'tanggal')
                        ?? data_get($pengumuman, 'created_at')
                        ?? '';
                    $judulPengumuman = data_get($pengumuman, 'judul')
                        ?? data_get($pengumuman, 'title')
                        ?? 'Pengumuman Resmi';
                    $isiPengumuman = data_get($pengumuman, 'ringkasan')
                        ?? data_get($pengumuman, 'isi')
                        ?? data_get($pengumuman, 'konten')
                        ?? '-';
                    $metaLabel = trim(implode(' • ', array_filter([
                        $nomor ? strtoupper((string) $nomor) : null,
                        $tglPengumuman ? (is_object($tglPengumuman) && method_exists($tglPengumuman, 'format') ? strtoupper($tglPengumuman->translatedFormat('d M Y')) : strtoupper((string) $tglPengumuman)) : null,
                    ])));
                  @endphp
                  <article class="pl-gutter-md border-l-2 border-gold-accent {{ ! $loop->last ? 'pb-gutter-md border-b border-light-outline-variant' : '' }} flex flex-col gap-gutter-xs">
                    @if ($metaLabel !== '')
                      <span class="font-mono text-mono-sm text-light-primary tabular-nums" data-design-text-token="mono-sm">{{ $metaLabel }}</span>
                    @endif
                    <h3 class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">
                      {{ $judulPengumuman }}
                    </h3>
                    <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                      {{ \Illuminate\Support\Str::limit(strip_tags((string) $isiPengumuman), 180) }}
                    </p>
                  </article>
                @empty
                  <p class="font-body text-body-md text-light-on-surface-variant text-center">
                    Belum ada pengumuman resmi.
                  </p>
                @endforelse
              </div>
            </div>
          </div>
        </div>
      </section>


            <!-- 6. Fasilitas Kampus -->
      <section id="fasilitas" class="bg-light-surface-container-low py-section-lg border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin lg:px-gutter-xl flex flex-col gap-gutter-xl">
          <div class="flex flex-col gap-gutter-xs max-w-2xl">
            <span class="font-label text-label-md text-light-primary uppercase tracking-wider border-b border-gold-accent pb-gutter-xs self-start" data-design-text-token="label-md">
              Sarana & Prasarana
            </span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-primary" data-design-text-token="headline-lg">
              Fasilitas Kampus Pascasarjana
            </h2>
            <p class="font-body text-body-lg text-light-on-surface-variant text-pretty" data-design-text-token="body-lg">
              Lingkungan belajar dan laboratorium terapan yang dirancang untuk mendukung riset mendalam dan diskusi akademik berkualitas.
            </p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
            @forelse ($fasilitas ?? collect() as $item)
              @php
                $nama = data_get($item, 'nama')
                    ?? data_get($item, 'judul')
                    ?? data_get($item, 'nama_fasilitas')
                    ?? 'Fasilitas Kampus';

                $deskripsi = data_get($item, 'deskripsi')
                    ?? data_get($item, 'keterangan')
                    ?? data_get($item, 'uraian')
                    ?? '-';

                $gambarRaw = data_get($item, 'gambar')
                    ?? data_get($item, 'foto')
                    ?? data_get($item, 'image')
                    ?? data_get($item, 'thumbnail')
                    ?? '';

                $gambarStr = trim((string) $gambarRaw);
                if ($gambarStr === '') {
                    $gambarUrl = asset('facility_lab.jpg');
                } elseif (\Illuminate\Support\Str::startsWith($gambarStr, ['http://', 'https://'])) {
                    $gambarUrl = $gambarStr;
                } elseif (\Illuminate\Support\Str::startsWith($gambarStr, 'storage/')) {
                    $gambarUrl = asset($gambarStr);
                } elseif (file_exists(public_path($gambarStr))) {
                    $gambarUrl = asset($gambarStr);
                } else {
                    $gambarUrl = asset('storage/' . ltrim($gambarStr, '/'));
                }
              @endphp

              <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded overflow-hidden flex flex-col">
                <img src="{{ $gambarUrl }}" alt="{{ $nama }}" class="w-full h-52 object-cover" loading="lazy">
                <div class="p-gutter-lg flex flex-col gap-gutter-xs flex-1">
                  <h3 class="font-headline text-title-lg text-light-primary" data-design-text-token="title-lg">{{ $nama }}</h3>
                  <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
                    {{ $deskripsi }}
                  </p>
                </div>
              </article>
            @empty
              <div class="col-span-full bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg text-center font-body text-body-md text-light-on-surface-variant">
                Belum ada data fasilitas kampus yang dipublikasikan.
              </div>
            @endforelse
          </div>
        </div>
      </section>

    </main>

    <!-- 7. Kontak & Footer -->
    <footer id="kontak" class="bg-light-primary text-light-on-primary border-t-2 border-gold-accent">
      <div class="max-w-7xl mx-auto px-page-margin lg:px-gutter-xl py-section-sm grid grid-cols-1 md:grid-cols-12 gap-gutter-lg items-start">
        <!-- Identitas Institusi -->
        <div class="md:col-span-5 flex flex-col gap-gutter-sm">
          <div class="flex items-center gap-gutter-sm">
            <div class="w-9 h-9 shrink-0 rounded-sm bg-light-primary-container border border-gold-accent flex items-center justify-center" aria-hidden="true">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2L3 7V12C3 17.55 6.84 22.74 12 24C17.16 22.74 21 17.55 21 12V7L12 2Z" stroke="#C59B27" stroke-width="1.5"></path>
              </svg>
            </div>
            <div class="flex flex-col">
              <span class="font-headline text-title-md text-light-on-primary" data-design-text-token="title-md">Sekolah Pascasarjana</span>
              <span class="font-body text-label-md text-light-on-primary-container" data-design-text-token="label-md">Politeknik Negeri Banjarmasin</span>
            </div>
          </div>
          <p class="font-body text-body-md text-light-on-primary-container max-w-md text-pretty" data-design-text-token="body-md">
            Jl. Brigjen H. Hasan Basry, Komplek Unlam, Kayutangi, Banjarmasin 70123, Kalimantan Selatan.
          </p>
        </div>

        <!-- Kontak Resmi -->
        <div class="md:col-span-4 flex flex-col gap-gutter-sm">
          <h3 class="font-headline text-title-md text-light-on-primary border-b border-gold-accent pb-gutter-xs self-start" data-design-text-token="title-md">
            Kontak Sekretariat
          </h3>
          <ul class="flex flex-col gap-gutter-xs font-body text-body-md text-light-on-primary-container">
            <li class="flex items-center gap-gutter-xs">
              <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">call</span>
              <span class="tabular-nums" data-design-text-token="body-md">(0511) 3305052 / 3308245</span>
            </li>
            <li class="flex items-center gap-gutter-xs">
              <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">mail</span>
              <span data-design-text-token="body-md">pascasarjana@poliban.ac.id</span>
            </li>
            <li class="flex items-center gap-gutter-xs">
              <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">schedule</span>
              <span class="tabular-nums" data-design-text-token="body-md">Senin – Jumat, 08.00 – 16.00 WITA</span>
            </li>
          </ul>
        </div>

        <!-- Tautan Cepat Ringkas -->
        <div class="md:col-span-3 flex flex-col gap-gutter-sm">
          <h3 class="font-headline text-title-md text-light-on-primary border-b border-gold-accent pb-gutter-xs self-start" data-design-text-token="title-md">
            Navigasi Portal
          </h3>
          <ul class="grid grid-cols-2 md:grid-cols-1 gap-x-gutter-md gap-y-gutter-xs font-body text-body-md text-light-on-primary-container">
            <li><a href="#visi-misi" class="hover:text-light-on-primary hover:underline" data-design-text-token="body-md">Visi &amp; Misi</a></li>
            <li><a href="#program-studi" class="hover:text-light-on-primary hover:underline" data-design-text-token="body-md">Program Studi</a></li>
            <li><a href="#jadwal-seminar" class="hover:text-light-on-primary hover:underline" data-design-text-token="body-md">Jadwal Seminar</a></li>
            <li><a href="#berita" class="hover:text-light-on-primary hover:underline" data-design-text-token="body-md">Berita &amp; Pengumuman</a></li>
            <li><a href="#fasilitas" class="hover:text-light-on-primary hover:underline" data-design-text-token="body-md">Fasilitas Kampus</a></li>
          </ul>
        </div>
      </div>

      <div class="bg-light-primary-container border-t border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin lg:px-gutter-xl py-gutter-sm flex flex-col sm:flex-row items-center justify-between gap-gutter-xs">
          <span class="font-body text-label-md text-light-on-primary-container text-center sm:text-left" data-design-text-token="label-md">
            © 2026 Sekolah Pascasarjana Politeknik Negeri Banjarmasin.
          </span>
          <span class="font-mono text-mono-sm text-light-on-primary-container" data-design-text-token="mono-sm">
            POLIBAN • KALIMANTAN SELATAN
          </span>
        </div>
      </div>
  </div>

  <script>
    (function () {
      // Mobile menu drawer toggle (360px & <1024px)
      const menuBtn = document.getElementById('mobile-menu-toggle');
      const menuDrawer = document.getElementById('mobile-nav-drawer');
      const menuIcon = document.getElementById('mobile-menu-icon');

      if (menuBtn && menuDrawer && menuIcon) {
        menuBtn.addEventListener('click', function () {
          const isOpen = menuBtn.getAttribute('aria-expanded') === 'true';
          menuBtn.setAttribute('aria-expanded', String(!isOpen));
          menuDrawer.hidden = isOpen;
          menuIcon.textContent = isOpen ? 'menu' : 'close';
        });

        menuDrawer.querySelectorAll('.mobile-nav-link').forEach(function (link) {
          link.addEventListener('click', function () {
            menuBtn.setAttribute('aria-expanded', 'false');
            menuDrawer.hidden = true;
            menuIcon.textContent = 'menu';
          });
        });
      }

      // Program Studi S2/S3 filter tabs
      const prodiTabs = document.querySelectorAll('.prodi-tab');
      const prodiCards = document.querySelectorAll('.prodi-card');

      prodiTabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
          const filter = tab.getAttribute('data-prodi-filter');
          prodiTabs.forEach(function (t) {
            const active = t === tab;
            t.setAttribute('aria-selected', String(active));
            t.classList.toggle('border-gold-accent', active);
            t.classList.toggle('border-transparent', !active);
            t.classList.toggle('text-light-primary', active);
            t.classList.toggle('bg-light-surface-container-low', active);
            t.classList.toggle('text-light-on-surface-variant', !active);
          });

          prodiCards.forEach(function (card) {
            const level = card.getAttribute('data-prodi-level');
            card.hidden = filter !== 'all' && level !== filter;
          });
        });
      });

      // Jadwal Seminar status filter tabs
      const seminarTabs = document.querySelectorAll('.seminar-tab');
      const seminarCards = document.querySelectorAll('.seminar-card');

      seminarTabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
          const filter = tab.getAttribute('data-seminar-filter');
          seminarTabs.forEach(function (t) {
            const active = t === tab;
            t.setAttribute('aria-selected', String(active));
            t.classList.toggle('border-gold-accent', active);
            t.classList.toggle('border-transparent', !active);
            t.classList.toggle('text-light-primary', active);
            t.classList.toggle('bg-light-surface-container-lowest', active);
            t.classList.toggle('text-light-on-surface-variant', !active);
          });

          seminarCards.forEach(function (card) {
            const status = card.getAttribute('data-seminar-status');
            card.hidden = filter !== 'all' && status !== filter;
          });
        });
      });
    })();
  </script>


</body></html>