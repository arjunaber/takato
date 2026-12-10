<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Calendar | TAKATO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Cinzel+Decorative:wght@400;700;900&family=Libre+Baskerville:wght@400;700&family=Marcellus&display=swap"
        rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">

    <style>
        :root {
            /* --- BRAND COLORS (SAMA DENGAN DASHBOARD) --- */
            --takato-brown: #4e3726;
            --takato-brown-light: #cbbcb3;
            --takato-beige: #f5f5dc;
            --takato-light: #f8f9f0;
            --takato-gold: #dbc06e;
            --takato-gold-dark: #7a6200;

            /* Calendar Specific Colors */
            --cal-available: #4e3726;
            --cal-booked: #9CA3AF;
            --cal-event: #EAB308;

            /* Selection Colors */
            --hover-bg: rgba(78, 55, 38, 0.2);
            --selected-bg: #4e3726;
            --selected-text: #fff;

            /* Bootstrap Overrides */
            --bs-body-font-family: 'Marcellus', serif;
            --primary: var(--takato-brown);
            --border-radius: 0px;
            --box-shadow: 0 4px 20px rgba(78, 55, 38, 0.08);
        }

        body {
            font-family: 'Marcellus', serif;
            background-color: var(--takato-beige);
            color: var(--takato-brown);
            overflow-x: hidden;
            font-size: 0.95rem;
        }

        /* --- GLOBAL TYPOGRAPHY --- */
        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        .navbar-brand,
        .btn,
        .nav-link,
        .fc-toolbar-title,
        .modal-title {
            font-family: 'Cinzel', serif;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* --- SIDEBAR STYLES (BARU) --- */
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #ffffff;
            position: fixed;
            top: 0;
            left: 0;
            box-shadow: var(--box-shadow);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1040;
            padding-top: 80px;
            border-right: 1px solid rgba(78, 55, 38, 0.1);
        }

        .sidebar-collapsed {
            margin-left: -250px;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0 1rem;
            margin: 0;
        }

        .sidebar-item {
            margin-bottom: 0.5rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 14px 16px;
            color: var(--takato-brown);
            text-decoration: none;
            transition: all 0.3s ease;
            border-radius: var(--border-radius);
            font-weight: 600;
            font-family: 'Cinzel', serif;
            font-size: 0.85rem;
        }

        .sidebar-link:hover {
            color: var(--takato-brown);
            background-color: var(--takato-beige);
            padding-left: 20px;
        }

        .sidebar-link.active {
            color: var(--takato-beige);
            background-color: var(--takato-brown);
            box-shadow: 0 4px 6px rgba(78, 55, 38, 0.25);
        }

        .sidebar-link.active .sidebar-icon {
            color: var(--takato-beige);
        }

        .sidebar-icon {
            margin-right: 12px;
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
            transition: color 0.2s;
        }

        /* --- MAIN CONTENT WRAPPER --- */
        .main-content {
            margin-left: 250px;
            padding: 30px;
            padding-top: 100px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            min-height: 100vh;
        }

        .content-expanded {
            margin-left: 0;
        }

        /* --- NAVBAR STYLES (BARU) --- */
        .navbar {
            height: 70px;
            background: #ffffff;
            box-shadow: var(--box-shadow);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1050;
            padding: 0 25px;
            border-bottom: 1px solid rgba(78, 55, 38, 0.1);
        }

        .navbar-brand {
            font-family: 'Libre Baskerville', serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--takato-brown);
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* --- TOGGLE BUTTON --- */
        .sidebar-toggle {
            position: fixed;
            top: 15px;
            left: 20px;
            z-index: 1100;
            background: var(--takato-brown);
            color: var(--takato-beige);
            border: 1px solid var(--takato-brown);
            border-radius: 0;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            transition: all 0.3s;
        }

        .sidebar-toggle:hover {
            background-color: var(--takato-gold);
            color: var(--takato-brown);
            border-color: var(--takato-gold);
        }

        /* --- FULLCALENDAR CUSTOMIZATION (DARI KODE LAMA) --- */
        #calendar {
            background: white;
            padding: 25px;
            border: 1px solid rgba(78, 55, 38, 0.1);
            box-shadow: var(--box-shadow);
            border-radius: 2px;
        }

        .fc-toolbar-title {
            color: var(--takato-brown);
            font-weight: 700;
        }

        .fc-button-primary {
            background-color: var(--takato-brown) !important;
            border-color: var(--takato-brown) !important;
            border-radius: 0 !important;
            text-transform: uppercase;
            font-family: 'Cinzel', serif;
        }

        .fc-button-primary:hover,
        .fc-button-active {
            background-color: var(--takato-gold) !important;
            border-color: var(--takato-gold) !important;
            color: var(--takato-brown) !important;
        }

        .fc-col-header-cell-cushion {
            color: var(--takato-brown);
            text-decoration: none;
            font-family: 'Cinzel', serif;
            font-weight: bold;
            padding: 10px 0 !important;
        }

        .fc-daygrid-day-number {
            color: var(--takato-brown);
            text-decoration: none;
            font-weight: 600;
            padding: 8px;
        }

        .fc-day-today {
            background-color: rgba(219, 192, 110, 0.15) !important;
        }

        /* Events Styling */
        .fc-event {
            border: none;
            border-radius: 0;
            padding: 2px;
            cursor: pointer;
        }

        .fc-event-available {
            background-color: var(--cal-available) !important;
        }

        .fc-event-booked {
            background-color: var(--cal-booked) !important;
            text-decoration: line-through;
        }

        .fc-event-event {
            background-color: var(--cal-event) !important;
            color: #4e3726 !important;
            font-weight: bold;
        }

        /* Interactive Selection */
        .takato-selected-day {
            background-color: var(--selected-bg) !important;
        }

        .takato-selected-day .fc-daygrid-day-number {
            color: var(--selected-text) !important;
        }

        .takato-hover-range {
            background-color: var(--hover-bg) !important;
        }

        /* --- MODAL CUSTOMIZATION --- */
        .modal-header {
            background: var(--takato-brown);
            color: white;
            border-radius: 0;
        }

        .modal-content {
            border-radius: 0;
            border: none;
            box-shadow: var(--box-shadow);
        }

        .btn-close-white {
            filter: invert(1);
        }

        /* Form Elements */
        .form-control,
        .form-select {
            border-radius: 0;
            border: 1px solid rgba(78, 55, 38, 0.3);
            font-family: 'Marcellus', serif;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--takato-gold);
            box-shadow: 0 0 0 0.2rem rgba(219, 192, 110, 0.25);
        }

        .btn-primary {
            background-color: var(--takato-brown);
            border-color: var(--takato-brown);
            border-radius: 0;
        }

        .btn-primary:hover {
            background-color: var(--takato-gold);
            border-color: var(--takato-gold);
            color: var(--takato-brown);
        }

        .btn-outline-secondary {
            border-radius: 0;
            color: var(--takato-brown);
            border-color: var(--takato-brown);
        }

        .btn-outline-secondary:hover {
            background-color: var(--takato-brown);
            color: var(--takato-beige);
        }
    </style>
    <link rel="stylesheet" href="{{ asset('admin-mobile.css') }}">
