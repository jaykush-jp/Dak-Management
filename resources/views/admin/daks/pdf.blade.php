<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Dak Register PDF</title>
    <style>
        body {
            font-family: 'dejavusans', sans-serif;
            /* ✅ default Latin */
            font-size: 11px;
        }

        h2 {
            text-align: center;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table,
        th,
        td {
            border: 1px solid #000;
        }

        th,
        td {
            padding: 5px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #f2f2f2;
            font-weight: bold;
        }

        .status-pending {
            color: #c00;
        }

        .status-progress {
            color: #d97706;
        }

        .status-completed {
            color: #16a34a;
        }
    </style>
</head>

<body>

    <h2>डाक रजिस्टर / Dak Register Report</h2>
    <p style="text-align:right; font-size:10px;">
        Generated: {{ \Carbon\Carbon::now()->format('d-m-Y h:i A') }}
    </p>

    <table>
        <thead>
            <tr>
                <th>क्रम<br>Sr.No</th>
                <th>स्रोत<br>Source</th>
                <th>पत्रांक<br>Letter No</th>
                <th>दिनांक<br>Date</th>
                <th>संदर्भ<br>Subject</th>
                <th>उपयोगकर्ता<br>User</th>
                <th>स्थिति<br>Status</th>
                {{-- <th>प्राथमिकता<br>Priority</th> --}}
            </tr>
        </thead>
        <tbody>
            @foreach ($daks as $index => $dak)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ ucfirst($dak->type) }}</td>
                    <td>{{ $dak->letter_number }}</td>
                    <td>{{ $dak->received_date }}</td>
                    <td>{{ $dak->subject }}</td>
                    <td>{{ $dak->user->name ?? '-' }}</td>
                    <td class="status-{{ strtolower(str_replace(' ', '', $dak->status ?? '')) }}">
                        {{ $dak->status }}
                    </td>
                    {{-- <td>{{ $dak->priority_days ?? '-' }}</td> --}}
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>