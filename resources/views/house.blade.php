<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TAKATO - House</title>

    @vite('resources/css/app.css')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700;800;900&family=Cinzel+Decorative:wght@400;700;900&family=Libre+Baskerville:wght@400;700&family=Marcellus&family=DM+Serif+Display:ital@0;1&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    @vite('resources/js/app.js')

    <style>
        /* --- SOLUSI ZOOM ~80-90% --- */
        html {
            font-size: 13px;
            /* Mengecilkan skala base font agar terasa seperti zoom out 80-90% */
            height: 100%;
        }

        /* --- VARIABLES --- */
        :root {
            --takato-brown: #4e3726;
            --takato-beige: #f5f5dc;
            --takato-light: #f8f9f0;
            --takato-gold: #dbc06e;
        }

        /* --- TEXT GRADIENT ANIMATION --- */
        .text-gradient-animate {
            background: linear-gradient(to right,
                    #4e3726 0%,
                    #C5A059 20%,
                    #6b4c35 40%,
                    #C5A059 60%,
                    #4e3726 80%,
                    #000000 100%);
            background-size: 200% auto;
            color: #4e3726;
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradientMove 4s linear infinite;
        }

        @keyframes gradientMove {
            to {
                background-position: 200% center;
            }
        }

        /* --- MOTION ANIMATION CSS --- */
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(50px);
            transition: opacity 1.5s ease-out, transform 1.5s ease-out;
            will-change: opacity, transform;
        }

        .animate-on-scroll.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* --- SCROLL & LAYOUT FIXES --- */
        body {
            margin: 0;
            padding: 0;
            background-color: #f8f9f0;
            overflow-x: hidden;
            width: 100%;
            min-height: 100vh;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .divider-thin {
            border-bottom: 1px solid rgba(0, 0, 0, 0.15);
        }

        .nav-transition {
            transition: background-color 0.4s ease, padding 0.4s ease, box-shadow 0.3s ease;
        }

        .catering-img-shadow {
            box-shadow: 10px 10px 20px rgba(0, 0, 0, 0.1);
        }

        /* Swiper Fixes */
        .swiper {
            width: 100%;
            height: 100%;
        }

        .swiper-slide {
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        .swiper.experience-gallery {
            height: auto;
            aspect-ratio: 4 / 3;
        }

        .experience-gallery .swiper-wrapper {
            position: absolute;
            inset: 0;
        }

        /* Custom Pagination for Experience Sliders */
        .swiper-pagination-bullet-active {
            background-color: #C5A059 !important;
        }

        /* --- LOADING SCREEN --- */
        #loading-screen {
            position: fixed;
            inset: 0;
            background-color: var(--takato-brown);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 1.5s ease, visibility 1.5s ease;
        }

        .loader-hidden {
            opacity: 0 !important;
            visibility: hidden !important;
        }
    </style>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('houseApp', () => ({
                mobileMenuOpen: false,
                mobileNavDropdownOpen: false,
                isScrolled: false,
                isLoading: true,
                lang: 'en',

                resources: {
                    en: {
                        menu_house: "Facilities",
                        menu_houses: "House",
                        menu_resto: "Catering",
                        menu_exp: "Experiences",
                        menu_partner: "Partnership",
                        menu_book: "Check Availability",
                        menu_login: "Login",
                        menu_kitchen: "Coffee & Kitchen",
                        intro_subtitle: "Bogor Private Villa & Resto",
                        intro_title: "Takato's House",
                        intro_desc: "Takato is present in one breath, creating experiences designed with precision, served with sincerity, and presented to make every step, every moment, and every meeting feel more meaningful.",
                        fac_title: "Takato’s House <br> Facilities",
                        fac_floor1: "First Floor",
                        fac_floor2: "Second Floor",
                        fac_caption: "“Detailed 3D design visualizations are available to provide an immersive preview of the full potential and luxury of Takato House.”",
                        fac_item1_t: "All-Villa",
                        fac_item1_d: "A villa, private swimming pool, big garden and badminton hall with. all facilities",
                        fac_item2_t: "Exclusive",
                        fac_item2_d: "Enjoy a truly exclusive stay. just for. you and your beloved family and friends with homey feelings.",
                        fac_item3_t: "Peaceful",
                        fac_item3_d: "Located. in Cijeruk, Bogor serving you. peaceful surrounding great for a break. after a hustle day",
                        fac_item4_t: "Big Space",
                        fac_item4_d: "From. a spacious villa with. many. rooms available, to a huge outdoor space included parkir area",
                        fac_item5_t: "Nature",
                        fac_item5_d: "Sounds. of birds chirping, leaves rustling. and gentle gentle breeze. with green scenery for. your relaxing stay",
                        exp_title: "Curated Experiences",
                        exp_wed_title: "Weddings",
                        exp_wed_desc: "Unwind in a spacious setting with lush greenery views, featuring elegant spaces for your sacred vows and accommodation for your closest family members.",
                        offer_label: "Direct Booking Special",
                        offer_btn: "LEARN MORE →",
                        offer1_title: "Intimate Moments at Takato",
                        offer1_desc: "Create meaningful memories in a private setting — perfect for proposals, bridal showers, recitation, and intimate celebrations with your closest people.",
                        offer2_title: "Creative & Social Experience",
                        offer2_desc: "A flexible space designed for creativity — from workshops and community gatherings to mini music sessions and experimental events.",
                        offer3_title: "Corporate & Retreat Escape",
                        offer3_desc: "Step away from routine and reconnect your team through focused meetings, team bonding, and private company retreats in a calm environment.",
                        exp_gath_title: "Gatherings",
                        exp_gath_desc: "Relax in a spacious area with your choice of garden or rooftop views, featuring ample space for adults and children to bond and play.",
                        cat_title: "Takato Catering Services",
                        cat_desc: "Ensure your event is perfect with our in-house catering, offering bespoke menus from authentic Nusantara cuisine to international delights. Available for all events held at Takato House.",
                        cat_btn: "Enquire Now",
                        footer_service: 'Services',
                        footer_policy: 'Privacy Policy',
                        footer_terms: 'Terms and Conditions',
                        footer_contact: 'Contact Us',
                    },
                    id: {
                        menu_house: "Fasilitas",
                        menu_houses: "House",
                        menu_resto: "Katering",
                        menu_exp: "Pengalaman",
                        menu_partner: "Kemitraan",
                        menu_book: "Cek Ketersediaan",
                        menu_login: "Login",
                        menu_kitchen: "Coffee & Kitchen",
                        intro_subtitle: "Bogor Private Villa & Resto",
                        intro_title: "Takato's House",
                        intro_desc: "Takato hadir dalam satu nafas, menciptakan pengalaman yang dirancang dengan ketelitian, disajikan dengan ketulusan, dan dihadirkan untuk menjadikan setiap langkah, setiap momen, dan setiap pertemuan terasa lebih berarti.",
                        fac_title: "Fasilitas <br> Takato House",
                        fac_floor1: "Lantai Satu",
                        fac_floor2: "Lantai Dua",
                        fac_caption: "“Visualisasi desain 3D mendetail tersedia untuk memberikan gambaran mendalam tentang potensi penuh dan kemewahan Takato House.”",
                        fac_item1_t: "Seluruh Area Villa",
                        fac_item1_d: "Villa pribadi dengan kolam renang, taman yang luas, serta lapangan bulu tangkis dengan fasilitas lengkap.",
                        fac_item2_t: "Eksklusif",
                        fac_item2_d: "Nikmati masa inap yang benar-benar eksklusif hanya untuk Anda, keluarga, dan teman tercinta dengan suasana senyaman rumah sendiri.",
                        fac_item3_t: "Ketenangan",
                        fac_item3_d: "Terletak di Cijeruk, Bogor, menyuguhkan lingkungan yang tenang, sangat cocok untuk beristirahat sejenak dari hiruk-pikuk keseharian.",
                        fac_item4_t: "Ruang yang Luas",
                        fac_item4_d: "Mulai dari bangunan villa yang lapang dengan banyak pilihan kamar, hingga area luar ruangan yang sangat luas termasuk area parkir.",
                        fac_item5_t: "Alam",
                        fac_item5_d: "Suara kicauan burung, gemerisik dedaunan, dan hembusan angin sepoi-sepoi dengan pemandangan hijau untuk pengalaman menginap yang santai.",
                        exp_title: "Pengalaman Terkurasi",
                        exp_wed_title: "Pernikahan",
                        exp_wed_desc: "Bersantai di tempat yang luas dengan pemandangan hijau yang rimbun, menampilkan ruang elegan untuk janji suci Anda dan akomodasi untuk anggota keluarga terdekat.",
                        offer_label: "Spesial Pemesanan Langsung",
                        offer_btn: "PELAJARI LEBIH LANJUT →",
                        offer1_title: "Momen Intim di Takato",
                        offer1_desc: "Ciptakan kenangan bermakna dalam suasana privat — sempurna untuk lamaran, bridal shower, pengajian, dan perayaan intim dengan orang-orang terdekat Anda.",
                        offer2_title: "Pengalaman Kreatif & Sosial",
                        offer2_desc: "Ruang fleksibel yang dirancang untuk kreativitas — mulai dari lokakarya dan pertemuan komunitas hingga sesi musik mini dan acara eksperimental.",
                        offer3_title: "Pelarian Korporat & Retret",
                        offer3_desc: "Menjauh sejenak dari rutinitas dan hubungkan kembali tim Anda melalui pertemuan terfokus, ikatan tim, dan retret perusahaan pribadi di lingkungan yang tenang.",
                        exp_gath_title: "Pertemuan",
                        exp_gath_desc: "Bersantai di area luas dengan pilihan pemandangan taman atau atap, menampilkan ruang yang cukup bagi orang dewasa dan anak-anak untuk berkumpul dan bermain.",
                        cat_title: "Layanan Katering Takato",
                        cat_desc: "Pastikan acara Anda sempurna dengan katering in-house kami, menawarkan menu khusus dari masakan Nusantara otentik hingga hidangan internasional. Tersedia untuk semua acara yang diadakan di Takato House.",
                        cat_btn: "Tanya Sekarang",
                        footer_service: 'Layanan',
                        footer_policy: 'Kebijakan Privasi',
                        footer_terms: 'Syarat dan Ketentuan',
                        footer_contact: 'Hubungi Kami',
                    }
                },

                // Hero Slider Logic
                slides: ['standard 2.png'],
                virtualSlides: [],
                activeIndex: 1,
                slideInterval: null,
                transitionDuration: '0.5s',
                dragOffset: 0,
                startX: 0,
                isDragging: false,

                init() {
                    this.isScrolled = (window.pageYOffset > 50);

                    // Initialize Hero Slider
                    this.virtualSlides = [this.slides[this.slides.length - 1], ...this.slides, this
                        .slides[0]
                    ];
                    this.startSlideshow();

                    setTimeout(() => {
                        this.isLoading = false;
                    }, 2500);

                    // --- INITIALIZE SWIPERS ---
                    this.$nextTick(() => {

                        // 1. Gallery Swiper (Hero Bottom)
                        if (document.querySelector('.swiperGallery')) {
                            new Swiper(".swiperGallery", {
                                spaceBetween: 0,
                                loop: true,
                                grabCursor: true,
                                speed: 1000,
                                effect: "slide",
                                autoplay: {
                                    delay: 3500,
                                    disableOnInteraction: false
                                },
                                navigation: {
                                    nextEl: '.custom-next-btn',
                                    prevEl: '.custom-prev-btn'
                                },
                                slidesPerView: 1,
                                breakpoints: {
                                    768: {
                                        slidesPerView: 'auto',
                                        spaceBetween: 24
                                    }
                                }
                            });
                        }

                        // 2. Facilities Swiper
                        if (document.querySelector('.swiperFloor')) {
                            new Swiper(".swiperFloor", {
                                spaceBetween: 0,
                                loop: true,
                                grabCursor: true,
                                speed: 1000,
                                effect: "slide",
                                autoplay: {
                                    delay: 5000,
                                    disableOnInteraction: false
                                },
                                navigation: {
                                    nextEl: '.next-fac',
                                    prevEl: '.prev-fac'
                                }
                            });
                        }

                        // 3. Wedding Swiper
                        if (document.querySelector('.swiperWedding')) {
                            new Swiper(".swiperWedding", {
                                loop: true,
                                speed: 1000,
                                autoplay: {
                                    delay: 3000,
                                    disableOnInteraction: false
                                },
                                effect: 'slide',
                                grabCursor: true,
                                navigation: {
                                    nextEl: '.next-wed',
                                    prevEl: '.prev-wed'
                                },
                                pagination: {
                                    el: '.swiper-pagination',
                                    clickable: true
                                },
                            });
                        }

                        // 4. Gathering Swiper
                        if (document.querySelector('.swiperGathering')) {
                            new Swiper(".swiperGathering", {
                                loop: true,
                                speed: 1000,
                                autoplay: {
                                    delay: 3500,
                                    disableOnInteraction: false
                                },
                                effect: 'slide',
                                grabCursor: true,
                                navigation: {
                                    nextEl: '.next-gath',
                                    prevEl: '.prev-gath'
                                },
                                pagination: {
                                    el: '.swiper-pagination',
                                    clickable: true
                                },
                            });
                        }
                    });
                },

                // Hero Slider Functions
                startSlideshow() {
                    this.stopSlideshow();
                    this.slideInterval = setInterval(() => this.nextSlide(), 5000);
                },
                stopSlideshow() {
                    clearInterval(this.slideInterval);
                },
                nextSlide() {
                    if (this.isDragging) return;
                    this.transitionDuration = '1.5s';
                    this.activeIndex++;
                    this.handleLoop();
                },
                prevSlide() {
                    this.transitionDuration = '1.5s';
                    this.activeIndex--;
                    this.handleLoop();
                },
                handleLoop() {
                    setTimeout(() => {
                        if (this.activeIndex >= this.virtualSlides.length - 1) {
                            this.transitionDuration = '0s';
                            this.activeIndex = 1;
                        } else if (this.activeIndex <= 0) {
                            this.transitionDuration = '0s';
                            this.activeIndex = this.virtualSlides.length - 2;
                        }
                    }, 1500);
                },
                touchStart(e) {
                    this.stopSlideshow();
                    this.isDragging = true;
                    this.startX = e.type.includes('mouse') ? e.pageX : e.touches[0].clientX;
                    this.transitionDuration = '0s';
                },
                touchMove(e) {
                    if (!this.isDragging) return;
                    const currentX = e.type.includes('mouse') ? e.pageX : e.touches[0].clientX;
                    this.dragOffset = currentX - this.startX;
                },
                touchEnd() {
                    this.isDragging = false;
                    if (this.dragOffset < -50) this.nextSlide();
                    else if (this.dragOffset > 50) this.prevSlide();
                    else this.transitionDuration = '0.3s';
                    this.dragOffset = 0;
                    this.startSlideshow();
                }
            }))
        })
    </script>
