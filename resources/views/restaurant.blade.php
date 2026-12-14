<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TAKATO - Coffee & Kitchen</title>

    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Cinzel+Decorative:wght@400;700;900&family=Libre+Baskerville:wght@400;700&family=Marcellus&family=Poppins:wght@400;600;700&display=swap"
        rel="stylesheet">

    @vite('resources/js/app.js')

    <style>
        /* --- ZOOM OUT 90% --- */
        html {
            /* 14.4px is 90% of default 16px */
            font-size: 14.4px;
            height: 100%;
        }

        /* --- VARIABLES --- */
        :root {
            --takato-green-dark: #387a62;
            --takato-beige: #f5f5dc;
            --takato-rust: #cb6843;
            --takato-green-text: #006d4f;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background-color: var(--takato-beige);
            height: 100%;
            overflow-x: hidden;
        }

        img {
            display: block;
            width: 100%;
        }

        /* --- FLEXIBLE LAYOUT --- */
        .main-container {
            width: 100%;
            display: flex;
            flex-direction: column;
        }

        .flexible-section {
            width: 100%;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            margin: 0 !important;
            padding: 0 !important;
        }

        #home {
            height: 100vh;
            height: 100dvh;
        }

        #happening {
            min-height: auto;
        }

        #gallery {
            /* Mobile: Height menyesuaikan aspect ratio square */
            height: auto;
        }

        @media (min-width: 768px) {
            #gallery {
                /* Desktop: Fixed height */
                height: 600px;
            }
        }

        #menu-contact {
            height: auto;
        }

        html:has(.menu-dialog[open]) {
            overflow: hidden;
        }

        .menu-dialog {
            inset: 0;
            width: 100%;
            height: 100%;
            max-width: none;
            max-height: none;
            margin: 0;
            overflow: hidden;
            background-color: var(--takato-beige);
        }

        .menu-dialog[open] {
            display: grid;
            grid-template-rows: auto minmax(0, 1fr);
        }

        .menu-dialog-view {
            overflow: auto;
            overscroll-behavior: contain;
        }

        .menu-dialog-image {
            height: 100%;
            object-fit: contain;
        }

        .menu-dialog-view.is-zoomed .menu-dialog-image {
            width: max(125%, 80rem);
            max-width: none;
            height: auto;
        }

        /* --- LOADING SCREEN --- */
        #loading-screen {
            position: fixed;
            inset: 0;
            background-color: var(--takato-green-dark);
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

        /* --- NAVBAR TRANSITION --- */
        .nav-transition {
            transition: background-color 0.5s ease, padding 0.5s ease, color 0.5s ease;
        }

        /* --- DECORATIVE LINES --- */
        .triple-line-separator {
            border-top: 3px solid #f5f5dc;
            border-bottom: 3px solid #f5f5dc;
            height: 12px;
            position: relative;
        }

        .triple-line-separator::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 2px;
            background: #f5f5dc;
            transform: translateY(-50%);
        }
    </style>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('restoApp', () => ({
                mobileMenuOpen: false,
                mobileNavDropdownOpen: false,
                isScrolled: false,
                isLoading: true,
                menuTitle: '',
                menuImage: null,
                menuZoomed: false,
                menuScrollY: 0,

                // Responsive Check
                isMobile: window.innerWidth < 768,

                // ==========================================
                // LOGIKA SLIDER HOME
                // ==========================================
                originalSlides: ['photos/restaurant-1600.webp'],
                virtualSlides: [],
                activeIndex: 1,
                slideInterval: null,
                dragOffset: 0,
                startX: 0,
                isDragging: false,
                transitionDuration: '0.5s',

                // ==========================================
                // LOGIKA SLIDER GALLERY
                // ==========================================
                galleryOriginalImages: [
                    'photos/restaurant-gallery-1-800.webp',
                    'photos/restaurant-gallery-3-800.webp',
                    'photos/restaurant-gallery-5-800.webp',
                    'photos/restaurant-gallery-7-800.webp',
                ],
                galleryVirtualSlides: [],
                galleryActiveIndex: 3,
                galleryInterval: null,
                galleryTransitionDuration: '0.5s',
                isGalleryDragging: false,
                galleryStartX: 0,
                galleryDragOffset: 0,

                // --- RESOURCES ---
                lang: 'en',
                resources: {
                    en: {
                        footer_service: 'Services',
                        footer_policy: 'Privacy Policy',
                        footer_terms: 'Terms and Conditions',
                        footer_contact: 'Contact Us'
                    }
                },

                init() {
                    this.virtualSlides = [
                        this.originalSlides[this.originalSlides.length - 1],
                        ...this.originalSlides,
                        this.originalSlides[0]
                    ];

                    const gImgs = this.galleryOriginalImages;
                    this.galleryVirtualSlides = [
                        ...gImgs.slice(-3),
                        ...gImgs,
                        ...gImgs.slice(0, 3)
                    ];

                    setTimeout(() => {
                        this.isLoading = false;
                        this.startSlideshow();
                        this.startGallerySlideshow();
                    }, 2500);

                    // Listener for resize
                    window.addEventListener('resize', () => {
                        this.isMobile = window.innerWidth < 768;
                    });
                },

                openMenu(trigger) {
                    this.menuTitle = trigger.dataset.menuTitle;
                    this.menuImage = trigger.dataset.menuImage;
                    this.menuScrollY = window.scrollY;
                    trigger.focus({ preventScroll: true });
                    this.$nextTick(() => this.$refs.menuDialog.showModal());
                },

                closeMenu() {
                    this.$refs.menuDialog.close();
                    window.scrollTo({ top: this.menuScrollY, behavior: 'instant' });
                    this.menuZoomed = false;
                },

                // HOME FUNCTIONS
                startSlideshow() {
                    if (this.slideInterval) clearInterval(this.slideInterval);
                    this.slideInterval = setInterval(() => {
                        this.nextSlide();
                    }, 5000);
                },
                stopSlideshow() {
                    clearInterval(this.slideInterval);
                },
                nextSlide() {
                    if (this.isDragging) return;
                    this.transitionDuration = '0.5s';
                    this.activeIndex++;
                    this.handleInfiniteLoop();
                },
                prevSlide() {
                    this.transitionDuration = '0.5s';
                    this.activeIndex--;
                    this.handleInfiniteLoop();
                },
                handleInfiniteLoop() {
                    setTimeout(() => {
                        if (this.activeIndex >= this.virtualSlides.length - 1) {
                            this.transitionDuration = '0s';
                            this.activeIndex = 1;
                        } else if (this.activeIndex <= 0) {
                            this.transitionDuration = '0s';
                            this.activeIndex = this.virtualSlides.length - 2;
                        }
                    }, 500);
                },
                touchStart(e) {
                    this.stopSlideshow();
                    this.isDragging = true;
                    this.startX = this.getPositionX(e);
                    this.transitionDuration = '0s';
                },
                touchMove(e) {
                    if (!this.isDragging) return;
                    this.dragOffset = this.getPositionX(e) - this.startX;
                },
                touchEnd() {
                    this.isDragging = false;
                    if (this.dragOffset < -50) this.nextSlide();
                    else if (this.dragOffset > 50) this.prevSlide();
                    else this.transitionDuration = '0.3s';
                    this.dragOffset = 0;
                    this.startSlideshow();
                },

                // GALLERY FUNCTIONS
                startGallerySlideshow() {
                    if (this.galleryInterval) clearInterval(this.galleryInterval);
                    this.galleryInterval = setInterval(() => {
                        this.nextGallery();
                    }, 4000);
                },
                stopGallerySlideshow() {
                    clearInterval(this.galleryInterval);
                },
                nextGallery() {
                    if (this.isGalleryDragging) return;
                    this.galleryTransitionDuration = '0.5s';
                    this.galleryActiveIndex++;
                    this.handleGalleryInfiniteLoop();
                },
                prevGallery() {
                    this.galleryTransitionDuration = '0.5s';
                    this.galleryActiveIndex--;
                    this.handleGalleryInfiniteLoop();
                },
                handleGalleryInfiniteLoop() {
                    setTimeout(() => {
                        if (this.galleryActiveIndex >= this.galleryVirtualSlides.length - 3) {
                            this.galleryTransitionDuration = '0s';
                            this.galleryActiveIndex = this.galleryActiveIndex - this
                                .galleryOriginalImages.length;
                        } else if (this.galleryActiveIndex < 3) {
                            this.galleryTransitionDuration = '0s';
                            this.galleryActiveIndex = this.galleryActiveIndex + this
                                .galleryOriginalImages.length;
                        }
                    }, 500);
                },
                galleryTouchStart(e) {
                    this.stopGallerySlideshow();
                    this.isGalleryDragging = true;
                    this.galleryStartX = this.getPositionX(e);
                    this.galleryTransitionDuration = '0s';
                },
                galleryTouchMove(e) {
                    if (!this.isGalleryDragging) return;
                    this.galleryDragOffset = this.getPositionX(e) - this.galleryStartX;
                },
                galleryTouchEnd() {
                    this.isGalleryDragging = false;
                    if (this.galleryDragOffset < -50) this.nextGallery();
                    else if (this.galleryDragOffset > 50) this.prevGallery();
                    else this.galleryTransitionDuration = '0.3s';
                    this.galleryDragOffset = 0;
                    this.startGallerySlideshow();
                },
                getPositionX(e) {
                    return e.type.includes('mouse') ? e.pageX : e.touches[0].clientX;
                }
            }))
        })
    </script>
