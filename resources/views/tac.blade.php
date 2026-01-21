<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms & Conditions - TAKATO</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Cinzel+Decorative:wght@400;700&family=Marcellus&family=Poppins:wght@400;600;700&family=Hatton:wght@400;700&display=swap"
        rel="stylesheet">

    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <style>
        /* --- RESPONSIVE FONT SIZE (Smart Zooming) --- */
        html {
            /* Mobile: Font normal (14px) agar mudah dibaca di HP */
            font-size: 14px;
            height: 100%;
        }

        @media (min-width: 1024px) {
            html {
                /* Desktop: Font 13px (Efek Zoom Out ~80-90% agar tampilan Desktop tetap elegan seperti sebelumnya) */
                font-size: 13px;
            }
        }

        :root {
            --takato-light: #f8f9f0;
            --takato-green-dark: #4e3726;
        }

        /* Fallback fonts */
        .font-hatton {
            font-family: 'Hatton', 'Cinzel', serif;
        }

        .font-marcellus {
            font-family: 'Marcellus', serif;
        }

        .font-cinzel {
            font-family: 'Cinzel', serif;
        }

        .font-cinzel-dec {
            font-family: 'Cinzel Decorative', cursive;
        }

        body {
            background-color: var(--takato-light);
            color: black;
            overflow-x: hidden;
            /* Mencegah scroll samping di HP */
        }
    </style>
</head>