</head>

<body x-data="houseApp" class="bg-house-bg text-black antialiased"
    @scroll.window="isScrolled = (window.pageYOffset > 50)">

    <div id="loading-screen" :class="!isLoading ? 'loader-hidden' : ''">
        <div class="flex flex-col items-center animate-pulse">
            <img src="house-logo.png" alt="Takato Logo" class="w-[200px] md:w-[350px] drop-shadow-2xl opacity-90">
        </div>
    </div>

    <div x-show="mobileMenuOpen"
        class="fixed inset-0 z-[100] bg-[#4e3726] flex flex-col justify-center items-start pl-8 md:pl-32 transition-opacity duration-500 overflow-hidden"
        x-transition:enter="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="opacity-100"
        x-transition:leave-end="opacity-0" style="display: none;">

        <button @click="mobileMenuOpen = false"
            class="absolute top-8 left-8 text-[#f5f5dc] text-3xl md:text-4xl hover:rotate-90 transition-transform z-50">
            <i class="fas fa-times"></i>
        </button>

        <nav
            class="flex flex-col gap-6 md:gap-10 relative z-10 items-start text-left max-h-[80vh] overflow-y-auto no-scrollbar">

            <a href="/house" @click="mobileMenuOpen = false" x-text="resources[lang].menu_houses"
                class="font-cinzel-dec font-bold text-xl md:text-3xl text-white hover:text-[#dbc06e] transition-colors tracking-wider">
            </a>
            <a href="/restaurant" @click="mobileMenuOpen = false" x-text="resources[lang].menu_kitchen"
                class="font-cinzel-dec font-bold text-xl md:text-3xl text-white hover:text-[#dbc06e] transition-colors tracking-wider">
            </a>
            <a href="/#partnership" @click="mobileMenuOpen = false" x-text="resources[lang].menu_partner"
                class="font-cinzel-dec font-bold text-xl md:text-3xl text-white hover:text-[#dbc06e] transition-colors tracking-wider">
            </a>
            <a href="/booking" @click="mobileMenuOpen = false" x-text="resources[lang].menu_book"
                class="font-cinzel-dec font-bold text-xl md:text-3xl text-white hover:text-[#dbc06e] transition-colors tracking-wider">
            </a>
            <a href="/login" x-text="resources[lang].menu_login"
                class="font-cinzel-dec font-bold text-lg md:text-2xl text-white mt-4 hover:text-[#dbc06e] transition-colors tracking-wider">
            </a>
        </nav>
    </div>

    <header class="fixed top-0 left-0 w-full z-50 nav-transition flex flex-col"
        :class="isScrolled ? 'bg-house-nav shadow-xl' : 'bg-transparent'">

        <div
            class="max-w-[1920px] w-full mx-auto px-5 md:px-12 py-3 md:py-4 flex justify-between items-center relative z-20">

            <div class="w-1/3 flex justify-start">
                <button @click="mobileMenuOpen = true"
                    class="text-white text-xl md:text-3xl focus:outline-none hover:text-[#C5A059] transition-colors">
                    <i class="fas fa-bars"></i>
                </button>
            </div>

            <div class="w-1/3 flex justify-center items-center relative h-10">
                <h1 x-show="!isScrolled"
                    class="font-libre font-bold text-2xl md:text-4xl text-white tracking-widest whitespace-nowrap absolute transition-opacity duration-300">
                    <a href="/" class="hover:text-[#C5A059]">TAKATO</a>
                </h1>

                <nav x-show="isScrolled" x-cloak
                    class="hidden lg:flex items-center justify-center gap-8 font-hatton font-normal text-white text-lg tracking-wide uppercase absolute w-full whitespace-nowrap">
                    <a href="#facilities" class="hover:text-[#C5A059]" x-text="resources[lang].menu_house"></a>
                    <a href="#experiences" class="hover:text-[#C5A059]" x-text="resources[lang].menu_exp"></a>
                    <a href="#catering" class="hover:text-[#C5A059]" x-text="resources[lang].menu_resto"></a>
                </nav>

                <div x-show="isScrolled" x-cloak
                    class="lg:hidden flex items-center justify-center absolute w-full cursor-pointer"
                    @click="mobileNavDropdownOpen = !mobileNavDropdownOpen">
                    <span
                        class="font-hatton text-white text-xs tracking-[0.2em] uppercase flex items-center gap-2 hover:text-[#C5A059] transition-colors">
                        Navigation
                        <i class="fas fa-chevron-down text-[10px] transition-transform duration-300"
                            :class="mobileNavDropdownOpen ? 'rotate-180' : ''"></i>
                    </span>
                </div>
            </div>

            <div class="w-1/3 flex justify-end items-center gap-2 md:gap-6">
                <a href="/booking" x-show="isScrolled" x-transition x-text="resources[lang].menu_book"
                    class="hidden lg:block bg-[#f5f5dc] text-[#4e3726] px-5 py-2 text-xs font-bold font-cinzel tracking-widest hover:bg-[#dbc06e] hover:text-[#4e3726] transition-all uppercase rounded-sm shadow-md whitespace-nowrap">
                </a>

                <div class="font-libre font-bold text-white text-xs md:text-sm tracking-widest flex items-center">
                    <span class="cursor-pointer hover:text-[#C5A059]"
                        :class="lang === 'en' ? 'border-b border-[#C5A059]' : 'opacity-70'"
                        @click="lang='en'">EN</span>
                    <span class="mx-1 md:mx-2">|</span>
                    <span class="cursor-pointer hover:text-[#C5A059]"
                        :class="lang === 'id' ? 'border-b border-[#C5A059]' : 'opacity-70'"
                        @click="lang='id'">IN</span>
                </div>
            </div>
        </div>

        <div x-show="isScrolled && mobileNavDropdownOpen" x-transition.origin.top
            class="lg:hidden bg-[#432f20] w-full border-t border-white/10 flex flex-col items-center py-6 gap-5 shadow-inner">

            <a href="#facilities" @click="mobileNavDropdownOpen = false"
                class="font-hatton text-white text-sm tracking-widest uppercase hover:text-[#C5A059]"
                x-text="resources[lang].menu_house"></a>
            <a href="#experiences" @click="mobileNavDropdownOpen = false"
                class="font-hatton text-white text-sm tracking-widest uppercase hover:text-[#C5A059]"
                x-text="resources[lang].menu_exp"></a>
            <a href="#catering" @click="mobileNavDropdownOpen = false"
                class="font-hatton text-white text-sm tracking-widest uppercase hover:text-[#C5A059]"
                x-text="resources[lang].menu_resto"></a>

            <div class="w-12 h-[1px] bg-white/20"></div>

            <a href="/booking" x-text="resources[lang].menu_book"
                class="block bg-[#f5f5dc] text-[#4e3726] px-6 py-2 text-[10px] font-bold font-cinzel tracking-widest hover:bg-[#dbc06e] transition-all uppercase rounded-sm shadow-md whitespace-nowrap">
            </a>
        </div>

        <div x-show="!isScrolled" class="w-full flex flex-col">
            <div class="w-full h-1 md:h-0.5 bg-white opacity-90"></div>
            <div class="w-full bg-transparent py-3 md:py-4">
                <div class="max-w-[1920px] mx-auto w-full px-4 md:px-12 flex justify-center text-center">
                    <div
                        class="flex justify-center gap-6 md:gap-16 font-hatton text-white text-[10px] md:text-lg tracking-wider">
                        <a href="#facilities" class="hover:text-[#C5A059]">FACILITIES</a>
                        <a href="#experiences" class="hover:text-[#C5A059]">EXPERIENCES</a>
                        <a href="#catering" class="hover:text-[#C5A059]">CATERINGS</a>
                    </div>
                </div>
            </div>
            <div class="w-full h-1 md:h-0.5 bg-white opacity-90"></div>
        </div>
    </header>

    <main>
        <section id="home" class="h-[100dvh] w-full relative overflow-hidden bg-black">
            <div class="w-full h-full relative">
                <img src="photos/house-1600.webp" srcset="photos/house-640.webp 640w, photos/house-1600.webp 1600w"
                    sizes="100vw" fetchpriority="high" alt="Takato House"
                    class="w-full h-full object-cover pointer-events-none select-none">
                <div class="absolute inset-0 bg-black/40"></div>
            </div>

            <div class="absolute inset-0 flex items-center justify-center z-10 pointer-events-none px-4">
                <img src="house-logo.png" alt="Takato House Logo"
                    class="w-[200px] md:w-[350px] drop-shadow-2xl opacity-90 block"
                    onerror="this.style.display='none'">
            </div>
        </section>

        <section
            class="pt-10 pb-16 md:pt-16 md:pb-16 bg-house-bg px-5 md:px-12 flex flex-col items-center text-center animate-on-scroll"
            x-intersect:enter="$el.classList.add('is-visible')"
            x-intersect:leave="$el.classList.remove('is-visible')">

            <h3 class="font-marcellus text-base md:text-1xl text-black mb-2 tracking-wide"
                x-text="resources[lang].intro_subtitle"></h3>

            <h2 class="font-cinzel-dec text-3xl md:text-7xl mb-6 md:mb-6 text-gradient-animate pb-2"
                x-text="resources[lang].intro_title"></h2>

            <p class="font-marcellus text-[#737373] text-sm md:text-lg max-w-2xl leading-relaxed mb-4 text-center mx-auto"
                x-text="resources[lang].intro_desc"></p>
            <div class="w-full max-w-2xl h-[2px] bg-[#dcdcdc] mb-8 md:mb-12 mx-auto"></div>

            <div class="w-full max-w-[1335px] mx-auto flex flex-col gap-8">

                <div class="swiper swiperGallery w-full overflow-hidden rounded-sm">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide !w-full md:!w-[883px] aspect-[883/510] relative overflow-hidden">
                            <img src="photos/house-gallery-1-800.webp" loading="lazy" decoding="async"
                                class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                        </div>
                        <div class="swiper-slide !w-full md:!w-[883px] aspect-[883/510] relative overflow-hidden">
                            <img src="photos/house-gallery-2-800.webp" loading="lazy" decoding="async"
                                class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                        </div>
                        <div class="swiper-slide !w-full md:!w-[883px] aspect-[883/510] relative overflow-hidden">
                            <img src="photos/house-gallery-3-800.webp" loading="lazy" decoding="async"
                                class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                        </div>
                        <div class="swiper-slide !w-full md:!w-[883px] aspect-[883/510] relative overflow-hidden">
                            <img src="photos/house-gallery-4-800.webp" loading="lazy" decoding="async"
                                class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                        </div>
                        <div class="swiper-slide !w-full md:!w-[883px] aspect-[883/510] relative overflow-hidden">
                            <img src="photos/house-gallery-5-800.webp" loading="lazy" decoding="async"
                                class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                        </div>
                        <div class="swiper-slide !w-full md:!w-[883px] aspect-[883/510] relative overflow-hidden">
                            <img src="photos/house-gallery-6-800.webp" loading="lazy" decoding="async"
                                class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                        </div>
                        <div class="swiper-slide !w-full md:!w-[883px] aspect-[883/510] relative overflow-hidden">
                            <img src="photos/house-gallery-7-800.webp" loading="lazy" decoding="async"
                                class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                        </div>
                        <div class="swiper-slide !w-full md:!w-[883px] aspect-[883/510] relative overflow-hidden">
                            <img src="photos/house-gallery-8-800.webp" loading="lazy" decoding="async"
                                class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                        </div>
                        <div class="swiper-slide !w-full md:!w-[883px] aspect-[883/510] relative overflow-hidden">
                            <img src="photos/house-gallery-9-800.webp" loading="lazy" decoding="async"
                                class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                        </div>
                        <div class="swiper-slide !w-full md:!w-[883px] aspect-[883/510] relative overflow-hidden">
                            <img src="photos/house-gallery-10-800.webp" loading="lazy" decoding="async"
                                class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                        </div>
                        <div class="swiper-slide !w-full md:!w-[883px] aspect-[883/510] relative overflow-hidden">
                            <img src="photos/house-gallery-11-800.webp" loading="lazy" decoding="async"
                                class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                        </div>
                    </div>
                </div>

                <div class="flex justify-center items-center gap-4 mt-2">
                    <button type="button" aria-label="Slide left"
                        class="custom-prev-btn w-[56px] h-[32px] border border-black rounded-full flex items-center justify-center text-black hover:bg-[#C5A059] hover:border-[#C5A059] hover:text-white transition-all duration-300 group cursor-pointer z-20">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 25 8"
                            fill="currentColor" class="transform rotate-180 w-6">
                            <path
                                d="M24.3536 4.35355C24.5488 4.15829 24.5488 3.84171 24.3536 3.64645L21.1716 0.464466C20.9763 0.269204 20.6597 0.269204 20.4645 0.464466C20.2692 0.659728 20.2692 0.976311 20.4645 1.17157L23.2929 4L20.4645 6.82843C20.2692 7.02369 20.2692 7.34027 20.4645 7.53553C20.6597 7.7308 20.9763 7.7308 21.1716 7.53553L24.3536 4.35355ZM0 4.5H24V3.5H0V4.5Z"
                                fill="currentColor"></path>
                        </svg>
                    </button>

                    <button type="button" aria-label="Slide right"
                        class="custom-next-btn w-[56px] h-[32px] border border-black rounded-full flex items-center justify-center text-black hover:bg-[#C5A059] hover:border-[#C5A059] hover:text-white transition-all duration-300 group cursor-pointer z-20">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 25 8"
                            fill="currentColor" class="w-6">
                            <path
                                d="M24.3536 4.35355C24.5488 4.15829 24.5488 3.84171 24.3536 3.64645L21.1716 0.464466C20.9763 0.269204 20.6597 0.269204 20.4645 0.464466C20.2692 0.659728 20.2692 0.976311 20.4645 1.17157L23.2929 4L20.4645 6.82843C20.2692 7.02369 20.2692 7.34027 20.4645 7.53553C20.6597 7.7308 20.9763 7.7308 21.1716 7.53553L24.3536 4.35355ZM0 4.5H24V3.5H0V4.5Z"
                                fill="currentColor"></path>
                        </svg>
                    </button>
                </div>

            </div>
        </section>

        <section id="facilities" class="bg-house-bg border-t border-black/10">
            <div class="max-w-[1920px] mx-auto grid grid-cols-1 md:grid-cols-4">

                <div class="col-span-1 md:col-span-2 p-6 md:p-24 md:border-r border-black/15 flex flex-col justify-between animate-on-scroll mb-10 md:mb-0"
                    x-intersect:enter="$el.classList.add('is-visible')"
                    x-intersect:leave="$el.classList.remove('is-visible')">
                    <div>
                        <h2 class="font-cinzel-dec text-3xl md:text-5xl leading-tight mb-4 text-gradient-animate pb-1"
                            x-html="resources[lang].fac_title"></h2>
                    </div>

                    <figure class="mt-0">
                        <div
                            class="swiper swiperFloor w-full !h-auto overflow-hidden mb-1 relative group rounded-sm bg-white/10">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide flex-col items-start justify-start">
                                    <h3 class="font-hatton text-xl md:text-2xl text-black italic w-full text-left -mb-1"
                                        x-text="resources[lang].fac_floor1"></h3>
                                    <img src="floor1.png"
                                        class="w-full h-[300px] md:h-[300px] object-contain mix-blend-multiply opacity-90 transition-transform duration-700">
                                </div>
                                <div class="swiper-slide flex-col items-start justify-start">
                                    <h3 class="font-hatton text-xl md:text-2xl text-black italic w-full text-left -mb-1"
                                        x-text="resources[lang].fac_floor2"></h3>
                                    <img src="floor2.png"
                                        class="w-full h-[300px] md:h-[300px] object-contain mix-blend-multiply opacity-90 transition-transform duration-700">
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-center items-center gap-4 -mt-2">
                            <button type="button"
                                class="prev-fac w-[56px] h-[32px] border border-black rounded-full flex items-center justify-center text-black hover:bg-[#C5A059] hover:border-[#C5A059] hover:text-white transition-all duration-300 group cursor-pointer z-20">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 25 8" fill="currentColor" class="transform rotate-180 w-6">
                                    <path
                                        d="M24.3536 4.35355C24.5488 4.15829 24.5488 3.84171 24.3536 3.64645L21.1716 0.464466C20.9763 0.269204 20.6597 0.269204 20.4645 0.464466C20.2692 0.659728 20.2692 0.976311 20.4645 1.17157L23.2929 4L20.4645 6.82843C20.2692 7.02369 20.2692 7.34027 20.4645 7.53553C20.6597 7.7308 20.9763 7.7308 21.1716 7.53553L24.3536 4.35355ZM0 4.5H24V3.5H0V4.5Z"
                                        fill="currentColor"></path>
                                </svg>
                            </button>
                            <button type="button"
                                class="next-fac w-[56px] h-[32px] border border-black rounded-full flex items-center justify-center text-black hover:bg-[#C5A059] hover:border-[#C5A059] hover:text-white transition-all duration-300 group cursor-pointer z-20">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 25 8" fill="currentColor" class="w-6">
                                    <path
                                        d="M24.3536 4.35355C24.5488 4.15829 24.5488 3.84171 24.3536 3.64645L21.1716 0.464466C20.9763 0.269204 20.6597 0.269204 20.4645 0.464466C20.2692 0.659728 20.2692 0.976311 20.4645 1.17157L23.2929 4L20.4645 6.82843C20.2692 7.02369 20.2692 7.34027 20.4645 7.53553C20.6597 7.7308 20.9763 7.7308 21.1716 7.53553L24.3536 4.35355ZM0 4.5H24V3.5H0V4.5Z"
                                        fill="currentColor"></path>
                                </svg>
                            </button>
                        </div>

                        <figcaption class="font-marcellus text-[10px] md:text-xs text-[#737373] italic mt-4 block"
                            x-text="resources[lang].fac_caption"></figcaption>
                    </figure>
                </div>

                <div class="col-span-1 md:col-span-1 p-6 md:p-16 border-t md:border-t-0 md:border-r border-black/15 flex flex-col justify-center gap-10 animate-on-scroll"
                    style="transition-delay: 150ms;" x-intersect:enter="$el.classList.add('is-visible')"
                    x-intersect:leave="$el.classList.remove('is-visible')">
                    <article>
                        <h4 class="font-hatton font-normal text-xl md:text-2xl text-[#3d3100] mb-2"
                            x-text="resources[lang].fac_item1_t"></h4>
                        <p class="font-marcellus text-sm text-[#737373] mb-4 leading-relaxed"
                            x-text="resources[lang].fac_item1_d"></p>
                        <div class="divider-thin w-full"></div>
                    </article>
                    <article>
                        <h4 class="font-hatton font-normal text-xl md:text-2xl text-[#3d3100] mb-2"
                            x-text="resources[lang].fac_item2_t"></h4>
                        <p class="font-marcellus text-sm text-[#737373] mb-4 leading-relaxed"
                            x-text="resources[lang].fac_item2_d"></p>
                        <div class="divider-thin w-full"></div>
                    </article>
                </div>

                <div class="col-span-1 md:col-span-1 p-6 md:p-16 border-t md:border-t-0 flex flex-col justify-center gap-10 animate-on-scroll"
                    style="transition-delay: 300ms;" x-intersect:enter="$el.classList.add('is-visible')"
                    x-intersect:leave="$el.classList.remove('is-visible')">
                    <article>
                        <h4 class="font-hatton font-normal text-xl md:text-2xl text-[#3d3100] mb-2"
                            x-text="resources[lang].fac_item5_t"></h4>
                        <p class="font-marcellus text-sm text-[#737373] mb-4 leading-relaxed"
                            x-text="resources[lang].fac_item5_d"></p>
                        <div class="divider-thin w-full"></div>
                    </article>
                    <article>
                        <h4 class="font-hatton font-normal text-xl md:text-2xl text-[#3d3100] mb-2"
                            x-text="resources[lang].fac_item3_t"></h4>
                        <p class="font-marcellus text-sm text-[#737373] mb-4 leading-relaxed"
                            x-text="resources[lang].fac_item3_d"></p>
                        <div class="divider-thin w-full"></div>
                    </article>
                    <article>
                        <h4 class="font-hatton font-normal text-xl md:text-2xl text-[#3d3100] mb-2"
                            x-text="resources[lang].fac_item4_t"></h4>
                        <p class="font-marcellus text-sm text-[#737373] mb-4 leading-relaxed"
                            x-text="resources[lang].fac_item4_d"></p>
                        <div class="divider-thin w-full"></div>
                    </article>
                </div>
            </div>
        </section>

        <section id="experiences" class="py-16 md:py-16 bg-house-bg px-5 md:px-12 border-t border-black/10">
            <div class="max-w-[1600px] mx-auto flex flex-col items-center">

                <h2 class="font-cinzel-dec text-3xl md:text-5xl mb-12 md:mb-4 text-center text-gradient-animate pb-2 animate-on-scroll"
                    x-intersect:enter="$el.classList.add('is-visible')"
                    x-intersect:leave="$el.classList.remove('is-visible')" x-text="resources[lang].exp_title">
                </h2>

                <div class="grid grid-cols-1 lg:grid-cols-[1.5fr_1fr_1.5fr] gap-8 lg:gap-12 w-full items-start animate-on-scroll"
                    x-intersect:enter="$el.classList.add('is-visible')"
                    x-intersect:leave="$el.classList.remove('is-visible')">

                    <div class="flex flex-col text-left group min-w-0 lg:mt-24 items-center">

                        <div class="swiper swiperWedding experience-gallery relative overflow-hidden rounded-sm mb-2 bg-gray-200">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <img src="Wedding 1.png" class="w-full h-full object-cover">
                                </div>
                                <div class="swiper-slide">
                                    <img src="Wedding 2.jpg" class="w-full h-full object-cover">
                                </div>
                                <div class="swiper-slide">
                                    <img src="Wedding 3.jpg" class="w-full h-full object-cover">
                                </div>
                                <div class="swiper-slide">
                                    <img src="Wedding 4.jpg" class="w-full h-full object-cover">
                                </div>
                                <div class="swiper-slide">
                                    <img src="Wedding 5.jpg" class="w-full h-full object-cover">
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-center items-center gap-4 mb-4">
                            <button type="button" aria-label="Slide left"
                                class="prev-wed w-[40px] h-[40px] border border-black rounded-full flex items-center justify-center text-black hover:bg-[#C5A059] hover:border-[#C5A059] hover:text-white transition-all duration-300 group cursor-pointer z-20">
                                <i class="fas fa-chevron-left text-sm"></i>
                            </button>
                            <button type="button" aria-label="Slide right"
                                class="next-wed w-[40px] h-[40px] border border-black rounded-full flex items-center justify-center text-black hover:bg-[#C5A059] hover:border-[#C5A059] hover:text-white transition-all duration-300 group cursor-pointer z-20">
                                <i class="fas fa-chevron-right text-sm"></i>
                            </button>
                        </div>

                        <a href="https://wa.me/628131214035?text=Halo%20Takato%20House,%20saya%20ingin%20bertanya%20mengenai%20paket%20Wedding."
                            target="_blank"
                            class="self-start font-cinzel-dec items-center font-bold text-2xl md:text-3xl text-black mb-4 tracking-wide border-b-2 border-transparent hover:border-[#C5A059] w-fit transition-colors"
                            x-text="resources[lang].exp_wed_title">
                        </a>

                        <p class="font-marcellus text-sm md:text-base text-[#737373] leading-relaxed text-center lg:text-left"
                            x-text="resources[lang].exp_wed_desc">
                        </p>
                    </div>

                    <div
                        class="flex flex-col justify-between gap-4 h-full py-4 lg:px-4 border-y lg:border-y-0 lg:border-x border-black/10 bg-[#f8f9f0] min-w-0">

                        <div
                            class="flex flex-col items-start p-4 hover:bg-[#f2f2e8] transition-colors duration-300 rounded-sm">
                            <span
                                class="font-cinzel text-[10px] font-bold text-[#C5A059] tracking-[0.2em] uppercase mb-1"
                                x-text="resources[lang].offer_label"></span>
                            <h4 class="font-cinzel-dec font-bold text-lg text-black mb-2"
                                x-text="resources[lang].offer1_title"></h4>
                            <p class="font-marcellus text-xs text-[#737373] leading-relaxed mb-3"
                                x-text="resources[lang].offer1_desc"></p>
                            <a href="https://wa.me/628131214035?text=Halo%20Takato%20House,%20saya%20tertarik%20dengan%20paket%20Intimate%20Moments."
                                target="_blank"
                                class="font-cinzel text-[10px] font-bold text-black border-b border-black pb-0.5 hover:text-[#C5A059] hover:border-[#C5A059] transition-all"
                                x-text="resources[lang].offer_btn"></a>
                        </div>

                        <div class="w-full h-[1px] bg-black/10 lg:block hidden"></div>

                        <div
                            class="flex flex-col items-start p-4 hover:bg-[#f2f2e8] transition-colors duration-300 rounded-sm">
                            <span
                                class="font-cinzel text-[10px] font-bold text-[#C5A059] tracking-[0.2em] uppercase mb-1"
                                x-text="resources[lang].offer_label"></span>
                            <h4 class="font-cinzel-dec font-bold text-lg text-black mb-2"
                                x-text="resources[lang].offer2_title"></h4>
                            <p class="font-marcellus text-xs text-[#737373] leading-relaxed mb-3"
                                x-text="resources[lang].offer2_desc"></p>
                            <a href="https://wa.me/628131214035?text=Halo%20Takato%20House,%20saya%20tertarik%20dengan%20paket%20Creative%20and%20Social%20Experience."
                                target="_blank"
                                class="font-cinzel text-[10px] font-bold text-black border-b border-black pb-0.5 hover:text-[#C5A059] hover:border-[#C5A059] transition-all"
                                x-text="resources[lang].offer_btn"></a>
                        </div>

                        <div class="w-full h-[1px] bg-black/10 lg:block hidden"></div>

                        <div
                            class="flex flex-col items-start p-4 hover:bg-[#f2f2e8] transition-colors duration-300 rounded-sm">
                            <span
                                class="font-cinzel text-[10px] font-bold text-[#C5A059] tracking-[0.2em] uppercase mb-1"
                                x-text="resources[lang].offer_label"></span>
                            <h4 class="font-cinzel-dec font-bold text-lg text-black mb-2"
                                x-text="resources[lang].offer3_title"></h4>
                            <p class="font-marcellus text-xs text-[#737373] leading-relaxed mb-3"
                                x-text="resources[lang].offer3_desc"></p>
                            <a href="https://wa.me/628131214035?text=Halo%20Takato%20House,%20saya%20tertarik%20dengan%20paket%20Corporate%20and%20Retreat%20Escape."
                                target="_blank"
                                class="font-cinzel text-[10px] font-bold text-black border-b border-black pb-0.5 hover:text-[#C5A059] hover:border-[#C5A059] transition-all"
                                x-text="resources[lang].offer_btn"></a>
                        </div>
                    </div>

                    <div class="flex flex-col text-left group min-w-0 lg:mt-24 items-center">

                        <div class="swiper swiperGathering experience-gallery relative overflow-hidden rounded-sm mb-2 bg-gray-200">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <img src="Gathering 1.jpeg" class="w-full h-full object-cover">
                                </div>
                                <div class="swiper-slide">
                                    <img src="Gathering 2.jpg" class="w-full h-full object-cover">
                                </div>
                                <div class="swiper-slide">
                                    <img src="Gathering 3.jpg" class="w-full h-full object-cover">
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-center items-center gap-4 mb-4">
                            <button type="button" aria-label="Slide left"
                                class="prev-gath w-[40px] h-[40px] border border-black rounded-full flex items-center justify-center text-black hover:bg-[#C5A059] hover:border-[#C5A059] hover:text-white transition-all duration-300 group cursor-pointer z-20">
                                <i class="fas fa-chevron-left text-sm"></i>
                            </button>
                            <button type="button" aria-label="Slide right"
                                class="next-gath w-[40px] h-[40px] border border-black rounded-full flex items-center justify-center text-black hover:bg-[#C5A059] hover:border-[#C5A059] hover:text-white transition-all duration-300 group cursor-pointer z-20">
                                <i class="fas fa-chevron-right text-sm"></i>
                            </button>
                        </div>

                        <a href="https://wa.me/628131214035?text=Halo%20Takato%20House,%20saya%20ingin%20bertanya%20mengenai%20paket%20Gathering."
                            target="_blank"
                            class="self-start font-cinzel-dec font-bold text-2xl md:text-3xl text-black mb-4 tracking-wide border-b-2 border-transparent hover:border-[#C5A059] w-fit transition-colors"
                            x-text="resources[lang].exp_gath_title">
                        </a>

                        <p class="font-marcellus text-sm md:text-base text-[#737373] leading-relaxed text-center lg:text-left"
                            x-text="resources[lang].exp_gath_desc">
                        </p>
                    </div>

                </div>
            </div>
        </section>

        <section id="catering" class="py-16 md:py-16 bg-house-bg border-t border-black/10 overflow-hidden">
            <div class="max-w-[1920px] mx-auto px-5 md:px-12 flex flex-col md:flex-row items-center md:items-start">

                <div class="w-full md:w-1/2 relative h-[350px] md:h-[600px] mb-10 md:mb-0 animate-on-scroll"
                    x-intersect:enter="$el.classList.add('is-visible')"
                    x-intersect:leave="$el.classList.remove('is-visible')">
                    <div class="absolute top-0 left-0 w-3/4 h-3/4 overflow-hidden z-0 rounded-sm">
                        <img src="photos/catering-850.webp" loading="lazy" decoding="async" class="w-full h-full object-cover opacity-90">
                    </div>
                    <div
                        class="absolute bottom-0 right-4 md:right-16 w-2/3 h-2/3 overflow-hidden z-10 catering-img-shadow group rounded-sm">
                        <img src="catering1 (1).png"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    </div>
                </div>

                <div class="w-full md:w-1/2 md:pl-24 text-center md:text-left animate-on-scroll"
                    style="transition-delay: 200ms;" x-intersect:enter="$el.classList.add('is-visible')"
                    x-intersect:leave="$el.classList.remove('is-visible')">
                    <h2 class="font-cinzel-dec text-3xl md:text-4xl mb-6 leading-tight text-gradient-animate pb-1"
                        x-text="resources[lang].cat_title"></h2>

                    <p class="font-marcellus text-black text-sm md:text-l leading-relaxed max-w-xl mx-auto md:mx-0"
                        x-text="resources[lang].cat_desc"></p>
                    <div class="mt-8">
                        <a href="https://wa.me/628131214035?text=Halo%20Takato%20House,%20saya%20ingin%20menanyakan%20informasi%20lebih%20lanjut%20mengenai%20layanan%20Takato%20Catering%20Services.%20Apakah%20saya%20bisa%20mendapatkan%20detail%20menu%20dan%20penawaran%20harga%20untuk%20acara%20saya?%20Terima%20kasih."
                            target="_blank"
                            class="inline-block border border-black px-10 py-3 font-cinzel-dec font-bold text-black tracking-widest hover:bg-black hover:text-[#C5A059] transition-colors text-sm md:text-base"
                            x-text="resources[lang].cat_btn"></a>
                    </div>
                </div>

            </div>
        </section>

        <footer
            class="footer-section bg-house-nav text-white py-12 md:py-16 border-t-8 border-house-bg animate-on-scroll"
            x-intersect:enter="$el.classList.add('is-visible')"
            x-intersect:leave="$el.classList.remove('is-visible')">
            <div
                class="max-w-[1920px] w-full mx-auto px-6 md:px-12 grid grid-cols-1 md:grid-cols-5 gap-10 md:gap-12 text-sm text-center md:text-left">

                <div class="col-span-1 flex flex-col items-center md:items-start">
                    <img src="house-logo.png" class="w-20 md:w-36 mb-4 opacity-90 block invert brightness-0"
                        onerror="this.style.display='none'">
                    <p class="font-marcellus text-[#f5f5dc]/80 text-xs">© 2025 Takato House</p>
                </div>

                <div class="col-span-1 md:col-span-2 flex flex-col text-center md:text-left">
                    <div>
                        <h4 class="font-cinzel font-bold text-[#f5f5dc] mb-4 md:mb-6 tracking-widest uppercase"
                            x-text="resources[lang].footer_service">
                        </h4>
                        <ul
                            class="flex flex-col md:flex-row items-center md:items-start justify-center md:justify-start gap-4 md:gap-8 font-marcellus text-[#f5f5dc]/80">
                            <li>
                                <a href="/privacy-and-policy"
                                    class="hover:text-[#C5A059] transition-colors whitespace-nowrap"
                                    x-text="resources[lang].footer_policy">
                                </a>
                            </li>
                            <li>
                                <a href="/terms-and-conditions"
                                    class="hover:text-[#C5A059] transition-colors whitespace-nowrap"
                                    x-text="resources[lang].footer_terms">
                                </a>
                            </li>
                            <li class="flex flex-col items-center md:items-start gap-2">
                                <a href="/feedback" class="hover:text-[#cb6843]">Feedback & Suggestions</a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-span-1 md:col-span-2 text-center md:text-left">
                    <h4 class="font-cinzel font-bold text-[#f5f5dc] mb-4 md:mb-6 tracking-widest uppercase"
                        x-text="resources[lang].footer_contact">
                    </h4>
                    <ul
                        class="flex flex-col md:flex-row items-center md:items-start justify-center md:justify-start gap-4 md:gap-8 font-marcellus">
                        <li>
                            <a href="https://wa.me/628131214035" target="_blank"
                                class="hover:text-[#C5A059] transition-colors flex items-center justify-center md:justify-start gap-2 whitespace-nowrap">
                                <i class="fab fa-whatsapp"></i> +62 813 1214 035
                            </a>
                        </li>
                        <li>
                            <a href="mailto:info.takato@gmail.com"
                                class="hover:text-[#C5A059] transition-colors flex items-center justify-center md:justify-start gap-2 whitespace-nowrap">
                                <i class="fas fa-envelope"></i> info.takato@gmail.com
                            </a>
                        </li>
                    </ul>
                    <div class="w-full h-[1px] bg-[#f5f5dc]/20 my-6"></div>
                    <div class="flex justify-center md:justify-start font-marcellus">
                        <a href="https://www.instagram.com/takato.house/" target="_blank"
                            class="hover:text-[#C5A059] transition-colors flex items-center gap-2">
                            <i class="fab fa-instagram text-xl"></i>
                            <span>@takato.house</span>
                        </a>
                    </div>
                </div>
            </div>
        </footer>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
</body>

</html>
