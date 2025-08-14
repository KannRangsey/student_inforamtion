<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Student Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid black; padding: 5px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>
    <h2>Student Report</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>NameKH</th>
                <th>NameEN</th>
                <th>Gender</th>
                <th>DOB</th>
                <th>Nationality</th>
                <th>Type</th>
                <th>Email</th>
                <th>Phone</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $index => $student)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $student->NameKH }}</td>
                    <td>{{ $student->NameEN }}</td>
                    <td>{{ ucfirst($student->gender) }}</td>
                    <td>{{ optional($student->date_of_birth)->format('Y-m-d') }}</td>
                    <td>{{ optional($student->nationality)->NameKH ?? '-' }}</td>
                    <td>{{ optional($student->studentType)->nameEN ?? '-' }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->phone }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
