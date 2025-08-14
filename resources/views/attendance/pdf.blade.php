@php
    use Carbon\Carbon;
@endphp

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Attendance Report</title>
    <style>
        body {
            font-family: 'DejaVu Sans', 'Khmer OS', sans-serif;
            font-size: 10px;
        }

        .logo {
            width: 200px;
            height: 50px;
        }

        .header {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            border-color: #000000;
        }

        th, td {
            border: 1px solid #999;
            text-align: center;
            padding: 2px;
        }

        th {
            background-color: #f1f1f1;
        }

        .weekend {
            color: red;
        }

        .title {
            font-size: 14px;
            font-weight: bold;
        }

        .text-left {
            text-align: left;
        }
    </style>
</head>
<body>

    <table style="border: none;">
          
        <img src="{{ public_path('vendor/adminlte/dist/img/logo1.png') }}" class="logo">
           
        <tr style="border: none;">
            <td class="header" style="border: none;">
                <div class="title">Attendance Report ({{ Carbon::create($year, $month)->format('F Y') }})</div>
                @if (isset($programId))
                    <div>Program: {{ $programs->firstWhere('id', $programId)->name ?? '' }}</div>
                @endif
                @if (isset($timeId))
                    <div>Time: {{ $times->firstWhere('id', $timeId)->time ?? '' }}</div>
                @endif
                
            </td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th rowspan="2">ID</th>
                <th rowspan="2">NameEN</th>
                <th rowspan="2">Gender</th>
                <th rowspan="2">Phone</th>
                
                @for ($d = 1; $d <= $daysInMonth; $d++)
                    @php $date = Carbon::create($year, $month, $d); @endphp
                    <th class="{{ in_array($date->dayOfWeek, [0,6]) ? 'weekend' : '' }}">
                        {{ $date->format('D') }}
                    </th>
                @endfor
            </tr>
            <tr>
                @for ($d = 1; $d <= $daysInMonth; $d++)
                    @php $date = Carbon::create($year, $month, $d); @endphp
                    <th>{{ $d }}</th>
                @endfor
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $student)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td class="text-left">{{ $student->NameEN }}</td>
                <td>{{ $student->gender }}</td>
                <td>{{ $student->phone }}</td>
                @for ($d = 1; $d <= $daysInMonth; $d++)
                    @php
                        $dateStr = Carbon::create($year, $month, $d)->format('Y-m-d');
                        $present = $student->attendances->contains('date', $dateStr);
                    @endphp
                    <td>{{ $present ? '✓' : '' }}</td>
                @endfor
            </tr>
            @endforeach

        </tbody>
    </table>
</body>
</html>
