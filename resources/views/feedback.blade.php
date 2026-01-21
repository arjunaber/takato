<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback - TAKATO</title>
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
                /* Desktop: Font 13px (Efek Zoom Out ~80-90% agar tampilan Desktop tetap elegan) */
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
                    Feedback & Suggestions
                </h2>
            </div>
            <div class="w-6 md:hidden"></div>
        </div>

        <div class="w-full h-0.5 md:h-1 bg-black"></div>

        <div class="w-full bg-[#f8f9f0] py-3 text-black text-center">
            <h1 class="font-hatton font-extrabold text-xs md:text-sm tracking-[0.4em] uppercase">
                Feedback & Suggestions
            </h1>
        </div>

        <div class="w-full h-0.5 md:h-1 bg-black"></div>
    </header>

    <main class="w-full px-4 md:px-6 py-12 md:py-24">
        <section id="feedback-form" class="bg-[#f8f9f0] relative overflow-hidden" x-data="{
            status: 'idle', // idle, loading, success, error
            countdown: 5,
            sendEmail(e) {
                this.status = 'loading';
                const formData = new FormData(e.target);
        
                // Ganti URL Google Script Anda di sini jika perlu
                fetch('https://script.google.com/macros/s/AKfycbz8tpAIgyUBvp_xNwfvH2icGMQAIn722gOk03HdU-UdySpKST1pSk9nBXhqFipKw2_I/exec', {
                        method: 'POST',
                        mode: 'no-cors',
                        body: formData
                    })
                    .then(() => {
                        this.status = 'success';
                        e.target.reset();
        
                        // Hitung mundur dan Redirect
                        let timer = setInterval(() => {
                            this.countdown--;
                            if (this.countdown <= 0) {
                                clearInterval(timer);
                                window.location.href = '/'; // Redirect ke halaman utama
                            }
                        }, 1000);
                    })
                    .catch(() => {
                        this.status = 'error';
                    });
            }
        }">

            <div class="w-full max-w-3xl mx-auto relative z-10 h-full">

                <div class="w-full flex flex-col items-center">
                    <h3
                        class="font-cinzel-dec font-bold text-xl md:text-3xl text-[#4e3726] mb-8 md:mb-12 text-center px-4 leading-relaxed">
                        Customer feedback helps us improve our service.
                    </h3>

                    <div x-show="status === 'success'" style="display: none;"
                        class="bg-[#4e3726] text-[#f5f5dc] p-6 md:p-8 w-full mb-6 text-center border border-[#dbc06e] shadow-lg rounded-sm transition-all duration-500 ease-in-out transform scale-100 opacity-100">
                        <p class="font-marcellus text-base md:text-lg mb-4">
                            Thank you for entrusting us with your feedback. Our team will carefully review it.
                        </p>
                        <div
                            class="font-cinzel text-xs md:text-sm uppercase tracking-wider animate-pulse text-[#dbc06e]">
                            Redirecting to home in <span x-text="countdown" class="font-bold text-lg"></span>...
                        </div>
                    </div>

                    <form x-show="status !== 'success'" @submit.prevent="sendEmail"
                        class="space-y-6 md:space-y-8 w-full px-4 md:px-0">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">
                            <div class="border-b border-[#4e3726] pb-2">
                                <input name="name" placeholder="NAME" required
                                    class="w-full bg-transparent outline-none text-[#4e3726] font-marcellus text-base placeholder:text-[#4e3726]/50 py-1">
                            </div>
                            <div class="border-b border-[#4e3726] pb-2">
                                <input name="email" type="email" placeholder="E-MAIL" required
                                    class="w-full bg-transparent outline-none text-[#4e3726] font-marcellus text-base placeholder:text-[#4e3726]/50 py-1">
                            </div>
                        </div>

                        <div class="border-b border-[#4e3726] pb-2">
                            <input name="subject" value="Feedback & Suggestions" readonly
                                class="w-full bg-transparent outline-none text-[#4e3726] font-marcellus text-base opacity-60 cursor-not-allowed select-none py-1">
                        </div>

                        <div class="border-b border-[#4e3726] pb-2">
                            <textarea name="message" placeholder="MESSAGE" required rows="4"
                                class="w-full bg-transparent outline-none text-[#4e3726] font-marcellus text-base placeholder:text-[#4e3726]/50 resize-none py-1"></textarea>
                        </div>

                        <div class="flex justify-center w-full pt-6">
                            <button type="submit" :disabled="status === 'loading'"
                                class="bg-[#4e3726] text-[#f5f5dc] w-full md:w-auto px-16 py-4 font-cinzel text-sm uppercase tracking-[0.2em] hover:bg-black transition-all disabled:opacity-70 disabled:cursor-not-allowed shadow-md">
                                <span x-text="status === 'loading' ? 'SENDING...' : 'SEND FEEDBACK'"></span>
                            </button>
                        </div>

                        <p x-show="status === 'error'" class="text-red-600 text-xs mt-4 text-center font-marcellus"
                            style="display: none;">
                            Something went wrong. Please try again later.
                        </p>
                    </form>
                </div>
            </div>
        </section>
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
                    <li><a href="/terms-and-conditions"
                            class="hover:text-[#cb6843] transition-colors whitespace-nowrap">Terms and Conditions</a>
                    </li>
                    <li class="flex flex-col items-center md:items-start gap-2">
                        <a href="/feedback" class="hover:text-[#cb6843] transition-colors whitespace-nowrap">Feedback
                            & Suggestions</a>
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
