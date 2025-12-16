<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TAKATO - Coffee & Kitchen</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Cinzel+Decorative:wght@400;700;900&family=Libre+Baskerville:wght@400;700&family=Marcellus&family=Poppins:wght@400;600;700&display=swap"
        rel="stylesheet">

    <script src="https://unpkg.com/@alpinejs/intersect@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <style>
        /* --- VARIABLES --- */
        :root {
            --takato-green-dark: #387a62;
            --takato-beige: #f5f5dc;
            --takato-rust: #cb6843;
        }

        body,
        html {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background-color: var(--takato-green-dark);
            height: 100%;
            overflow: hidden;
        }

        /* --- SCROLL SNAP SETUP --- */
        .snap-container {
            height: 100vh;
            width: 100%;
            overflow-y: scroll;
            scroll-snap-type: y mandatory;
            scroll-behavior: smooth;
        }

        .snap-section {
            scroll-snap-align: start;
            height: 100vh;
            width: 100%;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        @media (max-width: 768px) {
            .snap-section {
                height: 100vh;
                min-height: -webkit-fill-available;
            }
        }

        .snap-section.footer-section {
            height: auto;
            min-height: auto;
            scroll-snap-align: start;
        }

        .snap-container::-webkit-scrollbar {
            width: 0px;
            background: transparent;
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

        .font-poppins {
            font-family: 'Poppins', sans-serif;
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
            overflow: hidden;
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

        /* --- NAVBAR TRANSITION --- */
        .nav-transition {
            transition: background-color 0.5s ease, padding 0.5s ease;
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

        /* --- SCATTERED ASSETS --- */
        .scattered-leaf {
            position: absolute;
            pointer-events: none;
            mix-blend-mode: overlay;
            z-index: 0;
        }
    </style>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('restoApp', () => ({
                mobileMenuOpen: false,
                isScrolled: false,
                isLoading: true,

                // Slides
                currentSlide: 0,
                slides: [
                    'width_1600.webp',
                    'width_2400.webp'
                ],
                slideInterval: null,

                // Swipe Logic Variables
                touchStartX: 0,
                touchEndX: 0,

                // Gallery
                gallerySlide: 0,
                galleryImages: [
                    'https://images.unsplash.com/photo-1514933651103-005eec06c04b?q=80&w=800&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1559339352-11d035aa65de?q=80&w=800&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1497935586351-b67a49e012bf?q=80&w=800&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1507133750069-bef72f3707a9?q=80&w=800&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?q=80&w=800&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1509042239860-f550ce710b93?q=80&w=800&auto=format&fit=crop'
                ],
                galleryInterval: null,

                lang: 'EN',
                resources: {
                    EN: {
                        footer_service: "SERVICES",
                        footer_policy: "Privacy Policy",
                        footer_terms: "Terms and Condition",
                        footer_contact: "CONTACT US"
                    }
                },

                init() {
                    setTimeout(() => {
                        this.isLoading = false;
                        this.startSlideshow();
                        this.startGallerySlideshow();
                    }, 3000);
                },

                startSlideshow() {
                    this.slideInterval = setInterval(() => {
                        this.nextSlide();
                    }, 5000);
                },
                nextSlide() {
                    this.currentSlide = (this.currentSlide + 1) % this.slides.length;
                },
                prevSlide() {
                    this.currentSlide = (this.currentSlide - 1 + this.slides.length) % this.slides
                        .length;
                },

                // Swipe Handlers for Home Section
                swipeStart(e) {
                    // Check if it's touch or mouse
                    this.touchStartX = e.changedTouches ? e.changedTouches[0].screenX : e.screenX;
                },
                swipeEnd(e) {
                    this.touchEndX = e.changedTouches ? e.changedTouches[0].screenX : e.screenX;
                    this.handleSwipeGesture();
                },
                handleSwipeGesture() {
                    // Threshold of 50px for swipe
                    if (this.touchEndX < this.touchStartX - 50) {
                        this.nextSlide(); // Swipe Left -> Next
                        // Reset timer to avoid double jump
                        clearInterval(this.slideInterval);
                        this.startSlideshow();
                    }
                    if (this.touchEndX > this.touchStartX + 50) {
                        this.prevSlide(); // Swipe Right -> Prev
                        clearInterval(this.slideInterval);
                        this.startSlideshow();
                    }
                },

                startGallerySlideshow() {
                    this.galleryInterval = setInterval(() => {
                        this.nextGallery();
                    }, 4000);
                },
                nextGallery() {
                    if (this.gallerySlide >= this.galleryImages.length - 3) {
                        this.gallerySlide = 0;
                    } else {
                        this.gallerySlide++;
                    }
                },
                prevGallery() {
                    if (this.gallerySlide <= 0) {
                        this.gallerySlide = this.galleryImages.length - 3;
                    } else {
                        this.gallerySlide--;
                    }
                }
            }))
        })
    </script>
</head>

<body x-data="restoApp" class="bg-[#f5f5dc]">

    <div id="loading-screen" :class="!isLoading ? 'loader-hidden' : ''">
        <img src="ranting.png"
            class="scattered-leaf top-[-10%] left-[-10%] w-[300px] md:w-[600px] rotate-12 opacity-30">
        <img src="ranting.png"
            class="scattered-leaf bottom-[-10%] right-[-10%] w-[300px] md:w-[600px] rotate-180 opacity-30">
        <img src="ranting.png"
            class="scattered-leaf top-[-5%] right-[-5%] w-[250px] md:w-[500px] -rotate-45 opacity-25">
        <img src="ranting.png"
            class="scattered-leaf bottom-[-5%] left-[-5%] w-[250px] md:w-[500px] -rotate-12 opacity-25">
        <img src="ranting.png" class="scattered-leaf top-[10%] left-[20%] w-48 md:w-96 rotate-45 opacity-10">
        <img src="ranting.png" class="scattered-leaf top-[20%] right-[30%] w-40 md:w-80 -rotate-90 opacity-10">
        <img src="ranting.png" class="scattered-leaf bottom-[30%] left-[10%] w-36 md:w-72 rotate-180 opacity-10">
        <img src="ranting.png" class="scattered-leaf bottom-[10%] right-[40%] w-48 md:w-96 rotate-12 opacity-10">
        <img src="ranting.png" class="scattered-leaf top-[50%] left-[-5%] w-32 md:w-64 -rotate-45 opacity-10">
        <img src="ranting.png" class="scattered-leaf top-[40%] right-[-5%] w-40 md:w-80 rotate-90 opacity-10">
        <img src="ranting.png"
            class="scattered-leaf top-1/2 left-1/4 w-[200px] md:w-[400px] -translate-y-1/2 rotate-12 opacity-5">
        <img src="ranting.png" class="scattered-leaf top-1/3 right-1/4 w-[175px] md:w-[350px] -rotate-12 opacity-5">
        <img src="ranting.png" class="scattered-leaf bottom-[20%] right-[20%] w-56 md:w-80 rotate-45 opacity-5">
        <img src="ranting.png" class="scattered-leaf top-[15%] left-[40%] w-48 md:w-72 -rotate-12 opacity-5">

        <div class="water-fill-text tracking-widest text-3xl md:text-7xl uppercase z-10 text-center" data-text="TAKATO">
            TAKATO</div>
    </div>

    <div x-show="mobileMenuOpen"
        class="fixed inset-0 z-[100] bg-[#387a62] flex flex-col justify-center items-start pl-8 md:pl-32 transition-opacity duration-500 overflow-hidden"
        x-transition:enter="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="opacity-100"
        x-transition:leave-end="opacity-0" style="display: none;">

        <img src="ranting.png" class="scattered-leaf top-[-10%] left-[-5%] w-[400px] md:w-[700px] opacity-10 rotate-12">
        <img src="ranting.png"
            class="scattered-leaf bottom-[-10%] right-[-5%] w-[400px] md:w-[700px] opacity-10 rotate-180">
        <img src="ranting.png"
            class="scattered-leaf top-[20%] right-[-10%] w-[300px] md:w-[500px] opacity-10 -rotate-45">
        <img src="ranting.png"
            class="scattered-leaf bottom-[20%] left-[-10%] w-[300px] md:w-[500px] opacity-10 rotate-45">
        <img src="ranting.png" class="scattered-leaf top-[50%] right-[10%] w-64 md:w-80 opacity-5 rotate-90">
        <img src="ranting.png" class="scattered-leaf top-[10%] left-[40%] w-56 md:w-72 opacity-5 -rotate-12">
        <img src="ranting.png" class="scattered-leaf bottom-[30%] left-[30%] w-72 md:w-96 opacity-5 rotate-180">
        <img src="ranting.png" class="scattered-leaf top-[5%] right-[30%] w-48 md:w-64 opacity-5 rotate-45">
        <img src="ranting.png" class="scattered-leaf bottom-[5%] left-[20%] w-60 md:w-80 opacity-5 -rotate-90">

        <button @click="mobileMenuOpen = false"
            class="absolute top-6 left-6 md:top-8 md:left-8 text-[#f5f5dc] text-3xl md:text-4xl hover:rotate-90 transition-transform z-50">
            <i class="fas fa-times"></i>
        </button>

        <nav
            class="flex flex-col gap-6 md:gap-8 relative z-10 items-start text-left font-poppins font-bold text-white text-3xl md:text-5xl uppercase tracking-wider">
            <a href="/house" class="hover:text-[#cb6843] transition-colors">House</a>
            <a href="#" class="hover:text-[#cb6843] transition-colors">Coffee & Kitchen</a>
            <a href="/login" class="hover:text-[#cb6843] transition-colors">Login</a>
            <a href="/partnership" class="hover:text-[#cb6843] transition-colors">Partnership</a>
        </nav>
    </div>

    <header class="fixed top-0 left-0 w-full z-50 nav-transition flex flex-col"
        :class="isScrolled ? 'bg-[#387a62]' : 'bg-transparent'">

        <div
            class="max-w-[1920px] mx-auto w-full px-6 md:px-12 py-3 md:py-4 flex justify-between items-center relative text-white">
            <button @click="mobileMenuOpen = true"
                class="text-xl md:text-3xl focus:outline-none font-bold font-poppins">
                <i class="fas fa-bars"></i>
            </button>

            <div class="absolute left-1/2 transform -translate-x-1/2 flex flex-col items-center">
                <div class="font-poppins font-bold text-xl md:text-3xl tracking-widest mb-0 md:mb-1">
                    TAKATO
                </div>
            </div>

            <div class="font-poppins font-bold text-[10px] md:text-xl tracking-wider text-right">
                COFFEE & <br class="md:hidden">KITCHEN
            </div>
        </div>

        <div class="w-full h-1 md:h-1.5 transition-colors duration-500"
            :class="isScrolled ? 'bg-black' : 'bg-white opacity-90'"></div>

        <div class="w-full py-2 md:py-4 hidden md:block">
            <div
                class="max-w-[1920px] mx-auto w-full px-6 md:px-12 flex justify-center gap-6 md:gap-16 font-poppins font-bold text-xs md:text-sm tracking-[0.2em] text-white">
                <a href="#happening" class="hover:text-[#cb6843] transition-colors">HAPPENING</a>
                <a href="#gallery" class="hover:text-[#cb6843] transition-colors">GALERI</a>
                <a href="#menu-contact" class="hover:text-[#cb6843] transition-colors">MENU</a>
                <a href="#menu-contact" class="hover:text-[#cb6843] transition-colors">CONTACT</a>
            </div>
        </div>

        <div class="w-full h-1 md:h-1.5 transition-colors duration-500 hidden md:block"
            :class="isScrolled ? 'bg-black' : 'bg-white'"></div>
    </header>

    <main class="snap-container" @scroll="isScrolled = ($el.scrollTop > 50)">

        <section id="home" class="snap-section bg-black group" @touchstart="swipeStart" @touchend="swipeEnd"
            @mousedown="swipeStart" @mouseup="swipeEnd">

            <template x-for="(slide, index) in slides" :key="index">
                <div class="absolute inset-0 transition-opacity duration-1000 ease-in-out"
                    :class="currentSlide === index ? 'opacity-100' : 'opacity-0'">
                    <img :src="slide" class="w-full h-full object-cover">
                </div>
            </template>
            <div class="absolute inset-0 bg-black/20 pointer-events-none"></div>

            <div class="absolute inset-0 flex items-center justify-center z-30 pointer-events-none">
                <img src="biko.png" alt="Takato Symbol" class="w-48 md:w-96 opacity-90 drop-shadow-2xl">
            </div>
        </section>

        <section id="happening" class="snap-section flex flex-col pt-16 md:pt-28">
            <div class="relative w-full h-[55%] md:h-[60%] flex flex-col justify-center bg-[#cb6843]">
                <div
                    class="px-6 pt-8 md:pt-16 pb-4 text-center text-white font-poppins max-w-4xl mx-auto overflow-y-auto">
                    <p class="text-xs md:text-xl leading-relaxed">
                        <span class="font-bold">Takato Coffee and Kitchen</span> adalah perwujudan dari pengalaman
                        kuliner yang hangat dan bersahabat. Melalui racikan rasa yang jujur dan suasana yang ramah
                        keluarga, kami menghadirkan tempat di mana tamu dapat beristirahat, berbagi cerita, atau sekadar
                        menikmati waktu bersama.
                    </p>
                    <p class="text-xs md:text-xl mt-3 md:mt-4 leading-relaxed">
                        Setiap hidangan kami bukan hanya makanan—tetapi undangan untuk merasakan kedekatan dan
                        kebahagiaan.
                    </p>
                </div>
                <div class="triple-line-separator w-full mt-2 md:mt-4"></div>
            </div>

            <div
                class="bg-[#f5f5dc] py-2 md:py-4 text-center shrink-0 border-t-2 md:border-t-4 border-b-2 md:border-b-4 border-black">
                <h2 class="font-poppins font-bold text-lg md:text-3xl text-[#387a62] tracking-widest uppercase">
                    HAPPENING
                </h2>
            </div>

            <div class="flex-grow bg-[#f5f5dc]">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-0 h-full">
                    <div class="overflow-hidden relative group"><img
                            src="https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?q=80&w=600&auto=format&fit=crop"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    </div>
                    <div class="overflow-hidden relative group"><img
                            src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?q=80&w=600&auto=format&fit=crop"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    </div>
                    <div class="overflow-hidden relative group"><img
                            src="https://images.unsplash.com/photo-1482049016688-2d3e1b311543?q=80&w=600&auto=format&fit=crop"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    </div>
                    <div class="overflow-hidden relative group"><img
                            src="https://images.unsplash.com/photo-1600891964599-f61ba0e24092?q=80&w=600&auto=format&fit=crop"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    </div>
                </div>
            </div>
        </section>

        <section id="gallery" class="snap-section flex flex-col pt-16 md:pt-28 bg-[#f5f5dc]">
            <div
                class="py-2 md:py-6 text-center shrink-0 bg-[#f5f5dc] border-t-2 md:border-t-4 border-b-2 md:border-b-4 border-black">
                <h2
                    class="font-poppins font-bold text-2xl md:text-5xl text-[#387a62] tracking-widest uppercase underline underline-offset-4 md:underline-offset-8 decoration-2 md:decoration-4 decoration-[#387a62]">
                    GALLERY
                </h2>
            </div>

            <div class="relative w-full flex-grow overflow-hidden flex items-center group">
                <div class="flex h-full w-full transition-transform duration-700 ease-in-out"
                    :style="`transform: translateX(-${gallerySlide * (100/3)}%)`">

                    <template x-for="(img, index) in galleryImages" :key="index">
                        <div class="min-w-[33.33%] h-full border-r border-white/50 relative">
                            <img :src="img"
                                class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                        </div>
                    </template>
                </div>
                <button @click="prevGallery()"
                    class="absolute left-2 md:left-4 z-20 text-white bg-[#387a62]/50 hover:bg-[#387a62] p-2 md:p-4 rounded-full">
                    <i class="fas fa-chevron-left text-lg md:text-xl"></i>
                </button>
                <button @click="nextGallery()"
                    class="absolute right-2 md:right-4 z-20 text-white bg-[#387a62]/50 hover:bg-[#387a62] p-2 md:p-4 rounded-full">
                    <i class="fas fa-chevron-right text-lg md:text-xl"></i>
                </button>
            </div>
        </section>

        <section id="menu-contact" class="snap-section flex flex-col pt-16 md:pt-28 bg-[#f5f5dc]">

            <div class="flex flex-col w-full h-full">

                <div class="flex flex-col h-1/2 w-full">
                    <div
                        class="bg-[#f5f5dc] py-2 md:py-3 text-center shrink-0 border-t-2 md:border-t-4 border-b-2 md:border-b-4 border-black">
                        <h2
                            class="font-poppins font-bold text-lg md:text-2xl text-[#387a62] tracking-widest uppercase underline mt-1 md:mt-2">
                            MENU
                        </h2>
                    </div>
                    <div class="relative w-full flex-grow flex items-center justify-center bg-[#cb6843]">
                        <div class="absolute left-1/2 top-0 bottom-0 w-1 md:w-2 bg-black -translate-x-1/2 z-20"></div>

                        <div
                            class="relative z-10 flex flex-row w-full max-w-5xl px-2 md:px-6 justify-center items-center text-white">
                            <a href="menu.pdf" target="_blank"
                                class="text-center group cursor-pointer flex-1 pr-2 md:pr-12 block mt-2">
                                <h3
                                    class="font-poppins font-bold text-2xl md:text-5xl underline decoration-2 decoration-white underline-offset-4 md:underline-offset-8 group-hover:text-[#f5f5dc] group-hover:decoration-[#f5f5dc] transition-all">
                                    FOOD
                                </h3>
                            </a>

                            <div class="w-2 md:w-8"></div>

                            <a href="menu.pdf" target="_blank"
                                class="text-center group cursor-pointer flex-1 pl-2 md:pl-12 block mt-2">
                                <h3
                                    class="font-poppins font-bold text-2xl md:text-5xl underline decoration-2 decoration-white underline-offset-4 md:underline-offset-8 group-hover:text-[#f5f5dc] group-hover:decoration-[#f5f5dc] transition-all">
                                    DRINKS
                                </h3>
                            </a>
                        </div>

                        <div
                            class="absolute bottom-2 md:bottom-4 left-0 w-full flex flex-col gap-1 items-center opacity-50">
                            <div class="w-[95%] h-[1px] md:h-[2px] bg-white"></div>
                            <div class="w-[95%] h-[1px] md:h-[2px] bg-white"></div>
                            <div class="w-[95%] h-[1px] md:h-[2px] bg-white"></div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col h-1/2 w-full">
                    <div
                        class="bg-[#f5f5dc] py-2 md:py-3 text-center shrink-0 border-t-2 md:border-t-4 border-b-2 md:border-b-4 border-black">
                        <h2
                            class="font-poppins font-bold text-lg md:text-2xl text-[#387a62] tracking-widest uppercase underline mt-1 md:mt-2">
                            CONTACT
                        </h2>
                    </div>

                    <div class="flex flex-row w-full flex-grow overflow-hidden">
                        <div class="w-1/2 h-full relative border-r-2 md:border-r-4 border-black">
                            <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?q=80&w=2694&auto=format&fit=crop"
                                class="w-full h-full object-cover">
                        </div>

                        <div
                            class="w-1/2 h-full bg-[#cb6843] flex flex-col justify-center px-4 md:px-12 py-2 md:py-4 text-black font-poppins overflow-y-auto">
                            <h3 class="font-bold text-base md:text-2xl mb-1 md:mb-4 leading-tight">Takato Coffee and
                                Kitchen</h3>
                            <div class="text-xs md:text-lg space-y-0.5 md:space-y-1 leading-relaxed font-medium">
                                <p>Jalan Babakan Palasari, No. 1</p>
                                <p>Kab. Bogor</p>
                                <p>16740</p>
                                <p class="mt-2 md:mt-4 font-bold text-xs md:text-lg">(+62) 811 3771 988</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <footer class="snap-section footer-section bg-[#1a120b] text-white py-8 md:py-16">
            <div
                class="max-w-7xl w-full mx-auto px-6 md:px-12 grid grid-cols-1 md:grid-cols-4 gap-8 md:gap-12 text-sm text-center md:text-left">
                <div class="col-span-1 flex flex-col items-center md:items-start">
                    <img src="biko.png" class="w-16 md:w-24 mb-4 opacity-90" onerror="this.style.display='none'">
                    <p class="font-marcellus text-[#f5f5dc]/50 text-xs">© 2025 Takato.id</p>
                </div>

                <div class="col-span-1 md:col-span-2 flex flex-col md:flex-row justify-around gap-8 md:gap-0">
                    <div>
                        <h4 class="font-cinzel font-bold text-[#f5f5dc] mb-2 md:mb-6 tracking-widest uppercase">
                            SERVICES</h4>
                        <ul class="space-y-2 font-marcellus text-[#f5f5dc]/80">
                            <li><a href="#" class="hover:text-[#dbc06e] transition-colors">Privacy Policy</a>
                            </li>
                            <li><a href="#" class="hover:text-[#dbc06e] transition-colors">Terms and
                                    Condition</a></li>
                            <li><a href="#" class="hover:text-[#dbc06e] transition-colors">FAQ</a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-span-1">
                    <h4 class="font-cinzel font-bold text-[#f5f5dc] mb-2 md:mb-6 tracking-widest uppercase">CONTACT US
                    </h4>
                    <ul class="space-y-2 font-marcellus">
                        <li>
                            <a href="https://wa.me/628113771988"
                                class="hover:text-[#dbc06e] transition-colors flex items-center justify-center md:justify-start gap-2">
                                <i class="fab fa-whatsapp"></i> +62 811 377 1988
                            </a>
                        </li>
                        <li>
                            <a href="mailto:info.takato@gmail.com"
                                class="hover:text-[#dbc06e] transition-colors flex items-center justify-center md:justify-start gap-2">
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
