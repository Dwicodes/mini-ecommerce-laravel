<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice - {{ $order->order_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            border-bottom: 2px solid #007bff;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .header h1 {
            color: #007bff;
            font-size: 24px;
            margin-bottom: 10px;
        }
        
        .company-info {
            text-align: right;
            margin-top: -50px;
        }
        
        .invoice-info {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }
        
        .invoice-info > div {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }
        
        .invoice-details {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 30px;
        }
        
        .invoice-details h3 {
            color: #007bff;
            margin-bottom: 10px;
            font-size: 14px;
        }
        
        .invoice-details p {
            margin-bottom: 5px;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        
        .items-table th {
            background-color: #007bff;
            color: white;
            padding: 10px;
            text-align: left;
            font-weight: bold;
        }
        
        .items-table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        
        .items-table .text-right {
            text-align: right;
        }
        
        .totals {
            width: 300px;
            margin-left: auto;
            margin-top: 20px;
        }
        
        .totals table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .totals td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
        
        .totals .total-row {
            font-weight: bold;
            font-size: 14px;
            background-color: #f8f9fa;
        }
        
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        
        .payment-info {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 30px;
        }
        
        .payment-info h4 {
            color: #856404;
            margin-bottom: 10px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-paid {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        
        .status-processing {
            background-color: #cce5ff;
            color: #004085;
        }
        
        .status-shipped {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-delivered {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>E-Commerce Mini Store</h1>
            <p>Your trusted online shopping destination</p>
            <div class="company-info">
                <p><strong>E-Commerce Mini Store</strong></p>
                <p>Jl. Contoh No. 123</p>
                <p>Jakarta 12345, Indonesia</p>
                <p>Phone: +62 812-3456-7890</p>
                <p>Email: support@ecommerce.com</p>
            </div>
        </div>
        
        <!-- Invoice Information -->
        <div class="invoice-info">
            <div>
                <div class="invoice-details">
                    <h3>Bill To:</h3>
                    <p><strong>{{ $order->billing_first_name }} {{ $order->billing_last_name }}</strong></p>
                    <p>{{ $order->billing_email }}</p>
                    <p>{{ $order->billing_phone }}</p>
                    <p>{{ $order->billing_address }}</p>
                    <p>{{ $order->billing_city }}, {{ $order->billing_postal_code }}</p>
                </div>
            </div>
            <div>
                <div class="invoice-details">
                    <h3>Invoice Details:</h3>
                    <p><strong>Invoice #:</strong> {{ $order->order_number }}</p>
                    <p><strong>Order Date:</strong> {{ $order->created_at->format('M d, Y') }}</p>
                    <p><strong>Due Date:</strong> {{ $order->created_at->addDays(7)->format('M d, Y') }}</p>
                    <p><strong>Payment Method:</strong> 
                        @if($order->payment_method === 'bank_transfer')
                            Bank Transfer
                        @elseif($order->payment_method === 'cod')
                            Cash on Delivery
                        @else
                            {{ ucfirst($order->payment_method) }}
                        @endif
                    </p>
                    <p><strong>Status:</strong> 
                        <span class="status-badge status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                    </p>
                    <p><strong>Payment Status:</strong> 
                        <span class="status-badge status-{{ $order->payment_status }}">{{ ucfirst($order->payment_status) }}</span>
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Payment Instructions for Bank Transfer -->
        @if($order->payment_method === 'bank_transfer' && $order->payment_status === 'pending')
        <div class="payment-info">
            <h4>Payment Instructions</h4>
            <p><strong>Bank Name:</strong> Bank Central Asia (BCA)</p>
            <p><strong>Account Number:</strong> 1234567890</p>
            <p><strong>Account Name:</strong> E-Commerce Mini Store</p>
            <p><strong>Amount:</strong> Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
            <p style="margin-top: 10px; font-size: 11px;">
                <em>Please transfer the exact amount and contact us with this invoice number after payment.</em>
            </p>
        </div>
        @endif
        
        <!-- Order Items -->
        <table class="items-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>SKU</th>
                    <th class="text-right">Unit Price</th>
                    <th class="text-right">Qty</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->orderItems as $item)
                <tr>
                    <td>
                        <strong>{{ $item->product->name }}</strong>
                        @if($item->product->short_description)
                            <br><small style="color: #666;">{{ Str::limit($item->product->short_description, 60) }}</small>
                        @endif
                    </td>
                    <td>{{ $item->product->sku ?? 'N/A' }}</td>
                    <td class="text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td class="text-right">{{ $item->quantity }}</td>
                    <td class="text-right">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <!-- Order Totals -->
        <div class="totals">
            <table>
                <tr>
                    <td>Subtotal:</td>
                    <td class="text-right">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Shipping:</td>
                    <td class="text-right">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</td>
                </tr>
                @if($order->tax_amount > 0)
                <tr>
                    <td>Tax:</td>
                    <td class="text-right">Rp {{ number_format($order->tax_amount, 0, ',', '.') }}</td>
                </tr>
                @endif
                <tr class="total-row">
                    <td><strong>Total:</strong></td>
                    <td class="text-right"><strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></td>
                </tr>
            </table>
        </div>
        
        <!-- Notes -->
        @if($order->notes)
        <div style="margin-top: 30px;">
            <h3 style="color: #007bff; margin-bottom: 10px; font-size: 14px;">Order Notes:</h3>
            <p style="padding: 10px; background-color: #f8f9fa; border-radius: 5px;">{{ $order->notes }}</p>
        </div>
        @endif
        
        <!-- Footer -->
        <div class="footer">
            <p>Thank you for your business!</p>
            <p>This is a computer-generated invoice. No signature required.</p>
            <p>For questions about this invoice, contact us at support@ecommerce.com or +62 812-3456-7890</p>
            <p style="margin-top: 10px;">E-Commerce Mini Store - Your trusted online shopping destination</p>
        </div>
    </div>
</body>
</html>