</head>

<body>

    <button class="sidebar-toggle" id="sidebarToggle">
        <i class="fas fa-bars"></i>
    </button>

    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <div class="d-flex align-items-center" style="padding-left: 50px;">
                <a class="navbar-brand" href="#">TAKATO</a>
            </div>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-gray-600" href="#" id="navbarDropdown"
                            role="button" data-bs-toggle="dropdown">
                            <span class="mr-2 d-none d-lg-inline small fw-bold font-cinzel"
                                style="color: var(--takato-brown);">Administrator</span>
                            <i class="fas fa-user-circle fa-lg" style="color: var(--takato-brown);"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 animated--grow-in"
                            style="border-radius: 0;">
                            <li><a class="dropdown-item font-marcellus" href="#"><i
                                        class="fas fa-user fa-sm fa-fw mr-2 text-gray-400 me-2"></i> Profile</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item font-marcellus" href="#"
                                    onclick="document.getElementById('logout-form').submit();">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400 me-2"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="sidebar" id="sidebar">
        <ul class="sidebar-menu">
            <li class="sidebar-item">
                <a href="{{ route('admin.grand-schedules.dashboard') }}" class="sidebar-link">
                    <span class="sidebar-icon"><i class="fas fa-tachometer-alt"></i></span>
                    <span class="sidebar-text">Dashboard</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a href="{{ route('admin.grand-schedules.index') }}" class="sidebar-link">
                    <span class="sidebar-icon"><i class="fas fa-list"></i></span>
                    <span class="sidebar-text">List View</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a href="#" class="sidebar-link active">
                    <span class="sidebar-icon"><i class="fas fa-calendar-alt"></i></span>
                    <span class="sidebar-text">Calendar View</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="main-content" id="mainContent">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                <div>
                    <h2 class="h3 mb-1 fw-bold" style="color: var(--takato-brown);">Calendar Manager</h2>
                    <p class="text-muted small mb-0 font-marcellus">Klik tanggal Check-in, lalu klik tanggal Check-out
                        untuk update massal.</p>
                </div>

                <div class="d-flex gap-3 bg-white p-2 border shadow-sm">
                    <div class="d-flex align-items-center gap-2 small">
                        <div style="width:12px;height:12px;background:var(--cal-available)"></div> Available
                    </div>
                    <div class="d-flex align-items-center gap-2 small">
                        <div style="width:12px;height:12px;background:var(--cal-booked)"></div> Booked
                    </div>
                    <div class="d-flex align-items-center gap-2 small">
                        <div style="width:12px;height:12px;background:var(--cal-event)"></div> Event
                    </div>
                </div>
            </div>

            <div id="calendar"></div>
        </div>
    </div>

    <div class="modal fade" id="bulkEditModal" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-cinzel">Update Schedule</h5>
                    <button type="button" class="btn-close btn-close-white" onclick="closeModal()"></button>
                </div>
                <form id="bulkEditForm">
                    <div class="modal-body bg-light">
                        <div class="alert alert-warning border-0 rounded-0 d-flex align-items-center py-2 mb-3"
                            style="background-color: var(--takato-beige); color: var(--takato-brown);">
                            <i class="fas fa-moon me-2"></i>
                            <div>Selected: <strong><span id="selectedNightsCount">0</span> Nights</strong></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">SET STATUS</label>
                            <select class="form-select" id="bulkStatusModal" required>
                                <option value="available">Available (Open)</option>
                                <option value="booked">Booked (Closed)</option>
                                <option value="event">Event / Blocked</option>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small text-muted">DAY TYPE</label>
                                <select class="form-select" id="bulkDayType">
                                    <option value="weekday_weekend">Normal</option>
                                    <option value="special_event">Special Event</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small text-muted">PRICE / NIGHT</label>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0 bg-white">Rp</span>
                                    <input type="number" class="form-control border-start-0 ps-0" id="bulkPrice"
                                        placeholder="0">
                                </div>
                            </div>
                        </div>

                        <div id="bookedInfoFields" style="display:none;" class="bg-white p-3 border mb-3">
                            <h6 class="font-cinzel fw-bold mb-3 border-bottom pb-2" style="font-size: 0.8rem;">GUEST
                                INFO</h6>
                            <div class="mb-2">
                                <input type="email" class="form-control form-control-sm" id="bulkBookedEmail"
                                    placeholder="Email Address">
                            </div>
                            <div class="mb-0">
                                <input type="text" class="form-control form-control-sm" id="bulkBookedPhone"
                                    placeholder="Phone Number">
                            </div>
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-bold small text-muted">NOTES</label>
                            <textarea class="form-control" id="bulkNotes" rows="2" placeholder="Optional notes..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary"
                            onclick="closeModal()">Cancel</button>
                        <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>

    <script>
        // --- LOGIKA SIDEBAR TOGGLE ---
        $(document).ready(function() {
            $('#sidebarToggle').click(function() {
                $('#sidebar').toggleClass('sidebar-collapsed');
                $('#mainContent').toggleClass('content-expanded');
                $(this).html($('#sidebar').hasClass('sidebar-collapsed') ?
                    '<i class="fas fa-bars"></i>' : '<i class="fas fa-times"></i>');
            });

            // Auto close sidebar di layar kecil
            $(document).click(function(e) {
                if ($(window).width() <= 992) {
                    if (!$(e.target).closest('#sidebar, #sidebarToggle').length &&
                        !$('#sidebar').hasClass('sidebar-collapsed')) {
                        $('#sidebar').addClass('sidebar-collapsed');
                        $('#mainContent').addClass('content-expanded');
                        $('#sidebarToggle').html('<i class="fas fa-bars"></i>');
                    }
                }
            });
        });

        // --- VARIABLES & CONFIG FULLCALENDAR ---
        let calendar;
        let selectionStep = 0; // 0 = Belum pilih, 1 = Sudah pilih Check-in
        let tempCheckInDate = null; // Object Date
        let datesToSave = []; // Array tanggal string (YYYY-MM-DD)

        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');

            calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                selectable: false, // Kita pakai custom logic click, bukan drag bawaan
                timeZone: 'local',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth'
                },

                // Load Events dari Database
                events: {
                    url: "{{ route('admin.grand-schedules.calendar-data') }}",
                    method: 'GET',
                    failure: function() {
                        alert('Gagal memuat data kalender.');
                    }
                },

                // Custom Class untuk pewarnaan event
                eventClassNames: function(arg) {
                    return ['fc-event-' + arg.event.extendedProps.status];
                },

                // HANDLER: Saat tanggal diklik
                dateClick: function(info) {
                    handleSelectionClick(info.date, info.dateStr);
                },

                // HANDLER: Saat element hari dirender (untuk pasang event hover)
                dayCellDidMount: function(arg) {
                    arg.el.addEventListener('mouseenter', () => {
                        handleHoverEffect(arg.date);
                    });
                }
            });

            calendar.render();
        });

        // --- LOGIC UTAMA: CLICK -> HOVER -> CLICK ---

        function handleSelectionClick(clickedDate, dateStr) {
            // STEP 1: Pilih Check-in
            if (selectionStep === 0) {
                clearVisuals(); // Bersihkan seleksi sebelumnya
                selectionStep = 1;
                tempCheckInDate = clickedDate;

                // Warnai tanggal Check-in
                highlightDate(dateStr, 'takato-selected-day');
            }
            // STEP 2: Pilih Check-out
            else if (selectionStep === 1) {
                // Validasi: Check-out tidak boleh sebelum/sama dengan Check-in
                if (clickedDate <= tempCheckInDate) {
                    // Reset dan anggap ini Check-in baru
                    clearVisuals();
                    selectionStep = 1;
                    tempCheckInDate = clickedDate;
                    highlightDate(dateStr, 'takato-selected-day');
                    return;
                }

                // Warnai tanggal Check-out
                highlightDate(dateStr, 'takato-selected-day');

                // PROSES FINAL
                finalizeSelection(tempCheckInDate, clickedDate);
            }
        }

        function handleHoverEffect(hoverDate) {
            // Hanya jalan jika sedang dalam proses seleksi (Step 1)
            if (selectionStep !== 1 || !tempCheckInDate) return;

            // Bersihkan hover lama
            document.querySelectorAll('.takato-hover-range').forEach(el => el.classList.remove('takato-hover-range'));

            // Jangan hover jika tanggal di belakang Check-in
            if (hoverDate <= tempCheckInDate) return;

            // Loop visual dari Check-in+1 sampai HoverDate-1
            let current = new Date(tempCheckInDate);
            current.setDate(current.getDate() + 1); // Mulai besoknya

            while (current < hoverDate) { // Eksklusif tanggal hover
                highlightDate(formatDateISO(current), 'takato-hover-range');
                current.setDate(current.getDate() + 1);
            }

            // Tambahkan visual ke tanggal yang sedang di-hover juga
            highlightDate(formatDateISO(hoverDate), 'takato-hover-range');
        }

        function finalizeSelection(start, end) {
            datesToSave = [];
            let current = new Date(start);

            // LOGIC PENTING: Tanggal Checkout TIDAK masuk database booking
            while (current < end) {
                datesToSave.push(formatDateISO(current));
                current.setDate(current.getDate() + 1);
            }

            // Validasi: Minimal 1 Malam
            if (datesToSave.length === 0) {
                alert("Durasi minimal 1 malam (Pilih tanggal check-in & check-out berbeda).");
                resetSelection();
                return;
            }

            // Tampilkan Modal
            openModal();
            selectionStep = 0; // Reset step
        }

        // --- HELPER FUNCTIONS ---

        function formatDateISO(date) {
            const offset = date.getTimezoneOffset();
            const dateLocal = new Date(date.getTime() - (offset * 60 * 1000));
            return dateLocal.toISOString().split('T')[0];
        }

        function highlightDate(dateStr, className) {
            const cell = document.querySelector(`.fc-day[data-date="${dateStr}"]`);
            if (cell) cell.classList.add(className);
        }

        function clearVisuals() {
            document.querySelectorAll('.takato-selected-day, .takato-hover-range').forEach(el => {
                el.classList.remove('takato-selected-day');
                el.classList.remove('takato-hover-range');
            });
        }

        function openModal() {
            $('#selectedNightsCount').text(datesToSave.length);
            $('#bulkStatusModal').val('booked').trigger('change');
            $('#bulkPrice').val('');
            $('#bulkNotes').val('');

            var modal = new bootstrap.Modal(document.getElementById('bulkEditModal'));
            modal.show();
        }

        function closeModal() {
            var modalEl = document.getElementById('bulkEditModal');
            var modal = bootstrap.Modal.getInstance(modalEl);
            if (modal) modal.hide();

            clearVisuals();
            datesToSave = [];
            selectionStep = 0;
            tempCheckInDate = null;
        }

        // --- FORM HANDLING ---

        $('#bulkStatusModal').change(function() {
            if ($(this).val() === 'booked') {
                $('#bookedInfoFields').slideDown();
            } else {
                $('#bookedInfoFields').slideUp();
            }
        });

        $('#bulkEditForm').submit(function(e) {
            e.preventDefault();

            const submitBtn = $(this).find('button[type="submit"]');
            const originalText = submitBtn.text();
            submitBtn.prop('disabled', true).text('Saving...');

            $.ajax({
                url: "{{ route('admin.grand-schedules.bulk-store') }}",
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    dates: datesToSave,
                    price: $('#bulkPrice').val(),
                    status: $('#bulkStatusModal').val(),
                    day_type: $('#bulkDayType').val(),
                    notes: $('#bulkNotes').val(),
                    booked_email: $('#bulkBookedEmail').val(),
                    booked_phone: $('#bulkBookedPhone').val()
                },
                success: function(response) {
                    if (response.success) {
                        closeModal();
                        calendar.refetchEvents();
                    } else {
                        alert('Error: ' + response.message);
                    }
                },
                error: function(xhr) {
                    alert('Terjadi kesalahan server.');
                    console.error(xhr);
                },
                complete: function() {
                    submitBtn.prop('disabled', false).text(originalText);
                }
            });
        });
    </script>
    <script src="{{ asset('admin-mobile.js') }}" type="module"></script>
</body>

</html>
