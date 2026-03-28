<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PT. Bersama Jaya Lestari</title>

    {{--
        [OPTIMASI] Google Fonts: kurangi weight dari 6 → 3 (hapus 300, 500, 800 yang jarang dipakai).
        display=swap sudah ada sehingga teks tetap tampil pakai font fallback dulu.
        Tambahkan rel="preconnect" agar koneksi ke Google Fonts lebih cepat.
    --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-50 text-gray-800">

    <nav class="fixed w-full z-50 top-0 transition-all duration-400 shadow-md" id="navbar"
        style="background:rgba(255,255,255,0.85); backdrop-filter:blur(12px); -webkit-backdrop-filter:blur(12px); border-bottom:1px solid rgba(16,185,129,0.15); ">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-[80px]">

            {{-- Logo --}}
            <a href="/" class="flex items-center gap-3 shrink-0">
                {{-- [OPTIMASI] Logo di navbar: fetchpriority="high" karena above-the-fold. --}}
                <img class="h-15 w-15 rounded-full object-cover border-2 border-emerald-600"
                    src="{{ asset('images/logo.jpg') }}" alt="Logo PT. Bersama Jaya Lestari" width="60"
                    height="60" fetchpriority="high">
                <div class="flex flex-col leading-none">
                    <span class="text-md font-bold text-gray-600 uppercase tracking-widest">PT.</span>
                    <span class="text-2xl font-bold text-green-900">Bersama Jaya Lestari</span>
                </div>
            </a>

            {{-- Desktop Links --}}
            <div class="hidden md:flex items-center gap-1">
                <a href="/tentang-kami"
                    class="nav-link relative text-gray-600 hover:text-green-800 text-sm font-bold px-4 py-2 rounded-lg hover:bg-emerald-50 transition-all duration-200 group">
                    Tentang Kami
                    <span
                        class="absolute bottom-1 left-4 right-4 h-[2px] bg-emerald-500 rounded-full scale-x-0 group-hover:scale-x-100 transition-transform duration-250 origin-left"></span>
                </a>
                <a href="/layanan"
                    class="nav-link relative text-gray-600 hover:text-green-800 text-sm font-bold px-4 py-2 rounded-lg hover:bg-emerald-50 transition-all duration-200 group">
                    Sektor Layanan
                    <span
                        class="absolute bottom-1 left-4 right-4 h-[2px] bg-emerald-500 rounded-full scale-x-0 group-hover:scale-x-100 transition-transform duration-250 origin-left"></span>
                </a>
                <a href="/kbli"
                    class="nav-link relative text-gray-600 hover:text-green-800 text-sm font-bold px-4 py-2 rounded-lg hover:bg-emerald-50 transition-all duration-200 group">
                    KBLI
                    <span
                        class="absolute bottom-1 left-4 right-4 h-[2px] bg-emerald-500 rounded-full scale-x-0 group-hover:scale-x-100 transition-transform duration-250 origin-left"></span>
                </a>
            </div>

            {{-- Desktop CTA --}}
            <a href="/kontak"
                class="nav-link hidden md:flex items-center gap-2 text-white text-sm font-semibold px-5 py-2.5 rounded-full transition-all duration-250 hover:-translate-y-0.5 group"
                style="background:linear-gradient(135deg,#065f46,#059669); box-shadow:0 2px 12px rgba(5,150,105,0.35);">
                Hubungi Kami
                <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>

            {{-- Hamburger --}}
            <button id="hamburger" onclick="toggleMobileMenu()"
                class="md:hidden flex flex-col gap-[5px] p-2 rounded-lg hover:bg-emerald-50 transition-colors"
                aria-label="Toggle menu">
                <span class="block w-[22px] h-[2px] bg-green-900 rounded-full transition-all duration-300"
                    id="ham-1"></span>
                <span class="block w-[22px] h-[2px] bg-green-900 rounded-full transition-all duration-300"
                    id="ham-2"></span>
                <span class="block w-[22px] h-[2px] bg-green-900 rounded-full transition-all duration-300"
                    id="ham-3"></span>
            </button>

        </div>

        {{-- Mobile Menu --}}
        <div id="mobile-menu" class="md:hidden hidden flex-col gap-1 px-4 pb-5 pt-2"
            style="background:rgba(255,255,255,0.98); backdrop-filter:blur(20px); border-top:1px solid rgba(16,185,129,0.1);">
            <a href="/tentang-kami"
                class="nav-link block text-gray-600 hover:text-green-800 font-medium text-[15px] py-3 border-b border-gray-100 transition-colors">Tentang
                Kami</a>
            <a href="/layanan"
                class="nav-link block text-gray-600 hover:text-green-800 font-medium text-[15px] py-3 border-b border-gray-100 transition-colors">Sektor
                Layanan</a>
            <a href="/kbli"
                class="nav-link block text-gray-600 hover:text-green-800 font-medium text-[15px] py-3 border-b border-gray-100 transition-colors">KBLI</a>
            <a href="/kontak"
                class="nav-link mt-3 text-center text-white font-semibold text-[15px] py-3 rounded-full transition-all"
                style="background:linear-gradient(135deg,#065f46,#059669); box-shadow:0 2px 12px rgba(5,150,105,0.3);">
                Hubungi Kami →
            </a>
        </div>

    </nav>


    <section class="min-h-screen w-full relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden flex items-center">
        <div class="absolute inset-0 z-0"
            style="background-image: radial-gradient(125% 125% at 50% 10%, #ffffff 40%, #00704a 100%); background-size: 100% 100%;">
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <div class="flex justify-center mb-8">
                {{--
                    [OPTIMASI] Logo hero: fetchpriority="high" karena ini adalah gambar terpenting
                    di halaman (Largest Contentful Paint). Tidak perlu loading="lazy".
                    Tambahkan width/height untuk mencegah layout shift (CLS).
                --}}
                <img src="{{ asset('images/logo.jpg') }}" alt="Logo PT. Bersama Jaya Lestari"
                    class="h-28 w-28 sm:h-36 sm:w-36 rounded-full shadow-2xl border-4 border-white ring-4 ring-emerald-300/50 object-cover"
                    width="144" height="144" fetchpriority="high">
            </div>
            <h1 class="text-4xl tracking-tight font-extrabold text-green-950 sm:text-5xl md:text-6xl">
                <span class="block">Hadir di Setiap Peluang</span>
                <span class="block text-emerald-600 mt-2">Tumbuh di Setiap Bidang</span>
            </h1>
            <p class="mt-6 max-w-2xl mx-auto text-lg font-semibold tracking-wider text-gray-700">
                Solusi vendor terintegrasi, inovatif, dan berkelanjutan. Dari infrastruktur kendaraan listrik hingga
                pemenuhan kebutuhan pangan premium.
            </p>
            <div class="mt-10 flex justify-center gap-4">
                <a href="/layanan"
                    class="nav-link bg-green-800 hover:bg-green-600 text-white text-lg font-bold py-3 px-8 rounded-full shadow-lg transition-transform hover:-translate-y-1">
                    Pelajari Solusi Kami
                </a>
            </div>
        </div>
    </section>

    <section id="tentang-kami"
        class="relative min-h-[calc(100vh-80px)] flex items-center py-10 bg-white scroll-mt-20 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">

                <div class="space-y-4">
                    <div
                        class="inline-block px-4 py-1.5 rounded-full bg-green-100 text-green-800 font-semibold text-xl mb-2">
                        Tentang Perusahaan Kami
                    </div>

                    <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl md:text-5xl leading-tight">
                        Mitra <span class="text-emerald-600">Terpercaya</span> Untuk Berbagai Kebutuhan Strategis
                    </h2>

                    <p class="text-lg text-gray-600 text-justify tracking-wider leading-relaxed">
                        PT. Bersama Jaya Lestari adalah perusahaan penyedia layanan multi-sektor yang fleksibel,
                        inovatif, dan dapat diandalkan. Kami berkomitmen untuk menjadi vendor utama dalam mendukung
                        kelancaran kegiatan operasional bisnis Anda.
                    </p>

                    <div class="pt-2 grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="flex items-start gap-4">
                            <div
                                class="flex-shrink-0 w-12 h-12 rounded-full bg-green-50 flex items-center justify-center text-emerald-600 shadow-sm border border-green-100">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-lg">Multi-Sektor</h4>
                                <p class="text-sm text-gray-500 mt-1">Berpengalaman menangani ragam bidang industri.
                                </p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div
                                class="flex-shrink-0 w-12 h-12 rounded-full bg-green-50 flex items-center justify-center text-emerald-600 shadow-sm border border-green-100">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-lg">Profesional</h4>
                                <p class="text-sm text-gray-500 mt-1">Layanan berkualitas tinggi dan tepat waktu.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="relative mt-12 lg:mt-0">
                    <div
                        class="absolute -inset-4 bg-gradient-to-tr from-emerald-100 to-green-50 rounded-[2rem] transform rotate-3 scale-105 -z-10">
                    </div>

                    {{-- [OPTIMASI] loading="lazy" karena gambar ini di bawah fold. Tambah width/height. --}}
                    <img src="{{ asset('images/man-opening-cars-charge-socket-holding-charger-charge-station.jpg') }}"
                        alt="EV Car Charging"
                        class="rounded-2xl shadow-2xl object-cover w-full h-[300px] lg:h-[380px] border-4 border-white"
                        loading="lazy" width="600" height="380">

                    {{--
                        [OPTIMASI] Ganti animate-bounce (loop terus-menerus, bikin repaint)
                        dengan animasi CSS sekali naik-turun halus menggunakan will-change: transform.
                    --}}
                    <div class="absolute -bottom-6 -left-6 bg-white p-5 rounded-xl shadow-xl flex items-center gap-4 border border-gray-100"
                        style="animation: floatBadge 3s ease-in-out infinite; will-change: transform;">
                        <div class="text-emerald-600 font-extrabold text-4xl">100%</div>
                        <div class="text-sm text-gray-600 font-semibold leading-tight">Komitmen<br>Pelayanan</div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section id="layanan"
        class="relative min-h-[calc(100vh-80px)] flex items-center py-10 bg-green-50 scroll-mt-20 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center max-w-3xl mx-auto mb-16">
                <div
                    class="inline-block px-4 py-1.5 rounded-full bg-emerald-100 text-emerald-800 font-semibold text-xs tracking-wide uppercase mb-3">
                    Portofolio Bisnis
                </div>
                <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl md:text-5xl mb-4">
                    Sektor <span class="text-emerald-600">Unggulan</span> Kami
                </h2>
                <p class="text-lg text-gray-600">
                    Proyek-proyek strategis dan ekspansi bisnis yang sedang kami kembangkan untuk memberikan dampak
                    nyata bagi infrastruktur dan gaya hidup modern.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12">

                <div
                    class="group relative rounded-3xl overflow-hidden bg-white shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-gray-100">

                    <div class="relative h-72 lg:h-80 w-full overflow-hidden bg-green-900">
                        {{-- [OPTIMASI] loading="lazy" karena card ini di bawah fold. --}}
                        <img src="{{ asset('images/charging-station-vinfast.jpg') }}"
                            alt="EV Charging Station Vinfast"
                            class="w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-110 block"
                            loading="lazy" width="600" height="320">

                        <div
                            class="absolute inset-0 bg-gradient-to-t from-gray-900/80 via-gray-900/20 to-transparent opacity-60 group-hover:opacity-80 transition-opacity duration-500">
                        </div>

                        <div
                            class="absolute top-6 right-6 bg-emerald-500/90 backdrop-blur-sm text-white text-xs font-bold px-4 py-1.5 rounded-full uppercase tracking-wider shadow-md">
                            Infrastruktur EV
                        </div>
                    </div>

                    <div class="p-8 relative bg-white">
                        <div
                            class="absolute -top-10 left-8 w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-lg">
                            <div
                                class="w-12 h-12 rounded-full bg-emerald-50 flex items-center justify-center text-emerald-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                        </div>

                        <h3
                            class="mt-4 text-2xl font-bold text-gray-900 mb-3 group-hover:text-emerald-600 transition-colors duration-300">
                            EV Charging Vinfast
                        </h3>
                        <p class="text-gray-600 mb-8 leading-relaxed">
                            Penyedia titik lokasi dan instalasi fasilitas pengisian daya (EV Charging Station) untuk
                            mendukung ekosistem mobilitas hijau mobil listrik Vinfast di berbagai titik strategis.
                        </p>
                    </div>
                </div>

                <div
                    class="group relative rounded-3xl overflow-hidden bg-white shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-gray-100">

                    <div class="relative h-72 lg:h-80 w-full overflow-hidden bg-amber-900">
                        {{-- [OPTIMASI] loading="lazy" --}}
                        <img src="{{ asset('images/delivery-man.jpg') }}" alt="Pasokan Pangan Premium"
                            class="w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-110 block"
                            loading="lazy" width="600" height="320">

                        <div
                            class="absolute inset-0 bg-gradient-to-t from-gray-900/80 via-gray-900/20 to-transparent opacity-60 group-hover:opacity-80 transition-opacity duration-500">
                        </div>

                        <div
                            class="absolute top-6 right-6 bg-amber-500/90 backdrop-blur-sm text-white text-xs font-bold px-4 py-1.5 rounded-full uppercase tracking-wider shadow-md">
                            Pangan Premium
                        </div>
                    </div>

                    <div class="p-8 relative bg-white">
                        <div
                            class="absolute -top-10 left-8 w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-lg">
                            <div
                                class="w-12 h-12 rounded-full bg-amber-50 flex items-center justify-center text-amber-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                                    </path>
                                </svg>
                            </div>
                        </div>

                        <h3
                            class="mt-4 text-2xl font-bold text-gray-900 mb-3 group-hover:text-amber-600 transition-colors duration-300">
                            Pasokan Pangan Hotel
                        </h3>
                        <p class="text-gray-600 mb-8 leading-relaxed">
                            Membangun jaringan suplai bahan pangan segar dan berkualitas premium untuk memenuhi standar
                            operasional hotel berbintang dan industri hospitalitas.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section id="kbli"
        class="relative min-h-[calc(100vh-80px)] flex flex-col pt-20 lg:pt-28 pb-0 bg-gray-50 scroll-mt-20 overflow-hidden">

        @php
            $kbliGroups = [
                [
                    'number' => '01',
                    'title' => 'General Trading',
                    'image' => asset('images/kbli-general-trading.jpg'),
                    'kbli' => '46100, 46900',
                    'desc' => 'Perdagangan besar berbagai macam barang grosir dan jasa perantara atas dasar kontrak.',
                    'accent' => 'text-green-400',
                    'circle_bg' => 'bg-green-800/60 border-green-500',
                ],
                [
                    'number' => '02',
                    'title' => 'Energy & Infrastructure',
                    'image' => asset('images/kbli-energy-infrastructure.jpg'),
                    'kbli' => '43211',
                    'desc' => 'Layanan instalasi listrik profesional untuk mendukung infrastruktur energi modern.',
                    'accent' => 'text-emerald-400',
                    'circle_bg' => 'bg-emerald-800/60 border-emerald-500',
                ],
                [
                    'number' => '03',
                    'title' => 'Food Supply & Logistics',
                    'image' => asset('images/kbli-food-supply.jpg'),
                    'kbli' => 'Beras, Daging, Ayam, Ikan, Telur',
                    'desc' => 'Penyediaan pasokan pangan pokok dan protein berkualitas tinggi untuk industri.',
                    'accent' => 'text-lime-400',
                    'circle_bg' => 'bg-lime-800/60 border-lime-500',
                ],
                [
                    'number' => '04',
                    'title' => 'Creative & Events',
                    'image' => asset('images/kbli-creative-events.jpg'),
                    'kbli' => '73100, 82302',
                    'desc' =>
                        'Aktivitas periklanan kreatif dan penyelenggara event khusus (Event Organizer) profesional.',
                    'accent' => 'text-teal-400',
                    'circle_bg' => 'bg-teal-800/60 border-teal-500',
                ],
                [
                    'number' => '05',
                    'title' => 'Agro-Industrial',
                    'image' => asset('images/kbli-agro-industrial.jpg'),
                    'kbli' => '46652',
                    'desc' => 'Perdagangan besar produk pupuk dan agrokimia untuk produktivitas pertanian nasional.',
                    'accent' => 'text-cyan-400',
                    'circle_bg' => 'bg-cyan-800/60 border-cyan-500',
                ],
            ];
        @endphp

        <div class="max-w-7xl shrink-0 mx-auto px-4 sm:px-6 lg:px-8 text-center mb-12 lg:mb-16 z-10">
            <div
                class="inline-block px-4 py-1.5 rounded-full bg-green-100 text-green-800 font-semibold text-md tracking-wide uppercase mb-3">
                Lisensi Resmi
            </div>
            <h2 class="text-4xl font-extrabold text-green-950 sm:text-5xl">Bidang Usaha (KBLI)</h2>
            <p class="mt-4 text-gray-600 tracking-wider">Pilih pilar di bawah untuk melihat detail layanan kami.</p>
        </div>

        {{--
            [FIX PERFORMA]
            Container pakai contain: layout style — isolasi reflow agar perubahan flex di dalam
            tidak mempengaruhi layout elemen lain di luar section ini.
        --}}
        <div class="flex flex-col lg:flex-row w-full flex-1 min-h-[150vh] lg:min-h-[500px] kbli-container"
            id="kbli-container">
            @foreach ($kbliGroups as $item)
                {{--
                    [FIX PERFORMA] Setiap card pakai:
                    - will-change: flex-grow  → hint browser untuk promote ke GPU layer
                    - contain: layout style   → isolasi reflow per-card
                    - transition hanya flex-grow (bukan transition-all)
                --}}
                <div
                    class="kbli-card group relative flex-1 overflow-hidden cursor-pointer border-b lg:border-b-0 lg:border-r border-gray-200/20 last:border-0">

                    {{-- Background Image --}}
                    <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}"
                        class="kbli-img absolute inset-0 w-full h-full object-cover object-center z-0" loading="lazy"
                        width="400" height="500">

                    {{-- Overlay gelap --}}
                    <div class="kbli-overlay absolute inset-0 z-[5] bg-black/60"></div>

                    {{-- Angka Latar Belakang --}}
                    <div
                        class="kbli-bg-num absolute -bottom-10 -right-5 text-[150px] lg:text-[200px] font-black text-white/5 pointer-events-none z-10">
                        {{ intval($item['number']) }}
                    </div>

                    <div class="absolute inset-0 p-6 lg:p-10 flex flex-col justify-end z-20">
                        {{-- Header (Ikon + Judul) --}}
                        <div class="flex items-center justify-between w-full">
                            <div class="flex flex-col lg:flex-row lg:items-center gap-2 lg:gap-4">
                                <div
                                    class="w-10 h-10 lg:w-12 lg:h-12 mb-2 lg:mb-0 rounded-full {{ $item['circle_bg'] }} border flex items-center justify-center {{ $item['accent'] }} shrink-0">
                                    <span class="font-bold text-sm lg:text-base">{{ $item['number'] }}</span>
                                </div>
                                <h3 class="text-lg lg:text-3xl font-bold text-white whitespace-nowrap">
                                    {{ $item['title'] }}
                                </h3>
                            </div>

                            {{-- Indikator Panah Mobile --}}
                            <div
                                class="lg:hidden w-8 h-8 rounded-full bg-white/10 flex items-center justify-center shrink-0 kbli-indicator">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7">
                                    </path>
                                </svg>
                            </div>
                        </div>

                        {{--
                            [FIX PERFORMA] Ganti transition max-height (trigger layout reflow)
                            → pakai opacity + transform (GPU-only, zero layout cost).
                            visibility:hidden saat tersembunyi agar tidak makan ruang aksesibilitas.
                        --}}
                        <div class="kbli-details pt-4 lg:min-w-[350px]">
                            <div class="kbli-content">
                                <p class="text-xs font-bold {{ $item['accent'] }} uppercase tracking-widest mb-1">
                                    {{ $item['kbli'] }}
                                </p>
                                <p class="text-sm lg:text-lg text-white/90 leading-relaxed">
                                    {{ $item['desc'] }}
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{--
        [FIX PERFORMA KBLI] — Ringkasan perubahan dari versi lama:
        ============================================================
        SEBELUM (boros, CPU-bound):
          - transition: flex-grow 0.6s  → masih GPU tapi trigger reflow semua sibling
          - transition: max-height 0.7s → SANGAT BERAT, paksa browser hitung ulang layout tiap frame
          - transition-all              → browser pantau SEMUA properti CSS
          - Tidak ada contain / will-change

        SESUDAH (ringan, GPU-bound):
          - flex-grow tetap dipakai, tapi dengan contain: layout style di container
            agar reflow tidak bocor keluar section KBLI
          - max-height DIHAPUS, diganti opacity + transform: translateY
            → hanya compositing layer, nol layout cost
          - transition spesifik per properti (bukan transition-all)
          - will-change: flex-grow pada .kbli-card
          - will-change: transform, opacity pada .kbli-details & .kbli-img
    --}}
    <style>
        /* Isolasi reflow agar animasi flex-grow tidak mempengaruhi elemen luar */
        .kbli-container {
            contain: layout style;
        }

        /* Base state semua card */
        .kbli-card {
            /* Hanya animasikan flex-grow — spesifik, bukan transition-all */
            transition: flex-grow 0.55s cubic-bezier(0.25, 1, 0.5, 1);
            /* Hint GPU untuk promote layer sebelum animasi mulai */
            will-change: flex-grow;
        }

        /* ── Overlay: opacity saja (GPU layer) ── */
        .kbli-overlay {
            transition: opacity 0.5s ease;
            will-change: opacity;
        }

        /* ── Background number: transform saja (GPU layer) ── */
        .kbli-bg-num {
            transition: transform 0.6s cubic-bezier(0.25, 1, 0.5, 1);
            will-change: transform;
        }

        /* ── Gambar: transform saja (GPU layer) ── */
        .kbli-img {
            transition: transform 0.7s ease-out;
            will-change: transform;
        }

        /* ── Details panel: opacity + translateY (GPU-only, ZERO layout cost) ── */
        .kbli-details {
            /* Ganti max-height → opacity + transform */
            opacity: 0;
            transform: translateY(12px);
            transition: opacity 0.4s ease, transform 0.4s ease;
            will-change: transform, opacity;
            /* Sembunyikan dari screen reader & pointer saat tidak aktif */
            visibility: hidden;
            pointer-events: none;
        }

        /* ── Indikator panah mobile ── */
        .kbli-indicator {
            transition: transform 0.4s ease;
            will-change: transform;
        }

        /* ══════════════════════════════════════
           DESKTOP — hover state
        ══════════════════════════════════════ */
        @media (min-width: 1024px) {
            .kbli-card:hover {
                flex-grow: 3.5;
            }

            .kbli-card:hover .kbli-overlay {
                opacity: 0.75;
                /* sedikit lebih terang saat hover */
            }

            .kbli-card:hover .kbli-bg-num {
                transform: translateY(-24px) scale(1.1);
            }

            .kbli-card:hover .kbli-img {
                transform: scale(1.05);
            }

            .kbli-card:hover .kbli-details {
                opacity: 1;
                transform: translateY(0);
                visibility: visible;
                pointer-events: auto;
            }
        }

        /* ══════════════════════════════════════
           MOBILE — class .is-active via JS
        ══════════════════════════════════════ */
        .kbli-card.is-active {
            flex: 3;
        }

        .kbli-card.is-active .kbli-overlay {
            opacity: 0.75;
        }

        .kbli-card.is-active .kbli-img {
            transform: scale(1.04);
        }

        .kbli-card.is-active .kbli-bg-num {
            transform: translateY(-16px) scale(1.08);
        }

        .kbli-card.is-active .kbli-details {
            opacity: 1;
            transform: translateY(0);
            visibility: visible;
            pointer-events: auto;
        }

        .kbli-card.is-active .kbli-indicator {
            transform: rotate(180deg);
        }
    </style>

    <footer id="kontak" class="relative bg-green-950 text-green-200 pt-20 pb-10 overflow-hidden">

        <div
            class="absolute top-0 right-0 -mr-32 -mt-32 w-96 h-96 rounded-full bg-emerald-600/10 blur-3xl pointer-events-none">
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 z-10">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 lg:gap-12">

                <div class="md:col-span-5 lg:col-span-4">
                    <div class="flex items-center gap-3 mb-6">
                        <h3 class="text-white text-2xl font-extrabold tracking-tight">PT. Bersama Jaya Lestari</h3>
                    </div>
                    <p class="text-sm leading-relaxed text-green-100/80 tracking-wider mb-8 pr-4">
                        Solusi vendor terintegrasi yang inovatif dan berkelanjutan. Berkomitmen menjadi mitra utama
                        untuk mendukung operasional bisnis Anda di berbagai sektor strategis.
                    </p>

                    <div class="flex gap-4">
                        <a href="#" target="_blank"
                            class="w-10 h-10 rounded-full bg-green-900 border border-green-800 flex items-center justify-center text-green-400 hover:bg-emerald-500 hover:text-white hover:border-emerald-500 transition-colors duration-300">
                            <span class="sr-only">Instagram</span>
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4s1.791-4 4-4 4 1.79 4 4-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                            </svg>
                        </a>

                        <a href="#" target="_blank"
                            class="w-10 h-10 rounded-full bg-green-900 border border-green-800 flex items-center justify-center text-green-400 hover:bg-emerald-500 hover:text-white hover:border-emerald-500 transition-colors duration-300">
                            <span class="sr-only">TikTok</span>
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-5.2 1.74 2.89 2.89 0 012.31-4.64 2.93 2.93 0 01.88.13V9.4a6.84 6.84 0 00-1-.05A6.33 6.33 0 005 20.1a6.34 6.34 0 0010.86-4.43v-7a8.16 8.16 0 004.77 1.52v-3.4a4.85 4.85 0 01-1-.1z" />
                            </svg>
                        </a>

                        <a href="https://wa.me/6285122333974" target="_blank"
                            class="w-10 h-10 rounded-full bg-green-900 border border-green-800 flex items-center justify-center text-green-400 hover:bg-emerald-500 hover:text-white hover:border-emerald-500 transition-colors duration-300">
                            <span class="sr-only">WhatsApp</span>
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2C6.48 2 2 6.48 2 12c0 2.17.69 4.18 1.83 5.82L2 22l4.18-1.83C7.82 21.31 9.83 22 12 22c5.52 0 10-4.48 10-10S17.52 2 12 2zm4.5 13.5c-.25.68-1.45 1.25-2.02 1.33-.51.07-1.18.15-3.32-.74-2.58-1.07-4.22-3.73-4.35-3.9-.13-.18-1.04-1.39-1.04-2.65s.66-1.87.9-2.12c.24-.25.53-.31.7-.31s.35 0 .5.01c.16.01.38-.06.59.44.22.52.75 1.83.81 1.96.07.13.11.28.03.44-.08.16-.13.25-.26.39-.13.14-.28.32-.4.44-.14.15-.29.31-.13.59.16.28.71 1.18 1.53 1.92 1.06.96 1.94 1.25 2.22 1.39.28.14.44.11.6-.07.16-.18.7-.81.88-1.09.19-.28.37-.23.63-.14.26.09 1.66.78 1.94.92.28.14.47.21.54.33.06.12.06.68-.19 1.36z" />
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="md:col-span-3 lg:col-span-3">
                    <h3 class="text-white text-lg font-bold mb-6 tracking-wide">Hubungi Kami</h3>
                    <ul class="space-y-5 text-sm">

                        <li class="flex items-center gap-4 group">
                            <div
                                class="flex-shrink-0 w-8 h-8 rounded bg-green-900 border border-green-800 flex items-center justify-center text-emerald-500 group-hover:bg-emerald-500 group-hover:text-white transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                    </path>
                                </svg>
                            </div>
                            <span class="text-green-100/80 hover:text-white transition-colors cursor-pointer">0851 2233
                                3974</span>
                        </li>

                        <li class="flex items-center gap-4 group">
                            <div
                                class="flex-shrink-0 w-8 h-8 rounded bg-green-900 border border-green-800 flex items-center justify-center text-emerald-500 group-hover:bg-emerald-500 group-hover:text-white transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                            <span class="text-green-100/80 hover:text-white transition-colors cursor-pointer">
                                info@bersamajayalestari.com
                            </span>
                        </li>

                        <li class="flex items-center gap-4 group">
                            <div
                                class="flex-shrink-0 w-8 h-8 rounded bg-green-900 border border-green-800 flex items-center justify-center text-emerald-500 group-hover:bg-emerald-500 group-hover:text-white transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.243-4.243a8 8 0 1111.314 0z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <span class="text-green-100/80 leading-relaxed">Green Lake View Cluster Azalea Blok J no.
                                57, Jl. Gatot Subroto Kelurahan Curug, Kecamatan Cimanggis, Kota Depok</span>
                        </li>

                    </ul>
                </div>

                <div class="md:col-span-4 lg:col-span-5">
                    <h3 class="text-white text-lg font-bold mb-6 tracking-wide">Lokasi</h3>

                    {{-- Google Maps — lazy load via klik --}}
                    <div
                        class="w-full h-56 rounded-2xl overflow-hidden shadow-2xl border border-green-800/80 bg-green-900/50 group">

                        {{-- Placeholder klik-untuk-muat --}}
                        <div id="map-placeholder"
                            class="w-full h-full flex flex-col items-center justify-center gap-3 cursor-pointer hover:bg-green-800/60 transition-colors"
                            onclick="loadMap()">
                            <svg class="w-10 h-10 text-emerald-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.243-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span class="text-sm text-green-300 font-medium">Klik untuk membuka peta</span>
                        </div>

                        {{-- Container iframe (hidden until clicked) --}}
                        <div id="map-container" class="hidden w-full h-full"></div>
                    </div>
                </div>

            </div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16 z-10">
            <div
                class="pt-8 border-t border-green-800/60 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-sm text-green-100/60">
                    © {{ date('Y') }} PT. Bersama Jaya Lestari. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <style>
        /* [OPTIMASI] Float badge: keyframe CSS ringan pakai transform saja (GPU layer).
           will-change: transform sudah di-inline style pada element-nya. */
        @keyframes floatBadge {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-8px);
            }
        }
    </style>

    <script>
        // ── Navbar scroll effect (rAF throttled + passive listener) ──────────────
        (function() {
            const nav = document.getElementById('navbar');
            let ticking = false;

            window.addEventListener('scroll', () => {
                if (!ticking) {
                    requestAnimationFrame(() => {
                        if (window.scrollY > 20) {
                            nav.style.background = 'rgba(255,255,255,0.97)';
                            nav.style.boxShadow = '0 4px 24px rgba(0,100,50,0.08)';
                            nav.style.borderBottom = '1px solid rgba(16,185,129,0.2)';
                        } else {
                            nav.style.background = 'rgba(255,255,255,0.85)';
                            nav.style.boxShadow = 'none';
                            nav.style.borderBottom = '1px solid rgba(16,185,129,0.15)';
                        }
                        ticking = false;
                    });
                    ticking = true;
                }
            }, {
                passive: true
            });
        })();

        // ── Lazy-load Google Maps iframe ──────────────────────────────────────────
        function loadMap() {
            const placeholder = document.getElementById('map-placeholder');
            const container = document.getElementById('map-container');
            placeholder.style.display = 'none';
            container.classList.remove('hidden');
            container.innerHTML = `<iframe
                src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d1333.3825483440546!2d106.86949293700344!3d-6.394999476352189!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1sgreen%20lake%20view%20!5e1!3m2!1sid!2sid!4v1774581415242!5m2!1sid!2sid"
                width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>`;
        }

        document.addEventListener('DOMContentLoaded', () => {

            // ── SPA-style routing ────────────────────────────────────────────────
            const routes = {
                '/tentang-kami': 'tentang-kami',
                '/layanan': 'layanan',
                '/kbli': 'kbli',
                '/kontak': 'kontak',
            };

            // Saat F5 di path tertentu → kembalikan ke '/' tanpa reload
            if (window.location.pathname !== '/') {
                window.history.replaceState(null, '', '/');
                window.scrollTo(0, 0);
            }

            // Klik nav-link → smooth scroll + update address bar
            document.querySelectorAll('.nav-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    const path = new URL(this.href).pathname;
                    if (routes[path]) {
                        e.preventDefault();
                        const section = document.getElementById(routes[path]);
                        if (section) section.scrollIntoView({
                            behavior: 'smooth'
                        });
                        window.history.pushState(null, '', path);
                    }
                });
            });

            // ── KBLI accordion (mobile only) ─────────────────────────────────────
            const kbliCards = document.querySelectorAll('.kbli-card');

            kbliCards.forEach(card => {
                card.addEventListener('click', function() {
                    if (window.innerWidth >= 1024) return; // desktop pakai CSS hover

                    const isActive = this.classList.contains('is-active');

                    // Tutup semua
                    kbliCards.forEach(c => c.classList.remove('is-active'));

                    // Toggle card yang diklik
                    if (!isActive) {
                        this.classList.add('is-active');
                        // Scroll card ke tengah layar agar konten terlihat
                        setTimeout(() => {
                            this.scrollIntoView({
                                behavior: 'smooth',
                                block: 'center'
                            });
                        }, 50);
                    }
                });
            });
        });

        // ── Mobile hamburger menu ─────────────────────────────────────────────────
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            const h1 = document.getElementById('ham-1');
            const h2 = document.getElementById('ham-2');
            const h3 = document.getElementById('ham-3');
            const isOpen = !menu.classList.contains('hidden');

            menu.classList.toggle('hidden');
            menu.classList.toggle('flex');

            if (!isOpen) {
                h1.style.transform = 'translateY(7px) rotate(45deg)';
                h2.style.opacity = '0';
                h3.style.transform = 'translateY(-7px) rotate(-45deg)';
            } else {
                h1.style.transform = '';
                h2.style.opacity = '1';
                h3.style.transform = '';
            }
        }
    </script>

</body>

</html>
