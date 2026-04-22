<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - {{ $order->invoice_number }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Courier New', monospace;
            font-size: 14px;
            max-width: 300px;
            margin: 0 auto;
            padding: 20px;
        }
        .receipt-header {
            text-align: center;
            border-bottom: 2px dashed #333;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }
        .receipt-header h4 {
            margin: 0;
            font-weight: bold;
        }
        .receipt-header h6 {
            margin: 5px 0;
        }
        .receipt-items {
            border-bottom: 2px dashed #333;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }
        .receipt-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        .receipt-total {
            font-weight: bold;
            font-size: 16px;
        }
        .receipt-footer {
            text-align: center;
            margin-top: 20px;
        }
        .no-print {
            position: fixed;
            top: 20px;
            right: 20px;
        }
        @media print {
            .no-print {
                display: none;
            }
            body {
                margin: 0;
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <button class="btn btn-primary no-print" onclick="window.print()">Print</button>
    <button class="btn btn-secondary no-print" onclick="window.close()">Close</button>

    <div class="receipt-header">
        <h4>{{ $settings['system_name'] }}</h4>
        <h6>{{ $settings['university_name'] }}</h6>
        <small>{{ $settings['address'] }}</small><br>
        <small>Phone: {{ $settings['phone'] }}</small>
    </div>

    <div style="border-bottom: 1px dashed #333; padding-bottom: 10px; margin-bottom: 10px;">
        <p style="margin: 0;"><strong>Invoice:</strong> {{ $order->invoice_number }}</p>
        <p style="margin: 0;"><strong>Date:</strong> {{ $order->created_at->format('d M Y, h:i A') }}</p>
        <p style="margin: 0;"><strong>Cashier:</strong> {{ $order->user->name }}</p>
    </div>

    <div class="receipt-items">
        @foreach($order->orderItems as $item)
        <div class="receipt-item">
            <div>
                {{ $item->product->name }}
                <br>
                <small>{{ $item->quantity }} x {{ number_format($item->unit_price, 2) }}</small>
            </div>
            <div>{{ number_format($item->subtotal, 2) }}</div>
        </div>
        @endforeach
    </div>

    <div>
        <div class="receipt-item">
            <span>Subtotal:</span>
            <span>{{ number_format($order->subtotal, 2) }}</span>
        </div>
        <div class="receipt-item">
            <span>Tax:</span>
            <span>{{ number_format($order->tax, 2) }}</span>
        </div>
        <div class="receipt-item">
            <span>Discount:</span>
            <span>{{ number_format($order->discount, 2) }}</span>
        </div>
        <div class="receipt-item receipt-total">
            <span>TOTAL:</span>
            <span>{{ number_format($order->total, 2) }}</span>
        </div>
    </div>

    <div style="border-top: 1px dashed #333; padding-top: 10px; margin-top: 10px;">
        <div class="receipt-item">
            <span>Payment:</span>
            <span>{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</span>
        </div>
    </div>

    <div class="receipt-footer">
        <p>{{ $settings['receipt_footer'] }}</p>
        <p>================================</p>
    </div>
</body>
</html>