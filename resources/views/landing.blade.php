<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#FFFBEB">
    <title>TwoGo: Rencana Perjalanan Berdua</title>

    <!-- Fonts (per README Design System: Space Grotesk + Plus Jakarta Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        html, body {
            overflow-x: hidden;
            width: 100%;
            position: relative;
        }

        body {
            background-color: #FFFBEB;
            color: #1A1A2E;
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        }

        h1, h2, h3, h4, .font-heading {
            font-family: 'Space Grotesk', ui-sans-serif, system-ui, sans-serif;
        }

        /* Pointer cursor & accessible focus base layer (R-32, R-39) */
        a[href],
        button,
        summary,
        select,
        [role="button"],
        [role="tab"] {
            cursor: pointer;
        }

        :disabled,
        [aria-disabled="true"] {
            cursor: not-allowed;
        }

        a:focus-visible,
        button:focus-visible,
        [role="tab"]:focus-visible,
        [tabindex]:focus-visible {
            outline: 3px solid #7B2FF7;
            outline-offset: 3px;
        }

        .skip-link {
            position: absolute;
            top: -100px;
            left: 1rem;
            z-index: 100;
            background-color: #FFE156;
            color: #1A1A2E;
            border: 3px solid #1A1A2E;
            box-shadow: 4px 4px 0px #1A1A2E;
            border-radius: 12px;
            padding: 0.75rem 1.25rem;
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 800;
            font-size: 0.875rem;
        }

        .skip-link:focus {
            top: 1rem;
        }

        /* Marquee Ticker */
        @keyframes marquee {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }

        .animate-marquee {
            display: inline-flex;
            white-space: nowrap;
            will-change: transform;
            animation: marquee 28s linear infinite;
        }

        .animate-marquee.is-paused,
        .animate-marquee:hover {
            animation-play-state: paused;
        }

        .scrollbar-none::-webkit-scrollbar {
            display: none;
        }

        .scrollbar-none {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }
            .animate-marquee {
                animation: none;
            }
            *, *::before, *::after {
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body class="bg-[#FFFBEB] text-[#1A1A2E] antialiased selection:bg-[#FFE156] selection:text-[#1A1A2E]">
    <a href="#main-content" class="skip-link">Langsung ke konten utama</a>

    @php
        // Enforce WCAG AA text colors on dynamic CMS backgrounds (R-25)
        $contrastText = static function (?string $bgColor, string $fallback = '#1A1A2E'): string {
            $hex = strtoupper(trim((string) $bgColor));
            $darkTextBgs = ['#FFE156', '#FF6B9D', '#00D4AA', '#FFFBEB', '#FFFFFF', '#FFF3C4', '#FFD1E3', '#B2F5E4'];
            $lightTextBgs = ['#7B2FF7', '#4361EE', '#1A1A2E'];
            if (in_array($hex, $darkTextBgs, true)) {
                return '#1A1A2E';
            }
            if (in_array($hex, $lightTextBgs, true)) {
                return '#FFFFFF';
            }
            return $fallback;
        };

        // Strip unverified #1 claims & decorative emojis from legacy CMS defaults while keeping custom edits intact
        $stripEmojis = static function (string $value): string {
            return trim(preg_replace('/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}\x{FE0F}]/u', '', $value));
        };

        $heroTitleRaw = $settings['hero_title'] ?? 'Rencana Seru, Bareng-Bareng.';
        $heroTitle = $stripEmojis($heroTitleRaw) ?: 'Rencana Seru, Bareng-Bareng.';

        $heroSubtitle = $settings['hero_subtitle']
            ?? 'Susun itinerary harian per sesi Pagi, Siang, dan Malam khusus untuk dua orang. Catat pengeluaran bersama, voting destinasi wishlist, dan simpan kenangan dalam satu tempat.';

        $primaryCtaRaw = $settings['hero_btn_primary'] ?? 'Buat Trip Berdua';
        $primaryCtaClean = $stripEmojis($primaryCtaRaw);
        if ($primaryCtaClean === '' || strcasecmp($primaryCtaClean, 'Mulai Sekarang') === 0) {
            $primaryCtaClean = 'Buat Trip Berdua';
        }

        $secondaryCtaRaw = $settings['hero_btn_secondary'] ?? 'Masuk ke Akun';
        $secondaryCtaClean = $stripEmojis($secondaryCtaRaw) ?: 'Masuk ke Akun';

        $heroRatingBadge = $stripEmojis($settings['hero_card_rating'] ?? '4.9 ★ Rating');
        if ($heroRatingBadge === '4.9 Rating') {
            $heroRatingBadge = '4.9 ★ Rating';
        }

        $heroFloatingBadge = $stripEmojis($settings['hero_card_floating_badge'] ?? '50+ Destinasi Impian') ?: '50+ Destinasi Impian';
        $heroTripTitle = $stripEmojis($settings['hero_card_trip_title'] ?? 'Trip Bali 4H3N') ?: 'Trip Bali 4H3N';
        $heroTripMembers = $settings['hero_card_trip_members'] ?? '2 Anggota • Sesi Pagi, Siang, Malam';
        if (str_contains($heroTripMembers, 'Arya & Yohanes')) {
            $heroTripMembers = '2 Anggota • Sesi Pagi, Siang, Malam';
        }
        $heroTripBadge = $stripEmojis($settings['hero_card_trip_badge'] ?? 'Contoh Tampilan') ?: 'Contoh Tampilan';

        $footerTagline = $settings['footer_tagline']
            ?? 'Aplikasi perencanaan itinerary, split budget, wishlist, dan dokumentasi perjalanan khusus untuk dua orang.';
        if (str_contains($footerTagline, '#1')) {
            $footerTagline = 'Aplikasi perencanaan itinerary, split budget, wishlist, dan dokumentasi perjalanan khusus untuk dua orang.';
        }

        $ctaTitle = $stripEmojis($settings['cta_title'] ?? 'Siap Rencanakan Trip Berdua Berikutnya?') ?: 'Siap Rencanakan Trip Berdua Berikutnya?';
        $ctaSubtitle = $settings['cta_subtitle'] ?? 'Buat itinerary perdana dengan partner atau bestie tanpa ribet hitung manual.';
        $ctaBtnRaw = $settings['cta_btn'] ?? 'Susun Itinerary Gratis';
        $ctaBtnClean = $stripEmojis($ctaBtnRaw);
        if ($ctaBtnClean === '' || strcasecmp($ctaBtnClean, 'Buat Trip Sekarang') === 0) {
            $ctaBtnClean = 'Susun Itinerary Gratis';
        }
    @endphp

    <!-- Header & Navigasi -->
    <header class="sticky top-0 w-full z-40">
        <nav aria-label="Navigasi utama" class="w-full bg-[#FFFBEB] border-b-[3px] border-[#1A1A2E]">
            <div class="max-w-6xl mx-auto px-4 md:px-8 py-2.5 md:py-3 flex items-center justify-between gap-3">
                <a href="{{ route('landing') }}" class="min-h-[44px] inline-flex items-center font-heading font-extrabold text-2xl md:text-3xl tracking-tight text-[#1A1A2E] rounded-lg px-1">
                    TwoGo<span class="text-[#FF6B9D] text-3xl md:text-4xl leading-none" aria-hidden="true">.</span>
                </a>

                <div class="flex items-center gap-2.5 md:gap-3">
                    <a href="{{ route('login') }}" class="min-h-[44px] px-4 md:px-5 py-2 bg-white hover:bg-[#FFF3C4] border-[3px] border-[#1A1A2E] shadow-[3px_3px_0px_#1A1A2E] active:translate-y-[2px] active:shadow-none rounded-xl font-heading font-extrabold text-xs md:text-sm text-[#1A1A2E] inline-flex items-center justify-center transition-all">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="min-h-[44px] px-4 md:px-5 py-2 bg-[#FFE156] hover:bg-[#ffd829] border-[3px] border-[#1A1A2E] shadow-[3px_3px_0px_#1A1A2E] active:translate-y-[2px] active:shadow-none rounded-xl font-heading font-extrabold text-xs md:text-sm text-[#1A1A2E] inline-flex items-center justify-center transition-all">
                        Daftar
                    </a>
                </div>
            </div>
        </nav>

        <!-- Sub-Navbar Publik -->
        <x-sub-navbar />
    </header>

    <main id="main-content" tabindex="-1">
        <!-- SECTION 1: HERO -->
        <section class="py-10 sm:py-14 md:py-20 border-b-[3px] border-[#1A1A2E] bg-[#FFFBEB]">
            <div class="max-w-6xl mx-auto px-4 md:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">

                    <!-- Left Editorial Copy -->
                    <div class="lg:col-span-7 space-y-6 text-left">
                        <h1 class="font-heading font-extrabold text-3xl sm:text-4xl md:text-5xl lg:text-6xl text-[#1A1A2E] leading-[1.08] tracking-tight">
                            {{ $heroTitle }}
                        </h1>

                        <p class="font-semibold text-base md:text-lg text-[#334155] max-w-xl leading-relaxed">
                            {{ $heroSubtitle }}
                        </p>

                        <div class="pt-1 flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5 sm:gap-4">
                            <a href="{{ route('register') }}" class="min-h-[48px] px-7 py-3.5 bg-[#FFE156] hover:bg-[#ffd829] border-[3px] border-[#1A1A2E] shadow-[4px_4px_0px_#1A1A2E] active:translate-y-[2px] active:shadow-none rounded-xl font-heading font-extrabold text-base text-[#1A1A2E] inline-flex items-center justify-center transition-all">
                                {{ $primaryCtaClean }}
                            </a>
                            <a href="{{ route('login') }}" class="min-h-[48px] px-7 py-3.5 bg-white hover:bg-[#FFF3C4] border-[3px] border-[#1A1A2E] shadow-[4px_4px_0px_#1A1A2E] active:translate-y-[2px] active:shadow-none rounded-xl font-heading font-extrabold text-base text-[#1A1A2E] inline-flex items-center justify-center transition-all">
                                {{ $secondaryCtaClean }}
                            </a>
                        </div>

                        <!-- Ringkasan Spesifikasi Produk (berdasarkan README.md) -->
                        <dl class="pt-2 grid grid-cols-1 sm:grid-cols-3 gap-3 border-t-[3px] border-[#1A1A2E]">
                            <div class="pt-3">
                                <dt class="text-xs font-extrabold uppercase tracking-wide text-[#475569]">Kapasitas Trip</dt>
                                <dd class="font-heading font-extrabold text-sm text-[#1A1A2E] mt-0.5">Maks. 2 Orang via Kode 6 Digit</dd>
                            </div>
                            <div class="pt-3">
                                <dt class="text-xs font-extrabold uppercase tracking-wide text-[#475569]">Format Jadwal</dt>
                                <dd class="font-heading font-extrabold text-sm text-[#1A1A2E] mt-0.5">Sesi Pagi, Siang, Malam</dd>
                            </div>
                            <div class="pt-3">
                                <dt class="text-xs font-extrabold uppercase tracking-wide text-[#475569]">Pembagian Biaya</dt>
                                <dd class="font-heading font-extrabold text-sm text-[#1A1A2E] mt-0.5">Auto-Settlement Split Equal</dd>
                            </div>
                        </dl>
                    </div>

                    <!-- Right Visual Card (1-layer Neo-Brutalist container, no nested boxes) -->
                    <div class="lg:col-span-5">
                        <div class="bg-white border-[3px] border-[#1A1A2E] shadow-[6px_6px_0px_#1A1A2E] rounded-xl overflow-hidden">
                            <div class="relative aspect-[16/10] bg-[#B2F5E4] border-b-[3px] border-[#1A1A2E]">
                                <img
                                    src="{{ asset($settings['hero_card_image'] ?? 'assets/images/img1.webp') }}"
                                    alt="Ilustrasi pantai tropis untuk pratinjau perjalanan TwoGo"
                                    width="1767"
                                    height="890"
                                    fetchpriority="high"
                                    decoding="async"
                                    class="w-full h-full object-cover"
                                >
                                <div class="absolute top-3 right-3 px-3 py-1 bg-[#FFE156] text-[#1A1A2E] border-[2px] border-[#1A1A2E] rounded-lg font-heading font-extrabold text-xs shadow-[2px_2px_0px_#1A1A2E]">
                                    {{ $heroRatingBadge }}
                                </div>
                            </div>

                            <div class="p-4 sm:p-5 space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="px-2.5 py-1 bg-[#00D4AA] text-[#1A1A2E] border-[2px] border-[#1A1A2E] rounded-lg font-heading font-extrabold text-xs">
                                        {{ $heroTripBadge }}
                                    </span>
                                    <span class="text-xs font-extrabold text-[#475569]">
                                        {{ $heroFloatingBadge }}
                                    </span>
                                </div>

                                <div>
                                    <div class="font-heading font-extrabold text-lg text-[#1A1A2E]">{{ $heroTripTitle }}</div>
                                    <div class="text-xs font-bold text-[#475569]">{{ $heroTripMembers }}</div>
                                </div>

                                <div class="grid grid-cols-3 gap-2 pt-2 border-t-[2px] border-[#1A1A2E] text-center">
                                    <div class="p-2 bg-[#FFFBEB] border-[2px] border-[#1A1A2E] rounded-lg">
                                        <div class="text-[11px] font-extrabold text-[#475569]">Pagi</div>
                                        <div class="text-xs font-heading font-extrabold text-[#1A1A2E]">Sanur</div>
                                    </div>
                                    <div class="p-2 bg-[#FFF3C4] border-[2px] border-[#1A1A2E] rounded-lg">
                                        <div class="text-[11px] font-extrabold text-[#475569]">Siang</div>
                                        <div class="text-xs font-heading font-extrabold text-[#1A1A2E]">Ubud</div>
                                    </div>
                                    <div class="p-2 bg-[#FFD1E3] border-[2px] border-[#1A1A2E] rounded-lg">
                                        <div class="text-[11px] font-extrabold text-[#475569]">Malam</div>
                                        <div class="text-xs font-heading font-extrabold text-[#1A1A2E]">Jimbaran</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- SECTION 2: MARQUEE DESTINASI (dengan tombol Pause/Play untuk aksesibilitas > 5s) -->
        <section aria-label="Daftar destinasi perjalanan" class="border-b-[3px] border-[#1A1A2E] bg-[#FFE156]">
            <div class="max-w-6xl mx-auto px-4 md:px-8 flex items-center gap-3 py-2">
                <button
                    type="button"
                    id="marqueeToggleBtn"
                    aria-pressed="false"
                    aria-label="Jeda animasi daftar destinasi"
                    class="min-w-[44px] min-h-[44px] px-3 bg-white hover:bg-[#FFFBEB] text-[#1A1A2E] border-[3px] border-[#1A1A2E] shadow-[2px_2px_0px_#1A1A2E] active:translate-y-[1px] active:shadow-none rounded-lg font-heading font-extrabold text-xs shrink-0 inline-flex items-center justify-center transition-all"
                >
                    Jeda
                </button>
                <div class="overflow-hidden flex-1 py-1">
                    @php
                        $marqueeText = $settings['marquee_destinations'] ?? 'BALI • JOGJA • LOMBOK • RAJA AMPAT • BANDUNG • LABUAN BAJO • MALANG • SURABAYA • UBUD • FLORES';
                    @endphp
                    <div id="marqueeTrack" class="animate-marquee font-heading font-extrabold text-sm sm:text-base text-[#1A1A2E] tracking-wider uppercase">
                        <span class="mx-6">{{ $marqueeText }} •</span>
                        <span class="mx-6" aria-hidden="true">{{ $marqueeText }} •</span>
                        <span class="mx-6" aria-hidden="true">{{ $marqueeText }} •</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 3: 5 FITUR UTAMA (Asymmetric composition sesuai README.md) -->
        <section class="py-14 md:py-20 border-b-[3px] border-[#1A1A2E] bg-[#FFFBEB]">
            <div class="max-w-6xl mx-auto px-4 md:px-8 space-y-10">

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end">
                    <div class="lg:col-span-7 space-y-2">
                        <h2 class="font-heading font-extrabold text-2xl sm:text-3xl md:text-4xl text-[#1A1A2E]">
                            Lima Fitur Utama untuk Liburan Berdua
                        </h2>
                        <p class="font-semibold text-[#475569] text-sm md:text-base max-w-2xl">
                            Setiap modul dirancang untuk dua orang (pasangan atau bestie) agar jadwal santai, pembagian biaya, voting tempat, dan kenangan trip tetap sinkron.
                        </p>
                    </div>
                    <div class="lg:col-span-5 lg:text-right">
                        <a href="{{ route('register') }}" class="min-h-[44px] px-5 py-2.5 bg-white hover:bg-[#FFE156] border-[3px] border-[#1A1A2E] shadow-[3px_3px_0px_#1A1A2E] rounded-xl font-heading font-extrabold text-sm text-[#1A1A2E] inline-flex items-center justify-center transition-all">
                            Coba Buat Trip Pertama
                        </a>
                    </div>
                </div>

                @php
                    $defaultFeatures = collect([
                        (object) [
                            'title' => 'Timeline Fleksibel (Pagi, Siang, Malam)',
                            'description' => 'Atur jadwal per hari tanpa terpaku jam kaku: bagi aktivitas ke sesi Pagi, Siang, dan Malam, lengkapi checklist selesai, estimasi biaya, kategori kegiatan, dan tautan Google Maps.',
                            'bg_color' => '#00D4AA',
                        ],
                        (object) [
                            'title' => 'Budget Tracker & Auto-Settlement',
                            'description' => 'Catat pengeluaran per kategori (Akomodasi, Transportasi, Kuliner), pantau total budget vs terpakai, dan hitung otomatis siapa bayar ke siapa dengan pembagian rata.',
                            'bg_color' => '#FFE156',
                        ],
                        (object) [
                            'title' => 'Wishlist & Voting Destinasi',
                            'description' => 'Kumpulkan ide wisata atau cafe sebelum fix ke itinerary. Beri prioritas Wajib Banget, Pengen, atau Kalau Sempat lalu lakukan voting berdua.',
                            'bg_color' => '#FF6B9D',
                        ],
                        (object) [
                            'title' => 'Dokumentasi & Kenangan',
                            'description' => 'Unggah foto perjalanan dan tulis catatan atau jurnal mini harian dalam galeri yang tersimpan rapi per trip.',
                            'bg_color' => '#7B2FF7',
                        ],
                        (object) [
                            'title' => 'Pertemanan & Kode Invite 6 Digit',
                            'description' => 'Cari teman sesama pengguna dan undang partner pakai kode invite 6 digit. Tiap trip dibatasi maksimal 2 orang sesuai konsep TwoGo.',
                            'bg_color' => '#FFFFFF',
                        ],
                    ]);

                    $displayFeatures = $features->isNotEmpty() ? $features : $defaultFeatures;
                    // Pastikan fitur ke-5 (Pertemanan & Kode Invite) tetap hadir bila DB lama hanya menyimpan 4 fitur
                    if ($features->isNotEmpty() && $features->count() < 5 && !$features->contains(fn ($item) => str_contains(strtolower($item->title), 'invite'))) {
                        $displayFeatures = $displayFeatures->concat([$defaultFeatures->last()]);
                    }
                    $leadFeature = $displayFeatures->first();
                    $restFeatures = $displayFeatures->slice(1);
                @endphp

                @if($leadFeature)
                    @php
                        $leadBg = $leadFeature->bg_color ?? '#00D4AA';
                        $leadText = $contrastText($leadBg);
                    @endphp
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                        <!-- Lead Feature (hierarki utama: Timeline Pagi, Siang, Malam) -->
                        <article class="lg:col-span-5 p-6 md:p-7 border-[3px] border-[#1A1A2E] shadow-[6px_6px_0px_#1A1A2E] rounded-xl flex flex-col justify-between gap-6" style="background-color: {{ $leadBg }}; color: {{ $leadText }};">
                            <div class="space-y-4">
                                <div class="inline-flex items-center gap-2 px-3 py-1 bg-white text-[#1A1A2E] border-[2px] border-[#1A1A2E] rounded-lg font-heading font-extrabold text-xs">
                                    <span>Modul Inti</span>
                                </div>
                                <h3 class="font-heading font-extrabold text-2xl md:text-3xl leading-tight">
                                    {{ $stripEmojis($leadFeature->title) }}
                                </h3>
                                <p class="font-semibold text-sm md:text-base leading-relaxed">
                                    {{ $stripEmojis($leadFeature->description) }}
                                </p>
                            </div>
                            <div class="pt-4 border-t-[2px] border-[#1A1A2E] flex flex-wrap gap-2 text-xs font-extrabold">
                                <span class="px-2.5 py-1 bg-white text-[#1A1A2E] border-[2px] border-[#1A1A2E] rounded-lg">Sesi Pagi</span>
                                <span class="px-2.5 py-1 bg-white text-[#1A1A2E] border-[2px] border-[#1A1A2E] rounded-lg">Sesi Siang</span>
                                <span class="px-2.5 py-1 bg-white text-[#1A1A2E] border-[2px] border-[#1A1A2E] rounded-lg">Sesi Malam</span>
                            </div>
                        </article>

                        <!-- Supporting Features -->
                        <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-6">
                            @foreach($restFeatures as $f)
                                @php
                                    $fBg = $f->bg_color ?? '#FFFFFF';
                                    $fText = $contrastText($fBg);
                                @endphp
                                <article class="p-5 md:p-6 border-[3px] border-[#1A1A2E] shadow-[5px_5px_0px_#1A1A2E] rounded-xl space-y-3" style="background-color: {{ $fBg }}; color: {{ $fText }};">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-heading font-extrabold text-xs px-2.5 py-1 bg-white text-[#1A1A2E] border-[2px] border-[#1A1A2E] rounded-lg">
                                            0{{ $loop->iteration + 1 }}
                                        </span>
                                    </div>
                                    <h3 class="font-heading font-extrabold text-xl leading-snug">{{ $stripEmojis($f->title) }}</h3>
                                    <p class="font-semibold text-xs md:text-sm leading-relaxed">
                                        {{ $stripEmojis($f->description) }}
                                    </p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </section>

        <!-- SECTION 4: CARA KERJA & PRATINJAU INTERAKTIF -->
        <section class="py-14 md:py-20 border-b-[3px] border-[#1A1A2E] bg-white">
            <div class="max-w-6xl mx-auto px-4 md:px-8 space-y-14">

                <div class="max-w-2xl space-y-2">
                    <h2 class="font-heading font-extrabold text-2xl sm:text-3xl md:text-4xl text-[#1A1A2E]">
                        Pratinjau Alur Kerja TwoGo
                    </h2>
                    <p class="font-semibold text-[#475569] text-sm md:text-base">
                        Coba ganti sesi di bawah untuk melihat bagaimana itinerary santai dan auto-settlement bekerja pada sebuah trip berdua.
                    </p>
                </div>

                @php
                    $defaultShowcases = collect([
                        (object) [
                            'section_badge' => 'Itinerary Builder',
                            'title'         => 'Timeline Sesi Pagi, Siang, Malam yang Fleksibel',
                            'description'   => 'Susun rencana kegiatan harian tanpa jadwal kaku per menit. Setiap aktivitas mencatat estimasi biaya, kategori kegiatan, checklist selesai, dan tautan Google Maps.',
                            'bullet_points' => [
                                'Jadwal santai terbagi ke sesi Pagi, Siang, dan Malam',
                                'Checklist aktivitas selesai dilengkapi estimasi biaya',
                                'Tautan Google Maps tersedia di tiap item kegiatan',
                            ],
                            'badge_color'   => '#7B2FF7',
                            'mockup_type'   => 'itinerary',
                        ],
                        (object) [
                            'section_badge' => 'Budget & Settlement',
                            'title'         => 'Auto-Settlement & Pantau Anggaran Berdua',
                            'description'   => 'Catat pengeluaran per kategori dan lihat ringkasan total budget vs terpakai. TwoGo menghitung otomatis siapa bayar ke siapa dengan pembagian rata.',
                            'bullet_points' => [
                                'Pencatatan pengeluaran per kategori (Akomodasi, Kuliner, Transportasi)',
                                'Ringkasan total budget dibanding dana yang sudah terpakai',
                                'Auto-Settlement otomatis menghitung siapa bayar ke siapa',
                            ],
                            'badge_color'   => '#00D4AA',
                            'mockup_type'   => 'budget',
                        ],
                    ]);
                    $displayShowcases = $showcases->isNotEmpty() ? $showcases : $defaultShowcases;
                @endphp

                <div class="space-y-16">
                    @foreach($displayShowcases as $index => $sc)
                        @php
                            $badgeBg = $sc->badge_color ?? '#7B2FF7';
                            $badgeText = $contrastText($badgeBg, '#FFFFFF');
                            $isEven = $index % 2 === 0;
                        @endphp

                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                            @if($isEven)
                                <!-- Editorial Left -->
                                <div class="lg:col-span-6 space-y-4">
                                    @if($sc->section_badge)
                                        <span class="inline-block px-3 py-1 border-[2px] border-[#1A1A2E] shadow-[2px_2px_0px_#1A1A2E] rounded-lg font-heading font-extrabold text-xs uppercase" style="background-color: {{ $badgeBg }}; color: {{ $badgeText }};">
                                            {{ $stripEmojis($sc->section_badge) }}
                                        </span>
                                    @endif
                                    <h3 class="font-heading font-extrabold text-2xl md:text-3xl text-[#1A1A2E] leading-tight">
                                        {{ $stripEmojis($sc->title) }}
                                    </h3>
                                    <p class="font-semibold text-[#475569] text-sm md:text-base leading-relaxed">
                                        {{ $stripEmojis($sc->description) }}
                                    </p>

                                    @if(is_array($sc->bullet_points))
                                        <ul class="space-y-2.5 text-xs md:text-sm font-bold text-[#1A1A2E] pt-1">
                                            @foreach($sc->bullet_points as $point)
                                                <li class="flex items-start gap-2.5">
                                                    <span class="w-5 h-5 mt-0.5 rounded-md bg-[#00D4AA] text-[#1A1A2E] border-[2px] border-[#1A1A2E] flex items-center justify-center shrink-0" aria-hidden="true">
                                                        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>
                                                    </span>
                                                    <span>{{ $stripEmojis($point) }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>

                                <!-- Interactive Session Timeline Preview Right (1-layer Neo-Brutalist card) -->
                                <div class="lg:col-span-6">
                                    <div class="bg-[#FFFBEB] border-[3px] border-[#1A1A2E] shadow-[6px_6px_0px_#1A1A2E] rounded-xl p-4 sm:p-6 space-y-4">
                                        <div class="flex flex-wrap items-center justify-between gap-2 border-b-[2px] border-[#1A1A2E] pb-3">
                                            <div>
                                                <div class="text-[11px] font-extrabold uppercase text-[#475569]">Contoh Tampilan</div>
                                                <div class="font-heading font-extrabold text-base text-[#1A1A2E]">Hari 1: Eksplor Seminyak</div>
                                            </div>
                                            <span class="px-2.5 py-1 bg-[#FFE156] text-[#1A1A2E] border-[2px] border-[#1A1A2E] rounded-lg font-extrabold text-xs">
                                                3 Sesi Aktif
                                            </span>
                                        </div>

                                        <!-- Interactive ARIA Tabs for Pagi / Siang / Malam (R-26, R-32) -->
                                        <div role="tablist" aria-label="Filter sesi itinerary" class="flex flex-wrap gap-2">
                                            <button type="button" role="tab" id="tab-all" aria-selected="true" aria-controls="panel-sessions" data-session-filter="all" class="session-tab min-h-[44px] px-4 py-2 bg-[#FFE156] text-[#1A1A2E] border-[2px] border-[#1A1A2E] shadow-[2px_2px_0px_#1A1A2E] rounded-lg font-heading font-extrabold text-xs transition-all">
                                                Semua
                                            </button>
                                            <button type="button" role="tab" id="tab-pagi" aria-selected="false" aria-controls="panel-sessions" tabindex="-1" data-session-filter="pagi" class="session-tab min-h-[44px] px-4 py-2 bg-white hover:bg-[#FFF3C4] text-[#1A1A2E] border-[2px] border-[#1A1A2E] rounded-lg font-heading font-extrabold text-xs transition-all">
                                                Pagi
                                            </button>
                                            <button type="button" role="tab" id="tab-siang" aria-selected="false" aria-controls="panel-sessions" tabindex="-1" data-session-filter="siang" class="session-tab min-h-[44px] px-4 py-2 bg-white hover:bg-[#FFF3C4] text-[#1A1A2E] border-[2px] border-[#1A1A2E] rounded-lg font-heading font-extrabold text-xs transition-all">
                                                Siang
                                            </button>
                                            <button type="button" role="tab" id="tab-malam" aria-selected="false" aria-controls="panel-sessions" tabindex="-1" data-session-filter="malam" class="session-tab min-h-[44px] px-4 py-2 bg-white hover:bg-[#FFF3C4] text-[#1A1A2E] border-[2px] border-[#1A1A2E] rounded-lg font-heading font-extrabold text-xs transition-all">
                                                Malam
                                            </button>
                                        </div>

                                        <div id="panel-sessions" role="tabpanel" aria-labelledby="tab-all" class="divide-y-[2px] divide-[#1A1A2E] bg-white border-[2px] border-[#1A1A2E] rounded-xl overflow-hidden">
                                            <div data-session="pagi" class="session-item p-3.5 flex items-center justify-between gap-3">
                                                <div class="flex items-center gap-3 min-w-0">
                                                    <span class="w-6 h-6 rounded-md bg-[#00D4AA] text-[#1A1A2E] border-[2px] border-[#1A1A2E] flex items-center justify-center shrink-0" aria-label="Selesai">
                                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 13l4 4L19 7"/></svg>
                                                    </span>
                                                    <div class="min-w-0">
                                                        <div class="font-bold text-xs md:text-sm text-[#1A1A2E] line-through">Sarapan Nasi Campur Bali</div>
                                                        <div class="text-xs font-bold text-[#475569]">Sesi Pagi • Kuliner • Link Google Maps</div>
                                                    </div>
                                                </div>
                                                <span class="font-extrabold text-xs text-[#047857] shrink-0">Selesai</span>
                                            </div>

                                            <div data-session="siang" class="session-item p-3.5 flex items-center justify-between gap-3">
                                                <div class="flex items-center gap-3 min-w-0">
                                                    <span class="w-6 h-6 rounded-md bg-[#FFFBEB] border-[2px] border-[#1A1A2E] shrink-0" aria-hidden="true"></span>
                                                    <div class="min-w-0">
                                                        <div class="font-bold text-xs md:text-sm text-[#1A1A2E]">Surfing Pantai Batu Bolong</div>
                                                        <div class="text-xs font-bold text-[#475569]">Sesi Siang • Wisata • Link Google Maps</div>
                                                    </div>
                                                </div>
                                                <span class="font-extrabold text-xs text-[#7B2FF7] shrink-0">Rp 150.000</span>
                                            </div>

                                            <div data-session="malam" class="session-item p-3.5 flex items-center justify-between gap-3">
                                                <div class="flex items-center gap-3 min-w-0">
                                                    <span class="w-6 h-6 rounded-md bg-[#FFFBEB] border-[2px] border-[#1A1A2E] shrink-0" aria-hidden="true"></span>
                                                    <div class="min-w-0">
                                                        <div class="font-bold text-xs md:text-sm text-[#1A1A2E]">Makan Malam Seafood Jimbaran</div>
                                                        <div class="text-xs font-bold text-[#475569]">Sesi Malam • Kuliner • Link Google Maps</div>
                                                    </div>
                                                </div>
                                                <span class="font-extrabold text-xs text-[#7B2FF7] shrink-0">Rp 250.000</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <!-- Budget & Auto-Settlement Preview Left -->
                                <div class="lg:col-span-6 order-2 lg:order-1">
                                    <div class="bg-[#FFFBEB] border-[3px] border-[#1A1A2E] shadow-[6px_6px_0px_#1A1A2E] rounded-xl p-4 sm:p-6 space-y-4">
                                        <div class="flex flex-wrap items-center justify-between gap-2 border-b-[2px] border-[#1A1A2E] pb-3">
                                            <div>
                                                <div class="text-[11px] font-extrabold uppercase text-[#475569]">Contoh Tampilan • Budget Terpakai</div>
                                                <div class="font-heading font-extrabold text-2xl text-[#7B2FF7]">Rp 1.700.000</div>
                                            </div>
                                            <span class="px-3 py-1 bg-[#00D4AA] text-[#1A1A2E] border-[2px] border-[#1A1A2E] rounded-lg font-extrabold text-xs">
                                                Split Equal
                                            </span>
                                        </div>

                                        <div class="p-3.5 bg-[#FFE156] text-[#1A1A2E] border-[2px] border-[#1A1A2E] rounded-xl space-y-1">
                                            <div class="text-xs font-heading font-extrabold uppercase">Ringkasan Auto-Settlement</div>
                                            <div class="text-xs sm:text-sm font-bold">
                                                Partner B perlu transfer ke Partner A sebesar <span class="underline font-extrabold">Rp 350.000</span>
                                            </div>
                                        </div>

                                        <div class="divide-y-[2px] divide-[#1A1A2E] bg-white border-[2px] border-[#1A1A2E] rounded-xl overflow-hidden text-xs font-bold">
                                            <div class="p-3.5 flex items-center justify-between gap-3">
                                                <span>Akomodasi Hotel Seminyak (Partner A)</span>
                                                <span class="font-extrabold text-[#1A1A2E] shrink-0">Rp 1.200.000</span>
                                            </div>
                                            <div class="p-3.5 flex items-center justify-between gap-3">
                                                <span>Kuliner Makan Malam (Partner B)</span>
                                                <span class="font-extrabold text-[#1A1A2E] shrink-0">Rp 500.000</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Editorial Right -->
                                <div class="lg:col-span-6 space-y-4 order-1 lg:order-2">
                                    @if($sc->section_badge)
                                        <span class="inline-block px-3 py-1 border-[2px] border-[#1A1A2E] shadow-[2px_2px_0px_#1A1A2E] rounded-lg font-heading font-extrabold text-xs uppercase" style="background-color: {{ $badgeBg }}; color: {{ $badgeText }};">
                                            {{ $stripEmojis($sc->section_badge) }}
                                        </span>
                                    @endif
                                    <h3 class="font-heading font-extrabold text-2xl md:text-3xl text-[#1A1A2E] leading-tight">
                                        {{ $stripEmojis($sc->title) }}
                                    </h3>
                                    <p class="font-semibold text-[#475569] text-sm md:text-base leading-relaxed">
                                        {{ $stripEmojis($sc->description) }}
                                    </p>

                                    @if(is_array($sc->bullet_points))
                                        <ul class="space-y-2.5 text-xs md:text-sm font-bold text-[#1A1A2E] pt-1">
                                            @foreach($sc->bullet_points as $point)
                                                <li class="flex items-start gap-2.5">
                                                    <span class="w-5 h-5 mt-0.5 rounded-md bg-[#FFE156] text-[#1A1A2E] border-[2px] border-[#1A1A2E] flex items-center justify-center shrink-0" aria-hidden="true">
                                                        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg>
                                                    </span>
                                                    <span>{{ $stripEmojis($point) }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

            </div>
        </section>

        <!-- SECTION 5: ANGKA PENCAPAIAN (Stats dipertahankan sesuai instruksi pengecualian R-17) -->
        <section class="py-14 md:py-20 border-b-[3px] border-[#1A1A2E] bg-[#FFFBEB]">
            <div class="max-w-6xl mx-auto px-4 md:px-8 space-y-8">

                <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-3">
                    <div class="space-y-1">
                        <h2 class="font-heading font-extrabold text-2xl sm:text-3xl md:text-4xl text-[#1A1A2E]">
                            Pencapaian TwoGo Dalam Angka
                        </h2>
                        <p class="font-semibold text-[#475569] text-sm">
                            Ringkasan pencapaian komunitas pengguna pelancong TwoGo.
                        </p>
                    </div>
                </div>

                @php
                    $defaultStats = collect([
                        (object) ['number' => '15.000+', 'label' => 'Itinerary Dibuat', 'bg_color' => '#FFE156', 'text_color' => '#1A1A2E'],
                        (object) ['number' => '500+', 'label' => 'Destinasi Populer', 'bg_color' => '#00D4AA', 'text_color' => '#1A1A2E'],
                        (object) ['number' => '4.9 ★', 'label' => 'Rating Kepuasan', 'bg_color' => '#FF6B9D', 'text_color' => '#1A1A2E'],
                        (object) ['number' => '28.000+', 'label' => 'Trip Selesai', 'bg_color' => '#7B2FF7', 'text_color' => '#FFFFFF'],
                    ]);
                    $displayStats = $stats->isNotEmpty() ? $stats : $defaultStats;
                @endphp

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach($displayStats as $st)
                        @php
                            $stBg = $st->bg_color ?? '#FFE156';
                            $stText = $contrastText($stBg);
                        @endphp
                        <div class="p-6 border-[3px] border-[#1A1A2E] shadow-[5px_5px_0px_#1A1A2E] rounded-xl text-center space-y-2" style="background-color: {{ $stBg }}; color: {{ $stText }};">
                            <div class="font-heading font-extrabold text-3xl md:text-4xl">{{ $st->number }}</div>
                            <div class="font-extrabold text-xs md:text-sm uppercase tracking-wide">{{ $st->label }}</div>
                        </div>
                    @endforeach
                </div>

            </div>
        </section>

        <!-- SECTION 6: CTA AKHIR (menggunakan #7B2FF7 Ungu dari palet README) -->
        <section class="py-14 md:py-20 bg-white">
            <div class="max-w-5xl mx-auto px-4 md:px-8">
                <div class="bg-[#7B2FF7] border-[3px] border-[#1A1A2E] shadow-[8px_8px_0px_#1A1A2E] rounded-xl p-8 md:p-12 text-center space-y-5 text-white">
                    <h2 class="font-heading font-extrabold text-2xl sm:text-3xl md:text-4xl text-white leading-tight">
                        {{ $ctaTitle }}
                    </h2>

                    <p class="font-semibold text-base md:text-lg text-white max-w-lg mx-auto">
                        {{ $ctaSubtitle }}
                    </p>

                    <div class="pt-2">
                        <a href="{{ route('register') }}" class="min-h-[48px] inline-flex items-center justify-center px-8 py-4 bg-[#FFE156] hover:bg-[#ffd829] text-[#1A1A2E] border-[3px] border-[#1A1A2E] shadow-[4px_4px_0px_#1A1A2E] active:translate-y-[2px] active:shadow-none rounded-xl font-heading font-extrabold text-base md:text-lg transition-all">
                            {{ $ctaBtnClean }}
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- FOOTER -->
    <footer class="border-t-[3px] border-[#1A1A2E] bg-[#FFFBEB] py-12">
        <div class="max-w-6xl mx-auto px-4 md:px-8 grid grid-cols-1 md:grid-cols-12 gap-8 items-start">

            <!-- Col 1: Brand -->
            <div class="md:col-span-5 space-y-3">
                <div class="font-heading font-extrabold text-2xl md:text-3xl tracking-tight flex items-center gap-0.5 text-[#1A1A2E]">
                    TwoGo<span class="text-[#FF6B9D] text-3xl md:text-4xl leading-none" aria-hidden="true">.</span>
                </div>
                <p class="font-semibold text-xs md:text-sm text-[#475569] max-w-sm leading-relaxed">
                    {{ $footerTagline }}
                </p>
            </div>

            <!-- Col 2: Navigation Links -->
            <nav aria-label="Navigasi footer" class="md:col-span-4 space-y-2 text-xs md:text-sm font-bold text-[#1A1A2E]">
                <div class="font-heading font-extrabold text-sm text-[#1A1A2E] uppercase tracking-wide">Navigasi</div>
                <div class="flex flex-wrap gap-x-4 gap-y-1">
                    <a href="{{ route('landing') }}" class="min-h-[44px] inline-flex items-center px-1 underline decoration-2 underline-offset-4 hover:text-[#7B2FF7] transition-colors">Beranda</a>
                    <a href="{{ route('news.index') }}" class="min-h-[44px] inline-flex items-center px-1 underline decoration-2 underline-offset-4 hover:text-[#7B2FF7] transition-colors">Berita</a>
                    <a href="{{ route('contact.index') }}" class="min-h-[44px] inline-flex items-center px-1 underline decoration-2 underline-offset-4 hover:text-[#7B2FF7] transition-colors">Kontak</a>
                    <a href="{{ route('photobooth.index') }}" class="min-h-[44px] inline-flex items-center px-1 underline decoration-2 underline-offset-4 hover:text-[#7B2FF7] transition-colors">Photobooth</a>
                    <a href="{{ route('login') }}" class="min-h-[44px] inline-flex items-center px-1 underline decoration-2 underline-offset-4 hover:text-[#7B2FF7] transition-colors">Masuk</a>
                    <a href="{{ route('register') }}" class="min-h-[44px] inline-flex items-center px-1 underline decoration-2 underline-offset-4 hover:text-[#7B2FF7] transition-colors">Daftar</a>
                    <a href="{{ route('admin.login') }}" class="min-h-[44px] inline-flex items-center px-1 underline decoration-2 underline-offset-4 text-[#7B2FF7] font-extrabold">Admin Panel</a>
                </div>
            </nav>

            <!-- Col 3: Contact & Copyright -->
            <div class="md:col-span-3 space-y-2 text-xs font-bold text-[#475569] md:text-right">
                <div class="font-heading font-extrabold text-sm text-[#1A1A2E] uppercase tracking-wide">Hubungi Kami</div>
                <div>
                    <a href="mailto:{{ $settings['footer_email'] ?? 'adventuretwogo@gmail.com' }}" class="min-h-[44px] inline-flex items-center gap-2 underline decoration-2 underline-offset-4 text-[#1A1A2E] hover:text-[#7B2FF7]">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>
                        </svg>
                        <span>{{ $settings['footer_email'] ?? 'adventuretwogo@gmail.com' }}</span>
                    </a>
                </div>
                <div class="text-[#475569]">&copy; 2026 TwoGo. Seluruh hak cipta dilindungi.</div>
            </div>

        </div>
    </footer>

    <!-- Scroll to Top Button -->
    <button
        type="button"
        id="scrollToTopBtn"
        class="fixed bottom-6 right-4 md:bottom-8 md:right-6 z-40 w-12 h-12 bg-[#FFE156] border-[3px] border-[#1A1A2E] shadow-[4px_4px_0px_#1A1A2E] rounded-xl font-heading font-extrabold text-[#1A1A2E] flex items-center justify-center transition-all hover:-translate-y-0.5 active:translate-y-[2px] active:shadow-none opacity-0 pointer-events-none"
        aria-label="Kembali ke atas"
        title="Kembali ke atas"
    >
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 19V5"/><path d="m5 12 7-7 7 7"/>
        </svg>
    </button>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1. Marquee Pause/Play Control (R-39)
            const marqueeToggleBtn = document.getElementById('marqueeToggleBtn');
            const marqueeTrack = document.getElementById('marqueeTrack');
            if (marqueeToggleBtn && marqueeTrack) {
                marqueeToggleBtn.addEventListener('click', function () {
                    const paused = marqueeTrack.classList.toggle('is-paused');
                    marqueeToggleBtn.setAttribute('aria-pressed', paused ? 'true' : 'false');
                    marqueeToggleBtn.textContent = paused ? 'Putar' : 'Jeda';
                    marqueeToggleBtn.setAttribute('aria-label', paused ? 'Putar animasi daftar destinasi' : 'Jeda animasi daftar destinasi');
                });
            }

            // 2. Interactive Session Filter Tabs (R-26, R-32, R-39)
            const tabs = Array.from(document.querySelectorAll('.session-tab'));
            const sessionItems = Array.from(document.querySelectorAll('.session-item'));
            const panel = document.getElementById('panel-sessions');

            function activateTab(tab) {
                const filter = tab.dataset.sessionFilter;
                tabs.forEach(function (t) {
                    const active = t === tab;
                    t.setAttribute('aria-selected', active ? 'true' : 'false');
                    t.setAttribute('tabindex', active ? '0' : '-1');
                    t.classList.toggle('bg-[#FFE156]', active);
                    t.classList.toggle('shadow-[2px_2px_0px_#1A1A2E]', active);
                    t.classList.toggle('bg-white', !active);
                });

                if (panel) {
                    panel.setAttribute('aria-labelledby', tab.id);
                }

                sessionItems.forEach(function (item) {
                    const show = filter === 'all' || item.dataset.session === filter;
                    item.hidden = !show;
                });
            }

            tabs.forEach(function (tab, idx) {
                tab.addEventListener('click', function () {
                    activateTab(tab);
                });

                tab.addEventListener('keydown', function (e) {
                    let targetIndex = null;
                    if (e.key === 'ArrowRight') {
                        targetIndex = (idx + 1) % tabs.length;
                    } else if (e.key === 'ArrowLeft') {
                        targetIndex = (idx - 1 + tabs.length) % tabs.length;
                    } else if (e.key === 'Home') {
                        targetIndex = 0;
                    } else if (e.key === 'End') {
                        targetIndex = tabs.length - 1;
                    }
                    if (targetIndex !== null) {
                        e.preventDefault();
                        tabs[targetIndex].focus();
                        activateTab(tabs[targetIndex]);
                    }
                });
            });

            // 3. Scroll-to-Top Button
            const scrollBtn = document.getElementById('scrollToTopBtn');
            if (scrollBtn) {
                const toggleScrollBtn = function () {
                    const visible = window.scrollY > 300;
                    scrollBtn.classList.toggle('opacity-0', !visible);
                    scrollBtn.classList.toggle('pointer-events-none', !visible);
                    scrollBtn.classList.toggle('opacity-100', visible);
                };

                window.addEventListener('scroll', toggleScrollBtn, { passive: true });
                toggleScrollBtn();

                scrollBtn.addEventListener('click', function () {
                    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                    window.scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' });
                });
            }
        });
    </script>
</body>
</html>
