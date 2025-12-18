<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- PENTING: CSRF Token untuk keamanan AJAX --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Grand Schedule Calendar | Admin</title>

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
            /* --- BRAND COLORS (Takato) --- */
            --takato-brown: #4e3726;
            --takato-brown-light: #cbbcb3;
            --takato-beige: #f5f5dc;
            --takato-light: #f8f9f0;
            --takato-gold: #dbc06e;
            --takato-gold-dark: #7a6200;

            --cal-available: #4e3726;
            /* Available uses Brown */
            --cal-booked: #9CA3AF;
            /* Booked uses Grey */
            --cal-event: #EAB308;
            /* Event uses Gold */

            /* Styling overrides */
            --bs-body-font-family: 'Marcellus', serif;
            --primary: var(--takato-brown);
            --primary-hover: var(--takato-gold);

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

        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        .navbar-brand,
        .btn,
        .nav-link {
            font-family: 'Cinzel', serif;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* --- Sidebar Styles --- */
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

        /* --- Main Content --- */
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

        /* --- Navbar --- */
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

        /* --- Toggle Button --- */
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

        /* --- Card Styles --- */
        .card {
            background-color: #ffffff;
            border: 1px solid rgba(78, 55, 38, 0.1);
            border-radius: 2px;
            box-shadow: var(--box-shadow);
            margin-bottom: 2rem;
        }

        /* --- Buttons --- */
        .btn-primary {
            background-color: var(--takato-brown);
            border-color: var(--takato-brown);
            color: var(--takato-beige);
            border-radius: 0;
            font-family: 'Cinzel', serif;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover,
        .btn-primary:active {
            background-color: var(--takato-gold) !important;
            border-color: var(--takato-gold) !important;
            color: var(--takato-brown) !important;
        }

        .btn-outline-secondary {
            border-radius: 0;
            border-color: #9CA3AF;
            color: #4B5563;
        }

        /* --- Calendar Custom Styles --- */
        #calendar {
            background-color: white;
            padding: 10px;
        }

        .fc-toolbar-title {
            color: var(--takato-brown);
            font-family: 'Cinzel', serif !important;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .fc-button-primary {
            background-color: var(--takato-brown) !important;
            border-color: var(--takato-brown) !important;
            border-radius: 0 !important;
            text-transform: uppercase;
            font-family: 'Cinzel', serif;
            letter-spacing: 0.1em;
            font-size: 0.8rem !important;
        }

        .fc-button-primary:hover,
        .fc-button-active {
            background-color: var(--takato-gold) !important;
            border-color: var(--takato-gold) !important;
            color: var(--takato-brown) !important;
        }

        .fc-col-header-cell-cushion {
            color: var(--takato-brown);
            font-weight: 700;
            text-decoration: none;
            font-family: 'Cinzel', serif;
            padding-top: 10px !important;
            padding-bottom: 10px !important;
        }

        .fc-daygrid-day-number {
            color: var(--takato-brown);
            text-decoration: none;
            font-weight: 600;
            font-family: 'Marcellus', serif;
        }

        .fc-daygrid-day.fc-day-today {
            background-color: rgba(219, 192, 110, 0.15) !important;
            /* Gold Tint */
        }

        .fc-event {
            border-radius: 0;
            font-size: 0.85em;
            border: none;
            padding: 2px 4px;
            font-family: 'Marcellus', serif;
        }

        .fc-event-available {
            background-color: var(--cal-available);
            color: white;
        }

        .fc-event-booked {
            background-color: var(--cal-booked);
            /* Grey */
            color: white;
            text-decoration: line-through;
        }

        /* Status Legend */
        .status-legend {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
            gap: 20px;
            background: white;
            padding: 15px;
            border-radius: 2px;
            box-shadow: var(--box-shadow);
            border: 1px solid rgba(78, 55, 38, 0.1);
        }

        .legend-item {
            display: flex;
            align-items: center;
            font-weight: 600;
            font-size: 0.9rem;
            font-family: 'Cinzel', serif;
            color: var(--takato-brown);
            text-transform: uppercase;
        }

        .legend-color {
            width: 15px;
            height: 15px;
            margin-right: 8px;
            border: 1px solid rgba(0, 0, 0, 0.1);
        }

        /* Bulk Actions */
        .bulk-actions {
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Style for selected dates */
        .fc-day.selected-date {
            background-color: rgba(78, 55, 38, 0.15) !important;
        }

        /* Modal */
        .modal-content {
            border-radius: 0;
            font-family: 'Marcellus', serif;
        }

        .modal-header {
            border-radius: 0;
            font-family: 'Cinzel', serif;
            background-color: var(--takato-brown);
            color: var(--takato-beige);
        }

        .modal-title {
            color: var(--takato-beige) !important;
        }

        .form-control,
        .form-select {
            border-radius: 0;
            border: 1px solid #cbbcb3;
        }

        .form-control:focus {
            border-color: var(--takato-gold);
            box-shadow: 0 0 0 0.1rem rgba(219, 192, 110, 0.25);
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--takato-brown);
            border-radius: 0px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--takato-gold);
        }
    </style>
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
                            <span class="mr-2 d-none d-lg-inline small fw-bold"
                                style="color: var(--takato-brown);">Administrator</span>
                            <i class="fas fa-user-circle fa-lg" style="color: var(--takato-brown);"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 animated--grow-in"
                            style="border-radius: 0;">
                            <li><a class="dropdown-item font-marcellus" href="#"><i
                                        class="fas fa-user fa-sm fa-fw mr-2 text-gray-400 me-2"></i> Profile</a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item font-marcellus" href="#" onclick="logout()">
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
                    <span class="sidebar-icon"><i class="fas fa-calendar-alt"></i></span>
                    <span class="sidebar-text">Schedule Management</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a href="#" class="sidebar-link active">
                    <span class="sidebar-icon"><i class="fas fa-calendar"></i></span>
                    <span class="sidebar-text">Calendar View</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="main-content" id="mainContent">
        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 fw-bold" style="color: var(--takato-brown);">Grand Schedule Calendar</h1>
                <a href="{{ route('admin.grand-schedules.index') }}"
                    class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                    <i class="fas fa-list fa-sm me-1"></i> List View
                </a>
            </div>

            <div class="status-legend">
                <div class="legend-item">
                    <div class="legend-color" style="background-color: var(--cal-available);"></div>
                    <span>Available</span>
                </div>
                <div class="legend-item">
                    <div class="legend-color" style="background-color: var(--cal-booked);"></div>
                    <span>Booked</span>
                </div>
                <div class="legend-item">
                    <div class="legend-color" style="background-color: var(--cal-event);"></div>
                    <span>Event</span>
                </div>
            </div>

            <div class="bulk-actions">
                <div class="d-flex align-items-center gap-2">
                    <button id="applyBulk" class="btn btn-primary shadow-sm">
                        <i class="fas fa-check-circle me-1"></i> Apply to Selected
                    </button>
                    <button id="clearSelection" class="btn btn-outline-secondary shadow-sm" style="display:none;">
                        <i class="fas fa-times me-1"></i> Clear Selection
                    </button>
                </div>
                <div class="text-muted small fst-italic font-marcellus">
                    <i class="fas fa-info-circle me-1"></i> Click and drag to select multiple dates
                </div>
            </div>

            <div id="selectedDatesDisplay" class="mb-3" style="display: none;">
                <div class="alert shadow-sm border-0 border-start border-4"
                    style="background-color: #e0f2f1; border-color: var(--takato-brown) !important; color: var(--takato-brown);">
                    <strong>Selected Dates:</strong> <span id="selectedDatesList"></span>
                </div>
            </div>

            <div class="card shadow mb-4">
                <div class="card-body p-4">
                    <div id="calendar"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="eventModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-calendar-day me-1"></i> Schedule Details
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body" style="background-color: var(--takato-beige);">
                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Date:</div>
                        <div class="col-8" id="modalDate"></div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Day Type:</div>
                        <div class="col-8" id="modalDayType"></div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Price:</div>
                        <div class="col-8" id="modalPrice"></div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Status:</div>
                        <div class="col-8" id="modalStatus"></div>
                    </div>
                    <div class="row">
                        <div class="col-4 fw-bold">Notes:</div>
                        <div class="col-8" id="modalNotes"></div>
                    </div>
                </div>
                <div class="modal-footer" style="background-color: var(--takato-light);">
                    <button type="button" class="btn btn-outline-secondary btn-sm"
                        data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="bulkEditModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-edit me-1"></i> Bulk Edit Schedules
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form id="bulkEditForm">
                    <div class="modal-body" style="background-color: var(--takato-beige);">
                        <div class="mb-3">
                            <label for="bulkDayType" class="form-label fw-bold"
                                style="color: var(--takato-gold-dark);">Day Type</label>

                            {{-- PERBAIKAN: Hanya 2 opsi sesuai Model --}}
                            <select class="form-select" id="bulkDayType" required>
                                <option value="weekday_weekend">Weekday & Weekend</option>
                                <option value="special_event">Special Event</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="bulkPrice" class="form-label fw-bold"
                                style="color: var(--takato-gold-dark);">Price</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="bulkPrice" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="bulkStatusModal" class="form-label fw-bold"
                                style="color: var(--takato-gold-dark);">Status</label>

                            {{-- Tambahkan Opsi Event / Blocked --}}
                            <select class="form-select" id="bulkStatusModal" required>
                                <option value="available">Available</option>
                                <option value="booked">Booked</option>
                                <option value="event">Event / Blocked</option>
                            </select>
                        </div>

                        <div id="bookedInfoFields" class="p-3 mb-3 border"
                            style="display: none; background-color: var(--takato-light); border-color: var(--takato-gold) !important;">
                            <h6 class="fw-bold mb-2 font-cinzel" style="color: var(--takato-brown);">Booking
                                Information</h6>
                            <div class="mb-2">
                                <label for="bulkBookedEmail" class="form-label small">Email</label>
                                <input type="email" class="form-control form-control-sm" id="bulkBookedEmail">
                            </div>
                            <div class="mb-0">
                                <label for="bulkBookedPhone" class="form-label small">Phone</label>
                                <input type="text" class="form-control form-control-sm" id="bulkBookedPhone">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="bulkNotes" class="form-label fw-bold"
                                style="color: var(--takato-gold-dark);">Notes</label>
                            <textarea class="form-control" id="bulkNotes" rows="2"></textarea>
                        </div>
                        <div class="alert d-flex align-items-center" role="alert"
                            style="background-color: var(--takato-light); color: var(--takato-brown); border: 1px solid var(--takato-brown);">
                            <i class="fas fa-info-circle me-2"></i>
                            <div>
                                Updating <strong id="selectedDatesCount">0</strong> selected dates.
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" style="background-color: var(--takato-light);">
                        <button type="button" class="btn btn-outline-secondary"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            var selectedDates = [];
            var isDragging = false;

            function formatDate(date) {
                const year = date.getFullYear();
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const day = String(date.getDate()).padStart(2, '0');
                return `${year}-${month}-${day}`;
            }

            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                selectable: true,
                selectMirror: true,
                timeZone: 'local',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,dayGridWeek,dayGridDay'
                },
                events: {
                    url: "{{ route('admin.grand-schedules.calendar-data') }}",
                    method: 'GET',
                    failure: function() {
                        console.error('Error loading calendar data');
                    }
                },
                select: function(info) {
                    selectedDates = [];
                    const startDate = new Date(info.start);
                    const endDate = new Date(info.end);
                    const currentDate = new Date(startDate);

                    while (currentDate < endDate) {
                        const dateStr = formatDate(currentDate);
                        selectedDates.push(dateStr);
                        currentDate.setDate(currentDate.getDate() + 1);
                    }
                    updateSelectedDates();
                },
                unselect: function(info) {
                    if (!isDragging) {
                        selectedDates = [];
                        updateSelectedDates();
                    }
                },
                eventClick: function(info) {
                    var event = info.event;
                    $('#modalDate').text(formatDate(event.start));
                    $('#modalDayType').text(event.extendedProps.day_type === 'weekday_weekend' ?
                        'Weekday & Weekend' : 'Special Event');
                    $('#modalPrice').text('Rp ' + parseInt(event.title)
                        .toLocaleString());

                    var statusBadge = '';
                    if (event.extendedProps.status === 'available') {
                        statusBadge = '<span class="badge bg-success">Available</span>';
                    } else if (event.extendedProps.status === 'booked') {
                        statusBadge = '<span class="badge bg-danger">Booked</span>';
                    } else {
                        statusBadge = '<span class="badge badge-event">Event</span>';
                    }

                    $('#modalStatus').html(statusBadge);
                    $('#modalNotes').text(event.extendedProps.notes || '-');

                    var modal = new bootstrap.Modal(document.getElementById('eventModal'));
                    modal.show();
                },
                eventClassNames: function(arg) {
                    return ['fc-event-' + arg.event.extendedProps.status];
                },
                dateClick: function(info) {
                    if (!info.jsEvent.detail || info.jsEvent.detail === 1) {
                        setTimeout(() => {
                            if (selectedDates.length <= 1) {
                                const dateStr = info.dateStr;
                                if (selectedDates.includes(dateStr)) {
                                    selectedDates = selectedDates.filter(d => d !== dateStr);
                                } else {
                                    selectedDates = [dateStr];
                                }
                                updateSelectedDates();
                            }
                        }, 10);
                    }
                }
            });

            calendar.render();

            let mouseDownTime;
            calendarEl.addEventListener('mousedown', function() {
                mouseDownTime = Date.now();
                isDragging = false;
            });
            calendarEl.addEventListener('mousemove', function() {
                if (Date.now() - mouseDownTime > 100) isDragging = true;
            });
            calendarEl.addEventListener('mouseup', function() {
                isDragging = false;
            });

            $('#applyBulk').click(function() {
                if (selectedDates.length === 0) {
                    alert('Please select at least one date.');
                    return;
                }
                // Default value setup
                $('#bulkDayType').val('weekday_weekend');
                $('#bulkPrice').val('');
                $('#bulkStatusModal').val('available').trigger('change');
                $('#bulkNotes').val('');

                $('#selectedDatesCount').text(selectedDates.length);
                var bulkEditModal = new bootstrap.Modal(document.getElementById('bulkEditModal'));
                bulkEditModal.show();
            });

            $('#bulkStatusModal').change(function() {
                if ($(this).val() === 'booked') {
                    $('#bookedInfoFields').slideDown();
                    $('#bulkBookedEmail, #bulkBookedPhone').prop('required', true);
                } else {
                    $('#bookedInfoFields').slideUp();
                    $('#bulkBookedEmail, #bulkBookedPhone').prop('required', false);
                }
            });

            // --- PERBAIKAN AJAX STORE DATA ---
            $('#bulkEditForm').submit(function(e) {
                e.preventDefault(); // Mencegah reload halaman

                var submitBtn = $(this).find('button[type="submit"]');
                var originalText = submitBtn.text();
                submitBtn.prop('disabled', true).text('Saving...');

                $.ajax({
                    url: "{{ route('admin.grand-schedules.bulk-store') }}",
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        dates: selectedDates,
                        day_type: $('#bulkDayType').val(),
                        price: $('#bulkPrice').val(),
                        status: $('#bulkStatusModal').val(),
                        notes: $('#bulkNotes').val(),
                        booked_email: $('#bulkBookedEmail').val(),
                        booked_phone: $('#bulkBookedPhone').val()
                    },
                    success: function(response) {
                        if (response.success) {
                            var modal = bootstrap.Modal.getInstance(document.getElementById(
                                'bulkEditModal'));
                            modal.hide();

                            // Reset selection
                            selectedDates = [];
                            updateSelectedDates();
                            calendar.unselect();

                            // Reload Calendar
                            calendar.refetchEvents();

                            alert('Schedules updated successfully!');
                        } else {
                            alert('Error: ' + (response.message || 'Unknown error'));
                        }
                    },
                    error: function(xhr) {
                        var msg = 'An error occurred.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg += '\n' + xhr.responseJSON.message;
                        }
                        alert(msg);
                    },
                    complete: function() {
                        submitBtn.prop('disabled', false).text(originalText);
                    }
                });
            });

            $('#clearSelection').click(function() {
                selectedDates = [];
                updateSelectedDates();
                calendar.unselect();
            });

            function updateSelectedDates() {
                $('.fc-day').removeClass('selected-date');
                selectedDates.forEach(function(dateStr) {
                    $('.fc-day[data-date="' + dateStr + '"]').addClass('selected-date');
                });

                if (selectedDates.length > 0) {
                    $('#clearSelection').show();
                    $('#selectedDatesDisplay').slideDown();
                    $('#selectedDatesList').text(selectedDates.join(', '));
                } else {
                    $('#clearSelection').hide();
                    $('#selectedDatesDisplay').slideUp();
                }
            }

            $('#sidebarToggle').click(function() {
                $('#sidebar').toggleClass('sidebar-collapsed');
                $('#mainContent').toggleClass('content-expanded');
                $(this).html($('#sidebar').hasClass('sidebar-collapsed') ?
                    '<i class="fas fa-bars"></i>' : '<i class="fas fa-times"></i>');
            });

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

        function logout() {
            // Implement logout logic or form submission here
            document.getElementById('logout-form').submit();
        }
    </script>

    {{-- Form Logout Hidden --}}
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
</body>

</html>
