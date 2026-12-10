<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Overview | Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Cinzel+Decorative:wght@400;700;900&family=Libre+Baskerville:wght@400;700&family=Marcellus&display=swap"
        rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            /* --- BRAND COLORS (Takato) --- */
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
        .card-title {
            font-family: 'Cinzel', serif;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* --- Sidebar Styles (SAMA PERSIS DENGAN CALENDAR) --- */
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

        /* --- Dashboard Specific Styles --- */
        .stat-card {
            background: #fff;
            border: 1px solid rgba(78, 55, 38, 0.1);
            border-radius: 2px;
            padding: 25px;
            box-shadow: var(--box-shadow);
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            border-color: var(--takato-gold);
            box-shadow: 0 8px 25px rgba(78, 55, 38, 0.15);
        }

        .stat-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, var(--takato-brown), var(--takato-gold));
            opacity: 0;
            transition: opacity 0.3s;
        }

        .stat-card:hover::after {
            opacity: 1;
        }

        .stat-icon {
            font-size: 2.5rem;
            color: var(--takato-brown-light);
            opacity: 0.5;
            transition: all 0.3s;
        }

        .stat-card:hover .stat-icon {
            color: var(--takato-gold);
            opacity: 1;
            transform: scale(1.1);
        }

        .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--takato-brown);
            font-family: 'Cinzel', serif;
            margin-bottom: 5px;
        }

        .stat-label {
            color: var(--takato-gold-dark);
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .chart-container {
            background: #fff;
            padding: 25px;
            border: 1px solid rgba(78, 55, 38, 0.1);
            box-shadow: var(--box-shadow);
            margin-bottom: 20px;
            border-radius: 2px;
        }

        /* Table Custom */
        .table-custom {
            width: 100%;
            margin-bottom: 0;
        }

        .table-custom thead th {
            background-color: var(--takato-light);
            color: var(--takato-brown);
            border-bottom: 2px solid var(--takato-gold);
            font-family: 'Cinzel', serif;
            font-size: 0.8rem;
            padding: 12px;
            font-weight: 700;
        }

        .table-custom tbody td {
            padding: 12px;
            vertical-align: middle;
            border-bottom: 1px solid rgba(78, 55, 38, 0.1);
            font-family: 'Marcellus', serif;
            color: var(--takato-brown);
        }

        .table-hover tbody tr:hover {
            background-color: rgba(219, 192, 110, 0.1);
        }

        /* Inputs & Buttons */
        .form-select,
        .btn {
            border-radius: 0;
            font-family: 'Marcellus', serif;
            border-color: #cbbcb3;
        }

        .form-select:focus {
            border-color: var(--takato-gold);
            box-shadow: 0 0 0 0.1rem rgba(219, 192, 110, 0.25);
        }

        .btn-primary {
            background-color: var(--takato-brown);
            border-color: var(--takato-brown);
            color: var(--takato-beige);
            font-family: 'Cinzel', serif;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-primary:hover {
            background-color: var(--takato-gold);
            border-color: var(--takato-gold);
            color: var(--takato-brown);
        }

        .badge {
            font-family: 'Cinzel', serif;
            font-weight: 600;
            border-radius: 0;
            letter-spacing: 0.05em;
            padding: 0.5em 0.75em;
        }

        .bg-secondary {
            background-color: #cbbcb3 !important;
            color: #4e3726;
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
                <a href="{{ route('admin.grand-schedules.dashboard') }}" class="sidebar-link active">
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
                <a href="{{ route('admin.grand-schedules.calendar') }}" class="sidebar-link">
                    <span class="sidebar-icon"><i class="fas fa-calendar"></i></span>
                    <span class="sidebar-text">Calendar View</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="main-content" id="mainContent">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                <div>
                    <h1 class="h3 mb-1 fw-bold" style="color: var(--takato-brown);">Dashboard Overview</h1>
                    <p class="text-muted small mb-0 font-marcellus">Monitor revenue and booking performance.</p>
                </div>

                <form action="{{ route('admin.grand-schedules.dashboard') }}" method="GET"
                    class="d-flex gap-2 bg-white p-2 border shadow-sm">
                    <select name="month" class="form-select form-select-sm" style="width: 140px;">
                        <option value="">All Months</option>
                        @foreach (range(1, 12) as $m)
                            <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                            </option>
                        @endforeach
                    </select>
                    <select name="year" class="form-select form-select-sm" style="width: 100px;">
                        @for ($i = 2024; $i <= 2030; $i++)
                            <option value="{{ $i }}" {{ $year == $i ? 'selected' : '' }}>{{ $i }}
                            </option>
                        @endfor
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                </form>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="stat-card">
                        <div>
                            <div class="stat-label">
                                {{ $month ? 'Revenue (' . \Carbon\Carbon::create()->month($month)->format('M') . ')' : 'Total Revenue (' . $year . ')' }}
                            </div>
                            <div class="stat-value">Rp {{ number_format($totalRevenue / 1000000, 1) }}M</div>
                            <small class="text-muted font-marcellus">IDR
                                {{ number_format($totalRevenue, 0, ',', '.') }}</small>
                        </div>
                        <i class="fas fa-coins stat-icon"></i>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="stat-card">
                        <div>
                            <div class="stat-label">Confirmed Bookings</div>
                            <div class="stat-value">{{ $totalBookings }}</div>
                            <small class="text-muted font-marcellus">In selected period</small>
                        </div>
                        <i class="fas fa-calendar-check stat-icon"></i>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="stat-card">
                        <div>
                            <div class="stat-label">Occupancy Rate</div>
                            <div class="stat-value">
                                @php
                                    $daysInPeriod = $month ? \Carbon\Carbon::create($year, $month)->daysInMonth : 365;
                                    $rate = $daysInPeriod > 0 ? ($totalBookings / $daysInPeriod) * 100 : 0;
                                @endphp
                                {{ number_format($rate, 1) }}%
                            </div>
                            <small class="text-muted font-marcellus">Based on total days</small>
                        </div>
                        <i class="fas fa-percentage stat-icon"></i>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="stat-card">
                        <div class="w-100">
                            <div class="stat-label mb-2">Export Data</div>
                            <button type="button" class="btn btn-sm btn-primary w-100"
                                onclick="document.getElementById('exportForm').submit();">
                                <i class="fas fa-file-pdf me-1"></i> Download PDF
                            </button>
                            <form id="exportForm" action="{{ route('admin.grand-schedules.export-pdf') }}"
                                method="GET" style="display:none;">
                                <input type="hidden" name="year" value="{{ $year }}">
                                <input type="hidden" name="month" value="{{ $month }}">
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-lg-8">
                    <div class="chart-container">
                        <h5 class="card-title mb-4 fw-bold" style="color: var(--takato-brown);">
                            {{ $chartLabelText }}
                        </h5>
                        <div style="position: relative; height: 350px; width: 100%;">
                            <canvas id="revenueChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="chart-container">
                        <h5 class="card-title mb-4 fw-bold" style="color: var(--takato-brown);">Status Distribution
                        </h5>
                        <div style="position: relative; height: 350px; width: 100%;">
                            <canvas id="statusChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="chart-container">
                <h5 class="card-title mb-3 fw-bold" style="color: var(--takato-brown);">
                    Detailed Booking List
                    <span class="small text-muted font-marcellus ms-2"
                        style="font-size: 0.8rem; text-transform: none;">
                        ({{ $month ? \Carbon\Carbon::create()->month($month)->format('F') : 'All Year' }}
                        {{ $year }})
                    </span>
                </h5>
                <div class="table-responsive" style="max-height: 450px; overflow-y: auto;">
                    <table class="table table-custom table-hover align-middle">
                        <thead style="position: sticky; top: 0; z-index: 10;">
                            <tr>
                                <th>Date</th>
                                <th>Day</th>
                                <th>Booked By (Email)</th>
                                <th>Phone</th>
                                <th>Price</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($detailedBookings as $booking)
                                <tr>
                                    <td class="fw-bold">{{ $booking->date->format('d M Y') }}</td>
                                    <td>{{ $booking->date->format('l') }}</td>
                                    <td>{{ $booking->booked_email ?? '-' }}</td>
                                    <td>{{ $booking->booked_phone ?? '-' }}</td>
                                    <td class="fw-bold" style="color: var(--takato-brown);">Rp
                                        {{ number_format($booking->price, 0, ',', '.') }}</td>
                                    <td><span class="badge bg-secondary shadow-sm">Booked</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted fst-italic">
                                        <i class="fas fa-inbox fa-2x mb-2 text-secondary opacity-25"></i><br>
                                        No bookings found for this period.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        // Sidebar Toggle Logic
        $(document).ready(function() {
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

        // --- CHARTS ---
        const ctxRevenue = document.getElementById('revenueChart').getContext('2d');
        new Chart(ctxRevenue, {
            type: 'line', // Line Chart
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Revenue (Rp)',
                    data: @json($chartData),
                    backgroundColor: 'rgba(78, 55, 38, 0.1)',
                    borderColor: '#4e3726',
                    pointBackgroundColor: '#dbc06e',
                    pointBorderColor: '#4e3726',
                    pointHoverBackgroundColor: '#4e3726',
                    pointHoverBorderColor: '#dbc06e',
                    borderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#4e3726',
                        titleColor: '#dbc06e',
                        bodyFont: {
                            family: "'Marcellus', serif"
                        },
                        titleFont: {
                            family: "'Cinzel', serif"
                        },
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)',
                            drawBorder: false
                        },
                        ticks: {
                            font: {
                                family: "'Marcellus', serif",
                                size: 11
                            },
                            color: '#4e3726',
                            callback: function(value) {
                                if (value >= 1000000) return (value / 1000000) + 'M';
                                return value.toLocaleString();
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                family: "'Marcellus', serif",
                                size: 11
                            },
                            color: '#4e3726'
                        }
                    }
                }
            }
        });

        const ctxStatus = document.getElementById('statusChart').getContext('2d');
        const statusData = @json($statusDistribution);
        new Chart(ctxStatus, {
            type: 'doughnut',
            data: {
                labels: Object.keys(statusData).map(s => s.charAt(0).toUpperCase() + s.slice(1)),
                datasets: [{
                    data: Object.values(statusData),
                    backgroundColor: ['#4e3726', '#9CA3AF', '#EAB308'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            font: {
                                family: "'Cinzel', serif",
                                size: 11
                            },
                            color: '#4e3726',
                            usePointStyle: true,
                            pointStyle: 'circle',
                            padding: 20
                        }
                    },
                    tooltip: {
                        backgroundColor: '#4e3726',
                        bodyFont: {
                            family: "'Marcellus', serif"
                        }
                    }
                },
                cutout: '65%'
            }
        });
    </script>
    <script src="{{ asset('admin-mobile.js') }}" type="module"></script>
</body>

</html>
