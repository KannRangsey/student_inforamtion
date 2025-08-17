<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Student Results PDF</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 20px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        h2, h4 {
            text-align: center;
            margin: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }

        .header-info {
            margin-bottom: 20px;
            text-align: center;
        }

        .signature {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
            font-size: 12px;
        }

        .signature div {
            text-align: center;
            width: 200px;
        }

        .logo {
            width: 200px;
            height: 50px;
        }

        .thead-dark th {
            background-color: #afe3fb;
            color: #342d95;
        }
    </style>
</head>
<body>

    <img src="{{ public_path('vendor/adminlte/dist/img/logo1.png') }}" class="logo">

    <h2>Student Result Report</h2>
    <h4>Academic Year: {{ $selectedAcademicYear->year }}</h4>

    <table>
        <thead class="thead-dark">
            <tr>
                <th rowspan="2">No</th>
                <th rowspan="2">Name</th>
                <th rowspan="2">Sex</th>
                <th colspan="4">Score</th>
                <th rowspan="2">Total</th>
                <th rowspan="2">Avg</th>
                <th rowspan="2">Rank</th>
                <th rowspan="2">Grade</th>
            </tr>
            <tr>
                <th>Word</th>
                <th>Excel</th>
                <th>PowerPoint</th>
                <th>Internet</th>
            </tr>
        </thead>
        <tbody>
            @php
                $ranked = $students->map(function($student) {
                    $score = $student->scores->first(); // Already filtered by academic year in controller

                    if (!$score) return null;

                    $total = ($score->word ?? 0) + ($score->excel ?? 0) + ($score->power_point ?? 0) + ($score->internet ?? 0);
                    $average = $total / 4;

                    return [
                        'student' => $student,
                        'score' => $score,
                        'total' => $total,
                        'average' => $average,
                    ];
                })->filter()->sortByDesc('average')->values();

                $ranked = $ranked->map(function($data, $index) {
                    $data['rank'] = $index + 1;
                    return $data;
                });
            @endphp

            @forelse ($ranked as $key => $data)
                @php
                    $student = $data['student'];
                    $score = $data['score'];
                    $word = $score->word ?? 0;
                    $excel = $score->excel ?? 0;
                    $power = $score->power_point ?? 0;
                    $internet = $score->internet ?? 0;
                    $total = $data['total'];
                    $avg = $data['average'];
                    $rank = $data['rank'];

                    if ($avg >= 50) $grade = 'A';
                    elseif ($avg >= 45) $grade = 'B';
                    elseif ($avg >= 40) $grade = 'C';
                    elseif ($avg >= 35) $grade = 'D';
                    elseif ($avg >= 25) $grade = 'E';
                    else $grade = 'F';
                @endphp
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td style="text-align: left;font-family: 'khmeros';">{{ $student->NameKH }}</td>
                    <td>{{ ucfirst($student->gender) }}</td>
                    <td>{{ $word }}</td>
                    <td>{{ $excel }}</td>
                    <td>{{ $power }}</td>
                    <td>{{ $internet }}</td>
                    <td>{{ $total }}</td>
                    <td>{{ number_format($avg, 2) }}</td>
                    <td>{{ $rank }}</td>
                    <td>{{ $grade }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11">No student results found for this academic year and enrollment date range.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="signature">
        <div>
            <p>Prepared By</p>
            <br><br>
            ______________________
        </div>
        <div>
            <p>Approved By</p>
            <br><br>
            ______________________
        </div>
    </div>

</body>
</html>
