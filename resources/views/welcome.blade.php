<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PT. Bersama Jaya Lestari</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-50 text-gray-800">

    <nav class="fixed w-full z-50 top-0 transition-all duration-400 shadow-md" id="navbar"
        style="background:rgba(255,255,255,0.85); backdrop-filter:blur(12px); -webkit-backdrop-filter:blur(12px); border-bottom:1px solid rgba(16,185,129,0.15); ">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-[80px]">

            {{-- Logo --}}
            <a href="/" class="flex items-center gap-3 shrink-0">
                <img class="h-15 w-15 rounded-full object-cover border-2 border-emerald-600"
                    src="{{ asset('images/logo.jpg') }}" alt="Logo PT. Bersama Jaya Lestari">
                <div class="flex flex-col leading-none">
                    <span class="text-md font-medium text-gray-400 uppercase tracking-widest">PT.</span>
                    <span class="text-2xl font-bold text-green-900">Bersama Jaya Lestari</span>
                </div>
            </a>

            {{-- Desktop Links --}}
            <div class="hidden md:flex items-center gap-1">
                <a href="/tentang-kami"
                    class="nav-link relative text-gray-500 hover:text-green-800 text-sm font-medium px-4 py-2 rounded-lg hover:bg-emerald-50 transition-all duration-200 group">
                    Tentang Kami
                    <span
                        class="absolute bottom-1 left-4 right-4 h-[2px] bg-emerald-500 rounded-full scale-x-0 group-hover:scale-x-100 transition-transform duration-250 origin-left"></span>
                </a>
                <a href="/layanan"
                    class="nav-link relative text-gray-500 hover:text-green-800 text-sm font-medium px-4 py-2 rounded-lg hover:bg-emerald-50 transition-all duration-200 group">
                    Sektor Layanan
                    <span
                        class="absolute bottom-1 left-4 right-4 h-[2px] bg-emerald-500 rounded-full scale-x-0 group-hover:scale-x-100 transition-transform duration-250 origin-left"></span>
                </a>
                <a href="/kbli"
                    class="nav-link relative text-gray-500 hover:text-green-800 text-sm font-medium px-4 py-2 rounded-lg hover:bg-emerald-50 transition-all duration-200 group">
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
                <img src="{{ asset('images/logo.jpg') }}" alt="Logo PT. Bersama Jaya Lestari"
                    class="h-28 w-28 sm:h-36 sm:w-36 rounded-full shadow-2xl border-4 border-white ring-4 ring-emerald-300/50 object-cover">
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
                    class="nav-link bg-green-800 hover:bg-green-600  text-white text-lg font-bold py-3 px-8 rounded-full shadow-lg transition-transform hover:-translate-y-1">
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

                    <img src="{{ asset('images/man-opening-cars-charge-socket-holding-charger-charge-station.jpg') }}"
                        alt="EV Car Charging"
                        class="rounded-2xl shadow-2xl object-cover w-full h-[300px] lg:h-[380px] border-4 border-white">

                    <div class="absolute -bottom-6 -left-6 bg-white p-5 rounded-xl shadow-xl flex items-center gap-4 border border-gray-100 animate-bounce"
                        style="animation-duration: 3s;">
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
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900">Sektor Unggulan Kami</h2>
                <p class="mt-4 text-gray-600">Proyek-proyek strategis yang sedang dan akan kami jalankan.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <div
                    class="bg-white rounded-2xl shadow-xl overflow-hidden border border-green-100 hover:shadow-2xl transition-shadow">
                    <div class="h-64 bg-green-200 flex items-center justify-center">
                        <span class="text-green-800 font-medium">[Gambar Ilustrasi EV Charger Vinfast]
                            <img src="{{ asset('images/charging-station-vinfast.jpg') }}"
                                alt="EV Car Charging">
                        </span>
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">Infrastruktur EV Vinfast</h3>
                        <p class="text-gray-600">Penyedia titik lokasi dan instalasi fasilitas pengisian daya (EV
                            Charging Station) untuk ekosistem mobil listrik Vinfast dalam waktu dekat.</p>
                    </div>
                </div>
                <div
                    class="bg-white rounded-2xl shadow-xl overflow-hidden border border-green-100 hover:shadow-2xl transition-shadow">
                    <div class="h-64 bg-green-200 flex items-center justify-center">
                        <span class="text-green-800 font-medium">[Gambar Ilustrasi Pangan Hotel]</span>
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">Pasokan Pangan Premium</h3>
                        <p class="text-gray-600">Kerja sama penyediaan bahan pangan segar dan berkualitas tinggi untuk
                            kebutuhan kuliner hotel berbintang (Coming Soon).</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="kbli"
        class="relative min-h-[calc(100vh-80px)] flex items-center py-10 bg-white scroll-mt-20 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-green-900">Bidang Usaha (KBLI)</h2>
            <p class="mt-4 text-gray-600 mb-10">Berikut adalah daftar Klasifikasi Baku Lapangan Usaha Indonesia (KBLI)
                resmi kami.</p>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                <div class="bg-green-50 p-6 rounded-xl border border-green-200">
                    <h4 class="font-bold text-green-800 text-xl">[KBLI 1]</h4>
                    <p class="text-sm text-gray-600 mt-2">Deskripsi bidang usaha KBLI 1...</p>
                </div>
                <div class="bg-green-50 p-6 rounded-xl border border-green-200">
                    <h4 class="font-bold text-green-800 text-xl">[KBLI 2]</h4>
                    <p class="text-sm text-gray-600 mt-2">Deskripsi bidang usaha KBLI 2...</p>
                </div>
                <div class="bg-green-50 p-6 rounded-xl border border-green-200">
                    <h4 class="font-bold text-green-800 text-xl">[KBLI 3]</h4>
                    <p class="text-sm text-gray-600 mt-2">Deskripsi bidang usaha KBLI 3...</p>
                </div>
            </div>
        </div>
    </section>

    <footer id="kontak" class="bg-green-950 text-green-200 py-12 ">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <h3 class="text-white text-xl font-bold mb-4">PT. Bersama Jaya Lestari</h3>
                <p class="text-sm">Solusi vendor terintegrasi yang inovatif dan berkelanjutan untuk berbagai sektor.
                </p>
            </div>
            <div>
                <h3 class="text-white text-lg font-bold mb-4">Kontak</h3>
                <ul class="space-y-2 text-sm">
                    <li>[085122333974]</li>
                    <li>[bjlestari22@gmail.com]</li>
                    <li>[Alamat Kantor]</li>
                </ul>
            </div>
            <div>
                <h3 class="text-white text-lg font-bold mb-4">Lokasi Kami</h3>
                <div
                    class="w-full h-48 rounded-xl overflow-hidden shadow-lg border border-green-800/50 bg-green-900/50">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.66646695627!2d106.82496411537025!3d-6.175392395529452!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5d2e764b12d%3A0x3d2ad6e1e0e9bcc8!2sMonumen%20Nasional!5e0!3m2!1sid!2sid!4v1670000000000!5m2!1sid!2sid"
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        class="grayscale contrast-125 opacity-90 hover:grayscale-0 hover:opacity-100 transition-all duration-500">
                    </iframe>
                </div>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 pt-8 border-t border-green-800 text-sm text-center">
            &copy; {{ date('Y') }} PT. Bersama Jaya Lestari. All rights reserved.
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const routes = {
                '/tentang-kami': 'tentang-kami',
                '/layanan': 'layanan',
                '/kbli': 'kbli',
                '/kontak': 'kontak'
            };

            // 1. Fungsi untuk menggulir otomatis saat URL diakses langsung (misal di-refresh di /kbli)
            const currentPath = window.location.pathname;
            if (routes[currentPath]) {
                setTimeout(() => {
                    const section = document.getElementById(routes[currentPath]);
                    if (section) section.scrollIntoView({
                        behavior: 'smooth'
                    });
                }, 100);
            }

            // 2. Fungsi untuk mengubah URL dan menggulir saat link diklik
            const navLinks = document.querySelectorAll('.nav-link');
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    const url = new URL(this.href);
                    const path = url.pathname;

                    if (routes[path]) {
                        e.preventDefault(); // Mencegah browser melakukan loading/refresh

                        // Gulir ke bagian yang dituju
                        const section = document.getElementById(routes[path]);
                        if (section) section.scrollIntoView({
                            behavior: 'smooth'
                        });

                        // Ubah tulisan URL di address bar (History API)
                        window.history.pushState(null, '', path);
                    }
                });
            });
        })

        (function() {
            const nav = document.getElementById('navbar');
            window.addEventListener('scroll', () => {
                if (window.scrollY > 20) {
                    nav.style.background = 'rgba(255,255,255,0.97)';
                    nav.style.boxShadow = '0 4px 24px rgba(0,100,50,0.08)';
                    nav.style.borderBottom = '1px solid rgba(16,185,129,0.2)';
                } else {
                    nav.style.background = 'rgba(255,255,255,0.85)';
                    nav.style.boxShadow = 'none';
                    nav.style.borderBottom = '1px solid rgba(16,185,129,0.15)';
                }
            });
        })();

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
                h2.style.opacity = '';
                h3.style.transform = '';
            }
        }
    </script>
</body>

</html>
