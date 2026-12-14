<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran - Syauqi Solution</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
            color: #212529;
        }

        .receipt {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 35px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .header {
            text-align: center;
            border-bottom: 2px dashed #333;
            padding-bottom: 20px;
        }

        .header h2 {
            margin-bottom: 5px;
        }

        .header p {
            margin: 5px;
            color: #666;
        }

        .success {
            text-align: center;
            margin: 20px 0;
            color: #198754;
            font-weight: bold;
        }

        .info {
            margin: 20px 0;
        }

        .info table,
        .items {
            width: 100%;
            border-collapse: collapse;
        }

        .info td {
            padding: 7px 0;
        }

        .items th,
        .items td {
            border-bottom: 1px solid #ddd;
            padding: 10px 5px;
            text-align: left;
        }

        .items th {
            background: #212529;
            color: white;
        }

        .right {
            text-align: right !important;
        }

        .total {
            border-top: 2px dashed #333;
            margin-top: 20px;
            padding-top: 15px;
            text-align: right;
        }

        .footer {
            text-align: center;
            border-top: 2px dashed #333;
            margin-top: 25px;
            padding-top: 20px;
            color: #666;
        }

        .actions {
            text-align: center;
            margin: 25px;
        }

        button,
        a {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            color: white;
            background: #0d6efd;
        }

        a {
            background: #6c757d;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .receipt {
                border: none;
                border-radius: 0;
                max-width: 100%;
            }

            .actions {
                display: none;
            }

            @page {
                size: A4;
                margin: 15mm;
            }
        }
    </style>
</head>

<body>

    <div class="receipt">

        <div class="header">
            <h2>SYAUQI SOLUTION</h2>
            <p>Fashion & Clothing Store</p>
            <p>Bukti Pembayaran Resmi</p>
        </div>

        <div class="success">
            PEMBAYARAN BERHASIL
        </div>

        <div class="info">
            <table>
                <tr>
                    <td>Nomor Pesanan</td>
                    <td>: {{ $order->order_number }}</td>
                </tr>

                <tr>
                    <td>Tanggal Transaksi</td>
                    <td>: {{ optional($payment->paid_at ?? $payment->updated_at)->format('d-m-Y H:i') }}</td>
                </tr>

                <tr>
                    <td>Nama Pelanggan</td>
                    <td>: {{ $order->user->name ?? '-' }}</td>
                </tr>

                <tr>
                    <td>Metode Pembayaran</td>
                    <td>: {{ $payment->payment_method }}</td>
                </tr>

                <tr>
                    <td>Status</td>
                    <td>: {{ $payment->status }}</td>
                </tr>
            </table>
        </div>

        <h4>Rincian Produk</h4>

        <table class="items">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th class="right">Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td class="right">
                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total">
            <p>
                Total Pembayaran:
                <strong>
                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                </strong>
            </p>
        </div>

        <div class="footer">
            <h3>Terima Kasih!</h3>
            <p>Terima kasih telah berbelanja di Syauqi Solution.</p>
            <p>Semoga Anda puas dengan produk kami.</p>
        </div>

    </div>

    <div class="actions">
        <button onclick="window.print()">Cetak / Simpan PDF</button>
        <a href="{{ route('pelanggan.payments.show', $order->id) }}">
            Kembali
        </a>
    </div>

</body>

</html>