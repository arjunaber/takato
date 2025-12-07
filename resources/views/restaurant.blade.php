<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TAKATO Kitchen & Coffee - Premium Dining Experience</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" type="image/png" href="/image.png">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;600;700;800&display=swap"
        rel="stylesheet">
    <script src="https://unpkg.com/@alpinejs/collapse@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <style>
        /* --- CUSTOM PALETTE --- */
        :root {
            --color-primary-dark: #3D4F42;
            --color-primary-accent: #A8956F;
            --color-secondary-accent: #887B57;
            --color-tertiary-accent: #B8B097;
            --color-light-bg: #EAEAE4;
            --color-white-contrast: #ffffff;
            --color-black-contrast: #000000;
        }

        /* --- FONT & GLOBAL STYLES --- */
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--color-light-bg);
            color: var(--color-primary-dark);
        }

        .font-serif {
            font-family: 'Playfair Display', serif;
        }

        /* --- ANIMASI TEKS GRADIENT --- */
        .animated-gradient-text {
            background-size: 300% 300%;
            background-image: linear-gradient(-45deg, var(--color-secondary-accent) 0%, var(--color-white-contrast) 40%, var(--color-tertiary-accent) 60%, var(--color-secondary-accent) 100%);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradient-shift 4s linear infinite;
        }

        @keyframes gradient-shift {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        /* --- UI ELEMENTS --- */
        .gradient-text-dark {
            background: linear-gradient(45deg, var(--color-secondary-accent) 20%, var(--color-primary-accent) 80%);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .gradient-text-light {
            background: linear-gradient(45deg, var(--color-tertiary-accent) 20%, var(--color-white-contrast) 80%);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* KODE FINAL UNTUK WARNA LINK BERDASARKAN SCROLL/ACTIVE STATE */

        /* Semua link default berwarna putih saat navbar transparan (belum di-scroll) */
        /* Catatan: Warna diatur di Alpine untuk kemudahan, tapi ini adalah fallback CSS */
        #fixed-nav:not(.bg-white\\/70) .nav-link-elegant {
            color: var(--color-white-contrast) !important;
        }

        /* Link active saat navbar transparan (Putih dan TANPA border) */
        #fixed-nav:not(.bg-white\\/70) .nav-link-elegant.active {
            color: var(--color-white-contrast) !important;
            border-bottom: none !important;
            padding-bottom: 0 !important;
        }

        /* Link active saat navbar di-scroll (default dark mode DENGAN border accent) */
        .nav-link-elegant.active {
            color: var(--color-secondary-accent);
            border-bottom: 2px solid var(--color-secondary-accent);
            padding-bottom: 3px;
        }

        .swiper-pagination-bullet-active {
            background-color: var(--color-primary-accent) !important;
        }

        /* --- LOADING SCREEN --- */
        #loading-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: var(--color-primary-dark);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            opacity: 1;
            visibility: visible;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        .water-fill-text {
            font-family: 'Playfair Display', serif;
            font-size: 6rem;
            font-weight: 800;
            position: relative;
            -webkit-text-fill-color: var(--color-white-contrast);
        }

        .water-fill-text::after {
            content: attr(data-text);
            position: absolute;
            top: 0;
            left: 0;
            overflow: hidden;
            height: 0%;
            width: 100%;
            color: #A8956F;
            -webkit-text-fill-color: #A8956F;
            animation: fill-up 2s ease-out forwards;
        }

        @keyframes fill-up {
            0% {
                height: 0%;
            }

            100% {
                height: 100%;
            }
        }

        @media (max-width: 640px) {
            .water-fill-text {
                font-size: 3rem;
            }
        }

        /* --- PET FRIENDLY PARALLAX SECTION --- */
        .parallax-bg {
            background-image: url('https://s3.cosmopolitan.co.id/rsz_photo-1534243420028-d7b79ea1c703_42_20210519155538Tba1hc.jpg');
            min-height: 500px;
            background-attachment: fixed;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
            position: relative;
            z-index: 1;
        }

        .parallax-overlay {
            position: absolute;
            inset: 0;
            background-color: rgba(0, 0, 0, 0.8);
            z-index: 2;
        }

        .parallax-content {
            position: relative;
            z-index: 3;
            height: 500px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>

<body class="bg-[var(--color-light-bg)] text-[var(--color-primary-dark)]" x-data="{
    lang: 'en',
    setLang(newLang) { this.lang = newLang; },
    isScrolled: false,
    currentSection: 'hero', // State untuk Scrollspy

    translations: {
        en: {
            home: 'Home',
            dining: 'Dining',
            contact: 'Contact',

            // Section 1: Hero
            heroSubtitle: 'TAKATO Kitchen & Coffee Presents',
            heroTitle: 'A Taste of The Tropical Nusantara',
            reserveNow: 'Reserve Now',

            // Section 2: Signatures
            signatureTitle: 'Our Signature Delights',
            coffeeTitle: 'Premium Handcrafted Coffee',
            coffeeDesc: 'Experience the rich aroma of local Bogor coffee, manually brewed to perfection. The perfect companion to your leisurely afternoon.',
            foodTitle: 'Authentic Nusantara Cuisine',
            foodDesc: 'Savor the warmth of authentic Indonesian flavors. Our best-selling dishes are crafted using fresh, local ingredients for a genuine culinary experience.',

            // Section 3: Parallax
            petFriendly: 'Pet Friendly Area',
            petFriendlyText: 'Enjoy your meal with your beloved furry friends in our dedicated outdoor space.',

            // Section 4: Menu
            menuTitle: 'Menu',
            menuSubtitle: 'See Our Food, Coffee & Dessert Collection',
            viewMenu: 'View Menu',

            // Section 5: Contact
            locationTitle: 'Location',
            opHours: 'Open Daily: 09:00 AM - 09:00 PM',
            chatSupport: 'Chat with us',
            copy: '© 2024 Takato.id. All Rights Reserved.',
        },
        id: {
            home: 'Beranda',
            dining: 'Restoran',
            contact: 'Kontak',

            // Section 1: Hero
            heroSubtitle: 'TAKATO Kitchen & Coffee Mempersembahkan',
            heroTitle: 'Cita Rasa Nusantara di Tengah Keasrian Alam',
            reserveNow: 'Reservasi Sekarang',

            // Section 2: Signatures
            signatureTitle: 'Pilihan Menu Favorit Kami',
            coffeeTitle: 'Kopi Racikan Premium',
            coffeeDesc: 'Rasakan aroma khas kopi lokal Bogor yang kaya, diracik manual dengan sempurna. Pendamping ideal untuk sore hari Anda yang santai.',
            foodTitle: 'Masakan Otentik Nusantara',
            foodDesc: 'Nikmati kehangatan rasa otentik Indonesia. Hidangan terlaris kami dibuat menggunakan bahan-bahan segar lokal untuk pengalaman kuliner yang sejati.',

            // Section 3: Parallax
            petFriendly: 'Area Ramah Hewan Peliharaan',
            petFriendlyText: 'Nikmati hidangan Anda bersama teman berbulu kesayangan di area luar ruangan khusus kami.',

            // Section 4: Menu
            menuTitle: 'Menu',
            menuSubtitle: 'Lihat Koleksi Makanan, Kopi & Dessert Kami',
            viewMenu: 'Lihat Menu',

            // Section 5: Contact
            locationTitle: 'Lokasi',
            opHours: 'Buka Setiap Hari: 09:00 - 21:00 WIB',
            chatSupport: 'Chat Kami',
            copy: 'Hak Cipta © 2024 Takato.id',
        }
    },
    t(key) { return this.translations[this.lang][key] || key; }
}"
    @scroll.window="isScrolled = (window.scrollY > 50)" x-init="Alpine.store('global', $data)">

    <div id="loading-screen">
        <div class="water-fill-text" data-text="TAKATO">TAKATO</div>
    </div>

    <nav id="fixed-nav"
        class="fixed top-0 left-0 w-full z-50 flex justify-center items-center py-4 px-4 md:px-8 transition-all duration-300"
        :class="{
            'bg-white/50 backdrop-blur-md shadow-md': isScrolled,
            'bg-black/20 backdrop-blur-sm shadow-none': !
                isScrolled
        }">
        <div class="w-full flex flex-row justify-between items-center max-w-7xl">
            <a href="/" class="text-xl md:text-2xl font-extrabold font-serif tracking-wider transition-colors"
                :class="{ 'text-[var(--color-primary-dark)]': isScrolled, 'text-[var(--color-white-contrast)]': !isScrolled }">Takato.id</a>

            <div class="hidden md:flex gap-6 items-center"
                :class="{ 'text-[var(--color-primary-dark)]': isScrolled, 'text-[var(--color-white-contrast)]': !isScrolled }">

                <a href="#hero" class="nav-link-elegant font-bold text-sm"
                    :class="{ 'active': currentSection === 'hero' }" x-text="t('home')"></a>

                <a href="#signature" class="nav-link-elegant font-bold text-sm"
                    :class="{ 'active': currentSection === 'signature' }" x-text="t('dining')"></a>

                <a href="#menu" class="nav-link-elegant font-bold text-sm"
                    :class="{ 'active': currentSection === 'menu' }" x-text="t('menuTitle')"></a>

                <a href="#contact" class="nav-link-elegant font-bold text-sm"
                    :class="{ 'active': currentSection === 'contact' }" x-text="t('contact')"></a>

                <div class="ml-2 flex items-center text-xs font-semibold border rounded-full p-0.5 bg-white/10 backdrop-blur-sm"
                    :class="{ 'border-gray-300': isScrolled, 'border-gray-500/50': !isScrolled }">
                    <button @click="setLang('id')"
                        :class="lang === 'id' ? 'bg-[var(--color-primary-accent)] text-white' : (isScrolled ?
                            'text-gray-500' : 'text-white/80')"
                        class="px-2 py-1 rounded-full transition">IN</button>
                    <button @click="setLang('en')"
                        :class="lang === 'en' ? 'bg-[var(--color-primary-accent)] text-white' : (isScrolled ?
                            'text-gray-500' : 'text-white/80')"
                        class="px-2 py-1 rounded-full transition">EN</button>
                </div>
            </div>

            <button class="md:hidden text-xl text-[var(--color-primary-dark)]" @click="$store.mobileMenu.open = true">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

    <div x-data class="md:hidden">
        <div x-show="$store.mobileMenu.open" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm"
            @click="$store.mobileMenu.open = false" style="display:none;"></div>
        <div x-show="$store.mobileMenu.open"
            class="fixed top-0 right-0 z-[60] w-64 h-full bg-[var(--color-light-bg)] shadow-2xl p-6"
            x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="translate-x-full"
            x-transition:enter-end="translate-x-0" style="display:none;">
            <div class="flex justify-between items-center pb-6 border-b border-gray-200">
                <span class="font-serif font-bold text-xl">Takato.id</span>
                <button @click="$store.mobileMenu.open = false"><i class="fas fa-times text-2xl"></i></button>
            </div>
            <nav class="flex flex-col gap-4 mt-6">
                <a href="/" @click="$store.mobileMenu.open = false" class="text-lg font-semibold">Home</a>
                <a href="#signature" @click="$store.mobileMenu.open = false" class="text-lg font-semibold">Dining</a>
                <a href="#menu" @click="$store.mobileMenu.open = false" class="text-lg font-semibold">Menu</a>
                <a href="#contact" @click="$store.mobileMenu.open = false" class="text-lg font-semibold">Contact</a>
            </nav>
        </div>
    </div>


    <section id="hero" class="h-screen w-full relative overflow-hidden flex items-center justify-center">
        <div class="absolute inset-0 z-0">
            <video src="https://video.wixstatic.com/video/ea26fd_932d48fb3b324e33a5fcda95e34ab35d/1080p/mp4/file.mp4"
                class="w-full h-full object-cover" autoplay loop muted playsinline>
                Your browser does not support the video tag.
            </video>
        </div>

        <div class="absolute inset-0 bg-black/40 z-10"></div>

        <div class="relative z-20 text-center p-6 text-white max-w-4xl mx-auto">
            <p class="text-sm md:text-lg uppercase tracking-widest font-semibold text-[var(--color-tertiary-accent)] mb-4"
                x-text="t('heroSubtitle')"></p>
            <h1
                class="font-serif text-4xl sm:text-6xl md:text-7xl font-bold leading-tight animated-gradient-text transition-opacity duration-500">
                <span x-text="t('heroTitle')">A Taste of The Tropical Nusantara</span>
            </h1>
            <a href="https://wa.me/+6281214831823?text=Halo,%20saya%20ingin%20reservasi%20meja%20di%20Takato%20Kitchen"
                target="_blank"
                class="mt-10 inline-flex items-center gap-3 px-8 py-3.5 bg-[var(--color-primary-accent)] text-white rounded-full font-semibold text-base transition-all duration-300 shadow-xl hover:bg-[var(--color-secondary-accent)]">
                <i class="fas fa-calendar-alt"></i> <span x-text="t('reserveNow')">Reserve Now</span>
            </a>
        </div>
    </section>

    <section id="signature" class="py-12 md:py-16 w-full bg-[var(--color-primary-dark)] overflow-hidden text-white">
        <div class="max-w-7xl mx-auto px-4 md:px-6">

            <div class="text-center mb-12 md:mb-8">
                <h2 class="font-serif text-3xl sm:text-4xl md:text-5xl font-bold text-white">
                    <span class="gradient-text-light" x-text="t('signatureTitle')">Our Signature Delights</span>
                </h2>
                <div class="h-1 w-24 bg-[var(--color-primary-accent)] mt-4 mx-auto"></div>
            </div>
        </div>

        <div class="relative w-full">

            <div class="grid grid-cols-1 lg:grid-cols-2 items-center">

                <div class="relative w-full h-[300px] sm:h-[400px] lg:h-auto lg:m-0 lg:pr-8">

                    <div class="relative pt-[75%] lg:pt-[80%] mx-4 md:mx-0">

                        <div
                            class="absolute inset-0 m-0 w-full h-full lg:w-[calc(100%_+_2rem)] lg:ml-[-2rem] xl:w-[calc(100%_+_4rem)] xl:ml-[-4rem]">

                            <img src="https://finnsbeachclub.com/wp-content/uploads/2024/04/cup-of-coffee-with-coffee-bean-on-the-wood-backgro-2024-01-09-19-54-34-utc-scaled.jpg"
                                alt="Signature Coffee 1"
                                class="absolute top-0 left-0 w-[75%] h-2/3 object-cover rounded-xl shadow-2xl transition-transform duration-500 hover:scale-[1.02]">

                            <img src="https://i0.wp.com/melscoffeetravels.com/wp-content/uploads/2019/10/Tomunekogo_Sammeltassen.jpg?resize=768%2C1024&ssl=1"
                                alt="Signature Coffee 2"
                                class="absolute bottom-0 right-0 w-[75%] h-2/3 object-cover rounded-xl shadow-2xl transition-transform duration-500 hover:scale-[1.02]">
                        </div>
                    </div>
                </div>

                <div class="space-y-4 text-center lg:text-left pt-12 lg:pt-0 max-w-7xl mx-auto lg:mx-0 px-4 md:px-6">
                    <p class="uppercase tracking-widest text-sm text-gray-300 font-semibold">Our Story</p>
                    <h3 class="font-serif text-3xl md:text-4xl font-bold text-[var(--color-light-bg)]"
                        x-text="t('coffeeTitle')">Premium Handcrafted Coffee</h3>
                    <p class="text-gray-300 text-base md:text-lg leading-relaxed" x-text="t('coffeeDesc')">Desc...</p>
                    <div class="pt-4">
                        <span
                            class="text-xs font-semibold uppercase tracking-wider text-[var(--color-secondary-accent)] border-b border-[var(--color-secondary-accent)] pb-1">Best
                            Seller</span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 items-center">

                <div
                    class="space-y-4 text-center lg:text-left pt-12 lg:pt-0 order-2 lg:order-1 max-w-7xl mx-auto lg:mx-0 px-4 md:px-6">
                    <p class="uppercase tracking-widest text-sm text-gray-300 font-semibold">Authentic Flavors</p>
                    <h3 class="font-serif text-3xl md:text-4xl font-bold text-[var(--color-light-bg)]"
                        x-text="t('foodTitle')">Authentic Nusantara Cuisine</h3>
                    <p class="text-gray-300 text-base md:text-lg leading-relaxed" x-text="t('foodDesc')">Desc...</p>
                    <div class="pt-4">
                        <span
                            class="text-xs font-semibold uppercase tracking-wider text-[var(--color-primary-accent)] border-b border-[var(--color-primary-accent)] pb-1">Chef's
                            Recommendation</span>
                    </div>
                </div>

                <div class="relative w-full h-[300px] sm:h-[400px] lg:h-auto lg:m-0 order-1 lg:order-2 lg:pl-8">

                    <div class="relative pt-[75%] lg:pt-[80%] mx-4 md:mx-0">

                        <div
                            class="absolute inset-0 m-0 w-full h-full lg:w-[calc(100%_+_2rem)] lg:mr-[-2rem] xl:w-[calc(100%_+_4rem)] xl:mr-[-4rem]">

                            <img src="https://1920lounge.com/wp-content/uploads/2024/08/6.jpg" alt="Signature Food 1"
                                class="absolute top-0 right-0 w-[75%] h-2/3 object-cover rounded-xl shadow-2xl transition-transform duration-500 hover:scale-[1.02]">

                            <img src="https://1920lounge.com/wp-content/uploads/2024/08/8.jpg" alt="Signature Food 2"
                                class="absolute bottom-0 left-0 w-[75%] h-2/3 object-cover rounded-xl shadow-2xl transition-transform duration-500 hover:scale-[1.02]">
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section id="pet-friendly" class="parallax-bg" data-text="PET FRIENDLY" style="min-height: 500px;">
        <div class="parallax-overlay"></div>
        <div class="parallax-content">
            <div class="text-center text-white relative z-30 p-4">
                <i class="fas fa-paw text-5xl md:text-7xl text-[var(--color-primary-accent)] mb-4"></i>
                <h2 class="font-serif text-4xl md:text-6xl font-extrabold tracking-wider mb-3">
                    <span x-text="t('petFriendly')">Pet Friendly Area</span>
                </h2>
                <p class="text-lg md:text-2xl font-light max-w-2xl mx-auto" x-text="t('petFriendlyText')">
                    Enjoy your meal with your beloved furry friends...
                </p>
            </div>
        </div>
    </section>

    <section id="menu" class="py-16 md:py-24 w-full bg-[var(--color-primary-dark)] text-white">
        <div class="max-w-7xl mx-auto px-4 md:px-6">

            <div class="text-center mb-12 md:mb-16">
                <h2 class="font-serif text-3xl sm:text-4xl md:text-5xl font-bold text-white">
                    <span x-text="t('menuTitle')">Explore Our Complete Menu</span>
                </h2>
                <p class="text-base md:text-xl text-gray-300 mt-2" x-text="t('menuSubtitle')">See Our
                    Food, Coffee & Dessert Collection</p>
            </div>
            <div class="swiper menu-swiper w-full mb-8">
                <div class="swiper-wrapper">
                    <div class="swiper-slide flex justify-center">
                        <div class="rounded-xl overflow-hidden shadow-2xl h-[510px] w-full max-w-[410px]">
                            <img src="https://1920lounge.com/wp-content/uploads/2024/08/6.jpg" alt="Menu Item 1"
                                class="w-full h-full object-cover">
                        </div>
                    </div>
                    <div class="swiper-slide flex justify-center">
                        <div class="rounded-xl overflow-hidden shadow-2xl h-[510px] w-full max-w-[410px]">
                            <img src="https://1920lounge.com/wp-content/uploads/2024/08/1.jpg" alt="Menu Item 2"
                                class="w-full h-full object-cover">
                        </div>
                    </div>
                    <div class="swiper-slide flex justify-center">
                        <div class="rounded-xl overflow-hidden shadow-2xl h-[510px] w-full max-w-[410px]">
                            <img src="https://1920lounge.com/wp-content/uploads/2024/08/12.jpg" alt="Menu Item 3"
                                class="w-full h-full object-cover">
                        </div>
                    </div>
                    <div class="swiper-slide flex justify-center">
                        <div class="rounded-xl overflow-hidden shadow-2xl h-[510px] w-full max-w-[410px]">
                            <img src="https://1920lounge.com/wp-content/uploads/2024/08/7.jpg" alt="Menu Item 1"
                                class="w-full h-full object-cover">
                        </div>
                    </div>
                    <div class="swiper-slide flex justify-center">
                        <div class="rounded-xl overflow-hidden shadow-2xl h-[510px] w-full max-w-[410px]">
                            <img src="https://1920lounge.com/wp-content/uploads/2024/08/10.jpg" alt="Menu Item 2"
                                class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>
                <div class="swiper-pagination mt-4"></div>
            </div>

            <div class="text-center pt-8">
                <a href="/menu-pdf-link.pdf" target="_blank"
                    class="inline-flex items-center gap-2 px-10 py-3.5 bg-[var(--color-primary-accent)] hover:bg-[var(--color-secondary-accent)] text-white rounded-full font-semibold text-base transition-all shadow-xl">
                    <i class="fas fa-book-open"></i> <span x-text="t('viewMenu')">View Menu</span>
                </a>
            </div>
        </div>
    </section>

    <section id="contact"
        class="min-h-screen h-auto w-full text-white flex flex-col justify-between overflow-y-auto">

        <div class="flex-grow flex flex-col justify-center py-10 md:py-20 px-4 bg-[var(--color-light-bg)]">
            <div class="max-w-7xl mx-auto w-full px-4 md:px-6">
                <div class="text-center mb-10 md:mb-16">
                    <h2 class="font-serif text-3xl sm:text-4xl md:text-5xl font-bold text-[var(--color-primary-dark)]">
                        <span x-text="t('contact')">Contact</span> & <span class="gradient-text-dark"
                            x-text="t('locationTitle')">Location</span>
                    </h2>
                    <div class="h-1 w-20 bg-[var(--color-primary-accent)] mt-4 mx-auto"></div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 md:gap-12 items-start">

                    <div
                        class="h-80 md:h-[450px] rounded-xl overflow-hidden shadow-2xl border-2 border-[var(--color-tertiary-accent)]/50">
                        <iframe src="https://maps.google.com/maps?q=-6.6678132,106.7981633&amp;z=15&amp;output=embed"
                            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>

                    <div class="flex flex-col space-y-8 h-full justify-between">

                        <div
                            class="bg-white p-6 md:p-8 rounded-xl shadow-xl border-t-4 border-[var(--color-primary-accent)] h-auto">
                            <h3 class="font-serif font-extrabold text-2xl mb-4 text-[var(--color-primary-accent)]">
                                <i class="fas fa-map-marker-alt mr-2"></i> Address
                            </h3>
                            <p class="text-lg text-[var(--color-primary-dark)] font-semibold mb-3">
                                8QJX+V7F, Palasari, Kec. Cijeruk, Kabupaten Bogor, Jawa Barat 16740.
                            </p>
                            <p class="text-base text-gray-600 border-t pt-3 mt-3" x-text="t('opHours')">
                                Open Daily: 06:00 AM - 10:00 PM
                            </p>
                        </div>

                        <div
                            class="bg-[var(--color-primary-dark)] p-6 md:p-8 rounded-xl shadow-xl text-white flex flex-col space-y-5">
                            <h3 class="font-serif font-extrabold text-2xl text-[var(--color-primary-accent)]">
                                <i class="fas fa-headset mr-2"></i> Quick Contact
                            </h3>

                            <a href="https://wa.me/+6281214831823" target="_blank"
                                class="px-6 py-3 rounded-lg font-semibold text-lg flex items-center justify-center gap-3 bg-green-600 hover:bg-green-700 transition duration-300 shadow-md">
                                <i class="fab fa-whatsapp text-xl"></i> <span x-text="t('chatSupport')">Chat
                                    Kami</span>
                            </a>

                            <a href="https://wa.me/+6281214831823?text=Halo,%20saya%20ingin%20reservasi%20meja%20di%20Takato%20Kitchen"
                                target="_blank"
                                class="px-6 py-3 rounded-lg font-semibold text-lg flex items-center justify-center gap-3 bg-[var(--color-primary-accent)] hover:bg-[var(--color-secondary-accent)] transition duration-300 shadow-md">
                                <i class="fas fa-calendar-alt text-lg"></i> <span x-text="t('reserveNow')">Reserve
                                    Now</span>
                            </a>

                            <div class="pt-2 text-center">
                                <p class="text-sm text-gray-400">
                                    Email: <a href="mailto:info@takato.house"
                                        class="text-white hover:text-[var(--color-primary-accent)] font-medium">info@takato.house</a>
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <footer class="w-full px-4 md:px-6 py-8 md:py-12 text-gray-300 shrink-0" style="background-color: #000000;">
            <div class="container mx-auto">
                <div class="grid grid-cols-1 gap-8 md:grid-cols-4">
                    <div class="md:col-span-1 text-center md:text-left">
                        <div class="flex items-center justify-center mb-4 md:justify-start">
                            <a href="/"><img src="/image.png" class="w-48 md:w-32 h-auto" alt="Logo"></a>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-6 md:col-span-2 md:grid-cols-2 md:gap-8">
                        <div>
                            <h2 class="mb-4 text-sm font-normal"><a
                                    class="tracking-widest font-secondary text-gradient-light"
                                    href="/">SERVICES</a> </h2>
                            <ul class="space-y-2 text-xs">
                                <li><a href="/" class="text-white hover:text-accent">Property Management</a>
                                </li>
                                <li><a href="/" class="text-white hover:text-accent">Construction</a></li>
                                <li><a href="/" class="text-white hover:text-accent">Interior Design</a></li>
                                <li><a href="/" class="text-white hover:text-accent">Catering</a></li>
                            </ul>
                        </div>
                        <div>
                            <h2 class="mb-4 text-sm font-normal"><a
                                    class="tracking-widest font-secondary text-gradient-light"
                                    href="#">EXPERIENCE</a></h2>
                            <ul class="space-y-2 text-xs">
                                <li><a href="/" class="text-white hover:text-accent">Wedding</a></li>
                                <li><a href="/" class="text-white hover:text-accent">Corporate</a></li>
                                <li><a href="/" class="text-white hover:text-accent">Family Gathering</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="md:col-span-1">
                        <h2 class="mb-4 text-sm font-normal tracking-widest text-white font-secondary text-center md:text-left"
                            style="color: var(--color-primary-accent);">CONTACT US</h2>
                        <div class="space-y-3 text-xs md:text-sm text-center md:text-left">
                            <div class="flex items-center justify-center md:justify-start space-x-2">
                                <a href="https://wa.me/628113809193"
                                    class="flex items-center text-white hover:text-accent"><i
                                        class="fab fa-whatsapp text-lg mr-2"></i><span>+628113809193</span></a>
                            </div>
                            <div class="flex items-center justify-center md:justify-start space-x-2">
                                <a href="mailto:info@takato.house"
                                    class="flex items-center text-white hover:text-accent"><i
                                        class="fas fa-envelope text-lg mr-2"></i><span>info@takato.house</span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="pt-6 mt-8 md:mt-12 border-t text-center md:text-left"
                    style="border-color: rgba(255, 255, 255, 0.1);">
                    <p class="text-xs md:text-sm text-white" x-text="t('copy')">Copyright © 2024 Takato.id. All Rights
                        Reserved.</p>
                </div>
            </div>
        </footer>
    </section>

    <div class="fixed bottom-6 right-4 md:bottom-8 md:right-6 z-[1008]">
        <a href="https://wa.me/+6281214831823" target="_blank"
            class="group w-14 h-14 bg-green-500 rounded-full flex items-center justify-center shadow-xl hover:scale-110 transition-all duration-300 animated-whatsapp text-white text-3xl">
            <i class="fab fa-whatsapp"></i>
        </a>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            // Inisialisasi Alpine Store untuk mengelola status menu mobile
            Alpine.store('mobileMenu', {
                open: false // Default: menu mobile tertutup
            });
        });

        document.addEventListener('DOMContentLoaded', () => {
            // --- INISIALISASI SWIPER SLIDER UNTUK BAGIAN MENU ---
            const menuSwiper = new Swiper('.menu-swiper', {
                // Konfigurasi umum
                slidesPerView: 1.2,
                spaceBetween: 15,
                centeredSlides: true,
                loop: true,
                grabCursor: true,

                // Pagination
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },

                // --- PENGATURAN AUTOPLAY (AUTO SLIDE) ---
                autoplay: {
                    delay: 2000, // 2.5 detik
                    disableOnInteraction: false,
                    pauseOnMouseEnter: true
                },

                // Pengaturan Responsif (Breakpoints)
                breakpoints: {
                    // Ketika lebar viewport >= 0px (Mobile)
                    0: {
                        slidesPerView: 1.1,
                        spaceBetween: 15,
                        centeredSlides: true
                    },
                    // Ketika lebar viewport >= 640px (Small/Tablet)
                    640: {
                        slidesPerView: 2.1,
                        spaceBetween: 20,
                        centeredSlides: false
                    },
                    // Ketika lebar viewport >= 1024px (Desktop)
                    1024: {
                        slidesPerView: 3.1, // Menampilkan 3 slide dengan sedikit preview slide ke-4
                        spaceBetween: 30,
                        centeredSlides: false
                    },
                },
            });

            // --- LOGIKA LOADING SCREEN AWAL ---
            const loadingScreen = document.getElementById('loading-screen');
            setTimeout(() => {
                loadingScreen.style.opacity = '0';
                loadingScreen.style.visibility = 'hidden';

                setTimeout(() => loadingScreen.style.display = 'none', 500);
            }, 2000);

            // --- SCROLLSPY LOGIC UNTUK ACTIVE MENU (BARU) ---
            // Ambil semua section yang memiliki ID
            const sections = document.querySelectorAll('section[id]');

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        // Jika elemen terlihat, perbarui currentSection di Alpine.js Store
                        // Menggunakan Alpine.store('global') karena Intersection Observer berada di luar scope Alpine
                        Alpine.store('global').currentSection = entry.target.id;
                    }
                });
            }, {
                root: null, // Mengamati dari viewport
                // Margin root - menentukan kapan Intersection dimulai/berakhir
                // '0px 0px -50% 0px' berarti intersection terjadi ketika section mencapai 50% dari viewport (center)
                rootMargin: '0px 0px -50% 0px',
                threshold: 0.1 // Mulai amati ketika 10% section terlihat
            });

            // Mulai amati setiap section
            sections.forEach(section => {
                observer.observe(section);
            });
        });
    </script>
</body>

</html>
