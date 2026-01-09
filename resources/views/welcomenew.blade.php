<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TAKATO - Luxury Sanctuary</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Cinzel+Decorative:wght@400;700;900&family=Libre+Baskerville:wght@400;700&family=Marcellus&display=swap"
        rel="stylesheet">

    <script src="https://unpkg.com/@alpinejs/intersect@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <style>
        /* --- SOLUSI ZOOM 90% TAPI FOTO TETAP FULL --- */
        html {
            font-size: 14.4px;
            /* ~90% dari 16px default */
            height: 100%;
        }

        /* --- VARIABLES --- */
        :root {
            --takato-brown: #4e3726;
            --takato-beige: #f5f5dc;
            --takato-light: #f8f9f0;
            --takato-gold: #dbc06e;
            --takato-gold-dark: #7a6200;
            --takato-gray: #737373;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Marcellus', serif;
            background-color: var(--takato-brown);
            overflow: hidden;
            height: 100%;
        }

        /* --- FONTS --- */
        .font-cinzel-dec {
            font-family: 'Cinzel Decorative', cursive;
        }

        .font-cinzel {
            font-family: 'Cinzel', serif;
        }

        .font-libre {
            font-family: 'Libre Baskerville', serif;
        }

        .font-marcellus {
            font-family: 'Marcellus', serif;
        }

        /* --- SCROLL SNAP --- */
        .snap-container {
            height: 100vh;
            width: 100%;
            overflow-y: scroll;
            scroll-snap-type: y mandatory;
            scroll-behavior: smooth;
        }

        .snap-section {
            scroll-snap-align: start;
            min-height: 100vh;
            width: 100%;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 768px) {
            .snap-section {
                height: auto;
                padding-top: 5rem;
                padding-bottom: 2rem;
            }
        }

        .snap-section.footer-section {
            height: auto;
            min-height: auto;
            scroll-snap-align: start;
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

        /* --- GRADIENT TEXT --- */
        .luxury-gradient-text {
            background-image: linear-gradient(90deg, #f8f4f4, #b49b4f, #dbc06e, #f8f4f4);
            background-size: 200% auto;
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: shine 4s linear infinite;
        }

        @keyframes shine {
            to {
                background-position: 200% center;
            }
        }

        /* --- MOTION --- */
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity 1s ease-out, transform 1s ease-out;
            will-change: opacity, transform;
        }

        .animate-on-scroll.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* --- NAVBAR --- */
        .nav-scrolled {
            background-color: rgba(245, 245, 220, 0.95);
            backdrop-filter: blur(8px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            padding-top: 1rem !important;
            padding-bottom: 1rem !important;
        }

        .nav-scrolled .nav-text,
        .nav-scrolled .nav-logo,
        .nav-scrolled .burger-icon {
            color: #4e3726 !important;
        }

        /* Hover Underline */
        .hover-underline {
            position: relative;
            display: inline-block;
            padding-bottom: 2px;
            text-decoration: none;
        }

        .hover-underline::after {
            content: '';
            position: absolute;
            width: 0;
            height: 1px;
            bottom: 0;
            left: 0;
            background: #dbc06e;
            transition: width 0.4s ease;
        }

        .hover-underline:hover::after {
            width: 100%;
        }

        .hover-underline-dark::after {
            background: #4e3726;
        }

        /* Assets Scattering */
        .scattered-leaf {
            position: absolute;
            pointer-events: none;
            mix-blend-mode: overlay;
        }

        .snap-container::-webkit-scrollbar {
            width: 0px;
            background: transparent;
        }
    </style>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('app', () => ({
                mobileMenuOpen: false,
                isScrolled: false,
                isLoading: true,
                lang: 'EN',

                // Gallery Logic
                galleryActiveIndex: 1, // Start middle (clone logic)
                galleryImages: ['Gallery 1.png', 'Gallery 3.png',
                    'Gallery 5.png'
                ], // Ganti dengan gambar gallery asli
                galleryVirtualSlides: [],
                galleryTransition: '0.5s',
                galleryInterval: null,

                resources: {
                    ID: {
                        menu_house: "House",
                        menu_resto: "Coffee & Kitchen",
                        menu_partner: "Partnership",
                        menu_login: "Masuk",
                        check_avail: "Cek Ketersediaan",
                        hero_title_1: "A Luxury Sanctuary",
                        hero_title_2: "for Every Story",
                        explore_house: "Jelajahi House",
                        explore_resto: "Jelajahi Resto",
                        partner_title: "Mari bermitra\ndengan kami.",
                        form_name: "NAMA",
                        form_email: "E-MAIL",
                        form_subject: "SUBJEK",
                        form_submit: "Kirim Pesan",
                        takato_hideout: "Takato's Hideout",
                        group_title: "Takato Group",
                        group_subtitle: "ekosistem perhotelan dan gaya hidup yang berkomitmen menyediakan ruang dan pengalaman yang akan membekas di hati Anda.",
                        group_desc: "Di Takato Group, setiap ruang diciptakan dengan niat di mana kenyamanan berkelas, keramahan yang hangat, dan pengalaman penuh makna bersatu untuk mengubah momen menjadi kenangan indah.",
                        house_card_title: "House",
                        house_card_sub: "Sebuah vila pribadi eksklusif yang dikelilingi oleh alam, tempat kehangatan, privasi, dan kedamaian berpadu dalam harmoni yang sempurna.",
                        resto_card_title: "Coffee & Kitchen",
                        resto_card_sub: "Menyajikan berbagai hidangan Indonesia, camilan, dan kopi khas dalam tempat yang Instagramable, dengan harga terjangkau dan suasana nyaman untuk keluarga dan teman.",
                        footer_service: "LAYANAN",
                        footer_policy: "Kebijakan Privasi",
                        footer_terms: "Syarat & Ketentuan",
                        footer_contact: "HUBUNGI KAMI"
                    },
                    EN: {
                        menu_house: "House",
                        menu_resto: "Coffee & Kitchen",
                        menu_partner: "Partnership",
                        menu_login: "Login",
                        check_avail: "Check Availability",
                        hero_title_1: "A Luxury Sanctuary",
                        hero_title_2: "for Every Story",
                        explore_house: "Explore House",
                        explore_resto: "Explore Restaurants",
                        partner_title: "Let's build a\npartnership with us.",
                        form_name: "NAME",
                        form_email: "E-MAIL",
                        form_subject: "SUBJECT",
                        form_submit: "Submit Inquiry",
                        takato_hideout: "Takato's Hideout",
                        group_title: "Takato Group",
                        group_subtitle: "an ecosystem of hospitality and lifestyle that is committed to providing spaces and experiences that will remain in your heart.",
                        group_desc: "At Takato Group, every space is created with intention where refined comfort, warm hospitality, and thoughtful experiences unite to turn meaningful moments into cherished memories.",
                        house_card_title: "House",
                        house_card_sub: "An exclusive. private villa. embraced by nature where warmth, privacy and peaceful blend in perfect harmony. ",
                        resto_card_title: "Coffee & Kitchen",
                        resto_card_sub: "Serving various Indonesian dishes, snacks and signature coffee in an Instagram-ready space, with affordable prices and cozy atmosphere for family and friends.",
                        footer_service: "SERVICES",
                        footer_policy: "Privacy Policy",
                        footer_terms: "Terms and Condition",
                        footer_contact: "CONTACT US"
                    }
                },

                init() {
                    setTimeout(() => {
                        this.isLoading = false;
                    }, 3000);

                    // Initialize Gallery Slider
                    this.initGallery();
                },

                initGallery() {
                    // Simple infinite loop logic: Clone last to first, first to last
                    this.galleryVirtualSlides = [
                        this.galleryImages[this.galleryImages.length - 1],
                        ...this.galleryImages,
                        this.galleryImages[0]
                    ];
                },

                handleGalleryLoop() {
                    setTimeout(() => {
                        if (this.galleryActiveIndex >= this.galleryVirtualSlides.length - 1) {
                            this.galleryTransition = '0s';
                            this.galleryActiveIndex = 1;
                        } else if (this.galleryActiveIndex <= 0) {
                            this.galleryTransition = '0s';
                            this.galleryActiveIndex = this.galleryVirtualSlides.length - 2;
                        }
                    }, 500);
                }

            }))
        })
    </script>
