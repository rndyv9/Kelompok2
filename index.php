<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Nexis Web Solutions</title>

    <!-- Icon -->
    <link rel="icon" type="image/jpeg" href="icon_cropped.png">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
    
    <!-- Font Awesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        darkBg: '#070a12',
                        glassBg: 'rgba(255, 255, 255, 0.03)',
                        glassBorder: 'rgba(255, 255, 255, 0.1)',
                        accentPurple: '#4f46e5',
                        accentBlue: '#06b6d4',
                    }
                }
            }
        }
    </script>
    
    <!-- Custom Style Scrollbar & Glassmorphism -->
    <style>
        body {
            background-color: #070a12;
            color: #f3f4f6;
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        ::-webkit-scrollbar-track {
            background: #070a12;
        }
        ::-webkit-scrollbar-thumb {
            background: #1e1b4b;
            border-radius: 5px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #4f46e5;
        }

        /* Glassmorphism Effect */
        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.3s ease;
        }
        .glass-card:hover {
            border-color: rgba(99, 102, 241, 0.4);
            transform: translateY(-4px);
            box-shadow: 0 10px 30px -10px rgba(79, 70, 229, 0.3);
        }

        /* Ambient Glow Effect */
        .glow-left {
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(79,70,229,0.15) 0%, rgba(0,0,0,0) 70%);
            top: -100px;
            left: -150px;
            z-index: 0;
            pointer-events: none;
        }
        .glow-right {
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(6,182,212,0.12) 0%, rgba(0,0,0,0) 70%);
            top: 400px;
            right: -200px;
            z-index: 0;
            pointer-events: none;
        }
    </style>
