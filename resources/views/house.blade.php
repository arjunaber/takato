<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TAKATO - House</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Cinzel+Decorative:wght@400;700;900&family=Libre+Baskerville:wght@400;700&family=Marcellus&family=DM+Serif+Display:ital@0;1&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'house-bg': '#f8f9f0',
                        'house-nav': '#4e3726',
                        'house-text': '#737373',
                        'house-gold': '#C5A059',
                    },
                    fontFamily: {
                        'cinzel-dec': ['"Cinzel Decorative"', 'cursive'],
                        'libre': ['"Libre Baskerville"', 'serif'],
                        'hatton': ['"DM Serif Display"', 'serif'],
                        'marcellus': ['"Marcellus"', 'serif'],
                        'cinzel': ['"Cinzel"', 'serif'],
                    }
                }
            }
        }
    </script>

    <style>
        /* --- VARIABLES --- */
        :root {
            --takato-brown: #4e3726;
            --takato-beige: #f5f5dc;
            --takato-light: #f8f9f0;
            --takato-gold: #dbc06e;
        }

        /* --- UTILITIES --- */
        body,
        html {
            margin: 0;
            padding: 0;
            background-color: #f8f9f0;
            overflow-x: hidden;
            /* Mencegah horizontal scroll di HP */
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

        .water-fill-text {
            font-family: 'Libre Baskerville', serif;
            font-weight: 700;
            position: relative;
            color: rgba(245, 245, 220, 0.1);
            -webkit-text-stroke: 0px;
        }

        .water-fill-text::after {
            content: attr(data-text);
            position: absolute;
            top: 0;
            left: 0;
            height: 0%;
            width: 100%;
            overflow: hidden;
            color: #f5f5dc;
            animation: fill-up 2.5s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        @keyframes fill-up {
            0% {
                height: 0%;
            }

            100% {
                height: 100%;
            }
        }

        /* --- SIDEBAR ASSETS --- */
        .scattered-leaf {
            position: absolute;
            pointer-events: none;
            mix-blend-mode: overlay;
        }
    </style>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('houseApp', () => ({
                mobileMenuOpen: false,
                isScrolled: false,
                isLoading: true,
                lang: 'en', // DEFAULT LANGUAGE: ENGLISH

                resources: {
                    en: {
                        menu_house: "House",
                        menu_resto: "Catering",
                        menu_exp: "Experiences",
                        menu_partner: "Partnership",
                        menu_book: "Book Now",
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
                        fac_item1_d: "Luxurious private pool villas with private pathways and tranquil gardens.",
                        fac_item2_t: "Exclusive",
                        fac_item2_d: "The Lounge, an exclusive lifestyle sanctuary for dining and relaxation.",
                        fac_item3_t: "Butler Service",
                        fac_item3_d: "Oasis, iconic infinity pool adorned with modern interpretation of Balinese way of life.",
                        fac_item4_t: "Private Dining",
                        fac_item4_d: "Private butler, gourmet breakfast, and exquisite afternoon tea service.",
                        fac_item5_t: "Destination",
                        fac_item5_d: "Secluded 1 km beach with calm waters and stunning sunrise views.",
                        fac_item6_t: "Dining",
                        fac_item6_d: "Renowned dining with nine restaurants and bars offering world-class culinary artistry.",
                        fac_item7_t: "Wellness",
                        fac_item7_d: "Cutting-edge fitness, recreational sports, and Asia Pacific’s first Ice Room.",
                        fac_item8_t: "Experience",
                        fac_item8_d: "Integrated resort with dedicated kids’ facilities and stunning wedding venues.",

                        // --- UPDATED TEXT START ---
                        exp_title: "Curated Experiences",
                        exp_wed: "Weddings",
                        exp_wed_d: "Exchange vows amidst the lush greenery of Bogor, where nature’s serenity meets architectural elegance. Our dedicated team ensures every detail—from floral arrangements to exquisite catering—reflects your unique love story, creating a celebration that is as seamless as it is unforgettable.",
                        exp_gath: "Gatherings",
                        exp_gath_d: "Reconnect with loved ones in our private sanctuaries designed for warmth and togetherness. Whether it’s a family reunion or a casual get-together, enjoy the perfect blend of privacy and open spaces. Let the laughter flow over gourmet meals and serene views, making every moment spent together a cherished memory.",
                        exp_retreat: "Company Retreat",
                        exp_retreat_d: "Escape the office routine and immerse your team in an environment that sparks innovation and renewal. With state-of-the-art facilities surrounded by calming nature, Takato House offers the ideal balance of productivity and relaxation. Strengthen bonds through curated activities and return with a refreshed perspective.",
                        // --- UPDATED TEXT END ---

                        cat_title: "Takato Catering Services",
                        cat_desc: "Ensure your event is perfect with our in-house catering, offering bespoke menus from authentic Nusantara cuisine to international delights. Available for all events held at Takato House.",
                        cat_btn: "Enquire Now",
                        footer_service: 'Services',
                        footer_policy: 'Privacy Policy',
                        footer_terms: 'Terms and Conditions',
                        footer_contact: 'Contact Us',
                        footer_faq: 'FAQ'
                    },
                    id: {
                        menu_house: "House",
                        menu_resto: "Catering",
                        menu_exp: "Pengalaman",
                        menu_partner: "Kemitraan",
                        menu_book: "Pesan Sekarang",
                        menu_login: "Login",
                        menu_kitchen: "Coffee & Kitchen",
                        intro_subtitle: "Bogor Private Villa & Resto",
                        intro_title: "Takato's House",
                        intro_desc: "Takato hadir dalam satu nafas, menciptakan pengalaman yang dirancang dengan ketelitian, disajikan dengan ketulusan, dan dihadirkan untuk menjadikan setiap langkah, setiap momen, dan setiap pertemuan terasa lebih berarti.",
                        fac_title: "Fasilitas <br> Takato House",
                        fac_floor1: "Lantai Satu",
                        fac_floor2: "Lantai Dua",
                        fac_caption: "“Visualisasi desain 3D mendetail tersedia untuk memberikan gambaran mendalam tentang potensi penuh dan kemewahan Takato House.”",
                        fac_item1_t: "All-Villa",
                        fac_item1_d: "Villa kolam renang pribadi mewah dengan jalan setapak pribadi dan taman yang tenang.",
                        fac_item2_t: "Eksklusif",
                        fac_item2_d: "The Lounge, tempat perlindungan gaya hidup eksklusif untuk bersantap dan bersantai.",
                        fac_item3_t: "Layanan Butler",
                        fac_item3_d: "Oasis, kolam renang tanpa batas ikonik dengan interpretasi modern gaya hidup Bali.",
                        fac_item4_t: "Private Dining",
                        fac_item4_d: "Butler pribadi, sarapan gourmet, dan layanan teh sore yang sangat indah.",
                        fac_item5_t: "Destinasi",
                        fac_item5_d: "Pantai tersembunyi sepanjang 1 km dengan air tenang dan pemandangan matahari terbit yang menakjubkan.",
                        fac_item6_t: "Dining",
                        fac_item6_d: "Tempat bersantap terkenal dengan sembilan restoran dan bar yang menawarkan seni kuliner kelas dunia.",
                        fac_item7_t: "Wellness",
                        fac_item7_d: "Kebugaran mutakhir, olahraga rekreasi, dan Ice Room pertama di Asia Pasifik.",
                        fac_item8_t: "Pengalaman",
                        fac_item8_d: "Resor terintegrasi dengan fasilitas anak-anak khusus dan tempat pernikahan yang menakjubkan.",

                        // --- UPDATED TEXT START ---
                        exp_title: "Pengalaman Terkurasi",
                        exp_wed: "Pernikahan",
                        exp_wed_d: "Ucapkan janji suci di tengah rimbunnya alam Bogor, di mana ketenangan alam berpadu dengan keanggunan arsitektur. Tim kami memastikan setiap detail—mulai dari dekorasi bunga hingga katering istimewa—mencerminkan kisah cinta Anda yang unik, menciptakan perayaan yang semulus kenangan yang tak terlupakan.",
                        exp_gath: "Pertemuan",
                        exp_gath_d: "Terhubung kembali dengan orang-orang terkasih di ruang pribadi kami yang dirancang untuk kehangatan dan kebersamaan. Baik itu reuni keluarga atau pertemuan santai, nikmati perpaduan sempurna antara privasi dan ruang terbuka. Biarkan tawa mengalir di atas hidangan gourmet dan pemandangan tenang, menjadikan setiap momen bersama kenangan yang berharga.",
                        exp_retreat: "Retreat Perusahaan",
                        exp_retreat_d: "Lepaskan diri dari rutinitas kantor dan bawa tim Anda ke lingkungan yang memicu inovasi dan pembaruan. Dengan fasilitas canggih yang dikelilingi oleh alam yang menenangkan, Takato House menawarkan keseimbangan ideal antara produktivitas dan relaksasi. Perkuat ikatan melalui aktivitas terkurasi dan kembali dengan perspektif yang lebih segar.",
                        // --- UPDATED TEXT END ---

                        cat_title: "Layanan Katering Takato",
                        cat_desc: "Pastikan acara Anda sempurna dengan katering in-house kami, menawarkan menu khusus dari masakan Nusantara otentik hingga hidangan internasional. Tersedia untuk semua acara yang diadakan di Takato House.",
                        cat_btn: "Tanya Sekarang",
                        footer_service: 'Layanan',
                        footer_policy: 'Kebijakan Privasi',
                        footer_terms: 'Syarat dan Ketentuan',
                        footer_contact: 'Hubungi Kami',
                        footer_faq: 'FAQ'
                    }
                },

                // Hero Slider Logic
                slides: ['house-home.jpg', 'img2.jpg'],
                virtualSlides: [],
                activeIndex: 1,
                slideInterval: null,
                transitionDuration: '0.5s',
                dragOffset: 0,
                startX: 0,
                isDragging: false,

                init() {
                    // Check initial scroll position to fix navbar transparency bug on reload
                    this.isScrolled = (window.pageYOffset > 50);

                    this.virtualSlides = [this.slides[this.slides.length - 1], ...this.slides, this
                        .slides[0]
                    ];
                    this.startSlideshow();
                    setTimeout(() => {
                        this.isLoading = false;
                    }, 2500); // Sedikit dipercepat untuk UX
                },

                startSlideshow() {
                    this.stopSlideshow();
                    this.slideInterval = setInterval(() => this.nextSlide(), 5000);
                },
                stopSlideshow() {
                    clearInterval(this.slideInterval);
                },
                nextSlide() {
                    if (this.isDragging) return;
                    this.transitionDuration = '0.7s';
                    this.activeIndex++;
                    this.handleLoop();
                },
                prevSlide() {
                    this.transitionDuration = '0.7s';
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
                    }, 700);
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
    @scroll.window="isScrolled = (window.pageYOffset > 50)" x-init="isScrolled = (window.pageYOffset > 50)">

    <div id="loading-screen" :class="!isLoading ? 'loader-hidden' : ''">
        <div class="water-fill-text tracking-widest text-4xl md:text-7xl uppercase z-10" data-text="TAKATO">TAKATO</div>
    </div>

    <div x-show="mobileMenuOpen"
        class="fixed inset-0 z-[100] bg-[#4e3726] flex flex-col justify-center items-start pl-8 md:pl-32 transition-opacity duration-500 overflow-hidden"
        x-transition:enter="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="opacity-100"
        x-transition:leave-end="opacity-0" style="display: none;">

        <button @click="mobileMenuOpen = false"
            class="absolute top-8 left-8 text-[#f5f5dc] text-3xl md:text-4xl hover:rotate-90 transition-transform z-50">
            <i class="fas fa-times"></i>
        </button>

        <nav class="flex flex-col gap-8 md:gap-10 relative z-10 items-start text-left">
            <a href="/#home" @click="mobileMenuOpen = false" x-text="resources[lang].menu_house"
                class="font-cinzel-dec font-bold text-xl md:text-3xl text-white hover:text-[#dbc06e] transition-colors tracking-wider">
            </a>
            <a href="/#house-resto" @click="mobileMenuOpen = false" x-text="resources[lang].menu_kitchen"
                class="font-cinzel-dec font-bold text-xl md:text-3xl text-white hover:text-[#dbc06e] transition-colors tracking-wider">
            </a>
            <a href="/#partnership" @click="mobileMenuOpen = false" x-text="resources[lang].menu_partner"
                class="font-cinzel-dec font-bold text-xl md:text-3xl text-white hover:text-[#dbc06e] transition-colors tracking-wider">
            </a>
            <a href="/login" x-text="resources[lang].menu_login"
                class="font-cinzel-dec font-bold text-lg md:text-2xl text-white mt-8 md:mt-12 hover:text-[#dbc06e] transition-colors tracking-wider">
            </a>
        </nav>
    </div>

    <header class="fixed top-0 left-0 w-full z-50 nav-transition flex flex-col"
        :class="isScrolled ? 'bg-house-nav shadow-xl' : 'bg-transparent'">

        <div
            class="max-w-[1920px] w-full mx-auto px-5 md:px-12 py-3 md:py-4 flex justify-between items-center relative z-20">
            <button @click="mobileMenuOpen = true"
                class="text-white text-xl md:text-3xl focus:outline-none z-20 hover:text-[#C5A059] transition-colors">
                <i class="fas fa-bars"></i>
            </button>

            <div
                class="absolute left-0 right-0 top-1/2 -translate-y-1/2 flex justify-center items-center pointer-events-none md:pointer-events-auto">
                <h1 x-show="!isScrolled" x-transition.opacity.duration.300ms
                    class="font-libre font-bold text-2xl md:text-4xl text-white tracking-widest whitespace-nowrap">
                    <a href="/" class="hover:text-[#C5A059] transition-colors">TAKATO</a>
                </h1>
                <nav x-show="isScrolled" x-transition.opacity.duration.300ms style="display: none;"
                    class="hidden md:flex gap-8 font-hatton font-normal text-white text-lg tracking-wide uppercase">
                    <a href="#facilities" class="hover:text-[#C5A059] transition-colors"
                        x-text="resources[lang].menu_house"></a>
                    <a href="#experiences" class="hover:text-[#C5A059] transition-colors"
                        x-text="resources[lang].menu_exp"></a>
                    <a href="#catering" class="hover:text-[#C5A059] transition-colors"
                        x-text="resources[lang].menu_resto"></a>
                </nav>
            </div>

            <div class="flex items-center gap-4 md:gap-6 z-20">
                <a href="/booking" x-show="isScrolled" x-transition.opacity.duration.300ms
                    x-text="resources[lang].menu_book"
                    class="hidden md:block font-cinzel-dec font-bold text-white text-base md:text-xl border-b border-white pb-1 hover:text-[#C5A059] hover:border-[#C5A059] transition-colors"
                    style="display: none;">
                </a>
                <div class="font-libre font-bold text-white text-xs md:text-sm tracking-widest flex items-center">
                    <span class="cursor-pointer hover:text-[#C5A059] transition-colors"
                        :class="lang === 'en' ? 'font-bold border-b border-[#C5A059]' : 'opacity-70'"
                        @click="lang='en'">EN</span>
                    <span class="mx-2">|</span>
                    <span class="cursor-pointer hover:text-[#C5A059] transition-colors"
                        :class="lang === 'id' ? 'font-bold border-b border-[#C5A059]' : 'opacity-70'"
                        @click="lang='id'">IN</span>
                </div>
            </div>
        </div>

        <div class="w-full h-1 md:h-1.5 bg-white transition-all duration-500 origin-center"
            :class="!isScrolled ? 'opacity-90 scale-x-100' : 'opacity-0 scale-x-0 h-0'"></div>

        <div class="w-full transition-all duration-500 overflow-hidden bg-transparent hidden md:block"
            :class="!isScrolled ? 'max-h-20 py-2 md:py-4 opacity-100' : 'max-h-0 py-0 opacity-0'">
            <div class="max-w-[1920px] mx-auto w-full px-12 flex justify-center text-center">
                <div class="flex justify-center gap-16 font-hatton text-white text-sm md:text-lg tracking-wider">
                    <a href="#facilities" class="hover:text-[#C5A059] transition-colors">FACILITIES</a>
                    <a href="#experiences" class="hover:text-[#C5A059] transition-colors">EXPERIENCES</a>
                    <a href="#catering" class="hover:text-[#C5A059] transition-colors">CATERINGS</a>
                </div>
            </div>
        </div>

        <div class="w-full h-1 md:h-1.5 bg-white transition-all duration-500 origin-center hidden md:block"
            :class="!isScrolled ? 'opacity-90 scale-x-100' : 'opacity-0 scale-x-0 h-0'"></div>
    </header>

    <main>
        <section id="home"
            class="h-[100dvh] w-full relative overflow-hidden bg-black group cursor-grab active:cursor-grabbing">
            <div class="flex h-full w-full"
                :style="`transform: translateX(calc(-${activeIndex * 100}% + ${dragOffset}px)); transition-duration: ${transitionDuration}; transition-timing-function: ease-out;`"
                @touchstart="touchStart($event)" @touchmove="touchMove($event)" @touchend="touchEnd()"
                @mousedown="touchStart($event)" @mousemove="touchMove($event)" @mouseup="touchEnd()"
                @mouseleave="touchEnd()">
                <template x-for="(slide, index) in virtualSlides" :key="index">
                    <div class="min-w-full h-full relative shrink-0">
                        <img :src="slide" class="w-full h-full object-cover pointer-events-none select-none">
                        <div class="absolute inset-0 bg-black/40"></div>
                    </div>
                </template>
            </div>
            <div class="absolute inset-0 flex items-center justify-center z-10 pointer-events-none px-4">
                <img src="house-logo.png" alt="Takato House Logo"
                    class="w-[200px] md:w-[350px] drop-shadow-2xl opacity-90 block"
                    onerror="this.style.display='none'">
                <h1 class="font-libre text-white text-5xl md:text-8xl tracking-widest"
                    onerror="this.style.display='block'" style="display:none;">TAKATO</h1>
            </div>
        </section>

        <section
            class="pt-10 pb-16 md:pt-16 md:pb-32 bg-house-bg px-5 md:px-12 flex flex-col items-center text-center">
            <h3 class="font-cinzel-dec font-bold text-base md:text-2xl text-black mb-2 tracking-wide"
                x-text="resources[lang].intro_subtitle"></h3>
            <h2 class="font-cinzel-dec font-normal text-3xl md:text-7xl text-black mb-6 md:mb-6"
                x-text="resources[lang].intro_title"></h2>
            <p class="font-marcellus text-[#737373] text-sm md:text-lg max-w-2xl leading-relaxed mb-4 text-center mx-auto"
                x-text="resources[lang].intro_desc"></p>
            <div class="w-full max-w-2xl h-[2px] bg-[#dcdcdc] mb-8 md:mb-12 mx-auto"></div>

            <div
                class="grid grid-cols-1 md:grid-cols-[898fr_437fr] gap-4 md:gap-6 w-full max-w-[1335px] items-start mx-auto">
                <div class="relative w-full aspect-[4/3] md:aspect-[898/520] overflow-hidden group rounded-sm">
                    <div class="swiper swiperLeft">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide"><img src="img4.jpg"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            </div>
                            <div class="swiper-slide"><img src="img5.jpg"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            </div>
                            <div class="swiper-slide"><img src="img0.jpg"
                                    class="w-full h-full object-cover object-bottom group-hover:scale-105 transition-transform duration-700">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="relative w-full aspect-[4/3] md:aspect-[437/520] overflow-hidden group rounded-sm">
                    <div class="swiper swiperRight">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide"><img src="img1.jpg"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            </div>
                            <div class="swiper-slide"><img src="img2.jpg"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            </div>
                            <div class="swiper-slide"><img src="img3.jpg"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="facilities" class="bg-house-bg border-t border-black/10">
            <div class="max-w-[1920px] mx-auto grid grid-cols-1 md:grid-cols-4">

                <div
                    class="col-span-1 md:col-span-2 p-6 md:p-16 md:border-r border-black/15 flex flex-col justify-between">
                    <div>
                        <h2 class="font-cinzel-dec text-3xl md:text-6xl text-black leading-tight mb-4"
                            x-html="resources[lang].fac_title"></h2>
                    </div>
                    <figure class="mt-4 md:mt-2">
                        <div class="swiper swiperFloor w-full overflow-hidden mb-4 relative group rounded-sm">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide flex-col items-start justify-start">
                                    <h3 class="font-hatton text-xl md:text-2xl text-black italic w-full text-left mb-2"
                                        x-text="resources[lang].fac_floor1"></h3>
                                    <img src="floor1.png"
                                        class="w-full h-[250px] md:h-[500px] object-cover mix-blend-multiply opacity-80 transition-transform duration-700">
                                </div>
                                <div class="swiper-slide flex-col items-start justify-start">
                                    <h3 class="font-hatton text-xl md:text-2xl text-black italic w-full text-left mb-2"
                                        x-text="resources[lang].fac_floor2"></h3>
                                    <img src="floor2.png"
                                        class="w-full h-[250px] md:h-[500px] object-cover mix-blend-multiply opacity-80 transition-transform duration-700">
                                </div>
                            </div>
                        </div>
                        <figcaption class="font-marcellus text-xs md:text-sm text-[#737373] italic"
                            x-text="resources[lang].fac_caption"></figcaption>
                    </figure>
                </div>

                <div
                    class="col-span-1 md:col-span-1 p-6 md:p-16 border-t md:border-t-0 md:border-r border-black/15 flex flex-col gap-8">
                    <article>
                        <h4 class="font-cinzel-dec font-bold text-sm text-[#737373] mb-2"
                            x-text="resources[lang].fac_item1_t"></h4>
                        <p class="font-marcellus text-sm text-[#737373] mb-4" x-text="resources[lang].fac_item1_d">
                        </p>
                        <div class="divider-thin w-full"></div>
                    </article>
                    <article>
                        <h4 class="font-cinzel-dec font-bold text-sm text-[#737373] mb-2"
                            x-text="resources[lang].fac_item2_t"></h4>
                        <p class="font-marcellus text-sm text-[#737373] mb-4" x-text="resources[lang].fac_item2_d">
                        </p>
                        <div class="divider-thin w-full"></div>
                    </article>
                    <article>
                        <h4 class="font-cinzel-dec font-bold text-sm text-[#737373] mb-2"
                            x-text="resources[lang].fac_item3_t"></h4>
                        <p class="font-marcellus text-sm text-[#737373] mb-4" x-text="resources[lang].fac_item3_d">
                        </p>
                        <div class="divider-thin w-full"></div>
                    </article>
                    <article>
                        <h4 class="font-cinzel-dec font-bold text-sm text-[#737373] mb-2"
                            x-text="resources[lang].fac_item4_t"></h4>
                        <p class="font-marcellus text-sm text-[#737373] mb-4" x-text="resources[lang].fac_item4_d">
                        </p>
                        <div class="divider-thin w-full"></div>
                    </article>
                </div>

                <div class="col-span-1 md:col-span-1 p-6 md:p-16 border-t md:border-t-0 flex flex-col gap-8">
                    <article>
                        <h4 class="font-cinzel-dec font-bold text-sm text-[#737373] mb-2"
                            x-text="resources[lang].fac_item5_t"></h4>
                        <p class="font-marcellus text-sm text-[#737373] mb-4" x-text="resources[lang].fac_item5_d">
                        </p>
                        <div class="divider-thin w-full"></div>
                    </article>
                    <article>
                        <h4 class="font-cinzel-dec font-bold text-sm text-[#737373] mb-2"
                            x-text="resources[lang].fac_item6_t"></h4>
                        <p class="font-marcellus text-sm text-[#737373] mb-4" x-text="resources[lang].fac_item6_d">
                        </p>
                        <div class="divider-thin w-full"></div>
                    </article>
                    <article>
                        <h4 class="font-cinzel-dec font-bold text-sm text-[#737373] mb-2"
                            x-text="resources[lang].fac_item7_t"></h4>
                        <p class="font-marcellus text-sm text-[#737373] mb-4" x-text="resources[lang].fac_item7_d">
                        </p>
                        <div class="divider-thin w-full"></div>
                    </article>
                    <article>
                        <h4 class="font-cinzel-dec font-bold text-sm text-[#737373] mb-2"
                            x-text="resources[lang].fac_item8_t"></h4>
                        <p class="font-marcellus text-sm text-[#737373] mb-4" x-text="resources[lang].fac_item8_d">
                        </p>
                        <div class="divider-thin w-full"></div>
                    </article>
                </div>
            </div>
        </section>

        <section id="experiences" class="py-16 md:py-20 bg-house-bg px-5 border-t border-black/10">
            <div class="max-w-[1600px] mx-auto flex flex-col items-center">
                <h2 class="font-cinzel-dec text-3xl md:text-6xl text-black mb-8 md:mb-12 text-center"
                    x-text="resources[lang].exp_title"></h2>

                <div class="flex flex-col md:flex-row flex-wrap justify-center gap-10 md:gap-6 w-full">

                    <div class="flex flex-col items-start text-left group w-full md:w-[400px] lg:w-[473px]">
                        <div class="w-full aspect-square overflow-hidden mb-3 relative rounded-sm">
                            <img src="wedding5.jpg"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        </div>
                        <a href="/events/wedding"
                            class="font-cinzel-dec font-bold text-xl md:text-2xl text-black border-b-2 border-black pb-1 mb-2 hover:text-[#C5A059] hover:border-[#C5A059] transition-colors"
                            x-text="resources[lang].exp_wed"></a>
                        <p class="font-marcellus text-sm text-[#737373] w-full pr-0 md:pr-4 leading-relaxed mt-6"
                            x-text="resources[lang].exp_wed_d">
                        </p>
                    </div>

                    <div class="flex flex-col items-start text-left group w-full md:w-[400px] lg:w-[473px]">
                        <div class="w-full aspect-square overflow-hidden mb-3 relative rounded-sm">
                            <img src="https://images.unsplash.com/photo-1511795409834-ef04bbd61622?q=80&w=600&auto=format&fit=crop"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        </div>
                        <a href="/events/gathering"
                            class="font-cinzel-dec font-bold text-xl md:text-2xl text-black border-b-2 border-black pb-1 mb-2 hover:text-[#C5A059] hover:border-[#C5A059] transition-colors"
                            x-text="resources[lang].exp_gath"></a>
                        <p class="font-marcellus text-sm text-[#737373] w-full pr-0 md:pr-4 leading-relaxed mt-6"
                            x-text="resources[lang].exp_gath_d">
                        </p>
                    </div>

                    <div class="flex flex-col items-start text-left group w-full md:w-[400px] lg:w-[473px]">
                        <div class="w-full aspect-square overflow-hidden mb-3 relative rounded-sm">
                            <img src="https://images.unsplash.com/photo-1517457373958-b7bdd4587205?q=80&w=600&auto=format&fit=crop"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        </div>
                        <a href="/events/retreat"
                            class="font-cinzel-dec font-bold text-xl md:text-2xl text-black border-b-2 border-black pb-1 mb-2 hover:text-[#C5A059] hover:border-[#C5A059] transition-colors"
                            x-text="resources[lang].exp_retreat"></a>
                        <p class="font-marcellus text-sm text-[#737373] w-full pr-0 md:pr-4 leading-relaxed mt-6"
                            x-text="resources[lang].exp_retreat_d"></p>
                    </div>

                </div>
            </div>
        </section>

        <section id="catering" class="py-16 md:py-32 bg-house-bg border-t border-black/10 overflow-hidden">
            <div class="max-w-[1920px] mx-auto px-5 md:px-12 flex flex-col md:flex-row items-center md:items-start">

                <div class="w-full md:w-1/2 relative h-[350px] md:h-[600px] mb-10 md:mb-0">
                    <div class="absolute top-0 left-0 w-3/4 h-3/4 overflow-hidden z-0 rounded-sm">
                        <img src="https://images.unsplash.com/photo-1555244162-803834f70033?q=80&w=800&auto=format&fit=crop"
                            class="w-full h-full object-cover opacity-90">
                    </div>
                    <div
                        class="absolute bottom-0 right-4 md:right-16 w-2/3 h-2/3 overflow-hidden z-10 catering-img-shadow group rounded-sm">
                        <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?q=80&w=800&auto=format&fit=crop"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    </div>
                </div>

                <div class="w-full md:w-1/2 md:pl-24 text-center md:text-left">
                    <h2 class="font-cinzel-dec text-3xl md:text-5xl text-black mb-6 leading-tight"
                        x-text="resources[lang].cat_title"></h2>
                    <p class="font-marcellus text-black text-sm md:text-xl leading-relaxed max-w-xl mx-auto md:mx-0"
                        x-text="resources[lang].cat_desc"></p>
                    <div class="mt-8">
                        <a href="https://wa.me/628113771988"
                            class="inline-block border border-black px-10 py-3 font-cinzel-dec font-bold text-black tracking-widest hover:bg-black hover:text-[#C5A059] transition-colors text-sm md:text-base"
                            x-text="resources[lang].cat_btn"></a>
                    </div>
                </div>

            </div>
        </section>

        <footer class="footer-section bg-house-nav text-white py-12 md:py-16 border-t-8 border-house-bg">
            <div
                class="max-w-[1920px] w-full mx-auto px-6 md:px-12 grid grid-cols-1 md:grid-cols-5 gap-10 md:gap-12 text-sm text-center md:text-left">
                <div class="col-span-1 flex flex-col items-center md:items-start">
                    <img src="house-logo.png" class="w-16 md:w-24 mb-3 opacity-90 block invert brightness-0"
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
                                <a href="#" class="hover:text-[#C5A059] transition-colors whitespace-nowrap"
                                    x-text="resources[lang].footer_policy">
                                </a>
                            </li>
                            <li>
                                <a href="#" class="hover:text-[#C5A059] transition-colors whitespace-nowrap"
                                    x-text="resources[lang].footer_terms">
                                </a>
                            </li>
                            <li>
                                <a href="#" class="hover:text-[#C5A059] transition-colors">FAQ</a>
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
                            <a href="https://wa.me/628113771988"
                                class="hover:text-[#C5A059] transition-colors flex items-center justify-center md:justify-start gap-2 whitespace-nowrap">
                                <i class="fab fa-whatsapp"></i> +62 811 377 1988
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
    <script>
        const commonConfig = {
            spaceBetween: 0,
            loop: true,
            grabCursor: true,
            speed: 1000,
            effect: "slide",
            autoplay: {
                delay: 3500,
                disableOnInteraction: false
            }
        };
        var swiperLeft = new Swiper(".swiperLeft", {
            ...commonConfig,
            autoplay: {
                delay: 3500,
                disableOnInteraction: false
            }
        });
        var swiperRight = new Swiper(".swiperRight", {
            ...commonConfig,
            autoplay: {
                delay: 4500,
                disableOnInteraction: false
            }
        });
        var swiperFloor = new Swiper(".swiperFloor", {
            ...commonConfig,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false
            }
        });
    </script>
</body>

</html>
