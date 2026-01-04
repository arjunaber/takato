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
        href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Cinzel+Decorative:wght@400;700&family=Marcellus&family=Poppins:wght@400;600;700&display=swap"
        rel="stylesheet">

    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <style>
        :root {
            --takato-light: #f8f9f0;
            --takato-green-dark: #4e3726;
        }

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
            menu_login: 'Login'
        }
    }
}">

    <div x-show="mobileMenuOpen"
        class="fixed inset-0 z-[100] bg-[#4e3726] flex flex-col justify-center items-start pl-8 md:pl-32 transition-opacity duration-500 overflow-hidden"
        x-transition:enter="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="opacity-100"
        x-transition:leave-end="opacity-0" style="display: none;">

        <button @click="mobileMenuOpen = false"
            class="absolute top-8 left-8 text-[#f5f5dc] text-3xl md:text-4xl hover:rotate-90 transition-transform z-50">
            <i class="fas fa-times"></i>
        </button>

        <nav class="flex flex-col gap-8 md:gap-10 relative z-10 items-start text-left">
            <a href="/house"
                class="font-cinzel-dec font-bold text-xl md:text-3xl text-white hover:text-[#dbc06e] transition-colors tracking-wider"
                x-text="resources[lang].menu_house"></a>
            <a href="/restaurant"
                class="font-cinzel-dec font-bold text-xl md:text-3xl text-white hover:text-[#dbc06e] transition-colors tracking-wider"
                x-text="resources[lang].menu_resto"></a>
            <a href="/#partnership"
                class="font-cinzel-dec font-bold text-xl md:text-3xl text-white hover:text-[#dbc06e] transition-colors tracking-wider"
                x-text="resources[lang].menu_partner"></a>
            <a href="/login"
                class="font-cinzel-dec font-bold text-lg md:text-2xl text-white mt-8 md:mt-12 hover:text-[#dbc06e] transition-colors tracking-wider"
                x-text="resources[lang].menu_login"></a>
        </nav>
    </div>

    <header class="w-full bg-[#f8f9f0] text-black">
        <div class="max-w-[1920px] mx-auto px-6 md:px-12 py-4 flex justify-between items-center relative">
            <button @click="mobileMenuOpen = true" class="text-xl md:text-3xl focus:outline-none z-10">
                <i class="fas fa-bars"></i>
            </button>

            <div class="absolute left-1/2 transform -translate-x-1/2">
                <a href="/"
                    class="font-hatton font-bold text-xl md:text-3xl tracking-[0.3em] text-black">TAKATO</a>
            </div>

            <div class="z-10">
                <h2 class="font-hatton font-extrabold text-[10px] md:text-xs tracking-[0.2em] uppercase text-black">
                    Feedback & Suggestions
                </h2>
            </div>
        </div>

        <div class="w-full h-1 bg-black"></div>

        <div class="w-full bg-[#f8f9f0] py-3 text-black text-center">
            <h1 class="font-hatton font-extrabold text-xs md:text-sm tracking-[0.4em] uppercase">
                Feedback & Suggestions
            </h1>
        </div>

        <div class="w-full h-1 bg-black"></div>
    </header>

    <main class="w-full px-4 md:px-6 py-12 md:py-24">
        <section id="partnership" class="bg-[#f8f9f0] relative overflow-hidden" x-data="{
            status: 'idle', // idle, loading, success, error
            countdown: 5, // Ubah ke 5 detik
            sendEmail(e) {
                this.status = 'loading';
                const formData = new FormData(e.target);
        
                // Pastikan URL Google Script Anda benar di sini
                fetch('https://script.google.com/macros/s/AKfycbxLybHLFH1aNtVkd4IILuxGyid-UlziMNTg99FZjy5L56isjeOFrULL6rScIlZklxKK/exec', {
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
                                window.location.href = '/'; // Ganti dengan URL tujuan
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
                    <h3 class="font-cinzel-dec font-bold text-xl md:text-3xl text-[#4e3726] mb-8 md:mb-12 text-center">
                        Customer feedback helps us improve our service.
                    </h3>

                    <div x-show="status === 'success'" style="display: none;"
                        class="bg-[#4e3726] text-[#f5f5dc] p-6 w-full mb-6 text-center border border-[#dbc06e]">
                        <p class="font-marcellus text-lg mb-4">
                            Thank you for entrusting us with your feedback. Our team will carefully review it.
                        </p>
                        <div class="font-cinzel text-sm uppercase tracking-wider animate-pulse text-[#dbc06e]">
                            Redirecting to home in <span x-text="countdown" class="font-bold text-lg"></span>...
                        </div>
                    </div>

                    <form x-show="status !== 'success'" @submit.prevent="sendEmail"
                        class="space-y-6 md:space-y-8 w-full">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">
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
                            <input name="subject" value="Feedback & Suggestions" readonly
                                class="w-full bg-transparent outline-none text-[#4e3726] font-marcellus text-base opacity-60 cursor-not-allowed select-none">
                        </div>

                        <div class="border-b border-[#4e3726] pb-2">
                            <textarea name="message" placeholder="MESSAGE" required rows="4"
                                class="w-full bg-transparent outline-none text-[#4e3726] font-marcellus text-base placeholder:text-[#4e3726]/50 resize-none"></textarea>
                        </div>

                        <div class="flex justify-center w-full pt-4">
                            <button type="submit" :disabled="status === 'loading'"
                                class="bg-[#4e3726] text-[#f5f5dc] w-full md:w-auto px-16 py-4 font-cinzel text-sm uppercase tracking-[0.2em] hover:bg-black transition-all">
                                <span x-text="status === 'loading' ? 'SENDING...' : 'SEND FEEDBACK'"></span>
                            </button>
                        </div>

                        <p x-show="status === 'error'" class="text-red-600 text-xs mt-2 text-center"
                            style="display: none;">
                            Something went wrong. Please try again.
                        </p>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-[#1a120b] text-white py-12 md:py-20 border-t-4 border-black">
        <div
            class="max-w-[1920px] w-full mx-auto px-6 md:px-12 grid grid-cols-1 md:grid-cols-2 gap-12 text-sm text-center md:text-left">
            <div>
                <h4 class="font-cinzel font-bold text-[#f5f5dc] mb-6 tracking-widest uppercase">SERVICES</h4>
                <ul
                    class="flex flex-col md:flex-row gap-4 md:gap-8 font-marcellus text-[#f5f5dc]/80 items-center md:items-start">
                    <li><a href="/privacy-and-policy" class="hover:text-[#cb6843]">Privacy Policy</a></li>
                    <li><a href="/terms-and-conditions" class="hover:text-[#cb6843]">Terms and Conditions</a></li>

                    <li class="flex flex-col items-center md:items-start gap-2">
                        <a href="/feedback" class="hover:text-[#cb6843] font-bold">Feedback & Suggestions</a>
                        <img src="feedback.png" alt="Feedback"
                            class="w-20 h-auto opacity-80 hover:opacity-100 transition-opacity">
                    </li>
                </ul>
                <p class="font-marcellus text-[#f5f5dc]/40 text-xs mt-8">© 2025 Takato House. All Rights Reserved.</p>
            </div>
            <div>
                <h4 class="font-cinzel font-bold text-[#f5f5dc] mb-6 tracking-widest uppercase">CONTACT US</h4>
                <ul class="flex flex-col md:flex-row gap-4 md:gap-10 font-marcellus">
                    <li><a href="https://wa.me/628131214035" target="_blank"
                            class="font-bold flex items-center gap-2 justify-center md:justify-start hover:text-[#dbc06e]"><i
                                class="fab fa-whatsapp"></i> +62 813-1214-035</a></li>
                    <li><a href="mailto:info.takato@gmail.com"
                            class="font-bold flex items-center gap-2 justify-center md:justify-start hover:text-[#dbc06e]"><i
                                class="fas fa-envelope"></i> info.takato@gmail.com</a></li>
                </ul>
            </div>
        </div>
    </footer>

</body>

</html>
