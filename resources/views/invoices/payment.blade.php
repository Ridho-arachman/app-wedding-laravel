<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $invoice_number }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 20px;
        }
        .invoice-container {
            max-width: 900px;
            margin: auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 40px;
            position: relative;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #007bff;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        .header h1 {
            margin: 0;
            color: #007bff;
            font-size: 32px;
            font-weight: bold;
        }
        .header .company {
            font-size: 14px;
            color: #6c757d;
        }
        .invoice-title {
            text-align: right;
            font-size: 20px;
            color: #333;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }
        .info-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
        }
        .info-box h3 {
            margin-top: 0;
            margin-bottom: 10px;
            font-size: 16px;
            color: #495057;
            border-bottom: 1px dashed #ced4da;
            padding-bottom: 5px;
        }
        .info-box p {
            margin: 5px 0;
            font-size: 14px;
        }
        .info-box strong {
            color: #212529;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table th {
            background-color: #007bff;
            color: white;
            padding: 10px;
            text-align: left;
            font-size: 14px;
        }
        table td {
            padding: 10px;
            border-bottom: 1px solid #dee2e6;
        }
        .total {
            text-align: right;
            margin-top: 20px;
            font-size: 18px;
            font-weight: bold;
            border-top: 2px solid #007bff;
            padding-top: 10px;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #6c757d;
            border-top: 1px solid #dee2e6;
            padding-top: 15px;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .badge-warning { background: #ffc107; color: black; }
        .badge-info { background: #17a2b8; color: white; }
        .badge-success { background: #28a745; color: white; }
    </style>
</head>
<body>
    <div class="invoice-container">
        <div class="header">
            <div>
                <h1>WEDDING ORGANIZER</h1>
                <div class="company">Jl. Pernikahan No. 1, Kota Bahagia</div>
                <div class="company">Telp: (021) 123456 | Email: info@wedding.com</div>
            </div>
            <div class="invoice-title">
                INVOICE
            </div>
        </div>

        <div class="info-grid">
            <div class="info-box">
                <h3>Informasi Order</h3>
                <p><strong>No. Order:</strong> {{ $order->order_number }}</p>
                <p><strong>Tanggal Order:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>
                <p><strong>Tanggal Acara:</strong> {{ $order->event_date->format('d M Y') }}</p>
                <p><strong>Paket:</strong> {{ $order->package->name ?? '-' }}</p>
            </div>
            <div class="info-box">
                <h3>Informasi Customer</h3>
                <p><strong>Nama:</strong> {{ $order->customer_name }}</p>
                <p><strong>Telepon:</strong> {{ $order->customer_phone }}</p>
                @if($order->customer_address)
                <p><strong>Alamat:</strong> {{ $order->customer_address }}</p>
                @endif
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Deskripsi</th>
                    <th>Tipe</th>
                    <th>Metode</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Pembayaran untuk Order #{{ $order->order_number }}</td>
                    <td>
                        @if($payment->type == 'dp')
                            <span class="badge badge-warning">DP</span>
                        @elseif($payment->type == 'installment')
                            <span class="badge badge-info">Cicilan</span>
                        @else
                            <span class="badge badge-success">Lunas</span>
                        @endif
                    </td>
                    <td>{{ ucfirst($payment->method) }}</td>
                    <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <div class="total">
            Total: Rp {{ number_format($payment->amount, 0, ',', '.') }}
        </div>

        <div class="info-box" style="margin-top: 20px;">
            <p><strong>Tanggal Bayar:</strong> {{ $payment->payment_date?->format('d M Y H:i') ?? '-' }}</p>
            @if($payment->midtrans_order_id)
            <p><strong>Midtrans Order ID:</strong> {{ $payment->midtrans_order_id }}</p>
            @endif
            @if($payment->notes)
            <p><strong>Catatan:</strong> {{ $payment->notes }}</p>
            @endif
        </div>

        <div class="footer">
            <p>Invoice ini adalah bukti pembayaran yang sah. Terima kasih telah mempercayakan acara Anda kepada kami.</p>
            <p>Dicetak pada: {{ now()->format('d M Y H:i') }}</p>
        </div>
    </div>
</body>
</html>