</head>

<body x-data="restoApp" class="bg-[#f5f5dc]">

    <div id="loading-screen" :class="!isLoading ? 'loader-hidden' : ''">
        <div class="flex flex-col items-center animate-pulse">
            <img src="biko.png" alt="Takato Logo" class="w-[150px] md:w-[250px] drop-shadow-2xl opacity-90">
        </div>
    </div>

    <div x-show="mobileMenuOpen"
        class="fixed inset-0 z-[100] bg-[#387a62] flex flex-col justify-center items-start pl-8 md:pl-32 transition-opacity duration-500 overflow-hidden"
        x-transition:enter="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="opacity-100"
        x-transition:leave-end="opacity-0" style="display: none;">

        <button @click="mobileMenuOpen = false"
            class="absolute top-6 left-6 md:top-8 md:left-8 text-[#f5f5dc] text-3xl md:text-4xl hover:rotate-90 transition-transform z-50">
            <i class="fas fa-times"></i>
        </button>

        <nav
            class="flex flex-col gap-6 md:gap-8 relative z-10 items-start text-left font-poppins font-bold text-white text-3xl md:text-5xl tracking-wider">
            <a href="/house" class="hover:text-[#cb6843] transition-colors">House</a>
            <a href="/restaurant" class="hover:text-[#cb6843] transition-colors">Coffee & Kitchen</a>
            <a href="/#partnership" class="hover:text-[#cb6843] transition-colors">Partnership</a>
            <a href="/booking" class="hover:text-[#cb6843] transition-colors">Check Availability</a>
            <a href="/login" class="hover:text-[#cb6843] transition-colors">Login</a>
        </nav>
    </div>

    <header class="fixed top-0 left-0 w-full z-50 nav-transition flex flex-col"
        :class="isScrolled ? 'bg-[#387a62] shadow-xl' : 'bg-transparent'">

        <div
            class="max-w-[1920px] mx-auto w-full px-6 lg:px-12 py-3 lg:py-4 flex justify-between items-center relative text-white">

            <button @click="mobileMenuOpen = true"
                class="text-xl lg:text-3xl focus:outline-none font-bold font-poppins hover:text-[#cb6843] transition-colors">
                <i class="fas fa-bars"></i>
            </button>

            <div
                class="absolute left-1/2 transform -translate-x-1/2 flex flex-col items-center hover:scale-105 transition-transform">
                <a href="/"
                    class="font-poppins font-bold text-xl lg:text-3xl tracking-widest mb-0 lg:mb-1 cursor-pointer">
                    TAKATO
                </a>
            </div>

            <div class="font-poppins font-bold text-[10px] lg:text-xl tracking-wider text-right">
                COFFEE & <br class="lg:hidden">KITCHEN
            </div>
        </div>

        <div class="w-full h-1 lg:h-1.5 transition-colors duration-500"
            :class="isScrolled ? 'bg-black' : 'bg-white opacity-90'"></div>

        <div class="w-full transition-colors duration-500 border-b lg:border-none"
            :class="[
                isScrolled ? 'bg-[#f5f5dc] text-[#006d4f]' : 'bg-transparent text-white',
                (!isScrolled) ? 'hidden lg:block' : 'block'
            ]">

            <div class="max-w-[1920px] mx-auto w-full px-6 lg:px-12 py-2 lg:py-4">

                <div class="hidden lg:flex justify-center gap-16 font-poppins font-bold text-sm tracking-[0.2em]">
                    <a href="#happening" class="hover:text-[#cb6843] transition-colors">HAPPENING</a>
                    <a href="#gallery" class="hover:text-[#cb6843] transition-colors">GALLERY</a>
                    <a href="#menu-contact" class="hover:text-[#cb6843] transition-colors">MENU</a>
                    <a href="#menu-contact" class="hover:text-[#cb6843] transition-colors">CONTACT</a>
                </div>

                <div class="lg:hidden flex items-center justify-center cursor-pointer group"
                    @click="mobileNavDropdownOpen = !mobileNavDropdownOpen">
                    <span
                        class="font-poppins font-bold text-xs tracking-[0.2em] flex items-center gap-2 group-hover:text-[#cb6843] transition-colors">
                        NAVIGATION
                        <i class="fas fa-chevron-down text-[10px] transition-transform duration-300"
                            :class="mobileNavDropdownOpen ? 'rotate-180' : ''"></i>
                    </span>
                </div>

            </div>
        </div>

        <div x-show="isScrolled && mobileNavDropdownOpen" x-transition.origin.top
            class="lg:hidden bg-[#2a5c4a] w-full border-t border-[#f5f5dc]/20 flex flex-col items-center py-6 gap-5 shadow-inner absolute top-full left-0 z-40">

            <a href="#happening" @click="mobileNavDropdownOpen = false"
                class="font-poppins font-bold text-[#f5f5dc] text-sm tracking-widest uppercase hover:text-[#cb6843]">HAPPENING</a>
            <a href="#gallery" @click="mobileNavDropdownOpen = false"
                class="font-poppins font-bold text-[#f5f5dc] text-sm tracking-widest uppercase hover:text-[#cb6843]">GALLERY</a>
            <a href="#menu-contact" @click="mobileNavDropdownOpen = false"
                class="font-poppins font-bold text-[#f5f5dc] text-sm tracking-widest uppercase hover:text-[#cb6843]">MENU</a>
            <a href="#menu-contact" @click="mobileNavDropdownOpen = false"
                class="font-poppins font-bold text-[#f5f5dc] text-sm tracking-widest uppercase hover:text-[#cb6843]">CONTACT</a>
        </div>

        <div class="w-full h-1 lg:h-1.5 transition-colors duration-500 hidden lg:block"
            :class="isScrolled ? 'bg-black' : 'bg-white'"></div>
    </header>

    <main class="main-container" @scroll.window="isScrolled = (window.pageYOffset > 50)">

        <section id="home" class="flexible-section bg-black group relative cursor-grab active:cursor-grabbing">
            <div class="h-full w-full flex overflow-hidden">
                <div class="flex h-full transition-transform ease-out"
                    :style="`transform: translateX(calc(-${activeIndex * 100}% + ${dragOffset}px)); transition-duration: ${transitionDuration};`"
                    @touchstart="touchStart($event)" @touchmove="touchMove($event)" @touchend="touchEnd()"
                    @mousedown="touchStart($event)" @mousemove="touchMove($event)" @mouseup="touchEnd()"
                    @mouseleave="touchEnd()">

                    <template x-for="(slide, index) in virtualSlides" :key="index">
                        <div class="w-full h-full relative select-none flex-shrink-0" style="flex: 0 0 100%;">
                            <img :src="slide" srcset="photos/restaurant-640.webp 640w, photos/restaurant-1600.webp 1600w"
                                sizes="100vw" fetchpriority="high" alt="Takato Coffee & Kitchen"
                                class="w-full h-full object-cover block pointer-events-none" draggable="false">
                            <div class="absolute inset-0 bg-black/20"></div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="absolute inset-0 flex items-center justify-center z-30 pointer-events-none">
                <img src="biko.png" alt="Takato Symbol"
                    class="w-[150px] md:w-[250px] opacity-90 drop-shadow-2xl block">
            </div>
        </section>

        <section id="happening" class="flexible-section flex flex-col pt-16 md:pt-28">
            <div class="relative w-full flex-grow flex flex-col justify-center bg-[#cb6843] min-h-[367px]">
                <div
                    class="px-6 py-12 md:py-0 text-center text-white font-poppins max-w-4xl mx-auto flex-grow flex flex-col justify-center">
                    <p class="text-[10px] md:text-base leading-relaxed">
                        <span class="font-bold">Takato Coffee and Kitchen</span> is the embodiment of a warm and
                        friendly culinary experience. Through honest flavors and a family-friendly atmosphere,
                        we present a place where guests can rest, share stories, or simply enjoy time together.
                    </p>
                    <p class="text-[10px] md:text-base mt-3 md:mt-4 leading-relaxed">
                        Every dish we serve is not just food—but an invitation to feel connected.
                    </p>
                </div>
                <div class="triple-line-separator w-full mt-auto mb-4 md:mb-8"></div>
            </div>

            <div
                class="bg-[#f5f5dc] py-2 md:py-4 text-center shrink-0 border-t-2 md:border-t-4 border-b-2 md:border-b-4 border-black">
                <h2 class="font-poppins font-bold text-lg md:text-1xl text-[#387a62] tracking-widest uppercase">
                    HAPPENING
                </h2>
            </div>

            <div class="w-full bg-[#f5f5dc]">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-0">
                    <div class="overflow-hidden relative group h-48 md:h-72">
                        <img src="https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?q=80&w=600&auto=format&fit=crop"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    </div>
                    <div class="overflow-hidden relative group h-48 md:h-72">
                        <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?q=80&w=600&auto=format&fit=crop"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    </div>
                    <div class="overflow-hidden relative group h-48 md:h-72">
                        <img src="https://images.unsplash.com/photo-1482049016688-2d3e1b311543?q=80&w=600&auto=format&fit=crop"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    </div>
                    <div class="overflow-hidden relative group h-48 md:h-72">
                        <img src="https://images.unsplash.com/photo-1600891964599-f61ba0e24092?q=80&w=600&auto=format&fit=crop"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    </div>
                </div>
            </div>
        </section>

        <section id="gallery" class="flexible-section flex flex-col pt-16 md:pt-28 bg-[#f5f5dc]">
            <div
                class="py-2 md:py-6 text-center shrink-0 bg-[#f5f5dc] border-t-2 md:border-t-4 border-b-2 md:border-b-4 border-black">
                <h2 class="font-poppins font-bold text-lg md:text-1xl text-[#387a62] tracking-widest uppercase">
                    GALLERY
                </h2>
            </div>

            <div
                class="relative w-full aspect-square md:aspect-auto md:h-full flex-grow overflow-hidden flex items-center group cursor-grab active:cursor-grabbing">

                <div class="flex h-full w-full"
                    :style="`transform: translateX(calc(-${galleryActiveIndex * (isMobile ? 100 : 100/3)}% + ${galleryDragOffset}px)); transition-duration: ${galleryTransitionDuration}; transition-property: transform; transition-timing-function: ease-out;`"
                    @touchstart="galleryTouchStart($event)" @touchmove="galleryTouchMove($event)"
                    @touchend="galleryTouchEnd()" @mousedown="galleryTouchStart($event)"
                    @mousemove="galleryTouchMove($event)" @mouseup="galleryTouchEnd()"
                    @mouseleave="galleryTouchEnd()">

                    <template x-for="(img, index) in galleryVirtualSlides" :key="index">
                        <div class="shrink-0 h-full border-r border-white/50 relative select-none"
                            :class="isMobile ? 'w-full' : 'w-1/3'">
                            <img :src="img" loading="lazy" decoding="async" alt=""
                                class="w-full h-full object-cover pointer-events-none block"
                                draggable="false">
                        </div>
                    </template>
                </div>

                <button type="button" @click="prevGallery(); stopGallerySlideshow();"
                    class="absolute left-2 md:left-4 top-1/2 -translate-y-1/2 z-20 w-[40px] h-[40px] md:w-[50px] md:h-[50px] rounded-full bg-white/20 hover:bg-[#387a62] text-white backdrop-blur-sm border border-white/30 flex items-center justify-center transition-all duration-300 group shadow-lg active:scale-95">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M15 18l-6-6 6-6" />
                    </svg>
                </button>

                <button type="button" @click="nextGallery(); stopGallerySlideshow();"
                    class="absolute right-2 md:right-4 top-1/2 -translate-y-1/2 z-20 w-[40px] h-[40px] md:w-[50px] md:h-[50px] rounded-full bg-white/20 hover:bg-[#387a62] text-white backdrop-blur-sm border border-white/30 flex items-center justify-center transition-all duration-300 group shadow-lg active:scale-95">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M9 18l6-6-6-6" />
                    </svg>
                </button>

            </div>
        </section>

        <section id="menu-contact" class="flexible-section flex flex-col pt-16 md:pt-28 bg-[#f5f5dc]">

            <div class="flex flex-col w-full">
                <div
                    class="bg-[#f5f5dc] py-2 md:py-3 text-center shrink-0 border-t-2 md:border-t-4 border-b-2 md:border-b-4 border-black">
                    <h2 class="font-poppins font-bold text-lg md:text-1xl text-[#387a62] tracking-widest uppercase">
                        MENU
                    </h2>
                </div>

                <div class="grid grid-cols-2 divide-x-2 md:divide-x-4 divide-black bg-[#cb6843] text-white">
                    <button type="button" aria-haspopup="dialog" aria-controls="restaurant-menu-dialog"
                        data-menu-title="Food Menu" data-menu-image="{{ asset('photos/menu-food.jpg') }}"
                        @click="openMenu($el)"
                        class="py-10 md:py-16 text-2xl font-bold underline underline-offset-4 hover:text-[#f5f5dc] focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-4 transition-colors">
                        FOOD
                    </button>
                    <button type="button" aria-haspopup="dialog" aria-controls="restaurant-menu-dialog"
                        data-menu-title="Drinks Menu" data-menu-image="{{ asset('photos/menu-drinks.jpg') }}"
                        @click="openMenu($el)"
                        class="py-10 md:py-16 text-2xl font-bold underline underline-offset-4 hover:text-[#f5f5dc] focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-4 transition-colors">
                        DRINKS
                    </button>
                </div>
            </div>

            <dialog id="restaurant-menu-dialog" class="menu-dialog" x-ref="menuDialog"
                aria-labelledby="restaurant-menu-title" @cancel.prevent="closeMenu()">
                <header class="flex items-center justify-between gap-2 bg-[#387a62] px-4 py-2 text-white">
                    <h2 id="restaurant-menu-title" class="font-bold text-lg" x-text="menuTitle"></h2>
                    <div class="flex items-center gap-2">
                        <button type="button" class="px-3 py-2 text-sm underline underline-offset-4"
                            @click="menuZoomed = !menuZoomed; $refs.menuView.scrollTo(0, 0)"
                            x-text="menuZoomed ? 'Fit to screen' : 'Zoom in'"></button>
                        <button type="button" autofocus class="px-3 py-2 text-sm font-bold border border-white rounded-sm"
                            @click="closeMenu()">Close</button>
                    </div>
                </header>
                <div class="menu-dialog-view" x-ref="menuView" :class="menuZoomed && 'is-zoomed'">
                    <img class="menu-dialog-image" :src="menuImage" :alt="menuTitle + ' with items and prices'">
                </div>
            </dialog>


            <div class="flex flex-col w-full">
                <div
                    class="bg-[#f5f5dc] py-2 md:py-3 text-center shrink-0 border-t-2 md:border-t-4 border-b-2 md:border-b-4 border-black">
                    <h2 class="font-poppins font-bold text-lg md:text-1xl text-[#387a62] tracking-widest uppercase">
                        CONTACT
                    </h2>
                </div>

                <div class="flex flex-col md:flex-row w-full items-stretch">

                    <div
                        class="w-full md:w-1/2 relative border-b-2 md:border-b-0 md:border-r-4 border-black h-[250px] md:h-auto">
                        <img src="photos/rsvp-850.webp" loading="lazy" decoding="async" class="absolute inset-0 w-full h-full object-cover block">
                    </div>

                    <div class="w-full md:w-1/2 bg-[#cb6843] relative flex flex-row items-stretch min-h-[200px]">

                        <div
                            class="w-3/4 py-6 md:py-16 px-4 md:px-8 flex flex-col justify-center text-left text-black font-poppins border-r-2 md:border-r-4 border-black">
                            <h3 class="font-bold text-[10px] md:text-xl mb-1 md:mb-4 leading-tight">Takato Coffee and
                                Kitchen</h3>
                            <div class="text-[8px] md:text-sm space-y-0.5 md:space-y-1 leading-relaxed font-medium">
                                <p>Jalan Babakan Palasari, No. 1</p>
                                <p>Kab. Bogor</p>
                                <p>16740</p>
                                <p class="mt-1 md:mt-4 font-bold">(+62) 813-1214-065</p>
                            </div>
                        </div>

                        <div class="w-1/4 py-6 md:py-16 flex items-center justify-center">
                            <a href="https://wa.me/628131214065?text=Halo%20Takato%20Coffee%20%26%20Kitchen%2C%20saya%20ingin%20melakukan%20reservasi.%0A%0ANama%20%3A%20%0ATanggal%20%3A%20%0AWaktu%20%3A%20%0APax%20%3A%20"
                                target="_blank"
                                class="text-black font-bold text-sm md:text-2xl hover:text-black/70 transition-colors uppercase tracking-widest rotate-0 md:rotate-0">
                                RSVP
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <footer class="footer-section bg-[#387a62] text-white py-8 md:py-16 border-t-4 border-black">
            <div
                class="max-w-[1920px] w-full mx-auto px-6 md:px-12 grid grid-cols-1 md:grid-cols-5 gap-8 md:gap-12 text-sm text-center md:text-left">

                <div class="col-span-1 flex flex-col items-center md:items-start">
                    <img src="biko.png" class="w-16 md:w-24 mb-3 opacity-90 block"
                        onerror="this.style.display='none'">
                    <p class="font-marcellus text-[#f5f5dc]/80 text-xs">© 2025 Takato.id</p>
                </div>

                <div class="col-span-1 md:col-span-2 flex flex-col text-center md:text-left">
                    <div>
                        <h4 class="font-cinzel font-bold text-[#f5f5dc] mb-4 md:mb-6 tracking-widest uppercase"
                            x-text="resources[lang].footer_service">
                            SERVICES
                        </h4>

                        <ul
                            class="flex flex-col md:flex-row items-center md:items-start justify-center md:justify-start gap-4 md:gap-8 font-marcellus text-[#f5f5dc]/80">
                            <li>
                                <a href="/privacy-and-policy"
                                    class="hover:text-[#cb6843] transition-colors whitespace-nowrap"
                                    x-text="resources[lang].footer_policy">
                                    Privacy Policy
                                </a>
                            </li>
                            <li>
                                <a href="/terms-and-conditions"
                                    class="hover:text-[#cb6843] transition-colors whitespace-nowrap"
                                    x-text="resources[lang].footer_terms">
                                    Terms and Conditions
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
                        CONTACT US
                    </h4>

                    <ul
                        class="flex flex-col md:flex-row items-center md:items-start justify-center md:justify-start gap-4 md:gap-8 font-marcellus">

                        <li>
                            <a href="https://wa.me/628131214065" target="_blank"
                                class="hover:text-[#cb6843] transition-colors flex items-center justify-center md:justify-start gap-2 whitespace-nowrap">
                                <i class="fab fa-whatsapp"></i> +62 813-1214-065
                            </a>
                        </li>

                        <li>
                            <a href="mailto:info.takato@gmail.com"
                                class="hover:text-[#cb6843] transition-colors flex items-center justify-center md:justify-start gap-2 whitespace-nowrap">
                                <i class="fas fa-envelope"></i> info.takato@gmail.com
                            </a>
                        </li>
                    </ul>

                    <div class="w-full h-[1px] bg-[#f5f5dc]/20 my-6"></div>

                    <div class="flex justify-center md:justify-start font-marcellus">
                        <a href="https://www.instagram.com/takato.coffeenkitchen/" target="_blank"
                            class="hover:text-[#cb6843] transition-colors flex items-center gap-2">
                            <i class="fab fa-instagram text-xl"></i>
                            <span>@takato.coffeenkitchen</span>
                        </a>
                    </div>
                </div>

            </div>
        </footer>

    </main>

</body>

</html>
