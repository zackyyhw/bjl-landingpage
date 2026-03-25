<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PT. Bersama Jaya Lestari</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-800">

    <nav class="bg-white shadow-md fixed w-full z-50 top-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex-shrink-0 flex items-center gap-3">
                    <img class="h-12 w-auto rounded-full" src="{{ asset('images/logo.jpeg') }}" alt="Logo PT. Bersama Jaya Lestari">
                    <span class="font-bold text-xl text-green-800">PT. Bersama Jaya Lestari</span>
                </div>
                <div class="hidden md:flex space-x-8">
                    <a href="/tentang-kami" class="text-gray-600 hover:text-green-700 px-3 py-2 font-medium">Tentang Kami</a>
                    <a href="/layanan" class="text-gray-600 hover:text-green-700 px-3 py-2 font-medium">Sektor Layanan</a>
                    <a href="/kbli" class="text-gray-600 hover:text-green-700 px-3 py-2 font-medium">KBLI</a>
                </div>
                <div class="hidden md:flex">
                    <a href="/kontak" class="bg-green-700 hover:bg-green-800 text-white px-5 py-2 rounded-full font-medium transition-colors">
                        Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <section class="relative bg-green-900 pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <h1 class="text-4xl tracking-tight font-extrabold text-white sm:text-5xl md:text-6xl">
                <span class="block">Membangun Masa Depan Indonesia</span>
                <span class="block text-green-400 mt-2">Secara Bersama, Jaya, Lestari</span>
            </h1>
            <p class="mt-6 max-w-2xl mx-auto text-lg text-green-100">
                Solusi vendor terintegrasi, inovatif, dan berkelanjutan. Dari infrastruktur kendaraan listrik hingga pemenuhan kebutuhan pangan premium.
            </p>
            <div class="mt-10 flex justify-center gap-4">
                <a href="#layanan" class="bg-green-500 hover:bg-green-400 text-green-950 font-bold py-3 px-8 rounded-full shadow-lg transition-transform hover:-translate-y-1">
                    Pelajari Solusi Kami
                </a>
            </div>
        </div>
    </section>

    <section id="tentang-kami" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">Tentang Kami</h2>
            <div class="mt-6 text-gray-600 max-w-3xl mx-auto text-lg leading-relaxed">
                <p>PT. Bersama Jaya Lestari adalah perusahaan penyedia layanan multi-sektor yang fleksibel dan dapat diandalkan. Kami berkomitmen untuk menjadi vendor utama dalam berbagai kegiatan strategis dan kebutuhan operasional perusahaan Anda.</p>
            </div>
        </div>
    </section>

    <section id="layanan" class="py-20 bg-green-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-extrabold text-gray-900">Sektor Unggulan Kami</h2>
                <p class="mt-4 text-gray-600">Proyek-proyek strategis yang sedang dan akan kami jalankan.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-green-100 hover:shadow-2xl transition-shadow">
                    <div class="h-64 bg-green-200 flex items-center justify-center">
                        <span class="text-green-800 font-medium">[Gambar Ilustrasi EV Charger Vinfast]</span>
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">Infrastruktur EV Vinfast</h3>
                        <p class="text-gray-600">Penyedia titik lokasi dan instalasi fasilitas pengisian daya (EV Charging Station) untuk ekosistem mobil listrik Vinfast dalam waktu dekat.</p>
                    </div>
                </div>
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-green-100 hover:shadow-2xl transition-shadow">
                    <div class="h-64 bg-green-200 flex items-center justify-center">
                        <span class="text-green-800 font-medium">[Gambar Ilustrasi Pangan Hotel]</span>
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">Pasokan Pangan Premium</h3>
                        <p class="text-gray-600">Kerja sama penyediaan bahan pangan segar dan berkualitas tinggi untuk kebutuhan kuliner hotel berbintang (Coming Soon).</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="kbli" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-extrabold text-green-900">Bidang Usaha (KBLI)</h2>
            <p class="mt-4 text-gray-600 mb-10">Berikut adalah daftar Klasifikasi Baku Lapangan Usaha Indonesia (KBLI) resmi kami.</p>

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

    <footer id="kontak" class="bg-green-950 text-green-200 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <h3 class="text-white text-xl font-bold mb-4">PT. Bersama Jaya Lestari</h3>
                <p class="text-sm">Solusi vendor terintegrasi yang inovatif dan berkelanjutan untuk berbagai sektor.</p>
            </div>
            <div>
                <h3 class="text-white text-lg font-bold mb-4">Kontak</h3>
                <ul class="space-y-2 text-sm">
                    <li>📞 [Nomor Telepon]</li>
                    <li>📧 [Email Perusahaan]</li>
                    <li>📍 [Alamat Kantor]</li>
                </ul>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 pt-8 border-t border-green-800 text-sm text-center">
            &copy; {{ date('Y') }} PT. Bersama Jaya Lestari. All rights reserved.
        </div>
    </footer>

</body>
</html>
