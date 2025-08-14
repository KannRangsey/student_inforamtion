@extends('adminlte::page')
@section('title', 'Student Result Form')

@section('content_header')
    <h1>Student Result Form</h1>

    @isset($selectedAcademicYear)
        <h3 style="text-align: center">
            Academic Year: <strong>{{ $selectedAcademicYear->year }}</strong>
        </h3>
    @endisset

    <!-- @if(request('from') && request('to'))
        <h5 class="text-center text-info">
            Filtered by Enrollment Date:
            <strong>{{ request('from') }}</strong> to <strong>{{ request('to') }}</strong>
        </h5>
    @endif -->

    <form method="GET" action="{{ route('scores.result') }}" class="mb-3 row">
        <div class="form-group col-md-2">
            <label for="from">From:</label>
            <input type="date" name="from" class="form-control" value="{{ request('from') }}">
        </div>

        <div class="form-group col-md-2">
            <label for="to">To:</label>
            <input type="date" name="to" class="form-control" value="{{ request('to') }}">
        </div>

        <div class="form-group col-md-3">
            <label for="academic_year_id">Academic Year:</label>
            <select name="academic_year_id" class="form-control" onchange="this.form.submit()">
                <option value="">-- Select Academic Year --</option>
                @foreach($academicYears as $year)
                    <option value="{{ $year->id }}" {{ request('academic_year_id') == $year->id ? 'selected' : '' }}>
                        {{ $year->year }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group col-md-3">
            <label for="program_id">Program:</label>
            <select name="program_id" class="form-control" onchange="this.form.submit()">
                <option value="">-- Select Program --</option>
                @foreach($programs as $program)
                    <option value="{{ $program->id }}" {{ request('program_id') == $program->id ? 'selected' : '' }}>
                        {{ $program->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group col-md-2 align-self-end">
            <button type="submit" class="btn btn-primary w-100">Filter</button>
        </div>
    </form>
@stop

@section('content')
    @if ($students->isNotEmpty())
        <div class="mb-3 d-flex justify-content-end">
            <a href="{{ route('scores.exportPdf', [
                'academic_year_id' => request('academic_year_id'),
                'program_id' => request('program_id'),
                'from' => request('from'),
                'to' => request('to')
            ]) }}" class="btn btn-danger mr-2" target="_blank">
                <i class="fas fa-file-pdf"></i> Export PDF
            </a>

            <button onclick="window.print()" class="btn btn-primary">
                <i class="fas fa-print"></i> Print
            </button>
        </div>

        <div class="card">
            <div class="card-body">
                <table class="table table-bordered text-center">
                    <thead style="background-color: #fef2c0;">
                        <tr>
                            <th rowspan="2">No</th>
                            <th rowspan="2">Name</th>
                            <th rowspan="2">Sex</th>
                            <!-- <th rowspan="2">Enrollment Date</th> -->
                            <th colspan="4">Score</th>
                            <th rowspan="2">Total</th>
                            <th rowspan="2">Average</th>
                            <th rowspan="2">Rank</th>
                            <th rowspan="2">Grade</th>
                        </tr>
                        <tr>
                            <th>Word</th>
                            <th>Excel</th>
                            <th>Power Point</th>
                            <th>Internet</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $ranked = collect();

                            if ($selectedAcademicYear) {
                                $ranked = $students->map(function($student) use ($selectedAcademicYear) {
                                    $score = $student->scores->firstWhere('academic_year_id', $selectedAcademicYear->id);
                                    $total = ($score->word ?? 0) + ($score->excel ?? 0) + ($score->power_point ?? 0) + ($score->internet ?? 0);
                                    $average = $total / 4;
                                    return [
                                        'student' => $student,
                                        'score' => $score,
                                        'total' => $total,
                                        'average' => $average,
                                    ];
                                })->sortByDesc('average')->values();

                                $ranked = $ranked->map(function($data, $index) {
                                    $data['rank'] = $index + 1;
                                    return $data;
                                });
                            }
                        @endphp


                        @foreach ($ranked as $key => $data)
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
                                <td style="text-align: left">{{ $student->NameKH }}</td>
                                <td>{{ $student->gender }}</td>
                                <!-- <td>{{ $student->enrollment_date }}</td> -->
                                <td>{{ $word }}</td>
                                <td>{{ $excel }}</td>
                                <td>{{ $power }}</td>
                                <td>{{ $internet }}</td>
                                <td>{{ $total }}</td>
                                <td>{{ number_format($avg, 2) }}</td>
                                <td>{{ $rank }}</td>
                                <td>{{ $grade }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="alert alert-info">
            Please select Academic Year, Program, and Date Range to view results.
        </div>
    @endif
@stop
