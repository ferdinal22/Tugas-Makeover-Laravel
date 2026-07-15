<!-- HERO -->
<section class="relative overflow-hidden bg-gradient-to-br from-slate-950 via-blue-950 to-indigo-900">

    <!-- Navbar -->
    <nav class="container mx-auto px-8 py-7 flex justify-between items-center">
        <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ferdinal Studio | Jasa Pembuatan Website</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="bg-slate-100">


        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-xl bg-blue-600 flex items-center justify-center text-white text-2xl font-bold">
                F
            </div>

            <div>
                <h1 class="text-2xl font-extrabold text-white">
                    Ferdinal Studio
                </h1>

                <p class="text-blue-200 text-sm">
                    Web Development
                </p>
            </div>
        </div>

        <div class="hidden lg:flex gap-10 text-white">

            <a href="#" class="hover:text-blue-400 duration-300">
                Home
            </a>

            <a href="#about" class="hover:text-blue-400 duration-300">
                About
            </a>

            <a href="#services" class="hover:text-blue-400 duration-300">
                Services
            </a>

            <a href="#portfolio" class="hover:text-blue-400 duration-300">
                Portfolio
            </a>

            <a href="#contact" class="hover:text-blue-400 duration-300">
                Contact
            </a>

        </div>

        <a href="#contact"
            class="hidden lg:block bg-blue-600 hover:bg-blue-700 duration-300 text-white px-6 py-3 rounded-full font-semibold">

            Free Consultation

        </a>

    </nav>



    <!-- Hero -->

    <div class="container mx-auto px-8 py-20">

        <div class="grid lg:grid-cols-2 items-center gap-20">

            <div>

                <span class="bg-blue-700 text-white px-5 py-2 rounded-full">
                    🚀 Professional Web Development
                </span>

                <h1 class="text-6xl font-black text-white leading-tight mt-8">

                    Build Your

                    <span class="text-blue-400">
                        Business Website
                    </span>

                    With Modern Design

                </h1>

                <p class="text-blue-100 mt-8 text-xl leading-9">

                    Kami membantu UMKM, perusahaan, sekolah,
                    startup hingga instansi pemerintah membuat
                    website profesional yang cepat, modern,
                    responsive, dan SEO Friendly.

                </p>

                <div class="flex gap-5 mt-10">

                    <a href="#contact"
                        class="bg-blue-600 hover:bg-blue-700 duration-300 text-white px-8 py-4 rounded-full font-bold">

                        Konsultasi Gratis

                    </a>

                    <a href="#portfolio"
                        class="border border-white text-white px-8 py-4 rounded-full hover:bg-white hover:text-black duration-300">

                        Portfolio

                    </a>

                </div>

                <div class="flex flex-wrap items-center gap-4 mt-10">

    <div class="flex items-center gap-2 bg-white/10 backdrop-blur-lg px-4 py-2 rounded-full">

        <span class="text-green-400">●</span>

        <span class="text-white text-sm">
            Online 24 Jam
        </span>

    </div>

    <div class="flex items-center gap-2 bg-white/10 backdrop-blur-lg px-4 py-2 rounded-full">

        ⭐⭐⭐⭐⭐

        <span class="text-white text-sm">
            Rating 5.0
        </span>

    </div>

    <div class="flex items-center gap-2 bg-white/10 backdrop-blur-lg px-4 py-2 rounded-full">

        👨‍💻

        <span class="text-white text-sm">
            Developer Berpengalaman
        </span>

    </div>

