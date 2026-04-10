<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            padding: 30px;
        }
        .header {
            width: 100%;
            border-bottom: 3px solid #4f46e5;
            padding-bottom: 20px;
            margin-bottom: 30px;
            display: table;
        }
        .header-left {
            width: 50%;
            display: table-cell;
            vertical-align: top;
        }
        .header-right {
            width: 50%;
            display: table-cell;
            vertical-align: top;
            text-align: right;
        }
        .company-name {
            font-size: 24px;
            color: #4f46e5;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .company-info {
            color: #666;
            font-size: 10px;
        }
        .invoice-title {
            font-size: 28px;
            color: #1f2937;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .invoice-number {
            color: #4f46e5;
            font-weight: bold;
            font-size: 14px;
        }
        .invoice-date {
            color: #666;
            font-size: 11px;
        }
        .parties {
            width: 100%;
            margin-bottom: 30px;
            display: table;
        }
        .party {
            width: 48%;
            display: table-cell;
            vertical-align: top;
            background: #f9fafb;
            padding: 15px;
            border-radius: 5px;
        }
        .party:first-child {
            margin-right: 4%;
        }
        .party-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #6b7280;
            margin-bottom: 8px;
        }
        .party-name {
            font-weight: bold;
            font-size: 14px;
            color: #1f2937;
            margin-bottom: 3px;
        }
        .party-email {
            color: #4f46e5;
            font-size: 11px;
        }
        .party-detail {
            color: #666;
            font-size: 10px;
            margin-top: 3px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .items-table th {
            background: #4f46e5;
            color: white;
            padding: 10px 12px;
            text-align: left;
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
        }
        .items-table th:last-child {
            text-align: right;
        }
        .items-table th:nth-child(2),
        .items-table th:nth-child(3) {
            text-align: center;
        }
        .items-table td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
        }
        .items-table td:last-child {
            text-align: right;
        }
        .items-table td:nth-child(2),
        .items-table td:nth-child(3) {
            text-align: center;
        }
        .items-table tr:nth-child(even) {
            background: #f9fafb;
        }
        .summary {
            width: 300px;
            margin-left: auto;
            margin-bottom: 30px;
        }
        .summary-row {
            display: table;
            width: 100%;
            padding: 8px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .summary-label {
            display: table-cell;
            width: 60%;
        }
        .summary-value {
            display: table-cell;
            width: 40%;
            text-align: right;
        }
        .summary-total {
            display: table;
            width: 100%;
            padding: 12px 0;
            font-size: 16px;
            font-weight: bold;
            color: #4f46e5;
        }
        .notes {
            background: #fef3c7;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #f59e0b;
            margin-bottom: 30px;
        }
        .notes-title {
            color: #92400e;
            font-weight: bold;
            margin-bottom: 5px;
            font-size: 12px;
        }
        .notes-text {
            color: #78350f;
            font-size: 11px;
        }
        .footer {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
            font-size: 10px;
        }
        .status {
            display: inline-block;
            padding: 3px 12px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 8px;
        }
        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }
        .status-paid {
            background: #d1fae5;
            color: #065f46;
        }
        .status-overdue {
            background: #fee2e2;
            color: #991b1b;
        }
        .status-cancelled {
            background: #e5e7eb;
            color: #374151;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-left">
                <div class="company-name">{{ $invoice->card->user->name ?? 'Company Name' }}</div>
                <div class="company-info">
                    {{ $invoice->card->user->email ?? '' }}
                    @if($invoice->card->phone)
                        <br>{{ $invoice->card->phone }}
                    @endif
                </div>
            </div>
            <div class="header-right">
                <div class="invoice-title">INVOICE</div>
                <div class="invoice-number">{{ $invoice->invoice_number }}</div>
                <div class="invoice-date">
                    Date: {{ $invoice->created_at->format('M d, Y') }}
                    @if($invoice->due_date)
                        <br>Due: {{ \Carbon\Carbon::parse($invoice->due_date)->format('M d, Y') }}
                    @endif
                    <br><br>
                    <span class="status status-{{ $invoice->status }}">
                        {{ ucfirst($invoice->status) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="parties">
            <div class="party">
                <div class="party-label">Bill To</div>
                <div class="party-name">{{ $invoice->customer_name }}</div>
                <div class="party-email">{{ $invoice->customer_email }}</div>
                @if($invoice->customer_phone)
                    <div class="party-detail">{{ $invoice->customer_phone }}</div>
                @endif
                @if($invoice->customer_address)
                    <div class="party-detail" style="margin-top: 8px; white-space: pre-line;">{{ $invoice->customer_address }}</div>
                @endif
            </div>
            <div class="party">
                <div class="party-label">From</div>
                <div class="party-name">{{ $invoice->card->user->name ?? 'Company Name' }}</div>
                <div class="party-email">{{ $invoice->card->user->email ?? '' }}</div>
                @if($invoice->card->phone)
                    <div class="party-detail">{{ $invoice->card->phone }}</div>
                @endif
            </div>
        </div>

        <table class="items-table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->items as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>Rs. {{ number_format($item->unit_price, 2) }}</td>
                    <td>Rs. {{ number_format($item->total, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="summary">
            <div class="summary-row">
                <span class="summary-label">Subtotal</span>
                <span class="summary-value">Rs. {{ number_format($invoice->subtotal, 2) }}</span>
            </div>
            @if($invoice->tax > 0)
            <div class="summary-row">
                <span class="summary-label">Tax</span>
                <span class="summary-value">Rs. {{ number_format($invoice->tax, 2) }}</span>
            </div>
            @endif
            @if($invoice->discount > 0)
            <div class="summary-row">
                <span class="summary-label">Discount</span>
                <span class="summary-value">-Rs. {{ number_format($invoice->discount, 2) }}</span>
            </div>
            @endif
            <div class="summary-total">
                <span class="summary-label">Total</span>
                <span class="summary-value">Rs. {{ number_format($invoice->total, 2) }}</span>
            </div>
        </div>

        @if($invoice->notes)
        <div class="notes">
            <div class="notes-title">Notes</div>
            <div class="notes-text">{{ $invoice->notes }}</div>
        </div>
        @endif

        <div class="footer">
            <p>Thank you for your business!</p>
            <p style="margin-top: 5px;">Generated by Digital VCard</p>
        </div>
    </div>
</body>
</html>
