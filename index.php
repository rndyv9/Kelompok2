<!DOCTYPE html>

<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Nexis Web Solutions - Website Profesional, Cepat &amp; Terjangkau</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "inverse-primary": "#b8c4ff",
                        "secondary-fixed": "#6bff8f",
                        "on-error": "#ffffff",
                        "error-container": "#ffdad6",
                        "surface-dim": "#cbdbf5",
                        "surface": "#f8f9ff",
                        "outline": "#757684",
                        "background": "#f8f9ff",
                        "on-secondary": "#ffffff",
                        "on-primary-fixed-variant": "#173bab",
                        "error": "#ba1a1a",
                        "surface-variant": "#d3e4fe",
                        "on-primary-fixed": "#001453",
                        "on-primary-container": "#a8b8ff",
                        "tertiary-container": "#7f3500",
                        "surface-container-low": "#eff4ff",
                        "secondary": "#006e2f",
                        "surface-tint": "#3755c3",
                        "on-tertiary": "#ffffff",
                        "secondary-container": "#6bff8f",
                        "on-tertiary-fixed": "#341100",
                        "surface-container": "#e5eeff",
                        "tertiary": "#5b2400",
                        "on-secondary-fixed-variant": "#005321",
                        "primary": "#00288e",
                        "primary-fixed-dim": "#b8c4ff",
                        "outline-variant": "#c4c5d5",
                        "secondary-fixed-dim": "#4ae176",
                        "tertiary-fixed-dim": "#ffb690",
                        "on-tertiary-container": "#ffa677",
                        "on-surface-variant": "#444653",
                        "primary-container": "#1e40af",
                        "inverse-on-surface": "#eaf1ff",
                        "surface-container-lowest": "#ffffff",
                        "on-tertiary-fixed-variant": "#783200",
                        "surface-container-highest": "#d3e4fe",
                        "inverse-surface": "#213145",
                        "on-background": "#0b1c30",
                        "primary-fixed": "#dde1ff",
                        "tertiary-fixed": "#ffdbca",
                        "on-surface": "#0b1c30",
                        "on-secondary-container": "#007432",
                        "on-secondary-fixed": "#002109",
                        "on-error-container": "#93000a",
                        "surface-container-high": "#dce9ff",
                        "surface-bright": "#f8f9ff",
                        "on-primary": "#ffffff"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "stack-md": "16px",
                        "unit": "8px",
                        "stack-sm": "8px",
                        "stack-lg": "32px",
                        "section-gap": "80px",
                        "margin-mobile": "20px",
                        "container-max": "1280px",
                        "gutter": "24px",
                        "margin-desktop": "64px"
                    },
                    "fontFamily": {
                        "headline-sm": ["Inter"],
                        "display-lg-mobile": ["Inter"],
                        "body-md": ["Inter"],
                        "headline-md": ["Inter"],
                        "body-lg": ["Inter"],
                        "label-md": ["Inter"],
                        "caption": ["Inter"],
                        "display-lg": ["Inter"]
                    },
                    "fontSize": {
                        "headline-sm": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "600"
                        }],
                        "display-lg-mobile": ["32px", {
                            "lineHeight": "40px",
                            "letterSpacing": "-0.01em",
                            "fontWeight": "700"
                        }],
                        "body-md": ["16px", {
                            "lineHeight": "24px",
                            "fontWeight": "400"
                        }],
                        "headline-md": ["30px", {
                            "lineHeight": "38px",
                            "letterSpacing": "-0.01em",
                            "fontWeight": "600"
                        }],
                        "body-lg": ["18px", {
                            "lineHeight": "28px",
                            "fontWeight": "400"
                        }],
                        "label-md": ["14px", {
                            "lineHeight": "20px",
                            "letterSpacing": "0.05em",
                            "fontWeight": "600"
                        }],
                        "caption": ["12px", {
                            "lineHeight": "16px",
                            "fontWeight": "400"
                        }],
                        "display-lg": ["48px", {
                            "lineHeight": "56px",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }]
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>
</head>

