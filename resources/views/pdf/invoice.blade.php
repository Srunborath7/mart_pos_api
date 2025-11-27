<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $order->invoice_number }}</title>
    <style>
        body {
            font-family: Arial, DejaVu Sans, sans-serif;
            font-size: 13px;
            line-height: 1.4;
            color: #000;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto
            padding: 20px 0;
            background: #f5f5f5;
        }

        .invoice-container {
            width: 100%; 
            background: #fff;
            padding: 10px 12px;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
        }

        .header h2 {
            margin: 0;
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .header .info {
            font-size: 12px;
            margin-top: 4px;
        }
        .invoice-info p {
            margin: 3px 0;
        }

        hr {
            border: none;
            border-top: 1px dashed #999;
            margin: 5px 0;
        }
        .items h4 {
            margin-top: 5px;
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: bold;
            text-decoration: underline;
        }

        .item {
            margin-bottom: 8px;
            border-bottom: 1px dashed #ddd;
            padding-bottom: 4px;
        }

        .item .name {
            font-weight: bold;
            margin-bottom: 2px;
            font-size: 13px;
        }

        .item .details {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
        }

        .item .discount {
            font-size: 11px;
            color: #148743;
        }
        .totals {
            margin-top: 10px;
        }

        .totals div {
            display: flex;
            justify-content: space-between;
            margin-bottom: 6px;
            font-size: 13px;
        }

        .totals .change {
            font-weight: bold;
            font-size: 14px;
        }
        .footer {
            text-align: center;
            margin-top: 10px;
            font-size: 12px;
            font-style: italic;
        }

        .footer .subtext {
            font-size: 11px;
            margin-top: 4px;
        }

        @media print {
            body { background: none; }
            .invoice-container { box-shadow: none; }
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <div class="header">
            <h2>KH MART</h2>
            <div class="info">
                <span>Street 2026, Phnom Penh</span><br>
                <span>Tel: 098 888 555</span>
            </div>
        </div>
        <div class="invoice-info">
            <p><b>Invoice:</b> {{ $order->invoice_number }}</p>
            <p><b>Date:</b> {{ $order->created_at->format('Y-m-d H:i') }}</p>
            <p><b>Cashier:</b> {{ $order->user->name ?? 'Unknown' }}</p>
            <p><b>Customer:</b> {{ $order->customer->name ?? 'Walk-in Customer' }}</p>
        </div>

        <hr>
        <div class="items">
            <h4>Items</h4>

            @foreach($order->orderDetails as $item)
            <div class="item">
                <div class="name">{{ $item->product->name ?? 'Unnamed Product' }}</div>
                <div class="details">
                    <span>{{ $item->qty }} × ${{ number_format($item->price,2) }}</span>
                    <span>${{ number_format($item->total,2) }}</span>
                </div>
                @if($item->discount > 0)
                <div class="discount">Discount: {{ $item->discount }}%</div>
                @endif
            </div>
            @endforeach
        </div>
        <hr>
        <div class="totals">
            <div><span>Total:</span> <span>${{ number_format($order->total_amount,2) }}</span></div>
            <div><span>Cash Received:</span> <span>${{ number_format($order->paid_amount,2) }}</span></div>
            <div class="change"><span>Change:</span> <span>${{ number_format($order->change_amount,2) }}</span></div>
            <div><span>Payment Method:</span> <span>{{ ucfirst($order->payment_method) }}</span></div>
        </div>

        <hr>
        <div class="footer">
            Thank you for shopping at KH MART!
            <div class="subtext">Visit again ❤️</div>
        </div>
    </div>
</body>
</html>
