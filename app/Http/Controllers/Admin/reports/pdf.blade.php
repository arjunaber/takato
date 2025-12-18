<!DOCTYPE html>
<html>

<head>
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: sans-serif;
            color: #4e3726;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #dbc06e;
            padding-bottom: 10px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            text-transform: uppercase;
        }

        .header p {
            margin: 5px 0;
            color: #7a6200;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #cbbcb3;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f8f9f0;
            color: #4e3726;
            text-transform: uppercase;
            font-size: 10px;
        }

        .total-row td {
            font-weight: bold;
            background-color: #dbc06e;
            color: #fff;
        }

        .text-right {
            text-align: right;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>TAKATO</h1>
        <p>{{ $title }}</p>
        <p>Generated at: {{ now()->format('d M Y, H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Date</th>
                <th width="30%">Booked By (Email)</th>
                <th width="20%">Phone</th>
                <th width="25%" class="text-right">Revenue (IDR)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $index => $booking)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $booking->date->format('d M Y') }} ({{ $booking->date->format('D') }})</td>
                    <td>{{ $booking->booked_email ?? '-' }}</td>
                    <td>{{ $booking->booked_phone ?? '-' }}</td>
                    <td class="text-right">{{ number_format($booking->price, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; font-style: italic;">No revenue data found for this
                        period.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="4" class="text-right">TOTAL REVENUE</td>
                <td class="text-right">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div style="margin-top: 50px; text-align: right;">
        <p>Approved By,</p>
        <br><br><br>
        <p>_______________________</p>
        <p>Administrator</p>
    </div>
</body>

</html>
