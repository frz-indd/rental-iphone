<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #1f2937;
            margin: 0;
            padding: 24px;
            background: #f8fafc;
        }

        .header {
            background: linear-gradient(135deg, #1d4ed8, #0f172a);
            color: #fff;
            padding: 24px;
            border-radius: 16px;
            margin-bottom: 24px;
        }

        .header h1 {
            margin: 0;
            font-size: 28px;
        }

        .header p {
            margin: 6px 0 0;
            opacity: 0.9;
        }

        .summary {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }

        .summary td {
            width: 25%;
            padding: 14px;
            border-radius: 14px;
            background: #fff;
            vertical-align: top;
        }

        .summary .label {
            font-size: 12px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: .06em;
            margin-bottom: 6px;
        }

        .summary .value {
            font-size: 20px;
            font-weight: bold;
        }

        .card {
            background: #fff;
            border-radius: 16px;
            padding: 18px;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.08);
        }

        table.report {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }

        table.report th {
            background: #1d4ed8;
            color: #fff;
            text-align: left;
            padding: 10px 8px;
        }

        table.report td {
            border-bottom: 1px solid #e5e7eb;
            padding: 9px 8px;
            vertical-align: top;
        }

        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: bold;
        }

        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-secondary { background: #e5e7eb; color: #374151; }
        .muted { color: #6b7280; }
    </style>
</head>
<body>
    <div class="header">
        <h1>RENI (Rental Iphone)</h1>
        <p>Laporan booking dan pembayaran</p>
    </div>

    <table class="summary">
        <tr>
            <td>
                <div class="label">Total Bookings</div>
                <div class="value">{{ $summary['total_bookings'] }}</div>
            </td>
            <td>
                <div class="label">Pending</div>
                <div class="value">{{ $summary['pending_bookings'] }}</div>
            </td>
            <td>
                <div class="label">Approved</div>
                <div class="value">{{ $summary['approved_bookings'] }}</div>
            </td>
            <td>
                <div class="label">Revenue</div>
                <div class="value">Rp {{ number_format($summary['total_revenue'], 0) }}</div>
            </td>
        </tr>
    </table>

    <div class="card">
        <table class="report">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>iPhone</th>
                    <th>Dates</th>
                    <th>Status</th>
                    <th>Payment</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                    <tr>
                        <td>#{{ $booking->id }}</td>
                        <td>
                            {{ $booking->user->name }}<br>
                            <span class="muted">{{ $booking->user->email }}</span>
                        </td>
                        <td>{{ $booking->iphone->name }}</td>
                        <td>{{ $booking->start_date->format('d M Y') }} - {{ $booking->end_date->format('d M Y') }}</td>
                        <td>
                            @if($booking->status === 'pending')
                                <span class="badge badge-warning">Pending</span>
                            @elseif(in_array($booking->status, ['approved', 'confirmed']))
                                <span class="badge badge-success">Approved</span>
                            @elseif($booking->status === 'rejected')
                                <span class="badge badge-danger">Rejected</span>
                            @else
                                <span class="badge badge-secondary">{{ ucfirst($booking->status) }}</span>
                            @endif
                        </td>
                        <td>
                            @if($booking->payment_status === 'paid')
                                <span class="badge badge-success">Paid</span>
                            @else
                                <span class="badge badge-warning">{{ ucfirst($booking->payment_status) }}</span>
                            @endif
                        </td>
                        <td>Rp {{ number_format($booking->total, 0) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="muted">No data available.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
