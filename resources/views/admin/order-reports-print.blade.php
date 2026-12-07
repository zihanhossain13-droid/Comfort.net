<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comfort | Order Report</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            background: #f3f5f9;
            color: #1e293b;
            font-family: Arial, Helvetica, sans-serif;
        }

        .report-container {
            max-width: 1200px;
            margin: auto;
            background: #fff;
            padding: 38px;
            border: 1px solid #e5e7eb;
        }

        .toolbar {
            max-width: 1200px;
            margin: 0 auto 18px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .print-btn {
            background: #ea580c;
            color: #fff;
            border: none;
            border-radius: 7px;
            padding: 12px 22px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .print-btn:hover {
            background: #c2410c;
        }

        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding-bottom: 25px;
            border-bottom: 2px solid #ea580c;
        }

        .brand-name {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: 2px;
            color: #ea580c;
        }

        .brand-subtitle {
            margin-top: 5px;
            color: #64748b;
            font-size: 11px;
            letter-spacing: 1px;
        }

        .report-title {
            text-align: right;
        }

        .report-title h1 {
            margin: 0;
            font-size: 25px;
            color: #172033;
        }

        .report-title p {
            margin: 8px 0 0;
            font-size: 12px;
            color: #64748b;
        }

        .report-meta {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin: 22px 0 26px;
            padding: 15px 18px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
        }

        .meta-label {
            display: block;
            color: #64748b;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .7px;
            margin-bottom: 6px;
        }

        .meta-value {
            font-size: 13px;
            font-weight: 700;
            color: #1e293b;
        }

        .section-title {
            font-size: 15px;
            font-weight: 800;
            margin: 27px 0 13px;
            color: #172033;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 13px;
        }

        .summary-card {
            padding: 17px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #fff;
        }

        .summary-card span {
            display: block;
            font-size: 11px;
            color: #64748b;
            margin-bottom: 10px;
        }

        .summary-card strong {
            display: block;
            font-size: 22px;
            color: #172033;
        }

        .summary-card.sales strong {
            color: #ea580c;
        }

        .status-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }

        .status-card {
            padding: 13px 15px;
            border-radius: 7px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
        }

        .status-card span {
            display: block;
            color: #64748b;
            font-size: 11px;
            margin-bottom: 7px;
        }

        .status-card strong {
            font-size: 19px;
            color: #172033;
        }

        .table-wrap {
            width: 100%;
            overflow: visible;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        thead {
            display: table-header-group;
        }

        th {
            padding: 12px 11px;
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .5px;
            background: #172033;
            color: #fff;
            font-weight: 700;
        }

        td {
            padding: 12px 11px;
            border-bottom: 1px solid #e8edf3;
            font-size: 11px;
            color: #334155;
            vertical-align: top;
        }

        tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .amount {
            font-weight: 700;
            color: #172033;
            white-space: nowrap;
        }

        .product-list {
            line-height: 1.8;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            background: #f1f5f9;
            color: #334155;
            font-size: 10px;
            font-weight: 700;
        }

        .empty-row {
            text-align: center;
            color: #94a3b8;
            padding: 25px;
        }

        /* Signature Section */
        .signature-section {
            margin-top: 65px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .signature-heading {
            font-size: 14px;
            font-weight: 800;
            color: #172033;
            margin: 0 0 35px;
        }

        .signature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 45px;
        }

        .signature-box {
            min-width: 0;
            text-align: center;
        }

        .signature-space {
            height: 55px;
            border-bottom: 1px solid #334155;
            margin-bottom: 10px;
        }

        .signature-role {
            font-size: 11px;
            font-weight: 800;
            color: #172033;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .signature-designation {
            font-size: 10px;
            color: #64748b;
            margin-top: 4px;
        }

        .signature-date {
            margin-top: 22px;
            text-align: left;
            font-size: 10px;
            color: #334155;
        }

        .signature-date-line {
            display: inline-block;
            width: 75%;
            border-bottom: 1px solid #94a3b8;
            margin-left: 5px;
            height: 14px;
            vertical-align: bottom;
        }

        .report-footer {
            margin-top: 35px;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            color: #94a3b8;
            font-size: 10px;
        }

        @page {
            size: A4 landscape;
            margin: 12mm;
        }

        @media print {
            body {
                background: #fff;
                padding: 0;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .report-container {
                max-width: none;
                border: none;
                padding: 0;
            }

            .toolbar {
                display: none !important;
            }

            .summary-card,
            .status-card,
            tr {
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .section-title {
                break-after: avoid;
                page-break-after: avoid;
            }

            thead {
                display: table-header-group;
            }

            tfoot {
                display: table-footer-group;
            }

            .signature-section {
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .signature-grid {
                break-inside: avoid;
                page-break-inside: avoid;
            }
        }

        @media screen and (max-width: 700px) {
            body {
                padding: 10px;
            }

            .report-container {
                padding: 18px;
            }

            .summary,
            .status-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .report-header,
            .report-meta {
                flex-wrap: wrap;
                gap: 15px;
            }

            .report-title {
                text-align: left;
            }

            .signature-grid {
                grid-template-columns: 1fr;
                gap: 35px;
            }

            .signature-date {
                max-width: 300px;
                margin-left: auto;
                margin-right: auto;
            }
        }
    </style>
</head>

<body>

<div class="toolbar">
    <button class="print-btn" onclick="window.print()">
        Print / Save as PDF
    </button>
</div>

<div class="report-container">

    <header class="report-header">
        <div>
            <div class="brand-name">COMFORT</div>
            <div class="brand-subtitle">SLEEP BETTER. LIVE BETTER.</div>
        </div>

        <div class="report-title">
            <h1>ORDER REPORT</h1>
            <p>Sales &amp; Order Management Report</p>
        </div>
    </header>

    <div class="report-meta">
        <div>
            <span class="meta-label">Report Period</span>
            <span class="meta-value">
                {{ $start->format('d M Y') }} - {{ $end->format('d M Y') }}
            </span>
        </div>

        <div>
            <span class="meta-label">Generated On</span>
            <span class="meta-value">
    {{ now()->timezone('Asia/Dhaka')->format('d M Y, h:i A') }} (BST)
</span>
        </div>

        <div>
            <span class="meta-label">Report Type</span>
            <span class="meta-value">Order &amp; Sales Summary</span>
        </div>
    </div>

    <h2 class="section-title">Sales Overview</h2>

    <div class="summary">
        <div class="summary-card">
            <span>Total Orders</span>
            <strong>{{ number_format($totalOrders) }}</strong>
        </div>

        <div class="summary-card sales">
            <span>Total Sales</span>
            <strong>৳{{ number_format((float) $totalSales, 2) }}</strong>
        </div>

        <div class="summary-card">
            <span>Sold Product Quantity</span>
            <strong>{{ number_format($soldProducts) }}</strong>
        </div>

        <div class="summary-card">
            <span>Completed Orders</span>
            <strong>{{ number_format($completedOrders) }}</strong>
        </div>
    </div>

    <h2 class="section-title">Order Status Summary</h2>

    <div class="status-grid">
        <div class="status-card">
            <span>Pending Orders</span>
            <strong>{{ number_format($pendingOrders) }}</strong>
        </div>

        <div class="status-card">
            <span>Processing Orders</span>
            <strong>{{ number_format($processingOrders) }}</strong>
        </div>

        <div class="status-card">
            <span>Shipped Orders</span>
            <strong>{{ number_format($shippedOrders) }}</strong>
        </div>

        <div class="status-card">
            <span>Cancelled Orders</span>
            <strong>{{ number_format($cancelledOrders) }}</strong>
        </div>
    </div>

    <h2 class="section-title">Product-wise Sales</h2>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="width: 55%">Product Name</th>
                    <th style="width: 20%">Sold Quantity</th>
                    <th style="width: 25%">Sales Amount</th>
                </tr>
            </thead>

            <tbody>
                @forelse($productSales as $product)
                    <tr>
                        <td><strong>{{ $product->name }}</strong></td>
                        <td>{{ number_format($product->sold_quantity) }}</td>
                        <td class="amount">৳{{ number_format((float) $product->sales_total, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="empty-row">No product sales found for this period.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <h2 class="section-title">Order Details</h2>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th>Order Date</th>
                    <th>Products</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td><strong>#{{ $order->id }}</strong></td>
                        <td>{{ $order->customer_name }}</td>
                        <td>{{ $order->phone }}</td>
                        <td>
    {{ $order->created_at
        ? $order->created_at->timezone('Asia/Dhaka')->format('d M Y h:i A')
        : '—' }}
</td>

                        <td class="product-list">
                            @forelse($order->items as $item)
                                {{ $item->product->name ?? 'Product #' . $item->product_id }}
                                × {{ $item->quantity }}
                                <br>
                            @empty
                                No products
                            @endforelse
                        </td>

                        <td class="amount">৳{{ number_format((float) $order->total, 2) }}</td>
                        <td><span class="status">{{ ucfirst($order->status) }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-row">No orders found for this period.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Manual Signature Section -->
    <section class="signature-section">

        <h2 class="signature-heading">Report Verification &amp; Authorization</h2>

        <div class="signature-grid">

            <div class="signature-box">
                <div class="signature-space"></div>
                <div class="signature-role">Prepared By</div>
                <div class="signature-designation">Name &amp; Signature</div>

                <div class="signature-date">
                    Date:<span class="signature-date-line"></span>
                </div>
            </div>

            <div class="signature-box">
                <div class="signature-space"></div>
                <div class="signature-role">Checked By</div>
                <div class="signature-designation">Name &amp; Signature</div>

                <div class="signature-date">
                    Date:<span class="signature-date-line"></span>
                </div>
            </div>

            <div class="signature-box">
                <div class="signature-space"></div>
                <div class="signature-role">Authorized Signature</div>
                <div class="signature-designation">Authorized Person</div>

                <div class="signature-date">
                    Date:<span class="signature-date-line"></span>
                </div>
            </div>

        </div>
    </section>

    <footer class="report-footer">
        <span>COMFORT — Official Order Report</span>
        <span>Computer-generated report</span>
    </footer>

</div>

<script>
    window.addEventListener('load', function () {
        setTimeout(function () {
            window.print();
        }, 500);
    });
</script>

</body>
</html>