</div>`

                <div class="grid grid-cols-3 gap-10 mt-16">

                    <div>

                        <h2 class="text-4xl font-bold text-white">
                            150+
                        </h2>

                        <p class="text-blue-200">
                            Website
                        </p>

                    </div>

                    <div>

                        <h2 class="text-4xl font-bold text-white">
                            98%
                        </h2>

                        <p class="text-blue-200">
                            Client Satisfaction
                        </p>

                    </div>

                    <div>

                        <h2 class="text-4xl font-bold text-white">
                            5+
                        </h2>

                        <p class="text-blue-200">
                            Years Experience
                        </p>

                    </div>

                </div>

            </div>



            <!-- kanan -->

            <div class="relative">

                <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">

                    <img
                        src="https://images.unsplash.com/photo-1498050108023-c5249f4df085"
                        class="w-full h-[600px] object-cover">

                </div>

                <div class="absolute -bottom-8 -left-8 bg-white rounded-2xl p-6 shadow-xl">

                    <h2 class="font-bold text-2xl">
                        150+
                    </h2>

                    <p class="text-gray-500">
                        Successful Projects
                    </p>

                </div>

                <div class="absolute top-10 -right-10 bg-blue-600 rounded-2xl p-6 text-white shadow-xl">

                    <h2 class="font-bold text-2xl">
                        ⭐⭐⭐⭐⭐
                    </h2>

                    <p>
                        Trusted by Clients
                    </p>

                </div>

            </div>

        </div>

    </div>
<div class="bg-slate-950 py-14">

    <div class="max-w-7xl mx-auto px-8">

        <h2 class="text-center text-slate-400 mb-10 uppercase tracking-widest">

            Teknologi Yang Kami Gunakan

        </h2>

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">

            @php
                $techs = [
                    'Laravel',
                    'PHP',
                    'MySQL',
                    'Tailwind',
                    'Bootstrap',
                    'JavaScript'
                ];
            @endphp

            @foreach($techs as $tech)

                <div class="bg-slate-900 rounded-2xl p-6 text-center border border-slate-800 hover:border-blue-500 hover:-translate-y-2 duration-300">

                    <h3 class="text-white font-bold">

                        {{ $tech }}

                    </h3>

                </div>

            @endforeach

        </div>

    </div>

</div>
</section>
<!-- SERVICES -->
<section id="services" class="py-28 bg-white">

    <div class="max-w-7xl mx-auto px-8">

        <div class="text-center">

            <span class="bg-blue-100 text-blue-700 px-5 py-2 rounded-full font-semibold">
                Layanan Kami
            </span>

            <h2 class="text-5xl font-black mt-6 text-slate-900">
                Solusi Digital Untuk Bisnis Anda
            </h2>

            <p class="text-slate-500 mt-6 max-w-3xl mx-auto text-lg leading-8">
                Kami menyediakan layanan pembuatan website modern, cepat,
                responsif dan sesuai kebutuhan bisnis maupun instansi Anda.
            </p>

        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mt-20">

            <!-- Card 1 -->
            <div class="group bg-white rounded-3xl p-10 shadow-lg border hover:border-blue-500 hover:-translate-y-3 duration-500">

                <div class="w-20 h-20 rounded-2xl bg-blue-100 flex items-center justify-center text-5xl">
                    💼
                </div>

                <h3 class="text-2xl font-bold mt-8">
                    Company Profile
                </h3>

                <p class="text-slate-500 mt-4 leading-8">
                    Website profesional untuk memperkenalkan perusahaan,
                    meningkatkan kredibilitas dan kepercayaan pelanggan.
                </p>

            </div>

            <!-- Card 2 -->
            <div class="group bg-white rounded-3xl p-10 shadow-lg border hover:border-blue-500 hover:-translate-y-3 duration-500">

                <div class="w-20 h-20 rounded-2xl bg-green-100 flex items-center justify-center text-5xl">
                    🛒
                </div>

                <h3 class="text-2xl font-bold mt-8">
                    Toko Online
                </h3>

                <p class="text-slate-500 mt-4 leading-8">
                    Website e-commerce lengkap dengan katalog,
                    pembayaran online dan dashboard admin.
                </p>

            </div>

            <!-- Card 3 -->
            <div class="group bg-white rounded-3xl p-10 shadow-lg border hover:border-blue-500 hover:-translate-y-3 duration-500">

                <div class="w-20 h-20 rounded-2xl bg-purple-100 flex items-center justify-center text-5xl">
                    🏫
                </div>

                <h3 class="text-2xl font-bold mt-8">
                    Website Sekolah
                </h3>

                <p class="text-slate-500 mt-4 leading-8">
                    Website sekolah lengkap dengan berita,
                    PPDB online dan sistem informasi akademik.
                </p>

            </div>

            <!-- Card 4 -->
            <div class="group bg-white rounded-3xl p-10 shadow-lg border hover:border-blue-500 hover:-translate-y-3 duration-500">

                <div class="w-20 h-20 rounded-2xl bg-yellow-100 flex items-center justify-center text-5xl">
                    ⚙️
                </div>

                <h3 class="text-2xl font-bold mt-8">
                    Sistem Informasi
                </h3>

                <p class="text-slate-500 mt-4 leading-8">
                    Pembuatan sistem informasi berbasis web
                    sesuai kebutuhan perusahaan dan instansi.
                </p>

            </div>

            <!-- Card 5 -->
            <div class="group bg-white rounded-3xl p-10 shadow-lg border hover:border-blue-500 hover:-translate-y-3 duration-500">

                <div class="w-20 h-20 rounded-2xl bg-red-100 flex items-center justify-center text-5xl">
                    📱
                </div>

                <h3 class="text-2xl font-bold mt-8">
                    Landing Page
                </h3>

                <p class="text-slate-500 mt-4 leading-8">
                    Landing page modern untuk promosi produk,
                    jasa maupun event dengan desain premium.
                </p>

            </div>

            <!-- Card 6 -->
            <div class="group bg-white rounded-3xl p-10 shadow-lg border hover:border-blue-500 hover:-translate-y-3 duration-500">

                <div class="w-20 h-20 rounded-2xl bg-cyan-100 flex items-center justify-center text-5xl">
                    🔧
                </div>

                <h3 class="text-2xl font-bold mt-8">
                    Maintenance
                </h3>

                <p class="text-slate-500 mt-4 leading-8">
                    Perawatan website, update fitur,
                    backup data dan peningkatan keamanan.
                </p>

            </div>

        </div>

    </div>

</section>
<!-- SERVICES -->
<section id="services" class="py-24 bg-slate-50">

    <div class="max-w-7xl mx-auto px-8">

        <div class="text-center mb-16">

            <span class="text-blue-600 font-bold uppercase tracking-widest">
                OUR SERVICES
            </span>

            <h2 class="text-5xl font-black text-slate-900 mt-4">
                Layanan Kami
            </h2>

            <p class="text-gray-500 text-lg mt-5 max-w-2xl mx-auto">
                Kami menyediakan berbagai layanan pembuatan website profesional
                untuk membantu bisnis berkembang secara digital.
            </p>

        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

            <!-- Card 1 -->
            <div class="bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl hover:-translate-y-3 duration-300">

                <div class="w-16 h-16 rounded-2xl bg-blue-100 flex items-center justify-center text-3xl mb-6">
                    💻
                </div>

                <h3 class="text-2xl font-bold mb-4">
                    Company Profile
                </h3>

                <p class="text-gray-600 leading-8">
                    Website profesional untuk perusahaan, sekolah,
                    instansi pemerintah maupun organisasi.
                </p>

            </div>

            <!-- Card 2 -->
            <div class="bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl hover:-translate-y-3 duration-300">

                <div class="w-16 h-16 rounded-2xl bg-green-100 flex items-center justify-center text-3xl mb-6">
                    🛒
                </div>

                <h3 class="text-2xl font-bold mb-4">
                    E-Commerce
                </h3>

                <p class="text-gray-600 leading-8">
                    Toko online modern lengkap dengan pembayaran,
                    dashboard admin dan manajemen produk.
                </p>

            </div>

            <!-- Card 3 -->
            <div class="bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl hover:-translate-y-3 duration-300">

                <div class="w-16 h-16 rounded-2xl bg-purple-100 flex items-center justify-center text-3xl mb-6">
                    📱
                </div>

                <h3 class="text-2xl font-bold mb-4">
                    Landing Page
                </h3>

                <p class="text-gray-600 leading-8">
                    Landing page modern dengan desain premium
                    untuk meningkatkan penjualan bisnis Anda.
                </p>

            </div>

            <!-- Card 4 -->
            <div class="bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl hover:-translate-y-3 duration-300">

                <div class="w-16 h-16 rounded-2xl bg-yellow-100 flex items-center justify-center text-3xl mb-6">
                    ⚡
                </div>

                <h3 class="text-2xl font-bold mb-4">
                    Web Application
                </h3>

                <p class="text-gray-600 leading-8">
                    Sistem informasi berbasis web seperti
                    POS, Inventory, ERP, HRM dan lainnya.
                </p>

            </div>

            <!-- Card 5 -->
            <div class="bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl hover:-translate-y-3 duration-300">

                <div class="w-16 h-16 rounded-2xl bg-red-100 flex items-center justify-center text-3xl mb-6">
                    🚀
                </div>

                <h3 class="text-2xl font-bold mb-4">
                    SEO Optimization
                </h3>

                <p class="text-gray-600 leading-8">
                    Optimasi website agar tampil di halaman pertama
                    Google dan mendapatkan lebih banyak pelanggan.
                </p>

            </div>

            <!-- Card 6 -->
            <div class="bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl hover:-translate-y-3 duration-300">

                <div class="w-16 h-16 rounded-2xl bg-cyan-100 flex items-center justify-center text-3xl mb-6">
                    🔧
                </div>

                <h3 class="text-2xl font-bold mb-4">
                    Maintenance
                </h3>

                <p class="text-gray-600 leading-8">
                    Update, backup, keamanan dan maintenance
                    website secara berkala.
                </p>

            </div>

        </div>

    </div>

</section>
<!-- PORTFOLIO -->
<section id="portfolio" class="py-24 bg-slate-900">

    <div class="max-w-7xl mx-auto px-8">

        <div class="text-center mb-16">

            <span class="text-blue-400 font-bold uppercase tracking-widest">
                PORTFOLIO
            </span>

            <h2 class="text-5xl font-black text-white mt-4">
                Project Terbaru Kami
            </h2>

            <p class="text-slate-300 mt-5 text-lg max-w-3xl mx-auto">
                Beberapa website yang telah kami kerjakan untuk berbagai
                jenis bisnis dan instansi.
            </p>

        </div>

        <div class="grid lg:grid-cols-3 gap-10">

            <!-- Project 1 -->
            <div class="bg-slate-800 rounded-3xl overflow-hidden shadow-xl hover:-translate-y-3 duration-300">

                <img
                src="https://images.unsplash.com/photo-1460925895917-afdab827c52f"
                class="w-full h-60 object-cover">

                <div class="p-8">

                    <span class="bg-blue-600 px-4 py-2 rounded-full text-white text-sm">
                        Company Profile
                    </span>

                    <h3 class="text-2xl text-white font-bold mt-6">
                        PT Maju Bersama
                    </h3>

                    <p class="text-slate-300 mt-4 leading-8">
                        Website perusahaan modern dengan dashboard admin
                        dan tampilan premium.
                    </p>

                    <button
                    class="mt-8 bg-blue-600 hover:bg-blue-700 px-6 py-3 rounded-xl text-white font-semibold duration-300">
                        View Project
                    </button>

                </div>

            </div>

            <!-- Project 2 -->
            <div class="bg-slate-800 rounded-3xl overflow-hidden shadow-xl hover:-translate-y-3 duration-300">

                <img
                src="https://images.unsplash.com/photo-1556740749-887f6717d7e4"
                class="w-full h-60 object-cover">

                <div class="p-8">

                    <span class="bg-green-600 px-4 py-2 rounded-full text-white text-sm">
                        E-Commerce
                    </span>

                    <h3 class="text-2xl text-white font-bold mt-6">
                        Toko Elektronik
                    </h3>

                    <p class="text-slate-300 mt-4 leading-8">
                        Website penjualan online lengkap dengan
                        pembayaran digital.
                    </p>

                    <button
                    class="mt-8 bg-blue-600 hover:bg-blue-700 px-6 py-3 rounded-xl text-white font-semibold duration-300">
                        View Project
                    </button>

                </div>

            </div>

            <!-- Project 3 -->
            <div class="bg-slate-800 rounded-3xl overflow-hidden shadow-xl hover:-translate-y-3 duration-300">

                <img
                src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3"
                class="w-full h-60 object-cover">

                <div class="p-8">

                    <span class="bg-purple-600 px-4 py-2 rounded-full text-white text-sm">
                        School Website
                    </span>

                    <h3 class="text-2xl text-white font-bold mt-6">
                        SMA Negeri Digital
                    </h3>

                    <p class="text-slate-300 mt-4 leading-8">
                        Website sekolah lengkap dengan PPDB,
                        berita dan e-learning.
                    </p>

                    <button
                    class="mt-8 bg-blue-600 hover:bg-blue-700 px-6 py-3 rounded-xl text-white font-semibold duration-300">
                        View Project
                    </button>

                </div>

            </div>

        </div>

    </div>

</section>
<!-- WHY CHOOSE US -->
<section class="py-24 bg-white">

    <div class="max-w-7xl mx-auto px-8">

        <div class="grid lg:grid-cols-2 gap-20 items-center">

            <!-- kiri -->

            <div>

                <span class="text-blue-600 font-bold uppercase tracking-widest">
                    WHY CHOOSE US
                </span>

                <h2 class="text-5xl font-black text-slate-900 mt-5 leading-tight">

                    Kenapa Memilih
                    Ferdinal Studio?

                </h2>

                <p class="text-slate-600 mt-8 text-lg leading-9">

                    Kami tidak hanya membuat website yang indah,
                    tetapi juga membantu bisnis berkembang melalui
                    desain modern, performa tinggi, keamanan maksimal
                    dan optimasi SEO.

                </p>

                <div class="mt-10 space-y-6">

                    <div class="flex gap-5">

                        <div class="w-14 h-14 rounded-xl bg-blue-100 flex items-center justify-center text-2xl">
                            ✔️
                        </div>

                        <div>

                            <h4 class="font-bold text-xl">
                                Responsive Design
                            </h4>

                            <p class="text-slate-500 mt-2">
                                Tampilan sempurna di HP, Tablet dan Desktop.
                            </p>

                        </div>

                    </div>

                    <div class="flex gap-5">

                        <div class="w-14 h-14 rounded-xl bg-green-100 flex items-center justify-center text-2xl">
                            ⚡
                        </div>

                        <div>

                            <h4 class="font-bold text-xl">
                                Loading Cepat
                            </h4>

                            <p class="text-slate-500 mt-2">
                                Website ringan dengan performa tinggi.
                            </p>

                        </div>

                    </div>

                    <div class="flex gap-5">

                        <div class="w-14 h-14 rounded-xl bg-yellow-100 flex items-center justify-center text-2xl">
                            🔒
                        </div>

                        <div>

                            <h4 class="font-bold text-xl">
                                Aman & Terpercaya
                            </h4>

                            <p class="text-slate-500 mt-2">
                                Menggunakan standar keamanan website modern.
                            </p>

                        </div>

                    </div>

                    <div class="flex gap-5">

                        <div class="w-14 h-14 rounded-xl bg-pink-100 flex items-center justify-center text-2xl">
                            📈
                        </div>

                        <div>

                            <h4 class="font-bold text-xl">
                                SEO Friendly
                            </h4>

                            <p class="text-slate-500 mt-2">
                                Website lebih mudah ditemukan di Google.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

            <!-- kanan -->

            <div class="grid grid-cols-2 gap-8">

                <div class="bg-blue-600 rounded-3xl p-10 text-white text-center shadow-xl">

                    <h2 class="text-5xl font-black">
                        150+
                    </h2>

                    <p class="mt-3">
                        Project
                    </p>

                </div>

                <div class="bg-slate-900 rounded-3xl p-10 text-white text-center shadow-xl">

                    <h2 class="text-5xl font-black">
                        98%
                    </h2>

                    <p class="mt-3">
                        Client Satisfaction
                    </p>

                </div>

                <div class="bg-white rounded-3xl p-10 text-center shadow-xl border">

                    <h2 class="text-5xl font-black text-blue-600">
                        5+
                    </h2>

                    <p class="mt-3 text-slate-600">
                        Years Experience
                    </p>

                </div>

                <div class="bg-gradient-to-r from-blue-600 to-cyan-500 rounded-3xl p-10 text-center text-white shadow-xl">

                    <h2 class="text-5xl font-black">
                        24/7
                    </h2>

                    <p class="mt-3">
                        Support
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>
</body>
</html>
<nav class="sticky top-0 z-50 backdrop-blur-xl bg-slate-900/70 border-b border-white/10">

    <div class="max-w-7xl mx-auto px-8">

        <div class="flex items-center justify-between h-24">

            <!-- Logo -->
            <div class="flex items-center gap-4">

                <div class="w-14 h-14 rounded-2xl bg-gradient-to-r from-blue-500 to-cyan-400 flex items-center justify-center shadow-lg">

                    <span class="text-white text-2xl font-black">
                        F
                    </span>

                </div>

                <div>

                    <h1 class="text-3xl font-black text-white">
                        Ferdinal Studio
                    </h1>

                    <p class="text-slate-400 text-sm">
                        Website Development Agency
                    </p>

                </div>

            </div>

            <!-- Menu -->
            <div class="hidden lg:flex items-center gap-10">

                <a href="#home" class="text-slate-300 hover:text-blue-400 duration-300">
                    Home
                </a>

                <a href="#services" class="text-slate-300 hover:text-blue-400 duration-300">
                    Services
                </a>

                <a href="#about" class="text-slate-300 hover:text-blue-400 duration-300">
                    About
                </a>

                <a href="#portfolio" class="text-slate-300 hover:text-blue-400 duration-300">
                    Portfolio
                </a>

                <a href="#contact" class="text-slate-300 hover:text-blue-400 duration-300">
                    Contact
                </a>

            </div>

            <!-- Button -->
            <a href="#contact"
                class="hidden lg:inline-flex items-center px-7 py-3 rounded-full bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-semibold shadow-lg hover:scale-105 duration-300">

                Konsultasi Gratis

            </a>

        </div>

    </div>

</nav>