</head>
<body class="relative">

    <!-- Ambient Glow BG -->
    <div class="glow-left"></div>
    <div class="glow-right"></div>

    <!-- TopAppBar / Navigasi -->
    <header class="fixed top-0 w-full z-50 bg-[#070a12]/80 backdrop-blur-md border-b border-white/10">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <!-- Logo & Brand Name -->
            <a href="#" class="flex items-center gap-3">
                <img src="1.jpeg" alt="Nexis Logo" class="h-10 w-10 object-cover rounded-xl border border-white/20">
                <span class="text-xl font-bold tracking-tight text-white">Nexis <span class="text-indigo-400">Web</span></span>
            </a>

            <!-- Desktop Nav Menu -->
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-300">
                <a href="#about" class="hover:text-indigo-400 transition-colors">Tentang</a>
                <a href="#services" class="hover:text-indigo-400 transition-colors">Layanan</a>
                <a href="#process" class="hover:text-indigo-400 transition-colors">Proses</a>
                <a href="#pricing" class="hover:text-indigo-400 transition-colors">Harga</a>
                <a href="#portfolio" class="hover:text-indigo-400 transition-colors">Portofolio</a>
                <a href="#faq" class="hover:text-indigo-400 transition-colors">FAQ</a>
            </nav>

            <!-- Nav CTA -->
            <div class="hidden md:block">
                <button onclick="handleWaClick('Nav CTA')" class="bg-emerald-500 hover:bg-emerald-400 text-black font-semibold text-sm px-5 py-2.5 rounded-full transition-all flex items-center gap-2 shadow-lg shadow-emerald-500/20">
                    <i class="fa-brands fa-whatsapp text-lg"></i>
                    <span>Konsultasi</span>
                </button>
            </div>

            <!-- Mobile Hamburger -->
            <button id="mobile-menu-btn" class="md:hidden text-gray-300 focus:outline-none text-2xl">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div id="mobile-menu" class="hidden md:hidden bg-[#0a0f1d] border-b border-white/10 px-6 py-4 flex-col gap-4 text-sm text-gray-300">
            <a href="#about" class="mobile-link">Tentang</a>
            <a href="#services" class="mobile-link">Layanan</a>
            <a href="#process" class="mobile-link">Proses</a>
            <a href="#pricing" class="mobile-link">Harga</a>
            <a href="#portfolio" class="mobile-link">Portofolio</a>
            <a href="#faq" class="mobile-link">FAQ</a>
            <button onclick="handleWaClick('Mobile Menu CTA')" class="bg-indigo-600 text-white font-semibold py-2.5 rounded-xl flex items-center justify-center gap-2">
                <i class="fa-brands fa-whatsapp text-lg"></i> Konsultasi WhatsApp
            </button>
        </div>
    </header>

    <main class="relative z-10 pt-28">

        <!-- Hero Section -->
        <section class="max-w-7xl mx-auto px-6 py-16 text-center flex flex-col items-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass-card text-indigo-300 text-xs font-semibold uppercase tracking-wider mb-8">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                Studio Rekayasa Perangkat Lunak & Web
            </div>
            
            <h1 class="text-4xl md:text-6xl lg:text-7xl font-extrabold tracking-tight text-white max-w-4xl leading-tight mb-6">
                Bridging Ideas into <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-cyan-400">High-Performing</span> Digital Experiences.
            </h1>
            
            <p class="text-gray-400 text-lg md:text-xl max-w-2xl mb-10 leading-relaxed">
                Solusi rekayasa website dan aplikasi web yang dirancang khusus untuk kecepatan tinggi, keamanan tingkat enterprise, dan akselerasi pertumbuhan bisnis (ROI-driven).
            </p>

            <div class="flex flex-col sm:flex-row gap-4 w-full sm:w-auto">
                <button onclick="handleWaClick('Hero Section')" class="bg-emerald-500 hover:bg-emerald-400 text-gray-950 font-bold px-8 py-4 rounded-full transition-all flex items-center justify-center gap-3 shadow-lg shadow-emerald-500/20">
                    <i class="fa-brands fa-whatsapp text-xl"></i>
                    <span>Konsultasi Gratis via WhatsApp</span>
                </button>
                <a href="#pricing" class="glass-card hover:bg-white/5 text-white font-semibold px-8 py-4 rounded-full transition-all flex items-center justify-center">
                    Lihat Paket Harga
                </a>
            </div>

            <!-- Metrik Performa (Animated Counter) -->
            <div id="stats-section" class="grid grid-cols-2 md:grid-cols-4 gap-6 w-full max-w-5xl mt-20">
                <div class="glass-card p-6 rounded-2xl">
                    <div class="text-3xl md:text-4xl font-extrabold text-indigo-400 mb-1"><span class="counter" data-target="100">0</span>%</div>
                    <div class="text-xs md:text-sm text-gray-400">Kode Error-Free & Responsif</div>
                </div>
                <div class="glass-card p-6 rounded-2xl">
                    <div class="text-3xl md:text-4xl font-extrabold text-cyan-400 mb-1">&lt; <span class="counter" data-target="1.5" data-decimal="true">0</span>s</div>
                    <div class="text-xs md:text-sm text-gray-400">Rata-Rata Kecepatan Muat</div>
                </div>
                <div class="glass-card p-6 rounded-2xl">
                    <div class="text-3xl md:text-4xl font-extrabold text-indigo-400 mb-1"><span class="counter" data-target="100">0</span>+</div>
                    <div class="text-xs md:text-sm text-gray-400">Website Rilis Resmi</div>
                </div>
                <div class="glass-card p-6 rounded-2xl">
                    <div class="text-3xl md:text-4xl font-extrabold text-emerald-400 mb-1">24/7</div>
                    <div class="text-xs md:text-sm text-gray-400">Dukungan & Pemantauan</div>
                </div>
            </div>
        </section>

        <!-- Tentang Agency & Alternatif Brand Nama -->
        <section id="about" class="max-w-7xl mx-auto px-6 py-20">
            <div class="grid md:grid-cols-2 gap-12 items-center mb-16">
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">Filosofi & Dedikasi Nexis Web Solutions</h2>
                    <p class="text-gray-400 leading-relaxed mb-4">
                        Satu impresi pertama di dunia digital menentukan kredibilitas bisnis Anda. Di Nexis Web Solutions, kami menggabungkan estetika visual tingkat tinggi dengan arsitektur sistem yang andal.
                    </p>
                    <p class="text-gray-400 leading-relaxed">
                        Pendekatan *user-centric* kami memastikan setiap piksel dirancang untuk konversi, performa, dan navigasi yang lancar tanpa kompromi.
                    </p>
                </div>
                
                <!-- Grid Alternatif Brand Nama -->
                <div class="glass-card p-8 rounded-3xl">
                    <h3 class="text-xl font-bold text-indigo-300 mb-6 flex items-center gap-2">
                        <i class="fa-solid fa-lightbulb"></i> Alternatif Eksplorasi Brand
                    </h3>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="p-4 rounded-xl bg-white/5">
                            <div class="font-bold text-white text-sm">Nava Webworks / Studio</div>
                            <div class="text-xs text-gray-400 mt-1">Sanskerta/Ibrani: Baru, segar, dan indah.</div>
                        </div>
                        <div class="p-4 rounded-xl bg-white/5">
                            <div class="font-bold text-white text-sm">Svara Digital</div>
                            <div class="text-xs text-gray-400 mt-1">Harmonis, elegan & fokus UX intuitif.</div>
                        </div>
                        <div class="p-4 rounded-xl bg-white/5">
                            <div class="font-bold text-white text-sm">Karisma Tech</div>
                            <div class="text-xs text-gray-400 mt-1">Daya tarik visual & daya saing kuat.</div>
                        </div>
                        <div class="p-4 rounded-xl bg-white/5">
                            <div class="font-bold text-white text-sm">Lumina Code</div>
                            <div class="text-xs text-gray-400 mt-1">Lumen: Ide terang & rekayasa jernih.</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Layanan Utama (4 Pilar Spesialisasi) -->
        <section id="services" class="max-w-7xl mx-auto px-6 py-20">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">4 Pilar Layanan Utama</h2>
                <p class="text-gray-400">Spesialisasi rekayasa digital lengkap untuk segala skala kebutuhan bisnis.</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Service 1 -->
                <div class="glass-card p-8 rounded-3xl">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-600/20 text-indigo-400 flex items-center justify-center text-xl font-bold mb-6">01</div>
                    <h3 class="text-xl font-bold text-white mb-3">Web Development</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">Company Profile, High-Converting Landing Page, dan Toko Online (E-Commerce) responsif.</p>
                </div>
                <!-- Service 2 -->
                <div class="glass-card p-8 rounded-3xl">
                    <div class="w-12 h-12 rounded-2xl bg-cyan-600/20 text-cyan-400 flex items-center justify-center text-xl font-bold mb-6">02</div>
                    <h3 class="text-xl font-bold text-white mb-3">Custom Web App</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">Sistem POS/Kasir Online, Dashboard CRM internal, serta integrasi REST API & Webhook.</p>
                </div>
                <!-- Service 3 -->
                <div class="glass-card p-8 rounded-3xl">
                    <div class="w-12 h-12 rounded-2xl bg-purple-600/20 text-purple-400 flex items-center justify-center text-xl font-bold mb-6">03</div>
                    <h3 class="text-xl font-bold text-white mb-3">UI/UX Design</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">Wireframing, High-Fidelity Prototyping, User Journey Optimization, dan Redesign Website.</p>
                </div>
                <!-- Service 4 -->
                <div class="glass-card p-8 rounded-3xl">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-600/20 text-emerald-400 flex items-center justify-center text-xl font-bold mb-6">04</div>
                    <h3 class="text-xl font-bold text-white mb-3">Support & Care</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">Maintenance rutin, Backup berkala, Optimasi SEO & Kecepatan, serta Pengelolaan Hosting/Domain.</p>
                </div>
            </div>
        </section>

        <!-- Metodologi Kerja (4 Langkah) -->
        <section id="process" class="max-w-7xl mx-auto px-6 py-20">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Metodologi Kerja</h2>
                <p class="text-gray-400">Proses terstruktur untuk menjamin kepastian kualitas dan ketepatan waktu.</p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="p-6 rounded-2xl bg-white/[0.02] border border-white/5">
                    <i class="fa-solid fa-comments text-2xl text-indigo-400 mb-4"></i>
                    <div class="text-xs text-indigo-300 font-semibold uppercase mb-1">Langkah 01</div>
                    <h4 class="text-lg font-bold text-white mb-2">Konsultasi & Brief</h4>
                    <p class="text-gray-400 text-xs">Menganalisis kebutuhan bisnis, target audiens, dan spesifikasi fitur.</p>
                </div>
                <div class="p-6 rounded-2xl bg-white/[0.02] border border-white/5">
                    <i class="fa-solid fa-compass-drafting text-2xl text-cyan-400 mb-4"></i>
                    <div class="text-xs text-cyan-300 font-semibold uppercase mb-1">Langkah 02</div>
                    <h4 class="text-lg font-bold text-white mb-2">Perancangan UI/UX</h4>
                    <p class="text-gray-400 text-xs">Membuat maket visual modern dan alur pengguna yang intuitif.</p>
                </div>
                <div class="p-6 rounded-2xl bg-white/[0.02] border border-white/5">
                    <i class="fa-solid fa-code text-2xl text-purple-400 mb-4"></i>
                    <div class="text-xs text-purple-300 font-semibold uppercase mb-1">Langkah 03</div>
                    <h4 class="text-lg font-bold text-white mb-2">Pengembangan Kode</h4>
                    <p class="text-gray-400 text-xs">Pengkodean standar tinggi, bersih, cepat, dan aman.</p>
                </div>
                <div class="p-6 rounded-2xl bg-white/[0.02] border border-white/5">
                    <i class="fa-solid fa-rocket text-2xl text-emerald-400 mb-4"></i>
                    <div class="text-xs text-emerald-300 font-semibold uppercase mb-1">Langkah 04</div>
                    <h4 class="text-lg font-bold text-white mb-2">Peluncuran & Garansi</h4>
                    <p class="text-gray-400 text-xs">Pengujian akhir, peluncuran server, dan dukungan purna jual.</p>
                </div>
            </div>
        </section>

        <!-- Paket & Estimasi Harga -->
        <section id="pricing" class="max-w-7xl mx-auto px-6 py-20">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Paket & Estimasi Investasi</h2>
                <p class="text-gray-400">Transparan, tanpa biaya tersembunyi. Pembayaran fleksibel dengan DP 50%.</p>
            </div>

            <div class="grid lg:grid-cols-3 gap-8 items-stretch">
                <!-- Paket Basic -->
                <div class="glass-card p-8 rounded-3xl flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Paket 01</span>
                        <h3 class="text-2xl font-bold text-white mt-1 mb-2">Basic / Starter</h3>
                        <p class="text-xs text-gray-400 mb-6">UMKM, freelancer, portofolio pribadi, atau bisnis baru.</p>
                        <div class="text-3xl font-extrabold text-white mb-6">Rp 1.500K <span class="text-xs font-normal text-gray-400">- 2.500K</span></div>
                        <ul class="space-y-3 text-sm text-gray-300 mb-8">
                            <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> Landing Page (1-3 Halaman)</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> Desain Responsif Mobile/Desktop</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> Gratis Domain (.com/.id) & Hosting 1 Thn</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> Integrasi WA & Media Sosial</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> Form Kontak Direct</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> Optimasi SEO Dasar</li>
                        </ul>
                    </div>
                    <button onclick="handleWaClick('Paket Basic / Starter')" class="w-full glass-card hover:bg-white/10 text-white font-semibold py-3.5 rounded-2xl transition-all">
                        Pilih Paket Basic
                    </button>
                </div>

                <!-- Paket Business (Highlighted) -->
                <div class="glass-card p-8 rounded-3xl border-2 border-indigo-500 relative flex flex-col justify-between shadow-2xl shadow-indigo-600/20">
                    <div class="absolute -top-3.5 left-1/2 -translate-x-1/2 bg-indigo-600 text-white text-xs font-bold px-4 py-1 rounded-full uppercase tracking-wider">
                        Paling Populer
                    </div>
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-indigo-300">Paket 02</span>
                        <h3 class="text-2xl font-bold text-white mt-1 mb-2">Business / Pro</h3>
                        <p class="text-xs text-gray-400 mb-6">Perusahaan B2B, studio kreatif, agensi & katalog online.</p>
                        <div class="text-3xl font-extrabold text-indigo-400 mb-6">Rp 3.500K <span class="text-xs font-normal text-gray-400">- 6.000K</span></div>
                        <ul class="space-y-3 text-sm text-gray-300 mb-8">
                            <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> Semua Fitur Paket Basic</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> Hingga 7-10 Halaman Lengkap</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> Desain Custom UI/UX Branding</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> Fitur Blog / Artikel SEO</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> Optimasi Kecepatan & Speed Index</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> Google Maps, Analytics & Console</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> Panduan Pengelolaan Konten</li>
                        </ul>
                    </div>
                    <button onclick="handleWaClick('Paket Business / Professional')" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3.5 rounded-2xl transition-all shadow-lg shadow-indigo-600/30">
                        Pilih Paket Business
                    </button>
                </div>

                <!-- Paket Enterprise -->
                <div class="glass-card p-8 rounded-3xl flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Paket 03</span>
                        <h3 class="text-2xl font-bold text-white mt-1 mb-2">Enterprise / Custom</h3>
                        <p class="text-xs text-gray-400 mb-6">Toko online skala besar, korporasi, startup & web app.</p>
                        <div class="text-3xl font-extrabold text-white mb-6">Mulai Rp 8.000K+</div>
                        <ul class="space-y-3 text-sm text-gray-300 mb-8">
                            <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> Semua Fitur Business</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> Halaman Unlimited</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> E-Commerce & Hitung Ongkir Otomatis</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> Payment Gateway (Midtrans/Xendit)</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> Advanced Security & Auto-Backup</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400"></i> Admin Panel Custom & Priority Support</li>
                        </ul>
                    </div>
                    <button onclick="handleWaClick('Paket Enterprise / Custom')" class="w-full glass-card hover:bg-white/10 text-white font-semibold py-3.5 rounded-2xl transition-all">
                        Pilih Paket Enterprise
                    </button>
                </div>
            </div>
        </section>

        <!-- Portofolio Interaktif (18 Items) -->
        <section id="portfolio" class="max-w-7xl mx-auto px-6 py-20">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Portofolio Proyek</h2>
                <p class="text-gray-400">Eksplorasi hasil rekayasa desain dan pengembangan website kami.</p>
            </div>

            <!-- Filter Buttons -->
            <div class="flex flex-wrap justify-center gap-3 mb-12">
                <button onclick="filterPortfolio('all')" class="port-filter-btn active bg-indigo-600 text-white text-xs font-semibold px-5 py-2.5 rounded-full transition-all">Semua (18)</button>
                <button onclick="filterPortfolio('ecommerce')" class="port-filter-btn glass-card text-gray-300 text-xs font-semibold px-5 py-2.5 rounded-full transition-all">E-Commerce (6)</button>
                <button onclick="filterPortfolio('company')" class="port-filter-btn glass-card text-gray-300 text-xs font-semibold px-5 py-2.5 rounded-full transition-all">Company Profile (6)</button>
                <button onclick="filterPortfolio('landing')" class="port-filter-btn glass-card text-gray-300 text-xs font-semibold px-5 py-2.5 rounded-full transition-all">Landing Page (6)</button>
            </div>

            <!-- Grid Items -->
            <div id="portfolio-grid" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Javascript will inject 18 portfolio cards here -->
            </div>
        </section>

        <!-- Testimoni Klien & FAQ -->
        <section id="faq" class="max-w-7xl mx-auto px-6 py-20">
            <div class="grid lg:grid-cols-2 gap-16">
                <!-- Testimoni -->
                <div>
                    <h2 class="text-3xl font-bold text-white mb-8">Ulasan & Kredibilitas</h2>
                    <div class="space-y-6">
                        <div class="glass-card p-6 rounded-2xl">
                            <p class="text-gray-300 text-sm italic mb-4">"Penjualan toko online kami melonjak berkat sistem checkout yang ringan dan integrasi payment gateway yang tanpa kendala dari Nexis."</p>
                            <div class="font-bold text-white text-sm">Hendra Wijaya</div>
                            <div class="text-xs text-gray-400">Founder GayaKita Fashion</div>
                        </div>
                        <div class="glass-card p-6 rounded-2xl">
                            <p class="text-gray-300 text-sm italic mb-4">"Citra B2B perusahaan kami meningkat pesat setelah redesign company profile. Tampilan Dark Luxury-nya sangat elegan."</p>
                            <div class="font-bold text-white text-sm">Sari Amalia</div>
                            <div class="text-xs text-gray-400">Marketing Lead Artha Logistics</div>
                        </div>
                    </div>
                </div>

                <!-- FAQ Accordion -->
                <div>
                    <h2 class="text-3xl font-bold text-white mb-8">Pertanyaan Umum (FAQ)</h2>
                    <div class="space-y-4">
                        <div class="glass-card rounded-2xl p-6 cursor-pointer faq-item" onclick="toggleFaq(this)">
                            <div class="flex justify-between items-center font-semibold text-white">
                                <span>Berapa lama waktu pengerjaan website?</span>
                                <i class="fa-solid fa-chevron-down text-indigo-400 transition-transform"></i>
                            </div>
                            <p class="text-gray-400 text-sm mt-3 hidden">Untuk Landing Page berkisar 3-5 hari kerja. Paket Business 7-14 hari kerja, dan Enterprise disesuaikan dengan kompleksitas fitur custom.</p>
                        </div>
                        <div class="glass-card rounded-2xl p-6 cursor-pointer faq-item" onclick="toggleFaq(this)">
                            <div class="flex justify-between items-center font-semibold text-white">
                                <span>Apakah domain dan hosting sudah gratis?</span>
                                <i class="fa-solid fa-chevron-down text-indigo-400 transition-transform"></i>
                            </div>
                            <p class="text-gray-400 text-sm mt-3 hidden">Ya, seluruh paket pengembangan sudah mencakup gratis pendaftaran domain (.com/.id) serta hosting server performa tinggi selama 1 tahun pertama.</p>
                        </div>
                        <div class="glass-card rounded-2xl p-6 cursor-pointer faq-item" onclick="toggleFaq(this)">
                            <div class="flex justify-between items-center font-semibold text-white">
                                <span>Apakah saya bisa memperbarui konten sendiri?</span>
                                <i class="fa-solid fa-chevron-down text-indigo-400 transition-transform"></i>
                            </div>
                            <p class="text-gray-400 text-sm mt-3 hidden">Tentu. Kami menyediakan Admin Panel intuitif dan memberikan sesi panduan pelatihan agar tim Anda dapat mengelola konten dengan mudah.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Banner CTA Penutup -->
        <section class="max-w-7xl mx-auto px-6 py-16">
            <div class="glass-card p-10 md:p-16 rounded-3xl text-center relative overflow-hidden border border-indigo-500/30">
                <div class="relative z-10">
                    <h2 class="text-3xl md:text-5xl font-extrabold text-white mb-6">Siap Mentransformasi Kehadiran Digital Anda?</h2>
                    <p class="text-gray-300 max-w-xl mx-auto mb-8 text-sm md:text-base">Konsultasikan ide proyek Anda secara gratis bersama tim ahli rekayasa web kami sekarang.</p>
                    <button onclick="handleWaClick('Banner CTA Penutup')" class="bg-emerald-500 hover:bg-emerald-400 text-gray-950 font-bold px-8 py-4 rounded-full transition-all inline-flex items-center gap-3 shadow-xl shadow-emerald-500/20">
                        <i class="fa-brands fa-whatsapp text-xl"></i>
                        <span>Mulai Konsultasi Gratis</span>
                    </button>
                </div>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="border-t border-white/10 bg-[#04060c] pt-16 pb-12 text-sm text-gray-400 relative z-10">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-4 gap-10 mb-12">
            <div class="md:col-span-2 space-y-4">
                <div class="flex items-center gap-3">
                    <img src="1.jpeg" alt="Nexis Logo" class="h-8 w-8 rounded-lg object-cover">
                    <span class="text-lg font-bold text-white">Nexis Web Solutions</span>
                </div>
                <p class="text-xs text-gray-400 leading-relaxed max-w-sm">
                    Studio rekayasa perangkat lunak dan web. Terdepan dalam menghadirkan platform digital berkinerja tinggi, aman, dan berorientasi ROI.
                </p>
            </div>
            <div>
                <h4 class="text-white font-bold mb-4">Navigasi</h4>
                <ul class="space-y-2 text-xs">
                    <li><a href="#about" class="hover:text-indigo-400 transition-colors">Tentang Kami</a></li>
                    <li><a href="#services" class="hover:text-indigo-400 transition-colors">Layanan Utama</a></li>
                    <li><a href="#pricing" class="hover:text-indigo-400 transition-colors">Estimasi Harga</a></li>
                    <li><a href="#portfolio" class="hover:text-indigo-400 transition-colors">Portofolio</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold mb-4">Kontak & Lokasi</h4>
                <ul class="space-y-2 text-xs">
                    <li class="flex items-center gap-2"><i class="fa-solid fa-envelope text-indigo-400"></i> nexweb@solution.com</li>
                    <li class="flex items-center gap-2"><i class="fa-solid fa-location-dot text-indigo-400"></i> Jakarta Utara, Indonesia</li>
                </ul>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-6 border-t border-white/5 pt-6 text-center text-xs text-gray-500">
            © 2026 Nexis Web Solutions. All rights reserved.
        </div>
    </footer>

    <!-- Floating Action Button (FAB) WhatsApp Melayang -->
    <button onclick="handleWaClick('FAB Floating WA')" class="fixed bottom-6 right-6 z-50 bg-emerald-500 hover:bg-emerald-400 text-gray-950 w-14 h-14 rounded-full flex items-center justify-center text-2xl shadow-2xl shadow-emerald-500/50 transition-all hover:scale-110 active:scale-95">
        <i class="fa-brands fa-whatsapp"></i>
    </button>

    <!-- LOGIKA JAVASCRIPT SYSTEM -->
    <script>
        // 1. ROTATOR CS WHATSAPP & PESAN DINAMIS
        const csNumbers = [
            '62895332351824',
            '6285155161156',
            '6285714509894'
        ];

        function handleWaClick(packageName = '') {
            const randomIndex = Math.floor(Math.random() * csNumbers.length);
            const selectedCs = csNumbers[randomIndex];
            
            let messageText = 'Halo Nexis Web Solutions, saya ingin berkonsultasi mengenai pembuatan website.';
            if (packageName) {
                messageText = `Halo Nexis Web Solutions, saya tertarik dengan info [${packageName}]. Mohon bantuan detailnya.`;
            }
            
            const encodedMessage = encodeURIComponent(messageText);
            const waUrl = `https://wa.me/${selectedCs}?text=${encodedMessage}`;
            window.open(waUrl, '_blank');
        }

        // 2. HAMBURGER MENU TOGGLE
        const mobileBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        mobileBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
            mobileMenu.classList.toggle('flex');
        });

        // Close menu on link click
        document.querySelectorAll('.mobile-link').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                mobileMenu.classList.remove('flex');
            });
        });

        // 3. ANIMATED COUNTER ON SCROLL (Intersection Observer)
        const observerOptions = { threshold: 0.5 };
        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counters = entry.target.querySelectorAll('.counter');
                    counters.forEach(counter => {
                        const target = parseFloat(counter.getAttribute('data-target'));
                        const isDecimal = counter.getAttribute('data-decimal') === 'true';
                        let current = 0;
                        const increment = target / 50;

                        const updateCounter = () => {
                            current += increment;
                            if (current < target) {
                                counter.innerText = isDecimal ? current.toFixed(1) : Math.ceil(current);
                                setTimeout(updateCounter, 30);
                            } else {
                                counter.innerText = isDecimal ? target.toFixed(1) : target;
                            }
                        };
                        updateCounter();
                    });
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        const statsSection = document.getElementById('stats-section');
        if (statsSection) observer.observe(statsSection);

        // 4. DATA PORTOFOLIO INTERAKTIF (18 Items dengan Direct Unsplash URL)
        const portfolioData = [
            // E-Commerce (6)
            { id: 1, title: 'Fashion Hub Marketplace', cat: 'ecommerce', img: 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=600&auto=format&fit=crop&q=80' },
            { id: 2, title: 'Tech Gadget Store', cat: 'ecommerce', img: 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600&auto=format&fit=crop&q=80' },
            { id: 3, title: 'Organic Grocery Shop', cat: 'ecommerce', img: 'https://images.unsplash.com/photo-1542838132-92c53300491e?w=600&auto=format&fit=crop&q=80' },
            { id: 4, title: 'Luxury Watch Boutique', cat: 'ecommerce', img: 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600&auto=format&fit=crop&q=80' },
            { id: 5, title: 'Sneaker Head Outlet', cat: 'ecommerce', img: 'https://images.unsplash.com/photo-1552346154-21d32810aba3?w=600&auto=format&fit=crop&q=80' },
            { id: 6, title: 'Handcraft Furniture Store', cat: 'ecommerce', img: 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=600&auto=format&fit=crop&q=80' },

            // Company Profile (6)
            { id: 7, title: 'Artha Logistics Group', cat: 'company', img: 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=600&auto=format&fit=crop&q=80' },
            { id: 8, title: 'NexGen Fintech Corporate', cat: 'company', img: 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?w=600&auto=format&fit=crop&q=80' },
            { id: 9, title: 'Vanguard Law Firm', cat: 'company', img: 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=600&auto=format&fit=crop&q=80' },
            { id: 10, title: 'Apex Architecture Studio', cat: 'company', img: 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?w=600&auto=format&fit=crop&q=80' },
            { id: 11, title: 'BioHealth Pharma Profile', cat: 'company', img: 'https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?w=600&auto=format&fit=crop&q=80' },
            { id: 12, title: 'Skyline Real Estate Corporate', cat: 'company', img: 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=600&auto=format&fit=crop&q=80' },

            // Landing Page (6)
            { id: 13, title: 'TechConference 2026 Summit', cat: 'landing', img: 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=600&auto=format&fit=crop&q=80' },
            { id: 14, title: 'SaaS Mobile App Showcase', cat: 'landing', img: 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600&auto=format&fit=crop&q=80' },
            { id: 15, title: 'Fitness Masterclass Campaign', cat: 'landing', img: 'https://images.unsplash.com/photo-1517838277536-f5f99be501cd?w=600&auto=format&fit=crop&q=80' },
            { id: 16, title: 'Webinar Series Lead Gen', cat: 'landing', img: 'https://images.unsplash.com/photo-1515187029135-18ee286d815b?w=600&auto=format&fit=crop&q=80' },
            { id: 17, title: 'Crypto Wallet Launchpad', cat: 'landing', img: 'https://images.unsplash.com/photo-1639762681485-074b7f938ba0?w=600&auto=format&fit=crop&q=80' },
            { id: 18, title: 'AI Automation Product Pre-Order', cat: 'landing', img: 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=600&auto=format&fit=crop&q=80' }
        ];

        function renderPortfolio(filter = 'all') {
            const grid = document.getElementById('portfolio-grid');
            grid.innerHTML = '';

            const filtered = filter === 'all' ? portfolioData : portfolioData.filter(item => item.cat === filter);

            filtered.forEach(item => {
                const card = document.createElement('div');
                card.className = 'glass-card rounded-2xl overflow-hidden group';
                card.innerHTML = `
                    <div class="h-48 overflow-hidden relative">
                        <img src="${item.img}" alt="${item.title}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#070a12] via-transparent to-transparent opacity-80"></div>
                    </div>
                    <div class="p-5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-indigo-400 bg-indigo-500/10 px-2.5 py-1 rounded-full">${item.cat}</span>
                        <h4 class="font-bold text-white text-base mt-2">${item.title}</h4>
                    </div>
                `;
                grid.appendChild(card);
            });
        }

        function filterPortfolio(category) {
            document.querySelectorAll('.port-filter-btn').forEach(btn => {
                btn.classList.remove('bg-indigo-600', 'text-white');
                btn.classList.add('glass-card', 'text-gray-300');
            });
            event.target.classList.remove('glass-card', 'text-gray-300');
            event.target.classList.add('bg-indigo-600', 'text-white');

            renderPortfolio(category);
        }

        // Render portofolio awal
        renderPortfolio('all');

        // 5. FAQ TOGGLE
        function toggleFaq(element) {
            const answer = element.querySelector('p');
            const icon = element.querySelector('i');
            
            answer.classList.toggle('hidden');
            icon.classList.toggle('rotate-180');
        }
    </script>
</body>
</html>