<body class="bg-background text-on-surface antialiased">
    <!-- TopAppBar -->
    <header class="bg-surface/80 backdrop-blur-md dark:bg-inverse-surface/80 fixed top-0 w-full z-50 border-b border-outline-variant/30 shadow-sm">
        <div class="flex justify-between items-center px-margin-mobile md:px-margin-desktop py-4 max-w-container-max mx-auto">
            <div class="flex justify-start">
                <a href="#"><img src="1.jpeg" class="h-16 w-auto object-contain mr-auto" style="border-radius: 35%;" alt=""></a>
            </div>
            <div class="flex items-center gap-2 cursor-pointer active:scale-95 transition-transform text-primary hover:bg-surface-variant/50 duration-200 p-2 rounded">
                <span class="text-body-lg font-display-lg text-primary tracking-tight font-bold">Nexis Web Solutions</span>
            </div>
            <div class="flex gap-4">
                <button class="font-headline-sm text-headline-sm text-on-surface-variant hover:text-primary transition-colors duration-200">Konsultasi</button>
            </div>
        </div>
    </header>
    <main class="pt-[80px] pb-section-gap">
        <!-- Hero Section -->
        <section class="px-margin-mobile md:px-margin-desktop py-stack-lg flex flex-col items-center text-center relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-surface-container-low to-surface opacity-50 z-0"></div>
            <div class="relative z-10 max-w-2xl space-y-stack-md mt-section-gap">
                <h1 class="font-display-lg-mobile md:font-display-lg text-primary">Website Profesional untuk Bisnis Anda, Cepat &amp; Terjangkau</h1>
                <p class="font-body-lg text-on-surface-variant">Solusi pembuatan website berkualitas tinggi yang membantu bisnis Anda tumbuh lebih cepat di era digital.</p>
                <!-- EDITED: Tambahkan id="btn-hero-wa" -->
                <button id="btn-hero-wa" class="mt-stack-lg bg-[#22C55E] text-white font-label-md px-6 py-3 rounded-full flex items-center gap-2 mx-auto hover:bg-[#16a34a] transition-all shadow-[0_4px_20px_rgba(34,197,94,0.3)] active:scale-95">
                    <span class="material-symbols-outlined text-[20px]">chat</span>
                    Konsultasi Gratis via WhatsApp
                </button>
            </div>
        </section>
        <!-- Tentang Agency -->
        <section class="px-margin-mobile md:px-margin-desktop py-section-gap bg-surface-container-lowest">
            <div class="max-w-3xl mx-auto text-center space-y-stack-md">
                <h2 class="font-headline-md text-primary">Tentang Agency</h2>
                <p class="font-body-md text-on-surface-variant leading-relaxed">Kami adalah Nexis Web Solutions, mitra digital terpercaya yang fokus menghadirkan solusi web inovatif. Kami membantu UMKM dan perusahaan besar membangun kehadiran online yang kuat dengan desain modern dan performa tinggi. Agensi kreatif, studio web, atau jasa custom web design. <br><br>Satu impresi pertama di dunia digital dapat menentukan keputusan calon pelanggan. Di tengah ketatnya persaingan internet, memiliki website yang biasa saja tidak lagi cukup. Bisnis membutuhkan kehadiran digital yang memikat secara visual sekaligus lancar saat digunakan. <br><br> Nexis Web Solutions lahir dari dedikasi untuk menjembatani estetika desain dan keandalan fungsionalitas. Kami memahami bahwa website yang sukses adalah kombinasi dari keindahan visual, kecepatan akses, dan kemudahan navigasi. Berfokus pada pendekatan yang berpusat pada pengguna (user-centric design), kami merancang setiap detail website untuk menyampaikan pesan merek Anda secara tepat dan memberikan pengalaman terbaik bagi setiap pengunjung.</p>
            </div>
        </section>
        <!-- Layanan (Bento Grid Style) -->
        <section class="px-margin-mobile md:px-margin-desktop py-section-gap">
            <h2 class="font-headline-md text-primary text-center mb-stack-lg">Layanan Kami</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter max-w-container-max mx-auto">
                <div class="glass-card p-stack-md rounded-xl hover:-translate-y-1 transition-transform duration-300 shadow-[0_4px_20px_rgba(30,64,175,0.08)]">
                    <span class="material-symbols-outlined text-primary text-4xl mb-unit">web</span>
                    <h3 class="font-headline-sm text-on-surface mb-unit">Landing Page</h3>
                    <p class="font-body-md text-on-surface-variant">Satu halaman fokus konversi untuk kampanye atau produk spesifik.</p>
                </div>
                <div class="glass-card p-stack-md rounded-xl hover:-translate-y-1 transition-transform duration-300 shadow-[0_4px_20px_rgba(30,64,175,0.08)]">
                    <span class="material-symbols-outlined text-primary text-4xl mb-unit">domain</span>
                    <h3 class="font-headline-sm text-on-surface mb-unit">Company Profile</h3>
                    <p class="font-body-md text-on-surface-variant">Representasi digital profesional untuk memperkuat branding perusahaan Anda.</p>
                </div>
                <div class="glass-card p-stack-md rounded-xl hover:-translate-y-1 transition-transform duration-300 shadow-[0_4px_20px_rgba(30,64,175,0.08)]">
                    <span class="material-symbols-outlined text-primary text-4xl mb-unit">storefront</span>
                    <h3 class="font-headline-sm text-on-surface mb-unit">Toko Online</h3>
                    <p class="font-body-md text-on-surface-variant">Platform e-commerce lengkap dengan fitur manajemen produk dan pembayaran.</p>
                </div>
            </div>
        </section>
        <!-- Keunggulan -->
        <section class="px-margin-mobile md:px-margin-desktop py-section-gap bg-surface-container-low">
            <h2 class="font-headline-md text-primary text-center mb-stack-lg">Keunggulan Kami</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter max-w-container-max mx-auto">
                <div class="flex items-start gap-stack-sm p-4">
                    <span class="material-symbols-outlined text-secondary text-2xl mt-1">check_circle</span>
                    <div>
                        <h4 class="font-headline-sm text-on-surface">Harga Terjangkau</h4>
                        <p class="font-body-md text-on-surface-variant">Competitively priced for all business sizes.</p>
                    </div>
                </div>
                <div class="flex items-start gap-stack-sm p-4">
                    <span class="material-symbols-outlined text-secondary text-2xl mt-1">check_circle</span>
                    <div>
                        <h4 class="font-headline-sm text-on-surface">Proses Cepat</h4>
                        <p class="font-body-md text-on-surface-variant">Fast turnaround time.</p>
                    </div>
                </div>
                <div class="flex items-start gap-stack-sm p-4">
                    <span class="material-symbols-outlined text-secondary text-2xl mt-1">check_circle</span>
                    <div>
                        <h4 class="font-headline-sm text-on-surface">Gratis Revisi</h4>
                        <p class="font-body-md text-on-surface-variant">Flexibility to ensure satisfaction.</p>
                    </div>
                </div>
                <div class="flex items-start gap-stack-sm p-4">
                    <span class="material-symbols-outlined text-secondary text-2xl mt-1">check_circle</span>
                    <div>
                        <h4 class="font-headline-sm text-on-surface">Dukungan Purna Jual</h4>
                        <p class="font-body-md text-on-surface-variant">Technical support after launch.</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- Paket Harga (UPDATED) -->
        <section class="px-margin-mobile md:px-margin-desktop py-section-gap" id="pricing">
            <div class="text-center mb-stack-lg">
                <h2 class="font-headline-md text-primary">Paket Harga</h2>
                <p class="font-body-md text-on-surface-variant mt-unit">Skema pembayaran fleksibel: DP 50% di awal.</p>
            </div>
            <div class="flex flex-col md:flex-row gap-gutter justify-center max-w-container-max mx-auto">
                <!-- Basic Card -->
                <div class="border border-outline-variant rounded-xl p-stack-lg bg-surface-container-lowest flex-1 shadow-sm hover:shadow-[0_4px_20px_rgba(30,64,175,0.08)] transition-shadow">
                    <h3 class="font-headline-sm text-on-surface text-center">Basic</h3>
                    <div class="text-center my-stack-md">
                        <span class="font-display-lg-mobile md:font-display-lg text-primary">Rp 799.000</span>
                    </div>
                    <p class="font-body-md text-on-surface-variant text-center mb-stack-md">Cocok untuk personal/blog.</p>
                    <ul class="space-y-stack-sm font-body-md text-on-surface mb-stack-lg">
                        <li class="flex items-center gap-2"><span class="material-symbols-outlined text-secondary text-sm">check</span> 1 Halaman</li>
                        <li class="flex items-center gap-2"><span class="material-symbols-outlined text-secondary text-sm">check</span> Responsive</li>
                        <li class="flex items-center gap-2"><span class="material-symbols-outlined text-secondary text-sm">check</span> Form Kontak</li>
                        <li class="flex items-center gap-2"><span class="material-symbols-outlined text-secondary text-sm">check</span> Gratis Domain Lokal</li>
                    </ul>
                    <button class="btn-pricing-wa w-full border-2 border-primary text-primary font-label-md py-2 rounded-lg hover:bg-surface-variant transition-colors">Pilih Basic</button>
                </div>
                <!-- Standard Card (Highlighted) -->
                <div class="border-2 border-primary rounded-xl p-stack-lg bg-surface-container-lowest flex-1 shadow-[0_4px_20px_rgba(30,64,175,0.08)] transform md:-translate-y-4 relative">
                    <div class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-primary text-white font-label-md px-4 py-1 rounded-full text-xs whitespace-nowrap">Paling Populer</div>
                    <h3 class="font-headline-sm text-on-surface text-center">Standard</h3>
                    <div class="text-center my-stack-md">
                        <span class="font-display-lg-mobile md:font-display-lg text-primary">Rp 1.999.000</span>
                    </div>
                    <p class="font-body-md text-on-surface-variant text-center mb-stack-md">Untuk profil bisnis.</p>
                    <ul class="space-y-stack-sm font-body-md text-on-surface mb-stack-lg">
                        <li class="flex items-center gap-2"><span class="material-symbols-outlined text-secondary text-sm">check</span> 5 Halaman</li>
                        <li class="flex items-center gap-2"><span class="material-symbols-outlined text-secondary text-sm">check</span> SEO Dasar</li>
                        <li class="flex items-center gap-2"><span class="material-symbols-outlined text-secondary text-sm">check</span> WhatsApp Button</li>
                        <li class="flex items-center gap-2"><span class="material-symbols-outlined text-secondary text-sm">check</span> Gratis Hosting 1 Tahun</li>
                    </ul>
                    <button class="btn-pricing-wa w-full bg-primary text-white font-label-md py-2 rounded-lg hover:bg-primary-container transition-colors">Pilih Standard</button>
                </div>
                <!-- Premium Card -->
                <div class="border border-outline-variant rounded-xl p-stack-lg bg-surface-container-lowest flex-1 shadow-sm hover:shadow-[0_4px_20px_rgba(30,64,175,0.08)] transition-shadow">
                    <h3 class="font-headline-sm text-on-surface text-center">Premium</h3>
                    <div class="text-center my-stack-md">
                        <span class="font-display-lg-mobile md:font-display-lg text-primary">Rp 4.999.000</span>
                    </div>
                    <p class="font-body-md text-on-surface-variant text-center mb-stack-md">Untuk e-commerce &amp; enterprise.</p>
                    <ul class="space-y-stack-sm font-body-md text-on-surface mb-stack-lg">
                        <li class="flex items-center gap-2"><span class="material-symbols-outlined text-secondary text-sm">check</span> Unlimited Halaman</li>
                        <li class="flex items-center gap-2"><span class="material-symbols-outlined text-secondary text-sm">check</span> Admin Panel</li>
                        <li class="flex items-center gap-2"><span class="material-symbols-outlined text-secondary text-sm">check</span> Toko Online</li>
                        <li class="flex items-center gap-2"><span class="material-symbols-outlined text-secondary text-sm">check</span> Maintenance 6 Bulan</li>
                    </ul>
                    <button class="btn-pricing-wa w-full border-2 border-primary text-primary font-label-md py-2 rounded-lg hover:bg-surface-variant transition-colors">Pilih Premium</button>
                </div>
            </div>
            <!-- <p class="text-center font-body-md text-on-surface-variant mt-stack-lg">
                Pembayaran dapat dilakukan dengan DP 50% sebelum pengerjaan dimulai.
            </p> -->
        </section>
        <!-- Portofolio (Horizontal Scroll on Mobile) -->
        <section class="px-margin-mobile md:px-margin-desktop py-section-gap bg-surface-container-low overflow-hidden">
            <h2 class="font-headline-md text-primary text-center mb-stack-lg">Portofolio</h2>
            <div class="flex overflow-x-auto pb-8 -mx-margin-mobile px-margin-mobile md:mx-0 md:px-0 md:grid md:grid-cols-3 gap-gutter snap-x snap-mandatory hide-scrollbar">
                <div class="min-w-[280px] md:min-w-0 snap-center bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm border border-outline-variant/50">
                    <div class="bg-cover bg-center w-full h-48" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCSp7Cm1mM52k7auOpkPJXQuJuZHHGK7aqm0sB5imIjtvRDyQjuYkbJvx15wbayKmZujJtaPp_CkGMLlQnByGwwNqIdrdmPXfvsE5OKMlFCm4Z0LYKtdK3sDWk7RcLYDD3DYPHIEAabl8CHYPIRcor5ULpgSI2V7rvl0UO8ukvUL1qfh70-FQCodZsXXoiCSCOJno46FkFbNwj9O6apcl-vZp5Wl39IdTXcYR7U0iXTv_OSgTFmltni')"></div>
                    <div class="p-stack-md">
                        <h4 class="font-headline-sm text-on-surface">Situs E-commerce Fashion 'GayaKita'</h4>
                    </div>
                </div>
                <div class="min-w-[280px] md:min-w-0 snap-center bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm border border-outline-variant/50">
                    <div class="bg-cover bg-center w-full h-48" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDo9OihJ2evsDl28uTetRe8seP8uhAzIZ03X2t4FL25cJQ114b91v6zhYahYK7ykyUu_VHSyJD1GBUklH3QSj3-bZrJ0veFq37LKMfo1q4yn9dewMkoWU3IfWrmtdEe_Ee2JFtu6wtAY15bIGr7aAnAPXUCwYFvYNXuvhnHOBpVqEwn5T2hJzigPhTt-in55nczNkK2qC_tJJhpESawhBwQUZaRFvrqLQITF0Z5KPyFWTMyWfOs0_sR')"></div>
                    <div class="p-stack-md">
                        <h4 class="font-headline-sm text-on-surface">Company Profile 'Artha Logistics'</h4>
                    </div>
                </div>
                <div class="min-w-[280px] md:min-w-0 snap-center bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm border border-outline-variant/50">
                    <div class="bg-cover bg-center w-full h-48" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAVYFS1-r7QaB-RM5WKevQZQwneb19TZUmvMqfe85tpuhXFajQGGN3IBnhMzuIrGt6Tj3FErPZsDDdO3Sra_Uah-7Wp0ruom8WK6cilDYZSGiTQYPNS9EmGs5BtwFNuiHAxWHFf06M6dmzOMplRLkKvru4lmjK3_4dP0OiRyy_C3pgnjUgnQxvh7pFRgCu4lmxAoE4MlAE5hbBTXgwgjBZZAs6tbS1Qch67jyojyIcoOnqhSCRD4AVe')"></div>
                    <div class="p-stack-md">
                        <h4 class="font-headline-sm text-on-surface">Landing Page Event 'TechConference 2026'</h4>
                    </div>
                </div>
            </div>
            <style>
                .hide-scrollbar::-webkit-scrollbar {
                    display: none;
                }

                .hide-scrollbar {
                    -ms-overflow-style: none;
                    scrollbar-width: none;
                }
            </style>
        </section>
        <!-- Testimoni -->
        <section class="px-margin-mobile md:px-margin-desktop py-section-gap">
            <div class="text-center mb-stack-lg max-w-2xl mx-auto space-y-2">
                <h2 class="font-headline-md text-primary">Apa Kata Klien Kami</h2>
                <p class="font-body-md text-on-surface-variant">Kisah sukses dari bisnis yang tumbuh bersama Nexis Web
                    Solutions.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter max-w-container-max mx-auto">
                <!-- Card 1 -->
                <div
                    class="bg-surface-container-lowest p-stack-lg rounded-xl border border-outline-variant shadow-sm relative flex flex-col justify-between hover:shadow-md transition-shadow">
                    <div>
                        <span class="material-symbols-outlined text-primary/30 text-4xl mb-2">format_quote</span>
                        <p class="font-body-md text-on-surface-variant italic mb-stack-md leading-relaxed">
                            "Situs e-commerce dari Nexis bikin proses checkout customer kami jauh lebih mulus.
                            Peningkatan penjualan naik 35% di bulan pertama launching!"
                        </p>
                    </div>
                    <div class="border-t border-outline-variant/40 pt-4 mt-auto">
                        <p class="font-headline-sm text-sm text-on-surface">Hendra Wijaya</p>
                        <p class="font-caption text-on-surface-variant">Founder GayaKita Fashion</p>
                    </div>
                </div>

                <!-- Card 2 -->
                <div
                    class="bg-surface-container-lowest p-stack-lg rounded-xl border border-outline-variant shadow-sm relative flex flex-col justify-between hover:shadow-md transition-shadow">
                    <div>
                        <span class="material-symbols-outlined text-primary/30 text-4xl mb-2">format_quote</span>
                        <p class="font-body-md text-on-surface-variant italic mb-stack-md leading-relaxed">
                            "Redesign company profile oleh tim Nexis bikin citra perusahaan kami makin kredibel di mata
                            klien B2B. Pengerjaannya transparan dan tepat waktu!"
                        </p>
                    </div>
                    <div class="border-t border-outline-variant/40 pt-4 mt-auto">
                        <p class="font-headline-sm text-sm text-on-surface">Sari Amalia</p>
                        <p class="font-caption text-on-surface-variant">Marketing Lead Artha Logistics</p>
                    </div>
                </div>

                <!-- Card 3 -->
                <div
                    class="bg-surface-container-lowest p-stack-lg rounded-xl border border-outline-variant shadow-sm relative flex flex-col justify-between hover:shadow-md transition-shadow">
                    <div>
                        <span class="material-symbols-outlined text-primary/30 text-4xl mb-2">format_quote</span>
                        <p class="font-body-md text-on-surface-variant italic mb-stack-md leading-relaxed">
                            "Landing page event kami konversinya tinggi sekali. Fitur integrasi pendaftarannya lancar
                            meski dikunjungi ribuan orang bersamaan. Support-nya top!"
                        </p>
                    </div>
                    <div class="border-t border-outline-variant/40 pt-4 mt-auto">
                        <p class="font-headline-sm text-sm text-on-surface">Reza Pratama</p>
                        <p class="font-caption text-on-surface-variant">Project Lead TechConference</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- CTA Penutup -->
        <section class="px-margin-mobile md:px-margin-desktop py-section-gap bg-primary text-on-primary text-center rounded-2xl mx-margin-mobile md:mx-margin-desktop max-w-container-max lg:mx-auto">
            <h2 class="font-headline-md mb-stack-md">Siap punya website?</h2>
            <!-- EDITED: Tambahkan id="btn-cta-wa" -->
            <button id="btn-cta-wa" class="bg-white text-primary font-label-md px-8 py-3 rounded-full hover:bg-surface-container-low transition-colors shadow-sm active:scale-95">Hubungi kami sekarang</button>
        </section>
    </main>
    <!-- Footer -->
    <footer class="bg-inverse-surface dark:bg-surface-container-lowest w-full py-stack-lg">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
            <div class="md:col-span-2 space-y-unit">
                <span class="font-headline-sm text-headline-sm text-surface-container-lowest block mb-4">Nexis Web Solutions</span>
                <p class="text-surface-variant/80 font-body-md text-body-md">Mitra digital terpercaya untuk membangun kehadiran online bisnis Anda.</p>
                <div class="flex flex-col gap-2 mt-4 text-surface-variant/80 font-body-md">
                    <span class="flex items-center gap-2"><span class="material-symbols-outlined text-sm">mail</span> nexweb@solution.com</span>
                    <div class="ratio ratio-4x3 rounded shadow-sm overflow-hidden">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3967.036431450418!2d106.92124267586715!3d-6.125799860066582!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6a200f48b528b1%3A0x76f0b97c23e8b33d!2sPPKD%20Jakarta%20Utara!5e0!3m2!1sid!2sid!4v1783397442826!5m2!1sid!2sid"
                            style="border:0;" allowfullscreen="" loading="lazy">
                        </iframe>
                    </div>
                </div>
            </div>
            <div>
                <!-- <h4 class="font-label-md text-surface-container-lowest mb-4 font-bold">Layanan</h4>
                <ul class="space-y-2">
                    <li class="text-surface-variant/80 hover:text-surface-bright cursor-pointer hover:translate-x-1 transition-transform duration-200 font-body-md text-body-md">Landing Page</li>
                    <li class="text-surface-variant/80 hover:text-surface-bright cursor-pointer hover:translate-x-1 transition-transform duration-200 font-body-md text-body-md">Company Profile</li>
                    <li class="text-surface-variant/80 hover:text-surface-bright cursor-pointer hover:translate-x-1 transition-transform duration-200 font-body-md text-body-md">Toko Online</li>
                </ul> -->
            </div>
            <div>
                <h4 class="font-label-md text-surface-container-lowest mb-4 font-bold">Tautan</h4>
                <ul class="space-y-2">
                    <!-- EDITED: Tambahkan id="link-footer-wa" -->
                    <li id="link-footer-wa" class="text-surface-variant/80 hover:text-surface-bright cursor-pointer hover:translate-x-1 transition-transform duration-200 font-body-md text-body-md">WhatsApp</li>
                    <!-- <li class="text-surface-variant/80 hover:text-surface-bright cursor-pointer hover:translate-x-1 transition-transform duration-200 font-body-md text-body-md">Email</li> -->
                    <li class="text-surface-variant/80 hover:text-surface-bright cursor-pointer hover:translate-x-1 transition-transform duration-200 font-body-md text-body-md"><a href="https://maps.app.goo.gl/a6PfhmRjQw8oWnRi8">Location</a></li>
                    <!-- <li class="text-surface-variant/80 hover:text-surface-bright cursor-pointer hover:translate-x-1 transition-transform duration-200 font-body-md text-body-md">Services</li>
                    <li class="text-surface-variant/80 hover:text-surface-bright cursor-pointer hover:translate-x-1 transition-transform duration-200 font-body-md text-body-md">Portfolio</li> -->
                </ul>
            </div>
        </div>
        <div class="mt-stack-lg border-t border-surface-variant/20 pt-stack-md text-center">
            <p class="text-primary-fixed dark:text-primary font-body-md text-body-md text-sm opacity-70">© 2026 Nexis Web Solutions. All rights reserved.</p>
        </div>
    </footer>

    <!-- WHATSAPP ROTATOR SCRIPT -->
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        // 1. GANTI NOMOR DI BAWAH INI DENGAN NOMOR WHATSAPP CS ANDA (Format: 62xxx tanpa + atau 0)
        const csNumbers = [
            '62895332351824', // CS 1
            '6285155161156',  // CS 3
            '6285714509894' // CS 2
        ];

        // 2. Template pesan otomatis (Ganti sesuai kebutuhan)
        const pesan = encodeURIComponent('Halo Nexis Web Solutions, saya tertarik dengan layanan pembuatan website.');

        // 3. Fungsi Rotator Acak (Random)
        function openWhatsApp() {
            // Pilih nomor secara acak dari array
            const randomIndex = Math.floor(Math.random() * csNumbers.length);
            const selectedNumber = csNumbers[randomIndex];
            
            // Buat URL WhatsApp
            const waUrl = `https://wa.me/${selectedNumber}?text=${pesan}`;
            
            // Buka di tab baru
            window.open(waUrl, '_blank');
        }

        // 4. Targetkan semua tombol dan beri event listener
        const targets = [
            document.getElementById('btn-hero-wa'),
            document.getElementById('btn-cta-wa'),
            document.getElementById('link-footer-wa'),
            ...document.querySelectorAll('.btn-pricing-wa') // Menargetkan semua tombol pricing
        ];

        // 5. Pasang fungsi klik
        targets.forEach(el => {
            if (el) {
                el.style.cursor = 'pointer';
                el.addEventListener('click', (e) => {
                    e.preventDefault(); // Mencegah reload halaman
                    openWhatsApp();
                });
            }
        });
    });
    </script>
</body>

</html>