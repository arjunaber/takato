<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $invoiceNumber ?? '2025/TKT/038' }} | TAKATO</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Cinzel+Decorative:wght@400;700&family=Marcellus&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>

    <style>
        :root {
            --takato-light: #f8f9f0;
            --takato-green-dark: #4e3726;
            --takato-gold: #dbc06e;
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
            color: var(--takato-green-dark);
            font-family: 'Marcellus', serif;
            font-size: 14px;
            -webkit-print-color-adjust: exact;
        }

        /* --- HEADER & LOGO --- */
        .invoice-logo {
            max-height: 80px;
            margin-bottom: 10px;
        }

        .company-address {
            font-size: 0.9rem;
            line-height: 1.4;
        }

        /* --- TABLE STYLING --- */
        .table {
            border-color: var(--takato-green-dark) !important;
        }

        .table thead th {
            background-color: var(--takato-green-dark) !important;
            color: var(--takato-light) !important;
            font-family: 'Cinzel', serif;
            text-transform: uppercase;
            border-bottom: none;
            padding: 12px;
        }

        .table tbody td {
            background-color: transparent;
            color: var(--takato-green-dark);
            vertical-align: middle;
            border-bottom: 1px solid rgba(78, 55, 38, 0.2);
            padding: 12px;
        }

        /* --- TOTALS BOX --- */
        .totals-table td {
            padding: 5px 0;
            border: none !important;
        }

        .totals-table .total-row {
            font-family: 'Cinzel', serif;
            font-weight: bold;
            font-size: 1.1rem;
            border-top: 2px solid var(--takato-green-dark) !important;
            padding-top: 10px;
        }

        /* --- EDITING MODE STYLES --- */
        .editable {
            padding: 2px 4px;
            border-radius: 3px;
            transition: all 0.2s;
        }

        .editing-mode .editable {
            background-color: #fff3cd;
            border: 1px dashed var(--takato-green-dark);
            cursor: text;
            outline: none;
        }

        /* Drag Handle */
        .drag-handle {
            cursor: move;
            color: #ccc;
            display: none;
        }

        .editing-mode .drag-handle {
            display: inline-block;
            color: var(--takato-green-dark);
        }

        .sortable-ghost {
            opacity: 0.4;
            background-color: #e0e0e0;
        }

        /* --- TOMBOL DELETE (BARU) --- */
        .btn-delete-row {
            display: none;
            cursor: pointer;
            color: #dc3545;
            transition: 0.2s;
        }

        .btn-delete-row:hover {
            color: #a71d2a;
        }

        /* Hanya muncul saat mode edit */
        .editing-mode .btn-delete-row {
            display: inline-block;
        }

        /* --- PRINT SETTINGS --- */
        @media print {
            @page {
                margin: 0;
                size: auto;
            }

            body {
                margin: 1cm;
                background-color: #fff;
            }

            .no-print {
                display: none !important;
            }

            .editable {
                border: none !important;
                background: transparent !important;
            }

            .drag-handle {
                display: none !important;
            }

            .btn-delete-row {
                display: none !important;
            }

            /* Sembunyikan tombol hapus saat print */
            .table thead th {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>

    <div class="container mt-3 mb-4 no-print p-3 border rounded shadow-sm bg-white">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <span class="badge bg-secondary" id="modeStatus">View Mode</span>
                <small class="text-muted ms-2">Klik tombol edit untuk mengubah / menghapus item.</small>
            </div>
            <div class="d-flex gap-2">
                <button onclick="toggleEditMode()" id="btnEdit" class="btn btn-outline-dark btn-sm">
                    <i class="fas fa-pen me-2"></i> Edit Invoice
                </button>
                <button onclick="window.print()" class="btn btn-dark btn-sm"
                    style="background-color: var(--takato-green-dark);">
                    <i class="fas fa-print me-2"></i> Print / PDF
                </button>
            </div>
        </div>
    </div>

    <div class="container p-4" id="invoiceArea"
        style="max-width: 850px; background-color: var(--takato-light); min-height: 1100px;">

        <div class="row mb-5">
            <div class="col-7">
                <img src="{{ asset('hitam-logo-takato.png') }}" alt="Takato Logo" class="invoice-logo"
                    style="max-height: 150px;">
                <div class="company-address ps-1 mt-2">
                    <strong class="font-cinzel fs-5">TAKATO House</strong><br>
                    Jl. Babakan Palasari No.1 Cijeruk,<br>
                    Kab. Bogor, Jawa Barat<br>
                    0813-1214-035
                </div>
            </div>
            <div class="col-5 text-end">
                <h1 class="font-cinzel fw-bold display-6" style="color: var(--takato-green-dark);">INVOICE</h1>
                <p class="fs-5 text-muted mb-4">#<span class="editable">{{ $invoiceNumber ?? '2025/TKT/038' }}</span>
                </p>

                <table class="table table-bordered table-sm text-center mb-0"
                    style="border-color: var(--takato-green-dark);">
                    <thead>
                        <tr>
                            <th class="small">Invoice Date</th>
                            <th class="small">Due Date</th>
                            <th class="small">Balance Due</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="fw-bold bg-white">
                            <td class="editable">{{ $generatedDate->format('d M, Y') }}</td>
                            <td class="editable">{{ $checkIn->copy()->subDay()->format('d M, Y') }}</td>
                            <td class="editable">Rp {{ number_format($balanceDue, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-12">
                <h6 class="font-cinzel fw-bold text-uppercase border-bottom border-dark pb-1 d-inline-block mb-2">Bill
                    To:</h6>
                <div class="fs-5 fw-bold editable">{{ $schedule->guest_name ?? 'Guest Name' }}</div>
                <div class="editable"><i class="fas fa-phone fa-xs me-1"></i>
                    {{ $schedule->booked_phone ?? '08xxxxxxxxxx' }}</div>
                <div class="editable"><i class="fas fa-envelope fa-xs me-1"></i>
                    {{ $schedule->booked_email ?? 'guest@example.com' }}</div>
            </div>
        </div>

        <div class="mb-4">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 5%;" class="no-print"></th>
                        <th style="width: 45%;">Item Description</th>
                        <th style="width: 15%;" class="text-center">Qty</th>
                        <th style="width: 20%;" class="text-end">Rate</th>
                        <th style="width: 20%;" class="text-end">Amount</th>
                        <th style="width: 5%;" class="no-print"></th>
                    </tr>
                </thead>
                <tbody id="sortableItems">
                    <tr>
                        <td class="text-center no-print"><i class="fas fa-grip-vertical drag-handle"></i></td>
                        <td>
                            <div class="fw-bold editable">
                                Villa Accommodation ({{ $duration }} Night{{ $duration > 1 ? 's' : '' }})
                            </div>
                            <div class="small text-muted editable fst-italic mt-1">
                                Check-in: {{ $checkIn->format('d F Y') }}<br>
                                Check-out: {{ $checkOut->format('d F Y') }}
                            </div>
                            <div class="small text-muted editable fst-italic mt-1">
                                Guests: {{ $schedule->pax ?? 1 }} Pax
                            </div>
                        </td>
                        <td class="text-center editable">1</td>
                        <td class="text-end editable">Rp {{ number_format($totalPrice, 0, ',', '.') }}</td>
                        <td class="text-end fw-bold editable">Rp {{ number_format($totalPrice, 0, ',', '.') }}</td>

                        <td class="text-center no-print align-middle">
                            <button onclick="deleteRow(this)" class="btn btn-link btn-sm btn-delete-row p-0 border-0"
                                title="Hapus Item">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <button class="btn btn-sm btn-outline-secondary no-print d-none" id="btnAddRow" onclick="addRow()">
                <i class="fas fa-plus"></i> Add Item
            </button>
        </div>

        <div class="row">
            <div class="col-7 pe-5">
                <div class="mb-3">
                    <h6 class="font-cinzel fw-bold mb-2">Notes:</h6>
                    <p class="small fst-italic editable mb-3">{{ $schedule->notes ?? 'DP Sudah dibayarkan' }}</p>
                </div>
                <div>
                    <h6 class="font-cinzel fw-bold mb-2">Terms & Conditions:</h6>
                    <ul class="small ps-3 text-muted editable-area" style="line-height: 1.5;">
                        <li class="editable">Untuk book tanggal, DP dikenakan 50% dari total. DP tidak dapat direfund.
                        </li>
                        <li class="editable">Reschedule dapat dilakukan jika tanggal masih tersedia (Wajib H-2).</li>
                        <li class="editable">Pelunasan dilakukan H-1 dari tanggal kedatangan.</li>
                        <li class="editable">Check-in time: 14:00 | Check-out time: 12:00</li>
                    </ul>
                </div>
                <div class="mt-4 p-2 border border-dark bg-white">
                    <p class="small mb-0 text-center fw-bold editable">
                        Pembayaran Transfer:<br>
                        BCA 0060180032 a/n Rizki Wahdini
                    </p>
                </div>
            </div>

            <div class="col-5">
                <table class="table table-borderless totals-table">
                    <tr>
                        <td class="text-end text-muted">Subtotal:</td>
                        <td class="text-end fw-bold editable">Rp {{ number_format($totalPrice, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="text-end text-muted">Amount Paid (DP):</td>
                        <td class="text-end text-danger editable">(Rp
                            {{ number_format($amountPaid ?? 2250000, 0, ',', '.') }})</td>
                    </tr>
                    <tr class="total-row">
                        <td class="text-end font-cinzel">Balance Due:</td>
                        <td class="text-end font-cinzel fw-bold fs-5 editable">
                            Rp {{ number_format($totalPrice - ($amountPaid ?? 2250000), 0, ',', '.') }}
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="text-center mt-5 pt-4 border-top border-dark">
            <p class="font-cinzel-dec fs-4 mb-0">Thank You For Your Visit</p>
            <p class="small text-muted">www.takato.id</p>
        </div>

    </div>

    <script>
        const tbody = document.getElementById('sortableItems');
        let sortable = new Sortable(tbody, {
            animation: 150,
            handle: '.drag-handle',
            disabled: true
        });

        function toggleEditMode() {
            const invoiceArea = document.getElementById('invoiceArea');
            const btn = document.getElementById('btnEdit');
            const status = document.getElementById('modeStatus');
            const btnAdd = document.getElementById('btnAddRow');
            const editables = document.querySelectorAll('.editable');

            const isEditing = invoiceArea.classList.contains('editing-mode');

            if (isEditing) {
                // MATIKAN EDIT MODE
                invoiceArea.classList.remove('editing-mode');
                btn.innerHTML = '<i class="fas fa-pen me-2"></i> Edit Invoice';
                btn.classList.remove('btn-success');
                btn.classList.add('btn-outline-dark');
                status.innerText = 'View Mode';
                status.classList.remove('bg-warning', 'text-dark');
                status.classList.add('bg-secondary');
                btnAdd.classList.add('d-none');
                sortable.option("disabled", true);
                editables.forEach(el => el.contentEditable = "false");
            } else {
                // NYALAKAN EDIT MODE
                invoiceArea.classList.add('editing-mode');
                btn.innerHTML = '<i class="fas fa-check me-2"></i> Finish Editing';
                btn.classList.remove('btn-outline-dark');
                btn.classList.add('btn-success');
                status.innerText = 'Editing Mode';
                status.classList.remove('bg-secondary');
                status.classList.add('bg-warning', 'text-dark');
                btnAdd.classList.remove('d-none');
                sortable.option("disabled", false);
                editables.forEach(el => el.contentEditable = "true");
            }
        }

        // --- FUNGSI ADD ROW (DIPERBARUI) ---
        function addRow() {
            const row = `
                <tr>
                    <td class="text-center no-print"><i class="fas fa-grip-vertical drag-handle"></i></td>
                    <td>
                        <div class="fw-bold editable" contenteditable="true">Extra Item</div>
                        <div class="small text-muted editable fst-italic" contenteditable="true">Description</div>
                    </td>
                    <td class="text-center editable" contenteditable="true">1</td>
                    <td class="text-end editable" contenteditable="true">Rp 0</td>
                    <td class="text-end fw-bold editable" contenteditable="true">Rp 0</td>
                    <td class="text-center no-print align-middle">
                        <button onclick="deleteRow(this)" class="btn btn-link btn-sm btn-delete-row p-0 border-0" title="Hapus Item">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>
                </tr>
            `;
            tbody.insertAdjacentHTML('beforeend', row);
        }

        // --- FUNGSI DELETE ROW (BARU) ---
        function deleteRow(btn) {
            if (confirm('Apakah Anda yakin ingin menghapus baris item ini?')) {
                const row = btn.closest('tr');
                row.remove();
            }
        }
    </script>
</body>

</html>