</head>

<body x-data="app">

    <div id="loading-screen" :class="!isLoading ? 'loader-hidden' : ''">
        <div class="water-fill-text tracking-widest text-4xl md:text-7xl uppercase z-10" data-text="TAKATO">TAKATO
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

        <nav class="flex flex-col gap-8 md:gap-10 relative z-10 items-start text-left">
            <a href="/house" @click="mobileMenuOpen = false" x-text="resources[lang].menu_house"
                class="font-cinzel-dec font-bold text-xl md:text-3xl text-white hover:text-[#dbc06e] transition-colors tracking-wider">
            </a>
            <a href="/restaurant" @click="mobileMenuOpen = false" x-text="resources[lang].menu_resto"
                class="font-cinzel-dec font-bold text-xl md:text-3xl text-white hover:text-[#dbc06e] transition-colors tracking-wider">
            </a>
            <a href="#partnership" @click="mobileMenuOpen = false" x-text="resources[lang].menu_partner"
                class="font-cinzel-dec font-bold text-xl md:text-3xl text-white hover:text-[#dbc06e] transition-colors tracking-wider">
            </a>
            <a href="/login" x-text="resources[lang].menu_login"
                class="font-cinzel-dec font-bold text-lg md:text-2xl text-white mt-8 md:mt-12 hover:text-[#dbc06e] transition-colors tracking-wider">
            </a>
        </nav>
    </div>

    <nav class="fixed top-0 left-0 w-full z-50 py-4 md:py-6 px-4 md:px-12 transition-all duration-500 border-b border-white/5"
        :class="isScrolled ? 'nav-scrolled' : 'bg-transparent'">
        <div class="flex justify-between items-center max-w-[1920px] mx-auto w-full relative">

            <button @click="mobileMenuOpen = true"
                class="burger-icon text-white text-xl md:text-3xl focus:outline-none hover:text-[#dbc06e] transition-colors">
                <i class="fas fa-bars"></i>
            </button>

            <a href="#home"
                class="nav-logo font-libre font-bold text-xl md:text-4xl text-white tracking-widest absolute left-1/2 transform -translate-x-1/2 transition-colors">
                TAKATO
            </a>

            <div class="flex items-center gap-3 md:gap-6">
                <a href="/booking" x-show="isScrolled" x-transition x-text="resources[lang].check_avail"
                    class="hidden md:block bg-[#dbc06e] text-[#4e3726] px-5 py-2 text-xs font-bold font-cinzel tracking-widest hover:bg-[#4e3726] hover:text-[#f5f5dc] transition-all uppercase rounded-sm shadow-md">
                </a>

                <div
                    class="nav-text text-white font-cinzel text-xs md:text-sm cursor-pointer hover:text-[#dbc06e] transition-colors">
                    <span :class="lang === 'ID' ? 'font-bold border-b border-[#dbc06e]' : 'opacity-70'"
                        @click="lang = 'ID'">ID</span>
                    <span class="mx-1 opacity-50">|</span>
                    <span :class="lang === 'EN' ? 'font-bold border-b border-[#dbc06e]' : 'opacity-70'"
                        @click="lang = 'EN'">EN</span>
                </div>
            </div>
        </div>
    </nav>

    <main class="snap-container" @scroll="isScrolled = ($el.scrollTop > 50)">

        <section id="home" class="snap-section bg-black h-screen" x-data="{ inView: true }"
            x-intersect:enter="inView = true" x-intersect:leave="inView = false">

            <div class="absolute inset-0 z-0">
                <img src="img2.jpg" alt="Takato Home" class="w-full h-full object-cover opacity-60">
                <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/20 to-black/70"></div>
            </div>

            <div class="relative z-10 text-center px-4 w-full max-w-7xl mt-10 animate-on-scroll"
                :class="(!isLoading && inView) ? 'is-visible' : ''">

                <h1
                    class="font-cinzel-dec font-bold text-3xl sm:text-4xl md:text-6xl lg:text-7xl leading-tight luxury-gradient-text mb-12 md:mb-24 drop-shadow-2xl tracking-wide">
                    <span x-text="resources[lang].hero_title_1"></span><br>
                    <span class="text-2xl sm:text-3xl md:text-5xl lg:text-6xl"
                        x-text="resources[lang].hero_title_2"></span>
                </h1>

                <div
                    class="flex flex-col md:flex-row items-center justify-center gap-6 md:gap-16 text-white font-cinzel font-bold tracking-widest text-[10px] md:text-sm drop-shadow-md">
                    <a href="#house-resto" x-text="resources[lang].explore_house"
                        class="hover-underline mt-0 uppercase transition-all hover:text-[#dbc06e] pt-2">
                    </a>
                    <a href="/booking" x-text="resources[lang].check_avail"
                        class="md:hover-underline uppercase text-[#dbc06e] transition-all hover:text-white border border-[#dbc06e] px-4 py-2 md:border-none md:p-0 md:mt-12">
                    </a>
                    <a href="#house-resto" x-text="resources[lang].explore_resto"
                        class="hover-underline mt-0 uppercase transition-all hover:text-[#dbc06e] pt-2">
                    </a>
                </div>
            </div>
        </section>

        <section id="group" class="snap-section bg-[#f5f5dc] relative overflow-hidden">
            <img src="ranting.png"
                class="hidden lg:block absolute -left-[25%] -top-[10%] h-[120%] w-auto max-w-none opacity-30 pointer-events-none mix-blend-multiply object-contain object-left">
            <img src="ranting.png"
                class="hidden lg:block absolute -right-[25%] -top-[10%] h-[120%] w-auto max-w-none opacity-30 scale-x-[-1] pointer-events-none mix-blend-multiply object-contain object-left">

            <div class="w-full max-w-5xl px-4 md:px-6 mx-auto text-center z-10 animate-on-scroll py-10"
                x-intersect:enter="$el.classList.add('is-visible')"
                x-intersect:leave="$el.classList.remove('is-visible')">

                <h2 class="font-cinzel-dec font-bold text-2xl md:text-5xl text-[#4e3726] tracking-[0.2em] mb-6 md:mb-10"
                    x-text="resources[lang].group_title">
                </h2>

                <h3 class="font-cinzel-dec text-lg md:text-3xl text-[#7a6200] leading-relaxed mb-8 md:mb-12 px-2 md:px-4"
                    x-text="resources[lang].group_subtitle">
                </h3>

                <div class="w-16 md:w-24 h-[1px] bg-[#4e3726] mx-auto mb-8 md:mb-12 opacity-30"></div>

                <p class="font-marcellus text-[#737373] text-sm md:text-lg max-w-4xl mx-auto leading-loose px-2"
                    x-text="resources[lang].group_desc">
                </p>
            </div>
        </section>

        <section id="house-resto" class="snap-section bg-[#f5f5dc] px-4 md:px-12 py-12 md:py-0">
            <div
                class="max-w-[1920px] mx-auto w-full flex flex-col md:flex-row gap-8 md:gap-6 h-full items-center justify-center relative">

                <div class="w-full md:w-1/2 flex flex-col h-auto animate-on-scroll"
                    x-intersect:enter="$el.classList.add('is-visible')"
                    x-intersect:leave="$el.classList.remove('is-visible')">

                    <a href="/house" class="block w-full">
                        <div class="relative w-full h-[35vh] md:h-[70vh] overflow-hidden group mb-4 md:mb-6">
                            <img src="standard 2.png"
                                class="w-full h-full object-cover transition-transform duration-[800ms] group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-black/0 group-hover:bg-black transition-colors duration-500 z-10">
                            </div>
                            <div
                                class="absolute inset-0 flex items-center justify-center z-20 opacity-0 group-hover:opacity-100 transition-all duration-500 transform scale-75 group-hover:scale-100">
                                <img src="house-logo.png"
                                    onerror="this.src='https://placehold.co/150x150/000000/ffffff/png?text=VIEW'"
                                    alt="View"
                                    class="w-50 md:w-56 h-auto object-contain invert brightness-0 filter">
                            </div>
                        </div>
                    </a>

                    <div class="text-left pl-1">
                        <h3 class="mb-1">
                            <a href="/house" x-text="resources[lang].house_card_title"
                                class="font-hatton font-normal text-xl md:text-2xl text-black hover-underline hover-underline-dark">
                            </a>
                        </h3>
                        <p class="font-marcellus font-normal text-black text-[9px] md:text-xs tracking-[0.2em]"
                            x-text="resources[lang].house_card_sub">
                        </p>
                    </div>
                </div>

                <div class="w-full md:w-1/2 flex flex-col h-auto animate-on-scroll delay-200"
                    x-intersect:enter="$el.classList.add('is-visible')"
                    x-intersect:leave="$el.classList.remove('is-visible')">

                    <a href="/restaurant" class="block w-full">
                        <div class="relative w-full h-[35vh] md:h-[70vh] overflow-hidden group mb-4 md:mb-6">
                            <img src="standard.png"
                                onerror="this.src='https://images.unsplash.com/photo-1559339352-11d035aa65de?q=80&w=1000&auto=format&fit=crop'"
                                class="w-full h-full object-cover transition-transform duration-[800ms] group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-black/0 group-hover:bg-black transition-colors duration-500 z-10">
                            </div>
                            <div
                                class="absolute inset-0 flex items-center justify-center z-20 opacity-0 group-hover:opacity-100 transition-all duration-500 transform scale-75 group-hover:scale-100">
                                <img src="biko.png"
                                    onerror="this.src='https://placehold.co/150x150/000000/ffffff/png?text=VIEW'"
                                    alt="View"
                                    class="w-32 md:w-48 h-auto object-contain invert brightness-0 filter">
                            </div>
                        </div>
                    </a>

                    <div class="text-left pl-1">
                        <h3 class="mb-1">
                            <a href="/restaurant" x-text="resources[lang].resto_card_title"
                                class="font-hatton font-normal text-xl md:text-2xl text-black hover-underline hover-underline-dark">
                            </a>
                        </h3>
                        <p class="font-marcellus font-normal text-black text-[9px] md:text-xs tracking-[0.2em]"
                            x-text="resources[lang].resto_card_sub">
                        </p>
                    </div>
                </div>

            </div>
        </section>

        <section id="partnership" class="snap-section bg-[#f8f9f0] relative overflow-hidden" x-data="{
            status: 'idle', // idle, loading, success, error
            sendEmail(e) {
                this.status = 'loading';
                const formData = new FormData(e.target);
        
                fetch('https://script.google.com/macros/s/AKfycbz8tpAIgyUBvp_xNwfvH2icGMQAIn722gOk03HdU-UdySpKST1pSk9nBXhqFipKw2_I/exec', { // TEMPEL URL DI SINI
                        method: 'POST',
                        mode: 'no-cors',
                        body: formData
                    })
                    .then(() => {
                        this.status = 'success';
                        e.target.reset();
                    })
                    .catch(() => {
                        this.status = 'error';
                    });
            }
        }">

            <div
                class="w-full max-w-7xl mx-auto px-4 md:px-12 grid grid-cols-1 lg:grid-cols-2 gap-10 md:gap-16 items-center relative z-10 h-full py-10 md:py-0">

                <div class="animate-on-scroll" x-intersect:enter="$el.classList.add('is-visible')">
                    <h2 class="font-cinzel-dec font-bold text-2xl md:text-5xl text-[#4e3726] mb-6 md:mb-10">
                        Partnership</h2>

                    <template x-if="status === 'success'">
                        <div class="bg-[#4e3726] text-[#f5f5dc] p-6 w-full lg:w-5/6 mb-6">
                            <p class="font-marcellus text-lg">Thank you for entrusting us with your draft.
                                Our team will carefully review it and be in touch shortly</p>
                            <button @click="status = 'idle'"
                                class="text-xs underline mt-2 uppercase tracking-widest">Send Another</button>
                        </div>
                    </template>

                    <form x-show="status !== 'success'" @submit.prevent="sendEmail"
                        class="space-y-4 md:space-y-6 w-full lg:w-5/6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                            <div class="border-b border-[#4e3726] pb-2">
                                <input name="name" placeholder="NAME" required
                                    class="w-full bg-transparent outline-none text-[#4e3726] font-marcellus text-base placeholder:text-[#4e3726]/50">
                            </div>
                            <div class="border-b border-[#4e3726] pb-2">
                                <input name="email" type="email" placeholder="E-MAIL" required
                                    class="w-full bg-transparent outline-none text-[#4e3726] font-marcellus text-base placeholder:text-[#4e3726]/50">
                            </div>
                        </div>
                        <div class="border-b border-[#4e3726] pb-2">
                            <input name="subject" placeholder="SUBJECT" required
                                class="w-full bg-transparent outline-none text-[#4e3726] font-marcellus text-base placeholder:text-[#4e3726]/50">
                        </div>
                        <div class="border-b border-[#4e3726] pb-2">
                            <textarea name="message" placeholder="MESSAGE" required rows="3"
                                class="w-full bg-transparent outline-none text-[#4e3726] font-marcellus text-base placeholder:text-[#4e3726]/50 resize-none"></textarea>
                        </div>

                        <button type="submit" :disabled="status === 'loading'"
                            class="bg-[#4e3726] text-[#f5f5dc] px-10 py-3 font-cinzel text-sm uppercase tracking-[0.2em] hover:bg-black transition-all">
                            <span x-text="status === 'loading' ? 'SENDING...' : 'SEND'"></span>
                        </button>

                        <p x-show="status === 'error'" class="text-red-600 text-xs mt-2">Something went wrong. Please
                            try again.</p>
                    </form>
                </div>

                <div class="font-marcellus text-[#4e3726]">
                    <h3 class="text-2xl md:text-4xl mb-4">TAKATO'S HIDEOUT</h3>
                    <p>Jalan Babakan Palasari, No. 1,</p>
                    <p>Cijeruk, Kab. Bogor.</p>
                    <p class="mt-6 font-bold">(+62) 813 1214 035</p>
                </div>
            </div>
        </section>

        <footer class="snap-section footer-section bg-[#1a120b] text-white py-12 md:py-16">
            <div class="max-w-7xl w-full mx-auto px-6 md:px-12 grid grid-cols-1 md:grid-cols-4 gap-8 md:gap-12 text-sm animate-on-scroll"
                x-intersect:enter="$el.classList.add('is-visible')"
                x-intersect:leave="$el.classList.remove('is-visible')">

                <div class="col-span-1 md:col-span-2 flex flex-col text-center md:text-left">
                    <div>
                        <h4 class="font-cinzel font-bold text-[#f5f5dc] mb-4 md:mb-6 tracking-widest uppercase"
                            x-text="resources[lang].footer_service"></h4>

                        <ul
                            class="flex flex-col md:flex-row items-center md:items-start justify-center md:justify-start gap-4 md:gap-8 font-marcellus text-[#f5f5dc]/80">
                            <li>
                                <a href="/privacy-and-policy" x-text="resources[lang].footer_policy"
                                    class="text-white hover:text-[#dbc06e] transition-colors whitespace-nowrap">
                                </a>
                            </li>
                            <li>
                                <a href="/terms-and-conditions" x-text="resources[lang].footer_terms"
                                    class="text-white hover:text-[#dbc06e] transition-colors whitespace-nowrap">
                                </a>
                            </li>
                            <li class="flex flex-col items-center md:items-start gap-2">
                                <a href="/feedback"
                                    class="text-white hover:text-[#dbc06e] transition-colors whitespace-nowrap">Feedback
                                    & Suggestions</a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-span-1 md:col-span-2 text-center md:text-left">
                    <h4 class="font-cinzel font-bold text-[#f5f5dc] mb-4 md:mb-6 tracking-widest uppercase"
                        x-text="resources[lang].footer_contact"></h4>

                    <ul
                        class="flex flex-col md:flex-row items-center md:items-start justify-center md:justify-start gap-4 md:gap-8 font-marcellus">

                        <li>
                            <a href="https://wa.me/628131214035" target="_blank"
                                class="text-white hover:text-[#dbc06e] transition-colors flex items-center justify-center md:justify-start gap-2 whitespace-nowrap">
                                <i class="fab fa-whatsapp"></i> +62 813-1214-035
                            </a>
                        </li>

                        <li>
                            <a href="mailto:info.takato@gmail.com"
                                class="text-white hover:text-[#dbc06e] transition-colors flex items-center justify-center md:justify-start gap-2 whitespace-nowrap">
                                <i class="fas fa-envelope"></i> info.takato@gmail.com
                            </a>
                        </li>
                    </ul>
                </div>

            </div>
        </footer>

    </main>

</body>

</html>
