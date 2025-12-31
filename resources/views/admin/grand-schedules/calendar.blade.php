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
        href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Marcellus&family=Libre+Baskerville:wght@700&display=swap"
        rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">

    <style>
        :root {
            /* --- TAKATO COLOR PALETTE --- */
            --takato-brown: #4e3726;
            --takato-beige: #f5f5dc;
            --takato-light: #f8f9f0;
            --takato-gold: #dbc06e;

            /* Status Colors */
            --cal-available: #4e3726;
            /* Coklat Tua */
            --cal-booked: #9CA3AF;
            /* Abu-abu */
            --cal-event: #EAB308;
            /* Emas/Kuning */

            /* Selection Colors */
            --hover-bg: rgba(78, 55, 38, 0.2);
            --selected-bg: #4e3726;
            --selected-text: #fff;
        }

        body {
            font-family: 'Marcellus', serif;
            background-color: var(--takato-beige);
            color: var(--takato-brown);
            overflow-x: hidden;
        }

        /* --- OVERRIDE BOOTSTRAP BLUE --- */
        .btn-primary {
            background-color: var(--takato-brown);
            border-color: var(--takato-brown);
            color: var(--takato-beige);
            border-radius: 0;
            font-family: 'Cinzel', serif;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-primary:hover,
        .btn-primary:active,
        .btn-primary:focus {
            background-color: var(--takato-gold) !important;
            border-color: var(--takato-gold) !important;
            color: var(--takato-brown) !important;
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

        .form-control,
        .form-select {
            border-radius: 0;
            border: 1px solid rgba(78, 55, 38, 0.3);
            background-color: #fff;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--takato-gold);
            box-shadow: 0 0 0 0.2rem rgba(219, 192, 110, 0.25);
        }

        /* --- FULLCALENDAR CUSTOMIZATION --- */
        #calendar {
            background: white;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(78, 55, 38, 0.05);
        }

        .fc-toolbar-title {
            font-family: 'Cinzel', serif !important;
            font-weight: 700;
            color: var(--takato-brown);
            text-transform: uppercase;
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

        /* Hari & Angka */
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

        /* HILANGKAN WARNA BIRU SAAT HARI INI */
        .fc-day-today {
            background-color: rgba(219, 192, 110, 0.15) !important;
            /* Gold tipis */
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

        /* --- INTERACTIVE SELECTION STYLES --- */
        /* Efek saat tanggal diklik (Check-in/Checkout) */
        .takato-selected-day {
            background-color: var(--selected-bg) !important;
        }

        .takato-selected-day .fc-daygrid-day-number {
            color: var(--selected-text) !important;
        }

        /* Efek Hover (Range) */
        .takato-hover-range {
            background-color: var(--hover-bg) !important;
        }

        /* Layout & Sidebar */
        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            height: 70px;
            z-index: 1000;
            position: fixed;
            top: 0;
            width: 100%;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            background: white;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 80px;
            z-index: 900;
            border-right: 1px solid rgba(0, 0, 0, 0.05);
            transition: 0.3s;
        }

        .main-content {
            margin-left: 260px;
            padding: 100px 30px 50px;
            transition: 0.3s;
        }

        .sidebar-link {
            display: block;
            padding: 15px 25px;
            color: var(--takato-brown);
            text-decoration: none;
            font-family: 'Cinzel', serif;
            font-weight: 600;
            transition: 0.2s;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: var(--takato-beige);
            border-right: 4px solid var(--takato-brown);
        }

        .sidebar-icon {
            width: 25px;
            text-align: center;
            margin-right: 10px;
        }

        /* Modal Custom */
        .modal-header {
            background: var(--takato-brown);
            color: white;
        }

        .modal-content {
            border-radius: 0;
            border: none;
        }

        .btn-close-white {
            filter: invert(1);
        }
    </style>
</head>

<body>

    <nav class="navbar px-4">
        <div class="d-flex align-items-center">
            <h4 class="m-0 fw-bold" style="font-family: 'Libre Baskerville'; letter-spacing: 2px;">TAKATO ADMIN</h4>
        </div>
        <div class="ms-auto">
            <a href="#" onclick="document.getElementById('logout-form').submit()"
                class="text-decoration-none fw-bold" style="color: var(--takato-brown);">LOGOUT</a>
        </div>
    </nav>

    <div class="sidebar">
        <a href="{{ route('admin.grand-schedules.dashboard') }}" class="sidebar-link"><i
                class="fas fa-chart-line sidebar-icon"></i> Dashboard</a>
        <a href="{{ route('admin.grand-schedules.index') }}" class="sidebar-link"><i
                class="fas fa-list sidebar-icon"></i> List View</a>
        <a href="#" class="sidebar-link active"><i class="fas fa-calendar-alt sidebar-icon"></i> Calendar View</a>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="font-cinzel fw-bold">Calendar Manager</h2>
                <p class="text-muted small mb-0">Klik tanggal Check-in, lalu klik tanggal Check-out untuk update massal.
                </p>
            </div>

            <div class="d-flex gap-3 bg-white p-2 border">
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
        // --- VARIABLES & CONFIG ---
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

            while (current < hoverDate) { // Eksklusif tanggal hover (hover date warnanya beda nanti pas diklik)
                highlightDate(formatDateISO(current), 'takato-hover-range');
                current.setDate(current.getDate() + 1);
            }

            // Tambahkan visual ke tanggal yang sedang di-hover juga (biar user tau itu end date)
            highlightDate(formatDateISO(hoverDate), 'takato-hover-range');
        }

        function finalizeSelection(start, end) {
            datesToSave = [];
            let current = new Date(start);

            // LOGIC PENTING: Tanggal Checkout TIDAK masuk database booking (karena available siang harinya)
            // Loop: Start <= Date < End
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
            selectionStep = 0; // Reset step agar siap seleksi baru setelah modal tutup
        }

        // --- HELPER FUNCTIONS ---

        function formatDateISO(date) {
            // YYYY-MM-DD format manually to avoid timezone issues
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
            // Default Values
            $('#bulkStatusModal').val('booked').trigger('change');
            $('#bulkPrice').val(''); // Kosongkan biar admin isi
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

        // Toggle field email/phone jika status = Booked
        $('#bulkStatusModal').change(function() {
            if ($(this).val() === 'booked') {
                $('#bookedInfoFields').slideDown();
            } else {
                $('#bookedInfoFields').slideUp();
            }
        });

        // Submit AJAX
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
                    dates: datesToSave, // Array tanggal malam saja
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
                        calendar.refetchEvents(); // Refresh data kalender
                        // Optional: alert('Data saved!');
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
</body>

</html>
