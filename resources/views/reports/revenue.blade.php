    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
        <title>Laporan Pendapatan</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                margin: 20px;
            }
            h2 {
                text-align: center;
                color: #333;
            }
            .periode {
                text-align: center;
                margin-bottom: 20px;
                font-size: 14px;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 20px;
            }
            th, td {
                border: 1px solid #ddd;
                padding: 8px;
                text-align: left;
            }
            th {
                background-color: #f2f2f2;
            }
            .footer {
                margin-top: 20px;
                font-size: 12px;
                text-align: right;
                color: #666;
            }
        </style>
    </head>
    <body>
        <h2>Laporan Pendapatan Wedding Organizer</h2>
        <div class="periode">
            Periode: {{ $start->format('d M Y') }} - {{ $end->format('d M Y') }}
        </div>

        <table>
            <thead>
                <tr>
                    <th>No. Order</th>
                    <th>Tipe</th>
                    <th>Jumlah (Rp)</th>
                    <th>Metode</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payments as $payment)
                <tr>
                    <td>{{ $payment->order->order_number ?? '-' }}</td>
                    <td>{{ ucfirst($payment->type) }}</td>
                    <td>{{ number_format($payment->amount, 0, ',', '.') }}</td>
                    <td>{{ ucfirst($payment->method) }}</td>
                    <td>{{ $payment->payment_date?->format('d-m-Y') ?? '-' }}</td>
                    <td>{{ $payment->midtrans_status ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="footer">
            Dicetak pada: {{ now()->format('d M Y H:i') }}
        </div>
    </body>
    </html>