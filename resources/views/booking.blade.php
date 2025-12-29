<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Booking & Availability - TAKATO</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Cinzel+Decorative:wght@400;700;900&family=Libre+Baskerville:wght@400;700&family=Marcellus&display=swap"
        rel="stylesheet">

    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <style>
        /* --- VARIABLES --- */
        :root {
            --takato-brown: #4e3726;
            --takato-brown-light: #cbbcb3;
            --takato-beige: #f5f5dc;
            --takato-light: #f8f9f0;
            --takato-gold: #dbc06e;
            --takato-gold-dark: #7a6200;

            --cal-bg: #ffffff;
            --cal-text: #4e3726;
            --cal-available: #fcfcf9;
            --cal-booked: #9CA3AF;
            /* Grey for Booked */
            --cal-event: #EAB308;
            /* Gold for Events */
            --cal-selected: #4e3726;
        }

        body {
            font-family: 'Marcellus', serif;
            background-color: var(--takato-beige);
            color: var(--takato-brown);
        }

        /* Font Classes */
        .font-cinzel {
            font-family: 'Cinzel', serif;
        }

        .font-cinzel-dec {
            font-family: 'Cinzel Decorative', cursive;
        }

        .font-libre {
            font-family: 'Libre Baskerville', serif;
        }

        .font-marcellus {
            font-family: 'Marcellus', serif;
        }

        /* --- CALENDAR CUSTOMIZATION --- */
        #booking-calendar {
            background: white;
            padding: 20px;
            border-radius: 2px;
            box-shadow: 0 4px 20px rgba(78, 55, 38, 0.1);
            font-family: 'Marcellus', serif;
            border: 1px solid rgba(78, 55, 38, 0.1);
        }

        .fc-toolbar-title {
            font-family: 'Cinzel', serif !important;
            font-weight: 700 !important;
            color: var(--takato-brown);
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .fc-button-primary {
            background-color: var(--takato-brown) !important;
            border-color: var(--takato-brown) !important;
            border-radius: 0 !important;
            text-transform: uppercase;
            font-family: 'Cinzel', serif;
            font-size: 0.8rem !important;
            letter-spacing: 0.1em;
        }

        .fc-button-primary:hover {
            background-color: var(--takato-gold) !important;
            border-color: var(--takato-gold) !important;
            color: var(--takato-brown) !important;
        }

        .fc-daygrid-day {
            transition: all 0.1s;
            cursor: pointer;
        }

        .fc-daygrid-day:hover {
            background-color: rgba(219, 192, 110, 0.2) !important;
        }

        /* Disable Cursor for Booked */
        .cursor-not-allowed {
            cursor: not-allowed !important;
            pointer-events: auto;
        }

        /* --- HOVER RANGE EFFECT --- */
        .takato-hover-range {
            background-color: rgba(78, 55, 38, 0.2) !important;
            position: relative;
        }

        .takato-hover-invalid {
            background-color: rgba(255, 0, 0, 0.1) !important;
            cursor: not-allowed;
        }

        /* Past Days */
        .fc-day-past {
            background-color: #f3f3f3 !important;
            cursor: not-allowed !important;
            opacity: 0.6;
        }

        .fc-day-past:hover {
            background-color: #f3f3f3 !important;
        }

        .fc-day-today {
            background-color: rgba(219, 192, 110, 0.15) !important;
        }

        .fc-bg-event {
            opacity: 1 !important;
        }

        /* --- TEXT WHITE ON SELECTED --- */
        .fc-daygrid-day-frame {
            position: relative;
            z-index: 1;
        }

        .fc-daygrid-day-top {
            z-index: 5 !important;
            position: relative;
        }

        .fc-daygrid-day-number {
            position: relative;
            z-index: 10 !important;
        }

        .fc-daygrid-day.takato-selected-day .fc-daygrid-day-number {
            color: #ffffff !important;
            font-weight: 700 !important;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
            opacity: 1 !important;
            visibility: visible !important;
        }

        /* Utility */
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .takato-input {
            background-color: transparent;
            border: 1px solid #4e3726;
            color: #4e3726;
            border-radius: 0;
        }

        .takato-input:focus {
            outline: none;
            border-color: #dbc06e;
            box-shadow: 0 0 0 1px #dbc06e;
        }

        .btn-takato {
            background-color: var(--takato-brown);
            color: var(--takato-beige);
            transition: all 0.3s ease;
            text-transform: uppercase;
            font-family: 'Cinzel', serif;
            letter-spacing: 0.1em;
            border-radius: 0;
        }

        .btn-takato:hover {
            background-color: var(--takato-gold);
            color: var(--takato-brown);
        }

        .btn-outline-takato {
            background-color: transparent;
            border: 1px solid var(--takato-brown);
            color: var(--takato-brown);
            transition: all 0.3s ease;
            text-transform: uppercase;
            font-family: 'Cinzel', serif;
            letter-spacing: 0.1em;
            border-radius: 0;
        }

        .btn-outline-takato:hover {
            background-color: var(--takato-brown);
            color: var(--takato-beige);
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #4e3726;
            border-radius: 4px;
        }
    </style>
</head>

<body x-data="bookingApp()" class="flex flex-col min-h-screen">

    <nav
        class="fixed top-0 left-0 w-full z-50 py-8 px-4 md:px-12 transition-all duration-500 border-b border-[#4e3726]/10 bg-[#f5f5dc]">
        <div class="flex justify-between items-center max-w-[1920px] mx-auto w-full relative">
            <button
                class="text-[#4e3726] text-xl md:text-3xl focus:outline-none hover:text-[#dbc06e] transition-colors md:hidden">
                <i class="fas fa-bars"></i>
            </button>
            <a href="/"
                class="font-libre font-bold text-2xl md:text-4xl text-[#4e3726] tracking-widest absolute left-1/2 transform -translate-x-1/2 transition-colors">
                TAKATO
            </a>
        </div>
    </nav>

    <header class="pt-40 pb-12 px-6 text-center bg-[#4e3726] text-[#f5f5dc] relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <img src="https://www.transparenttextures.com/patterns/cubes.png" class="w-full h-full object-cover">
        </div>
        <div class="relative z-10 animate-on-scroll">
            <h1 class="font-cinzel-dec text-3xl md:text-5xl font-bold mb-4 tracking-wider text-[#dbc06e]">Reserve Your
                Sanctuary</h1>
            <p class="font-marcellus text-sm md:text-lg opacity-90 max-w-2xl mx-auto leading-relaxed">
                Select Check-in date, then select Check-out date.
            </p>
        </div>
    </header>

    <main class="flex-grow max-w-7xl mx-auto px-4 md:px-6 py-16 w-full">
        <div class="grid lg:grid-cols-3 gap-12">

            <div class="lg:col-span-2">
                <div id="booking-calendar"></div>

                <div
                    class="mt-8 flex flex-wrap gap-6 text-sm justify-center md:justify-start font-marcellus uppercase tracking-wider text-[#4e3726]">
                    <div class="flex items-center gap-2">
                        <div class="w-4 h-4 border border-[#4e3726]" style="background-color: var(--cal-available);">
                        </div>
                        <span>Available</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-4 h-4" style="background-color: var(--takato-brown);"></div>
                        <span>Check-in / Out</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-4 h-4" style="background-color: var(--cal-booked);"></div>
                        <span>Booked (Unavailable)</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-4 h-4" style="background-color: var(--cal-event);"></div>
                        <span>Event / Special</span>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div
                    class="bg-white p-8 shadow-[0_4px_20px_rgba(78,55,38,0.08)] border-t-4 border-[#4e3726] sticky top-32">

                    <h3
                        class="font-cinzel text-xl font-bold mb-8 text-[#4e3726] tracking-widest border-b border-[#4e3726]/20 pb-4">
                        Reservation Details
                    </h3>

                    <div class="mb-5">
                        <label class="block text-xs font-bold uppercase text-[#7a6200] mb-2 tracking-widest">Full
                            Name</label>
                        <input type="text" x-model="guestName" placeholder="Guest Name"
                            class="w-full p-3 takato-input font-marcellus text-lg transition"
                            :class="{ 'border-red-500': totalPrice > 0 && !isGuestNameValid }">
                        <p x-show="totalPrice > 0 && !isGuestNameValid" class="text-xs text-red-600 mt-1 italic">
                            * Required (min. 3 chars)
                        </p>
                    </div>

                    <div class="mb-5">
                        <label class="block text-xs font-bold uppercase text-[#7a6200] mb-2 tracking-widest">
                            Email Address
                        </label>
                        <input type="email" x-model="guestEmail" placeholder="guest@example.com"
                            class="w-full p-3 takato-input font-marcellus text-lg transition"
                            :class="{ 'border-red-500': totalPrice > 0 && !isGuestEmailValid }">
                        <p x-show="totalPrice > 0 && !isGuestEmailValid" class="text-xs text-red-600 mt-1 italic">
                            * Valid email required
                        </p>
                    </div>

                    <div class="mb-6">
                        <label class="block text-xs font-bold uppercase text-[#7a6200] mb-2 tracking-widest">Number of
                            Guests</label>
                        <div class="flex items-center border border-[#4e3726]">
                            <button @click="if(guestCount > 1) guestCount--"
                                class="px-4 py-2 bg-[#f5f5dc] text-[#4e3726] hover:bg-[#dbc06e] transition-colors font-bold text-lg">-</button>
                            <input type="number" x-model.number="guestCount" min="1"
                                @change="if(guestCount < 1 || guestCount === '') guestCount = 1"
                                class="w-full text-center p-2 bg-transparent outline-none font-marcellus text-lg">
                            <button @click="guestCount++"
                                class="px-4 py-2 bg-[#f5f5dc] text-[#4e3726] hover:bg-[#dbc06e] transition-colors font-bold text-lg">+</button>
                        </div>
                    </div>

                    <div x-show="statusMessage" x-transition class="mb-6 p-4 border"
                        :class="statusType === 'error' ? 'bg-red-50 border-red-300 text-red-800' :
                            'bg-[#f8f9f0] border-[#dbc06e] text-[#4e3726]'">
                        <p class="text-xs font-marcellus font-bold" x-text="statusMessage"></p>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <label
                                class="block text-[10px] font-bold uppercase text-[#737373] mb-1 tracking-widest">Check-in</label>
                            <div class="text-base font-bold text-[#4e3726] p-2 bg-[#f5f5dc] border border-[#4e3726]/20"
                                :class="{ 'bg-[#dbc06e]/30': selectionStep === 1 }" x-text="startDate || '-'"></div>
                            <span x-show="selectionStep === 1" class="text-[10px] text-[#7a6200] animate-pulse">Select
                                Check-out...</span>
                        </div>
                        <div>
                            <label
                                class="block text-[10px] font-bold uppercase text-[#737373] mb-1 tracking-widest">Check-out</label>
                            <div class="text-base font-bold text-[#4e3726] p-2 bg-[#f5f5dc] border border-[#4e3726]/20"
                                x-text="endDate || '-'"></div>
                        </div>
                    </div>

                    <div x-show="isLoading" class="py-4 text-center">
                        <i class="fas fa-circle-notch fa-spin text-[#4e3726]"></i>
                        <span class="text-xs ml-2 font-marcellus text-[#737373]">Calculating price...</span>
                    </div>

                    <div x-show="priceDetails.length > 0 && !isLoading" x-transition
                        class="border-t border-[#4e3726]/20 pt-4">
                        <p class="text-[10px] font-bold uppercase text-[#737373] mb-3 tracking-widest">Price Details</p>

                        <div class="max-h-48 overflow-y-auto custom-scrollbar space-y-2 mb-4 pr-1">
                            <template x-for="detail in priceDetails" :key="detail.raw_date">
                                <div class="flex justify-between items-center text-sm p-2 bg-[#f8f9f0]">
                                    <div>
                                        <div class="font-medium text-[#4e3726]" x-text="detail.date"></div>
                                        <span class="text-[10px] uppercase tracking-wider font-bold"
                                            :class="{
                                                'text-[#7a6200]': detail.color !== 'gold' && detail
                                                    .color !== 'orange',
                                                'text-[#d97706]': detail.color === 'orange',
                                                'text-[#b45309]': detail.color === 'gold'
                                            }"
                                            x-text="detail.label"></span>
                                    </div>
                                    <div class="font-bold text-[#4e3726]" x-text="'Rp ' + detail.formatted"></div>
                                </div>
                            </template>
                        </div>

                        <div
                            class="flex justify-between text-lg font-cinzel font-bold text-[#4e3726] border-t-2 border-[#4e3726] pt-4 mt-2">
                            <span>TOTAL</span>
                            <span x-text="'Rp ' + totalPriceFormatted"></span>
                        </div>
                        <p class="text-xs text-[#737373] italic mt-1 text-right font-marcellus">Duration: <span
                                x-text="dayCount"></span> Nights</p>
                    </div>

                    <div x-show="totalPrice === 0 && !statusMessage && !isLoading"
                        class="text-center py-6 text-[#737373] text-sm italic font-marcellus bg-[#f8f9f0] border border-dashed border-[#4e3726]/30 mb-6">
                        Click Check-in date, then click Check-out date.
                    </div>

                    <div class="space-y-3 mt-8">
                        <a :href="isReservationValid ? whatsappLink : '#'" target="_blank"
                            :class="{ 'opacity-50 pointer-events-none grayscale': !isReservationValid }"
                            class="btn-takato w-full py-4 flex items-center justify-center gap-2 shadow-lg">
                            <i class="fab fa-whatsapp text-xl"></i> Book via WhatsApp
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </main>

    <footer class="bg-[#4e3726] text-[#f5f5dc] py-12 border-t-4 border-[#dbc06e]">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h4 class="font-cinzel text-2xl font-bold mb-4 tracking-widest uppercase">Takato</h4>
            <p class="font-marcellus text-[#f5f5dc]/80 text-xs">© 2025 Takato.id</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>

    <script>
        const API_URL_EVENTS = "{{ route('grand-schedules.calendar-data') }}";
        const API_URL_CALCULATE = "{{ route('grand-schedules.calculate-price') }}";
        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    </script>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('bookingApp', () => ({
                startDate: null,
                endDate: null,
                tempCheckInDate: null,
                selectionStep: 0,
                dayCount: 0,
                totalPrice: 0,
                totalPriceFormatted: '0',
                selectedDates: [],
                priceDetails: [],
                guestName: '',
                guestEmail: '',
                guestCount: 1,
                statusMessage: '',
                statusType: 'info',
                isLoading: false,

                init() {
                    this.initCalendar();
                },

                get isGuestNameValid() {
                    return this.guestName.trim().length >= 3;
                },
                get isGuestEmailValid() {
                    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.guestEmail);
                },
                get isReservationValid() {
                    return this.isGuestNameValid && this.isGuestEmailValid && this.totalPrice > 0;
                },

                formatDateLocal(date) {
                    const year = date.getFullYear();
                    const month = String(date.getMonth() + 1).padStart(2, '0');
                    const day = String(date.getDate()).padStart(2, '0');
                    return `${year}-${month}-${day}`;
                },

                get whatsappLink() {
                    if (!this.startDate) return 'https://wa.me/628131214035';

                    const nameText = this.guestName.trim() ? `\nName: ${this.guestName.trim()}` :
                        '';

                    // Tambahkan Email ke pesan WA
                    const emailText = this.guestEmail.trim() ?
                        `\nEmail: ${this.guestEmail.trim()}` : '';

                    const text =
                        `Hello Admin Takato, I would like to reserve the House:${nameText}${emailText}\nCheck-in: ${this.startDate}\nCheck-out: ${this.endDate}\nDuration: ${this.dayCount} Nights\nGuests: ${this.guestCount} People\n\nEstimated Total: Rp ${this.totalPriceFormatted}\n\nPlease confirm availability.`;

                    return `https://wa.me/628131214035?text=${encodeURIComponent(text)}`;
                },

                updateDayClasses() {
                    document.querySelectorAll('.takato-selected-day').forEach(el => el.classList.remove(
                        'takato-selected-day'));
                    if (this.startDate) {
                        const el = document.querySelector(`.fc-day[data-date="${this.startDate}"]`);
                        if (el) el.classList.add('takato-selected-day');
                    }
                    if (this.endDate) {
                        const el = document.querySelector(`.fc-day[data-date="${this.endDate}"]`);
                        if (el) el.classList.add('takato-selected-day');
                    }
                },

                // --- HOVER LOGIC ---
                handleHover(hoverDateStr) {
                    if (this.selectionStep !== 1 || !this.tempCheckInDate) return;

                    const hoverDate = new Date(hoverDateStr);
                    const checkIn = new Date(this.tempCheckInDate);

                    this.clearHoverClasses();

                    if (hoverDate <= checkIn) return;

                    let current = new Date(checkIn);
                    current.setDate(current.getDate() + 1);

                    const events = window.calendar.getEvents();

                    while (current <= hoverDate) {
                        const dateStr = this.formatDateLocal(current);
                        const cell = document.querySelector(`.fc-day[data-date="${dateStr}"]`);

                        // Check if blocked/booked
                        const isBlocked = events.some(e => {
                            if (e.extendedProps.status !== 'booked') return false;
                            const eStart = e.startStr;
                            const eEnd = e.endStr;
                            if (eEnd) {
                                return dateStr >= eStart && dateStr < eEnd;
                            } else {
                                return dateStr === eStart;
                            }
                        });

                        // Stop loop if hit booked date
                        if (isBlocked) {
                            break;
                        }

                        if (cell) {
                            cell.classList.add('takato-hover-range');
                        }

                        current.setDate(current.getDate() + 1);
                    }
                },

                clearHoverClasses() {
                    document.querySelectorAll('.takato-hover-range, .takato-hover-invalid').forEach(
                        el => {
                            el.classList.remove('takato-hover-range');
                            el.classList.remove('takato-hover-invalid');
                        });
                },

                resetSelection() {
                    this.startDate = null;
                    this.endDate = null;
                    this.tempCheckInDate = null;
                    this.selectionStep = 0;
                    this.selectedDates = [];
                    this.totalPrice = 0;
                    this.totalPriceFormatted = '0';
                    this.dayCount = 0;
                    this.priceDetails = [];
                    this.statusMessage = '';
                    this.clearHoverClasses();

                    if (window.calendar) {
                        const events = window.calendar.getEvents();
                        events.forEach(event => {
                            if (event.groupId === 'selection-group') event.remove();
                        });
                        window.calendar.render();
                        this.updateDayClasses();
                    }
                },

                showMessage(msg, type = 'info') {
                    this.statusMessage = msg;
                    this.statusType = type;
                },

                handleDateClick(dateStr, isBooked) {
                    const clickedDate = new Date(dateStr);
                    const today = new Date();
                    today.setHours(0, 0, 0, 0);

                    if (clickedDate < today) return;

                    if (isBooked) {
                        this.showMessage('Sorry, this date is already booked.', 'error');
                        return;
                    }

                    // STEP 1: Check-in
                    if (this.selectionStep === 0) {
                        this.resetSelection();
                        this.tempCheckInDate = clickedDate;
                        this.startDate = dateStr;
                        this.selectionStep = 1;
                        this.showMessage('Select Check-out date.', 'info');

                        let nextDay = new Date(clickedDate);
                        nextDay.setDate(nextDay.getDate() + 1);

                        window.calendar.addEvent({
                            groupId: 'selection-group',
                            start: dateStr,
                            end: this.formatDateLocal(nextDay),
                            display: 'background',
                            color: 'var(--takato-brown)',
                        });

                        window.calendar.render();
                        this.updateDayClasses();
                    }
                    // STEP 2: Check-out
                    else if (this.selectionStep === 1) {
                        if (clickedDate < this.tempCheckInDate) {
                            this.resetSelection();
                            this.handleDateClick(dateStr, false);
                            return;
                        }
                        if (clickedDate.getTime() === this.tempCheckInDate.getTime()) {
                            this.resetSelection();
                            this.showMessage('Selection cancelled.', 'info');
                            return;
                        }

                        // Validate Overlap
                        let currentDate = new Date(this.tempCheckInDate);
                        currentDate.setDate(currentDate.getDate() + 1);
                        let hasBooked = false;
                        const events = window.calendar.getEvents();

                        while (currentDate < clickedDate) {
                            const checkStr = this.formatDateLocal(currentDate);
                            const isBlocked = events.some(e => {
                                if (e.extendedProps.status !== 'booked') return false;
                                const eStart = e.startStr;
                                const eEnd = e.endStr;
                                if (eEnd) {
                                    return checkStr >= eStart && checkStr < eEnd;
                                } else {
                                    return checkStr === eStart;
                                }
                            });

                            if (isBlocked) {
                                hasBooked = true;
                                break;
                            }
                            currentDate.setDate(currentDate.getDate() + 1);
                        }

                        if (hasBooked) {
                            this.showMessage('The selected range includes booked dates.', 'error');
                            return;
                        }

                        this.endDate = dateStr;
                        this.selectionStep = 0;
                        this.clearHoverClasses();
                        this.statusMessage = '';
                        this.processRange(this.tempCheckInDate, clickedDate);
                    }
                },

                processRange(start, end) {
                    this.selectedDates = [];
                    let current = new Date(start);
                    while (current < end) {
                        this.selectedDates.push(this.formatDateLocal(current));
                        current.setDate(current.getDate() + 1);
                    }

                    this.fetchPriceCalculation();

                    const currentEvents = window.calendar.getEvents();
                    currentEvents.forEach(e => {
                        if (e.groupId === 'selection-group') e.remove();
                    });

                    // Visual Selection
                    let startNext = new Date(start);
                    startNext.setDate(startNext.getDate() + 1);
                    window.calendar.addEvent({
                        groupId: 'selection-group',
                        start: this.formatDateLocal(start),
                        end: this.formatDateLocal(startNext),
                        display: 'background',
                        color: 'var(--takato-brown)'
                    });

                    let endNext = new Date(end);
                    endNext.setDate(endNext.getDate() + 1);
                    window.calendar.addEvent({
                        groupId: 'selection-group',
                        start: this.formatDateLocal(end),
                        end: this.formatDateLocal(endNext),
                        display: 'background',
                        color: 'var(--takato-brown)'
                    });

                    if (startNext < end) {
                        window.calendar.addEvent({
                            groupId: 'selection-group',
                            start: this.formatDateLocal(startNext),
                            end: this.formatDateLocal(end),
                            display: 'background',
                            color: 'var(--takato-brown-light)'
                        });
                    }

                    window.calendar.render();
                    this.updateDayClasses();
                },

                async fetchPriceCalculation() {
                    this.isLoading = true;
                    try {
                        const response = await fetch(API_URL_CALCULATE, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': CSRF_TOKEN
                            },
                            body: JSON.stringify({
                                dates: this.selectedDates
                            })
                        });

                        const data = await response.json();

                        if (!response.ok) throw new Error(data.error || 'An error occurred');

                        this.totalPrice = data.total;
                        this.totalPriceFormatted = data.total_formatted;
                        this.priceDetails = data.details;
                        this.dayCount = this.selectedDates.length;

                    } catch (error) {
                        this.showMessage(error.message, 'error');
                        this.totalPrice = 0;
                    } finally {
                        this.isLoading = false;
                    }
                },

                initCalendar() {
                    var calendarEl = document.getElementById('booking-calendar');
                    window.calendar = new FullCalendar.Calendar(calendarEl, {
                        initialView: 'dayGridMonth',
                        selectable: false,
                        timeZone: 'local',
                        events: API_URL_EVENTS,
                        headerToolbar: {
                            left: 'prev',
                            center: 'title',
                            right: 'next'
                        },

                        datesSet: () => {
                            this.updateDayClasses();
                        },
                        dayCellDidMount: (arg) => {
                            arg.el.addEventListener('mouseenter', () => {
                                this.handleHover(this.formatDateLocal(arg.date));
                            });
                        },

                        dateClick: (info) => {
                            const clickedStr = info.dateStr;
                            const events = window.calendar.getEvents();
                            let isBooked = false;

                            // Check status
                            for (let e of events) {
                                if (e.extendedProps.status === 'booked') {
                                    const eStart = e.startStr;
                                    const eEnd = e.endStr;

                                    if (eEnd) {
                                        if (clickedStr >= eStart && clickedStr < eEnd) {
                                            isBooked = true;
                                            break;
                                        }
                                    } else {
                                        if (clickedStr === eStart) {
                                            isBooked = true;
                                            break;
                                        }
                                    }
                                }
                            }
                            this.handleDateClick(clickedStr, isBooked);
                        }
                    });
                    window.calendar.render();
                }
            }));
        });
    </script>
</body>

</html>
