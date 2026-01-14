<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Boats Export - {{ now()->format('Y-m-d') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 10px;
            border-bottom: 2px solid #2563eb;
        }
        .header h1 {
            color: #2563eb;
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background-color: #2563eb;
            color: white;
            padding: 10px;
            text-align: left;
            font-weight: bold;
        }
        td {
            padding: 8px 10px;
            border-bottom: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background-color: #f9fafb;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #999;
        }
        .summary {
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f3f4f6;
            border-radius: 5px;
        }
        .summary-item {
            display: inline-block;
            margin-right: 30px;
        }
        .summary-label {
            font-weight: bold;
            color: #666;
        }
        .summary-value {
            color: #2563eb;
            font-size: 18px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🚤 DagatWise Boat Management</h1>
        <p>Boats Report - Generated on {{ now()->format('F d, Y h:i A') }}</p>
    </div>

    <div class="summary">
        <div class="summary-item">
            <span class="summary-label">Total Boats:</span>
            <span class="summary-value">{{ $boats->count() }}</span>
        </div>
        <div class="summary-item">
            <span class="summary-label">Total Trips/Day:</span>
            <span class="summary-value">{{ $boats->sum('trips_per_day') ?? 0 }}</span>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Boat Name</th>
                <th>Boat Type</th>
                <th>Trips per Day</th>
                <th>Location Notes</th>
            </tr>
        </thead>
        <tbody>
            @forelse($boats as $index => $boat)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $boat->name }}</td>
                    <td>{{ $boat->boatType?->name ?? 'N/A' }}</td>
                    <td>{{ $boat->trips_per_day ?? 'N/A' }}</td>
                    <td>{{ $boat->location_notes ?? 'N/A' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 20px; color: #999;">
                        No boats found in the current filter.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>DagatWise - Island Boat Management System</p>
        <p>© {{ date('Y') }} All Rights Reserved</p>
    </div>
</body>
</html>
