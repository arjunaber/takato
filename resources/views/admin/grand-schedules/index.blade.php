<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grand Schedule Management | Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Cinzel+Decorative:wght@400;700;900&family=Libre+Baskerville:wght@400;700&family=Marcellus&display=swap"
        rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <style>
        :root {
            /* --- BRAND COLORS --- */
            --takato-brown: #4e3726;
            --takato-brown-light: #cbbcb3;
            --takato-beige: #f5f5dc;
            --takato-light: #f8f9f0;
            --takato-gold: #dbc06e;
            --takato-gold-dark: #7a6200;

            /* Bootstrap Overrides */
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
        .nav-link,
        th {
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

        /* --- Card & Forms --- */
        .card {
            background-color: #ffffff;
            border: 1px solid rgba(78, 55, 38, 0.1);
            border-radius: 2px;
            box-shadow: var(--box-shadow);
            margin-bottom: 2rem;
        }

        .card-header {
            background-color: var(--takato-light);
            border-bottom: 1px solid rgba(78, 55, 38, 0.1);
            padding: 1rem 1.25rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header h6 {
            color: var(--takato-brown);
            font-weight: 700;
            margin: 0;
            letter-spacing: 1px;
        }

        .form-label {
            font-family: 'Cinzel', serif;
            font-weight: 700;
            font-size: 0.75rem;
            color: var(--takato-gold-dark);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .form-control,
        .form-select {
            border-radius: 0;
            border: 1px solid #cbbcb3;
            font-family: 'Marcellus', serif;
            color: var(--takato-brown);
            background-color: transparent;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--takato-gold);
            box-shadow: 0 0 0 0.1rem rgba(219, 192, 110, 0.25);
            background-color: #fff;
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
        .btn-primary:active,
        .btn-primary:focus {
            background-color: var(--takato-gold) !important;
            border-color: var(--takato-gold) !important;
            color: var(--takato-brown) !important;
        }

        .btn-outline-primary {
            color: var(--takato-brown);
            border-color: var(--takato-brown);
            border-radius: 0;
        }

        .btn-outline-primary:hover {
            background-color: var(--takato-brown);
            color: var(--takato-beige);
            border-color: var(--takato-brown);
        }

        /* --- Table Styling --- */
        .table thead th {
            background-color: var(--takato-light);
            color: var(--takato-brown);
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 1px;
            border-bottom: 2px solid var(--takato-gold);
            font-family: 'Cinzel', serif;
        }

        .table td {
            font-family: 'Marcellus', serif;
            color: var(--takato-brown);
            vertical-align: middle;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(219, 192, 110, 0.1);
        }

        /* Badges */
        .badge {
            font-family: 'Cinzel', serif;
            font-weight: 600;
            padding: 0.5em 0.75em;
            border-radius: 0;
            letter-spacing: 0.05em;
        }

        .bg-success {
            background-color: #4e3726 !important;
            color: #f5f5dc;
        }

        .bg-danger {
            background-color: #9CA3AF !important;
        }

        .badge-event {
            background-color: #EAB308 !important;
            color: #4e3726;
        }

        .bg-secondary {
            background-color: #cbbcb3 !important;
            color: #4e3726;
        }

        /* Pagination */
        .pagination .page-item.active .page-link {
            background-color: var(--takato-brown);
            border-color: var(--takato-brown);
            color: var(--takato-beige);
        }

        .pagination .page-link {
            color: var(--takato-brown);
            font-family: 'Marcellus', serif;
            border-radius: 0 !important;
        }

        /* Input Group Text */
        .input-group-text {
            border-radius: 0;
            background-color: var(--takato-light);
            border: 1px solid #cbbcb3;
            color: var(--takato-brown);
            font-family: 'Cinzel', serif;
        }

        /* Additional Utilities */
        .text-gray-600 {
            color: var(--takato-brown) !important;
        }

        .text-gray-800 {
            color: var(--takato-brown) !important;
        }

        .text-primary {
            color: var(--takato-brown) !important;
        }

        .bg-light {
            background-color: var(--takato-light) !important;
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: var(--takato-light);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--takato-brown);
            border-radius: 0px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--takato-gold);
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
                            <span class="mr-2 d-none d-lg-inline small fw-bold font-cinzel">Administrator</span>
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
                                <a class="dropdown-item font-marcellus" href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400 me-2"></i> Logout
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                    style="display: none;">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="sidebar" id="sidebar">
        <ul class="sidebar-menu">
            @if (auth()->check() && auth()->user()->role === 'owner')
                <li class="sidebar-item">
                    <a href="{{ route('admin.grand-schedules.dashboard') }}" class="sidebar-link">
                        <span class="sidebar-icon"><i class="fas fa-tachometer-alt"></i></span>
                        <span class="sidebar-text">Dashboard</span>
                    </a>
                </li>
            @endif
            <li class="sidebar-item">
                <a href="{{ route('admin.grand-schedules.index') }}" class="sidebar-link active">
                    <span class="sidebar-icon"><i class="fas fa-calendar-alt"></i></span>
                    <span class="sidebar-text">Schedule Management</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a href="{{ route('admin.grand-schedules.calendar') }}" class="sidebar-link">
                    <span class="sidebar-icon"><i class="fas fa-calendar"></i></span>
                    <span class="sidebar-text">Calendar View</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="main-content" id="mainContent">
        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 fw-bold" style="color: var(--takato-brown);">Grand Schedule Management</h1>
            </div>
        </div>

        {{-- Flash Messages --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 0;">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 0;">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0">
                    <i class="fas fa-list me-1"></i> Schedules List
                </h6>
                <div class="d-flex align-items-center">
                    <div class="input-group input-group-sm me-2" style="width: 200px;">
                        <span class="input-group-text border-end-0"><i class="fas fa-search"></i></span>
                        <input type="text" id="searchInput" class="form-control border-start-0"
                            placeholder="Search...">
                    </div>

                    {{-- DROPDOWN FILTER DENGAN GROUPING --}}
                    <select id="statusFilter" class="form-select form-select-sm" style="width: 150px;">
                        <option value="">All Status</option>

                        <optgroup label="Booking Status">
                            @foreach ($statuses as $key => $value)
                                <option value="{{ $key }}">{{ $value }}</option>
                            @endforeach
                        </optgroup>

                        <optgroup label="Payment Status">
                            @foreach ($paymentStatuses as $key => $value)
                                <option value="{{ $key }}">{{ $value }}</option>
                            @endforeach
                        </optgroup>
                    </select>

                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="schedulesTable" width="100%"
                        cellspacing="0">
                        <thead>
                            <tr>
                                {{-- Helper function untuk link sorting --}}
                                @php
                                    function sortLink($label, $column, $currentSortBy, $currentSortOrder)
                                    {
                                        $newOrder =
                                            $currentSortBy == $column && $currentSortOrder == 'asc' ? 'desc' : 'asc';
                                        $icon = '';
                                        if ($currentSortBy == $column) {
                                            $icon =
                                                $currentSortOrder == 'asc'
                                                    ? '<i class="fas fa-sort-up ms-1"></i>'
                                                    : '<i class="fas fa-sort-down ms-1"></i>';
                                        } else {
                                            $icon =
                                                '<i class="fas fa-sort ms-1 text-muted small" style="opacity: 0.3"></i>';
                                        }

                                        $url = request()->fullUrlWithQuery([
                                            'sort_by' => $column,
                                            'sort_order' => $newOrder,
                                        ]);

                                        return '<a href="' .
                                            $url .
                                            '" class="text-decoration-none text-dark fw-bold d-flex align-items-center">' .
                                            $label .
                                            ' ' .
                                            $icon .
                                            '</a>';
                                    }
                                @endphp

                                <th style="width: 20%">
                                    {!! sortLink('Date Range', 'min_date', $sortBy, $sortOrder) !!}
                                </th>
                                <th>
                                    {!! sortLink('Duration', 'day_count', $sortBy, $sortOrder) !!}
                                </th>
                                <th>
                                    {!! sortLink('Total Price', 'price_total', $sortBy, $sortOrder) !!}
                                </th>

                                {{-- KOLOM 3: STATUS BOOKING --}}
                                <th>
                                    {!! sortLink('Status', 'status', $sortBy, $sortOrder) !!}
                                </th>

                                {{-- KOLOM 4: PAYMENT & PROOF --}}
                                <th>Payment & Proof</th>

                                <th>
                                    {!! sortLink('Notes / Booked By', 'notes_booked', $sortBy, $sortOrder) !!}
                                </th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($groupedSchedules->isEmpty())
                                <tr>
                                    <td colspan="7" class="text-center py-4">No schedules found.</td>
                                </tr>
                            @else
                                @foreach ($groupedSchedules as $group)
                                    @php
                                        // Setup Tanggal untuk Tampilan
                                        $startDate = \Carbon\Carbon::parse($group['min_date']);
                                        $endDate = \Carbon\Carbon::parse($group['max_date']);

                                        // Logika Tampilan Checkout:
                                        $displayEndDate = $endDate->copy();
                                        if ($group['status'] == 'booked') {
                                            $displayEndDate->addDay();
                                        }
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <span class="fw-bold text-primary">
                                                    {{ $startDate->format('d M') }} -
                                                    {{ $displayEndDate->format('d M Y') }}
                                                </span>
                                                <small class="text-muted fst-italic">
                                                    @if ($group['status'] == 'booked')
                                                        (Checkout: {{ $displayEndDate->format('D') }})
                                                    @else
                                                        {{ $startDate->format('l') }} -
                                                        {{ $endDate->format('l') }}
                                                    @endif
                                                </small>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="badge bg-light text-dark border">
                                                {{ $group['day_count'] }}
                                                Night{{ $group['day_count'] > 1 ? 's' : '' }}
                                            </span>
                                        </td>

                                        <td class="fw-bold" style="color: var(--takato-brown);">
                                            Rp {{ number_format($group['price_total']) }}
                                        </td>

                                        {{-- KOLOM 3 --}}
                                        <td>
                                            @if ($group['status'] == 'available')
                                                <span class="badge bg-success shadow-sm">Available</span>
                                            @elseif($group['status'] == 'booked')
                                                <span class="badge bg-danger shadow-sm">Booked</span>
                                            @elseif($group['status'] == 'event')
                                                <span class="badge badge-event shadow-sm">Event</span>
                                            @else
                                                <span
                                                    class="badge bg-secondary shadow-sm">{{ $group['status'] }}</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if ($group['status'] == 'booked')
                                                <div class="d-flex flex-column gap-1">
                                                    @if ($group['payment_status'] == 'paid')
                                                        <span class="badge bg-primary"
                                                            style="width: fit-content;">PAID</span>
                                                    @elseif($group['payment_status'] == 'downpay')
                                                        <span class="badge bg-warning text-dark"
                                                            style="width: fit-content;">DP / PARTIAL</span>
                                                    @else
                                                        <span class="badge bg-secondary"
                                                            style="width: fit-content;">UNPAID</span>
                                                    @endif

                                                    @if ($group['transfer_proof'])
                                                        <button type="button"
                                                            class="btn btn-sm btn-outline-dark mt-1 view-proof-btn p-0 px-2"
                                                            style="font-size: 0.75rem; border-radius: 0;"
                                                            data-bs-toggle="modal" data-bs-target="#proofModal"
                                                            data-img="{{ route('admin.grand-schedules.payment-proof', $group['ids'][0]) }}">
                                                            <i class="fas fa-image me-1"></i> View Proof
                                                        </button>
                                                    @else
                                                        <small class="text-muted fst-italic"
                                                            style="font-size: 0.7rem;">No Proof</small>
                                                    @endif
                                                </div>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if ($group['status'] == 'booked')
                                                <div class="d-flex flex-column">
                                                    @if ($group['booked_email'])
                                                        <span class="fw-bold">{{ $group['booked_email'] }}</span>
                                                    @endif
                                                    @if ($group['booked_phone'])
                                                        <small class="text-muted"><i
                                                                class="fas fa-phone me-1"></i>{{ $group['booked_phone'] }}</small>
                                                    @endif
                                                    @if ($group['notes'])
                                                        <small
                                                            class="text-muted mt-1 fst-italic">"{{ $group['notes'] }}"</small>
                                                    @endif
                                                </div>
                                            @else
                                                <span
                                                    class="text-muted fst-italic small">{{ $group['notes'] ?? '-' }}</span>
                                            @endif
                                        </td>

                                        <td>
                                            <button class="btn btn-sm btn-outline-primary edit-btn"
                                                style="border-radius: 50%; width: 32px; height: 32px; padding: 0;"
                                                data-bs-toggle="modal" data-bs-target="#editModal"
                                                data-ids="{{ json_encode($group['ids']) }}" {{-- KIRIM DATA TANGGAL RAW (Y-m-d) UNTUK INPUT DATE --}}
                                                data-start-raw="{{ $startDate->format('Y-m-d') }}"
                                                data-end-raw="{{ $displayEndDate->format('Y-m-d') }}"
                                                data-day_type="{{ $group['day_type'] }}"
                                                data-price="{{ $group['price_total'] / $group['day_count'] }}"
                                                data-status="{{ $group['status'] }}"
                                                data-notes="{{ $group['notes'] }}"
                                                data-booked_email="{{ $group['booked_email'] ?? '' }}"
                                                data-booked_phone="{{ $group['booked_phone'] ?? '' }}"
                                                {{-- DATA BARU --}}
                                                data-payment_status="{{ $group['payment_status'] ?? 'unpaid' }}"
                                                data-has_proof="{{ $group['transfer_proof'] ? 'yes' : 'no' }}"
                                                data-proof_url="{{ $group['transfer_proof'] ? route('admin.grand-schedules.payment-proof', $group['ids'][0]) : '' }}"
                                                title="Edit Schedule Range">
                                                <i class="fas fa-pen" style="font-size: 0.8rem;"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger delete-btn ms-1"
                                                style="border-radius: 50%; width: 32px; height: 32px; padding: 0;"
                                                data-bs-toggle="modal" data-bs-target="#deleteModal"
                                                data-ids="{{ json_encode($group['ids']) }}" title="Delete Schedule">
                                                <i class="fas fa-trash" style="font-size: 0.8rem;"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>

                    <div class="mt-3 d-flex justify-content-end">
                        {{ $rawSchedules->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 0;">
                <div class="modal-header text-white" style="background-color: #4e3726; border-radius: 0;">
                    <h5 class="modal-title fw-bold font-cinzel">
                        <i class="fas fa-exclamation-triangle me-1"></i> Confirm Delete
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                {{-- Form Hapus --}}
                {{-- PENTING: Ganti route di bawah sesuai route delete Anda --}}
                <form id="deleteForm" action="{{ route('admin.grand-schedules.batch-delete') }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <div class="modal-body text-center p-4" style="background-color: var(--takato-beige);">
                        {{-- Input Hidden untuk menyimpan Array ID yang akan dihapus --}}
                        <input type="hidden" name="ids" id="delete_ids">

                        <div class="mb-3 text-danger">
                            <i class="fas fa-trash-alt fa-3x"></i>
                        </div>
                        <h5 class="fw-bold mb-3" style="color: var(--takato-brown);">Are you sure?</h5>
                        <p class="text-muted mb-0 font-marcellus">
                            Do you really want to delete these records? <br>
                            This process cannot be undone.
                        </p>
                    </div>

                    <div class="modal-footer justify-content-center" style="background-color: var(--takato-light);">
                        <button type="button" class="btn btn-outline-secondary"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger text-white">Delete Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- MODAL EDIT --}}
    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius: 0;">
                <div class="modal-header text-white" style="background-color: var(--takato-brown); border-radius: 0;">
                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-edit me-1"></i> Edit Schedule Range
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                {{-- FORM UPDATE: Ditambahkan enctype agar bisa upload file --}}
                <form id="editForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="ids" id="edit_ids">

                    <div class="modal-body" style="background-color: var(--takato-beige);">

                        {{-- EDITABLE DATE RANGE --}}
                        <div class="row mb-3">
                            <div class="col-6">
                                <label for="edit_start_date" class="form-label">Check-in Date</label>
                                <input type="date" class="form-control" id="edit_start_date" name="start_date"
                                    required>
                            </div>
                            <div class="col-6">
                                <label for="edit_end_date" class="form-label">Check-out Date</label>
                                <input type="date" class="form-control" id="edit_end_date" name="end_date"
                                    required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="edit_day_type" class="form-label">Day Type</label>
                            <select class="form-select" id="edit_day_type" name="day_type" required>
                                @foreach ($dayTypes as $key => $value)
                                    <option value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit_price" class="form-label">Price (Per Night)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="edit_price" name="price"
                                    min="0" required>
                            </div>
                            <small class="text-muted fst-italic">*Price will be applied to all dates in range.</small>
                        </div>

                        <div class="mb-3">
                            <label for="edit_status" class="form-label">Status</label>
                            <select class="form-select status-select" id="edit_status" name="status" required>
                                @foreach ($statuses as $key => $value)
                                    <option value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="booking-details-fields mb-3 p-3 border"
                            style="display: none; background-color: var(--takato-light); border-color: var(--takato-gold) !important;">
                            <h6 class="fw-bold mb-2 font-cinzel" style="color: var(--takato-brown);">Booking Info</h6>
                            <div class="mb-2">
                                <label class="form-label small">Booked Email</label>
                                <input type="email" class="form-control" id="edit_booked_email"
                                    name="booked_email">
                            </div>
                            <div>
                                <label class="form-label small">Booked Phone</label>
                                <input type="text" class="form-control" id="edit_booked_phone"
                                    name="booked_phone">
                            </div>

                            <hr class="my-2" style="opacity: 0.2; border-color: var(--takato-brown);">

                            {{-- NEW FIELDS: Payment Status & Proof --}}
                            <div class="mb-2">
                                <label class="form-label small">Payment Status</label>
                                <select class="form-select form-select-sm" id="edit_payment_status"
                                    name="payment_status">
                                    @foreach ($paymentStatuses as $key => $value)
                                        <option value="{{ $key }}">{{ $value }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-2">
                                <label class="form-label small">Bukti Transfer</label>
                                <input type="file" class="form-control form-control-sm" id="edit_transfer_proof"
                                    name="transfer_proof" accept="image/*">

                                {{-- Area Preview Gambar Lama --}}
                                <div id="current_proof_container" class="mt-2" style="display: none;">
                                    <p class="mb-1" style="font-size: 0.75rem;">Current Proof:</p>
                                    <img id="current_proof_img" src="" alt="Bukti Transfer"
                                        class="img-thumbnail" style="max-height: 100px;">
                                    <div class="text-muted" style="font-size: 0.7rem;">*Upload baru untuk mengganti
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="edit_notes" class="form-label">Notes</label>
                            <input type="text" class="form-control" id="edit_notes" name="notes">
                        </div>
                    </div>

                    <div class="modal-footer justify-content-between" style="background-color: var(--takato-light);">
                        <a href="#" id="btn-print-invoice" target="_blank" class="btn btn-outline-dark"
                            style="border-radius: 0; display: none;">
                            <i class="fas fa-file-invoice me-1"></i> Cetak Invoice
                        </a>

                        <div>
                            <button type="button" class="btn btn-outline-primary"
                                data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL VIEW PROOF (Untuk melihat gambar besar) --}}
    <div class="modal fade" id="proofModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 0;">
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="modal_proof_img" src="" class="img-fluid shadow-sm border"
                        alt="Bukti Transfer">
                </div>
                <div class="modal-footer justify-content-center border-0 pt-0">
                    <a id="download_proof_link" href="" download class="btn btn-sm btn-dark"
                        style="border-radius: 0;">
                        <i class="fas fa-download me-1"></i> Download
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            // 1. Inisialisasi DataTable
            var table = $('#schedulesTable').DataTable({
                responsive: true,
                dom: '<"top">rt<"bottom"lip><"clear">',
                pageLength: 25,
                ordering: false,
                language: {
                    emptyTable: "No schedules found"
                }
            });

            // 2. Filter Status (Dropdown di atas tabel)
            $('#statusFilter').change(function() {
                var val = this.value;

                // Reset semua filter kolom dulu
                table.columns().search('');

                if (val === '') {
                    table.draw();
                    return;
                }

                // Cek jika yang dipilih adalah status pembayaran
                if (val === 'paid' || val === 'unpaid' || val === 'downpay') {

                    // Gunakan Regex agar "PAID" tidak match "UNPAID"
                    // \\b adalah batas kata (Word Boundary)
                    if (val === 'paid') {
                        // Cari "PAID" secara eksak sebagai kata (Regex ON, Smart Search OFF)
                        table.column(4).search('\\bPAID\\b', true, false).draw();
                    } else if (val === 'unpaid') {
                        // Cari "UNPAID"
                        table.column(4).search('UNPAID', true, false).draw();
                    } else if (val === 'downpay') {
                        // Cari "DP"
                        table.column(4).search('DP', true, false).draw();
                    }

                } else {
                    // Jika bukan payment, berarti Booking Status (Available, Booked, Event)
                    // Cari di Kolom Index 3 (Status)
                    table.column(3).search(val).draw();
                }
            });

            // 3. Search Input (Pencarian global)
            $('#searchInput').keyup(function() {
                table.search($(this).val()).draw();
            });

            $(document).on('click', '.delete-btn', function() {
                // 1. Ambil data IDs dari tombol yang diklik
                var ids = $(this).attr('data-ids');

                // 2. Masukkan ke dalam input hidden di form delete
                $('#delete_ids').val(ids);

                // Opsional: Jika Anda butuh mengganti action URL secara dinamis berdasarkan ID
                // $('#deleteForm').attr('action', '/admin/grand-schedules/delete/' + ids);
            });
            // ==========================================
            // LOGIKA MODAL EDIT, INVOICE & PROOF
            // ==========================================

            function toggleModalElements(status) {
                if (status === 'booked') {
                    $('#editForm').find('.booking-details-fields').slideDown();
                } else {
                    $('#editForm').find('.booking-details-fields').slideUp();
                }

                if (status === 'booked' || status === 'event') {
                    $('#btn-print-invoice').fadeIn();
                } else {
                    $('#btn-print-invoice').hide();
                }
            }

            $(document).on('change', '#edit_status', function() {
                toggleModalElements($(this).val());
            });

            // LOGIKA TOMBOL LIHAT BUKTI (VIEW PROOF)
            $(document).on('click', '.view-proof-btn', function() {
                var imgSrc = $(this).data('img');
                $('#modal_proof_img').attr('src', imgSrc);
                $('#download_proof_link').attr('href', imgSrc);
            });

            // Event listener saat tombol Edit (pensil) diklik
            $(document).on('click', '.edit-btn', function() {

                // 1. Setup URL Form
                var routeUpdate = "{{ route('admin.grand-schedules.batch-update') }}";
                $('#editForm').attr('action', routeUpdate);

                // 2. Ambil Data IDs
                var ids = $(this).attr('data-ids');
                $('#edit_ids').val(ids);

                // 3. Setup URL Invoice
                try {
                    var idArray = JSON.parse(ids);
                    if (idArray.length > 0) {
                        var firstId = idArray[0];
                        var routeInvoice = "{{ route('admin.grand-schedules.invoice', ':id') }}";
                        routeInvoice = routeInvoice.replace(':id', firstId);
                        $('#btn-print-invoice').attr('href', routeInvoice);
                    }
                } catch (e) {
                    console.error("Error parsing IDs for invoice link", e);
                }

                // 4. AMBIL DATA TANGGAL RAW (Y-m-d)
                var startRaw = $(this).attr('data-start-raw');
                var endRaw = $(this).attr('data-end-raw');

                // 5. ISI FORM DATE
                $('#edit_start_date').val(startRaw);
                $('#edit_end_date').val(endRaw);

                // 6. Ambil Data Lainnya
                var dayType = $(this).data('day_type');
                var price = $(this).attr('data-price');
                var status = $(this).attr('data-status');
                var notes = $(this).attr('data-notes');
                var email = $(this).attr('data-booked_email');
                var phone = $(this).attr('data-booked_phone');

                // DATA BARU: Payment & Proof
                var paymentStatus = $(this).attr('data-payment_status');
                var hasProof = $(this).attr('data-has_proof');
                var proofUrl = $(this).attr('data-proof_url');

                // 7. Isi form lainnya
                $('#edit_day_type').val(dayType).change();
                $('#edit_price').val(price);
                $('#edit_status').val(status);
                $('#edit_notes').val(notes);
                $('#edit_booked_email').val(email);
                $('#edit_booked_phone').val(phone);

                // 8. Isi field baru
                $('#edit_payment_status').val(paymentStatus);

                // Logic Tampilkan Gambar Lama
                if (hasProof === 'yes') {
                    $('#current_proof_container').show();
                    $('#current_proof_img').attr('src', proofUrl);
                } else {
                    $('#current_proof_container').hide();
                }

                // Reset input file agar bersih setiap kali buka modal
                $('#edit_transfer_proof').val('');

                toggleModalElements(status);
            });

            // Mobile sidebar logic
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
    </script>
    <script src="{{ asset('admin-mobile.js') }}" type="module"></script>
</body>

</html>
