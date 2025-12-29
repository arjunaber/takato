<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $invoiceNumber }} | TAKATO</title>

    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Marcellus&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --takato-brown: #4e3726;
            --takato-gold: #dbc06e;
            --takato-beige: #f5f5dc;
        }

        body {
            font-family: 'Marcellus', serif;
            color: var(--takato-brown);
            background-color: #fff;
            font-size: 14px;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        .font-cinzel {
            font-family: 'Cinzel', serif;
            text-transform: uppercase;
        }

        .invoice-header {
            border-bottom: 2px solid var(--takato-brown);
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .invoice-title {
            color: var(--takato-brown);
            font-weight: 700;
            font-size: 2.5rem;
        }

        .company-name {
            font-size: 1.5rem;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .table thead th {
            background-color: var(--takato-brown) !important;
            color: #fff !important;
            font-family: 'Cinzel', serif;
            border: none;
            -webkit-print-color-adjust: exact;
        }

        .total-box {
            background-color: var(--takato-beige);
            border: 1px solid var(--takato-gold);
            padding: 15px;
            -webkit-print-color-adjust: exact;
        }

        /* --- STYLING UNTUK MODE EDIT --- */
        .editable {
            transition: all 0.3s;
            padding: 2px 5px;
            border-radius: 4px;
        }

        /* Saat mode edit aktif, beri highlight */
        .editing-mode .editable {
            background-color: #fff3cd;
            /* Warna kuning muda */
            border: 1px dashed var(--takato-gold);
            cursor: text;
            outline: none;
        }

        .editing-mode .editable:focus {
            background-color: #fff;
            border-color: var(--takato-brown);
            box-shadow: 0 0 5px rgba(78, 55, 38, 0.2);
        }

        /* --- STYLING SAAT PRINT --- */
        @media print {
            @page {
                margin: 0;
                size: auto;
            }

            body {
                margin: 1.6cm;
            }

            /* Sembunyikan tombol saat print */
            .no-print {
                display: none !important;
            }

            /* Hilangkan style editing saat print agar bersih */
            .editable {
                background-color: transparent !important;
                border: none !important;
            }
        }
    </style>
</head>

<body>

    <div class="container mt-4 mb-4 no-print d-flex justify-content-between align-items-center p-3 bg-light border">
        <div>
            <span class="text-muted small"><i class="fas fa-info-circle me-1"></i> Mode: <span id="modeStatus"
                    class="fw-bold">View Only</span></span>
        </div>
        <div class="d-flex gap-2">
            <button onclick="toggleEditMode()" id="btnEdit" class="btn btn-outline-warning text-dark">
                <i class="fas fa-pen me-2"></i> Enable Editing
            </button>

            <button onclick="window.print()" class="btn btn-primary"
                style="background-color: var(--takato-brown); border: none;">
                <i class="fas fa-print me-2"></i> Print Invoice
            </button>

            <button onclick="window.close()" class="btn btn-secondary">
                Close
            </button>
        </div>
    </div>

    <div class="container" id="invoiceArea">
        <div class="invoice-header d-flex justify-content-between align-items-end">
            <div>
                <div class="company-name font-cinzel mb-2">TAKATO House</div>
                <div class="small">
                    Jalan Babakan Palasari, No. 1<br>
                    Cijeruk, Kab. Bogor<br>
                    info.takato@gmail.com | +62 813 1214 035
                </div>
            </div>
            <div class="text-end">
                <div class="invoice-title font-cinzel">INVOICE</div>
                <div class="fs-5 fw-bold text-muted">#<span class="editable">{{ $invoiceNumber }}</span></div>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-6">
                <h6 class="font-cinzel fw-bold border-bottom d-inline-block pb-1 mb-3">Bill To:</h6>
                <div>
                    <div>
                        <strong>Email:</strong>
                        <span class="editable">
                            {{ $schedule->booked_email ?? 'Guest (No Email)' }}
                        </span>
                    </div>

                    <div>
                        <strong>Phone:</strong>
                        <span class="editable">
                            {{ $schedule->booked_phone ?? '-' }}
                        </span>
                    </div>

                    <div class="mt-2 text-muted fst-italic editable" data-placeholder="Add notes here...">
                        @if ($schedule->notes)
                            "{{ $schedule->notes }}"
                        @endif
                    </div>

                    <div class="mt-2 editable text-muted" style="min-height: 20px;">
                        Name :
                    </div>
                </div>
            </div>
            <div class="col-6 text-end">
                <table class="table table-borderless table-sm w-auto ms-auto">
                    <tr>
                        <td class="text-end fw-bold">Invoice Date:</td>
                        <td class="text-end editable">{{ $generatedDate->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-end fw-bold">Booking Date:</td>
                        <td class="text-end editable">{{ $schedule->date->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-end fw-bold">Status:</td>
                        <td class="text-end">
                            <span class="badge bg-secondary text-uppercase">{{ $schedule->status }}</span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="table-responsive mb-4">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 50px;">No</th>
                        <th>Description</th>
                        <th class="text-center">Day Type</th>
                        <th class="text-end">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-center">1</td>
                        <td>
                            <strong>Venue Rental Reservation</strong><br>
                            <small class="text-muted">Date: <span
                                    class="editable">{{ $schedule->date->format('l, d F Y') }}</span></small>
                            <br><small class="editable text-muted fst-italic">[Add description details here]</small>
                        </td>
                        <td class="text-center">
                            <span class="editable">
                                {{ \App\Models\GrandSchedule::dayTypes()[$schedule->day_type] ?? $schedule->day_type }}
                            </span>
                        </td>
                        <td class="text-end">
                            Rp <span class="editable">{{ number_format($schedule->price, 0, ',', '.') }}</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="row justify-content-end">
            <div class="col-md-5">
                <div class="total-box">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span>Rp <span
                                class="editable">{{ number_format($schedule->price, 0, ',', '.') }}</span></span>
                    </div>

                    <div class="d-flex justify-content-between mb-2 text-muted fst-italic">
                        <span class="editable">Tax / Fees</span>
                        <span class="editable">Rp 0</span>
                    </div>

                    <hr style="border-color: var(--takato-brown);">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="font-cinzel fw-bold fs-5">Total</span>
                        <span class="fw-bold fs-4" style="color: var(--takato-brown);">
                            Rp <span class="editable">{{ number_format($schedule->price, 0, ',', '.') }}</span>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-5 pt-4 text-center border-top">
            <p class="font-cinzel fw-bold mb-1">Thank You For Your Business!</p>
            <p class="small text-muted editable">
                Payment is due prior to the event date. Please contact support for any inquiries.<br>
                Term & Conditions Apply.
            </p>
        </div>
    </div>

    <script>
        // Fungsi untuk mengaktifkan/menonaktifkan mode edit
        function toggleEditMode() {
            var invoiceArea = document.getElementById('invoiceArea');
            var btn = document.getElementById('btnEdit');
            var status = document.getElementById('modeStatus');
            var editables = document.querySelectorAll('.editable');

            // Cek apakah mode edit sedang aktif
            var isEditing = invoiceArea.classList.contains('editing-mode');

            if (isEditing) {
                // MATIKAN EDITING
                invoiceArea.classList.remove('editing-mode');
                btn.innerHTML = '<i class="fas fa-pen me-2"></i> Enable Editing';
                btn.classList.remove('btn-success');
                btn.classList.add('btn-outline-warning');
                status.innerText = 'View Only';

                // Set contenteditable false
                editables.forEach(function(el) {
                    el.contentEditable = "false";
                });
            } else {
                // NYALAKAN EDITING
                invoiceArea.classList.add('editing-mode');
                btn.innerHTML = '<i class="fas fa-check me-2"></i> Finish Editing';
                btn.classList.remove('btn-outline-warning');
                btn.classList.add('btn-success');
                status.innerText = 'Editing Mode';

                // Set contenteditable true
                editables.forEach(function(el) {
                    el.contentEditable = "true";
                });
            }
        }

        // Saya hapus window.onload = print agar admin bisa edit dulu sebelum print.
        // User harus klik tombol "Print Invoice" manual.
    </script>
</body>

</html>