<body class="antialiased" x-data="{
    mobileMenuOpen: false,
    lang: 'en',
    resources: {
        en: {
            menu_house: 'House',
            menu_resto: 'Coffee & Kitchen',
            menu_partner: 'Partnership',
            menu_book: 'Check Availability',
            menu_login: 'Login'
        }
    }
}">

    <div x-show="mobileMenuOpen"
        class="fixed inset-0 z-[100] bg-[#4e3726] flex flex-col justify-center items-start pl-8 md:pl-32 transition-opacity duration-500 overflow-hidden"
        x-transition:enter="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="opacity-100"
        x-transition:leave-end="opacity-0" style="display: none;">

        <button @click="mobileMenuOpen = false"
            class="absolute top-6 left-6 md:top-8 md:left-8 text-[#f5f5dc] text-3xl md:text-4xl hover:rotate-90 transition-transform z-50">
            <i class="fas fa-times"></i>
        </button>

        <nav class="flex flex-col gap-6 md:gap-10 relative z-10 items-start text-left">
            <a href="/house"
                class="font-cinzel-dec font-bold text-2xl md:text-3xl text-white hover:text-[#dbc06e] transition-colors tracking-wider"
                x-text="resources[lang].menu_house"></a>
            <a href="/restaurant"
                class="font-cinzel-dec font-bold text-2xl md:text-3xl text-white hover:text-[#dbc06e] transition-colors tracking-wider"
                x-text="resources[lang].menu_resto"></a>
            <a href="/#partnership"
                class="font-cinzel-dec font-bold text-2xl md:text-3xl text-white hover:text-[#dbc06e] transition-colors tracking-wider"
                x-text="resources[lang].menu_partner"></a>
            <a href="/booking"
                class="font-cinzel-dec font-bold text-2xl md:text-3xl text-white hover:text-[#dbc06e] transition-colors tracking-wider"
                x-text="resources[lang].menu_book"></a>
            <a href="/login"
                class="font-cinzel-dec font-bold text-xl md:text-2xl text-white mt-8 md:mt-12 hover:text-[#dbc06e] transition-colors tracking-wider"
                x-text="resources[lang].menu_login"></a>
        </nav>
    </div>

    <header class="w-full bg-[#f8f9f0] text-black">
        <div class="max-w-[1920px] mx-auto px-6 md:px-12 py-4 md:py-6 flex justify-between items-center relative">

            <button @click="mobileMenuOpen = true" class="text-xl md:text-3xl focus:outline-none z-10">
                <i class="fas fa-bars"></i>
            </button>

            <div class="absolute left-1/2 transform -translate-x-1/2">
                <a href="/"
                    class="font-hatton font-bold text-xl md:text-3xl tracking-[0.3em] text-black hover:opacity-70 transition-opacity">TAKATO</a>
            </div>

            <div class="z-10 hidden md:block">
                <h2 class="font-hatton font-extrabold text-[10px] md:text-xs tracking-[0.2em] uppercase text-black">
                    Terms and Conditions
                </h2>
            </div>
            <div class="w-6 md:hidden"></div>
        </div>

        <div class="w-full h-0.5 md:h-1 bg-black"></div>

        <div class="w-full bg-[#f8f9f0] py-3 text-black text-center">
            <h1 class="font-hatton font-extrabold text-xs md:text-sm tracking-[0.4em] uppercase">
                Terms and Conditions
            </h1>
        </div>

        <div class="w-full h-0.5 md:h-1 bg-black"></div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-12 md:py-24">

        <section class="mb-16 md:mb-20">
            <h2
                class="font-hatton font-bold text-2xl md:text-5xl mb-8 md:mb-12 border-b-2 border-black pb-4 uppercase leading-tight">
                Terms & Condition
            </h2>

            <div class="mb-10 md:mb-16">
                <div class="font-marcellus text-sm md:text-lg leading-relaxed space-y-6 text-justify">
                    <p>Dengan melakukan reservasi dan/atau menggunakan layanan Takato House, tamu dianggap telah
                        menyetujui syarat dan ketentuan yang berlaku.</p>
                    <p>Reservasi dinyatakan sah setelah pembayaran diterima. Waktu check-in dan check-out mengikuti
                        ketentuan Takato House. Tamu wajib menjaga fasilitas, mematuhi aturan kapasitas, serta
                        menghormati kenyamanan lingkungan sekitar.</p>
                    <p>Segala kerusakan, pelanggaran, atau pembatalan mengikuti kebijakan yang ditetapkan. Takato House
                        tidak bertanggung jawab atas kehilangan barang pribadi. Ketentuan dapat berubah sewaktu-waktu
                        tanpa pemberitahuan sebelumnya.</p>
                </div>
            </div>

            <div class="pt-8 md:pt-12 border-t border-black/20">
                <div class="font-marcellus text-sm md:text-lg leading-relaxed space-y-6 text-justify">
                    <p>By making a reservation and/or using Takato House services, guests agree to these Terms &
                        Conditions.</p>
                    <p>Reservations are confirmed upon successful payment. Check-in and check-out times follow Takato
                        House policies. Guests are responsible for maintaining the property, complying with capacity
                        limits, and respecting the surrounding environment.</p>
                    <p>Any damages, violations, or cancellations are subject to applicable policies. Takato House is not
                        responsible for loss of personal belongings. Terms may be updated at any time without prior
                        notice.</p>
                </div>
            </div>
        </section>

        <div class="text-center pt-8 md:pt-12">
            <a href="/"
                class="font-hatton font-bold uppercase tracking-widest text-xs md:text-sm hover:text-[--takato-green-dark] transition-colors border-b border-black pb-1">
                Back to Home
            </a>
        </div>
    </main>

    <footer class="bg-[#1a120b] text-white py-12 md:py-20 border-t-4 border-black">
        <div
            class="max-w-[1920px] w-full mx-auto px-6 md:px-12 grid grid-cols-1 md:grid-cols-2 gap-10 md:gap-12 text-sm text-center md:text-left">

            <div>
                <h4 class="font-cinzel font-bold text-[#f5f5dc] mb-4 md:mb-6 tracking-widest uppercase">SERVICES</h4>
                <ul
                    class="flex flex-col md:flex-row gap-4 md:gap-8 font-marcellus text-[#f5f5dc]/80 items-center md:items-start justify-center md:justify-start">
                    <li><a href="/privacy-and-policy"
                            class="hover:text-[#cb6843] transition-colors whitespace-nowrap">Privacy Policy</a></li>
                    <li>
                        <a href="/terms-and-conditions"
                            class="hover:text-[#cb6843] transition-colors whitespace-nowrap">
                            Terms and Conditions
                        </a>
                    </li>
                    <li class="flex flex-col items-center md:items-start gap-2">
                        <a href="/feedback" class="hover:text-[#cb6843] transition-colors">Feedback & Suggestions</a>
                    </li>
                </ul>
                <p class="font-marcellus text-[#f5f5dc]/40 text-xs mt-8 md:mt-12">© 2025 Takato House. All Rights
                    Reserved.</p>
            </div>

            <div>
                <h4 class="font-cinzel font-bold text-[#f5f5dc] mb-4 md:mb-6 tracking-widest uppercase">CONTACT US</h4>
                <ul
                    class="flex flex-col md:flex-row gap-4 md:gap-10 font-marcellus items-center md:items-start justify-center md:justify-start">
                    <li><a href="https://wa.me/628131214035" target="_blank"
                            class="font-bold flex items-center gap-2 justify-center md:justify-start hover:text-[#dbc06e] transition-colors"><i
                                class="fab fa-whatsapp"></i> +62 813-1214-035</a></li>
                    <li><a href="mailto:info.takato@gmail.com"
                            class="font-bold flex items-center gap-2 justify-center md:justify-start hover:text-[#dbc06e] transition-colors"><i
                                class="fas fa-envelope"></i> info.takato@gmail.com</a></li>
                </ul>
            </div>
        </div>
    </footer>

</body>

</html>
