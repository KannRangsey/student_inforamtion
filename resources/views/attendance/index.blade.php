@extends('adminlte::page')

@section('title', 'Attendance List')

@section('content_header')
    <h1>Attendance Records</h1>
@stop

@section('content')

<!-- Filter Form -->
<form method="GET" action="{{ route('attendances.index') }}" class="form-inline mb-3">
    <!-- Time Filter -->
    <div class="form-group mr-2">
        <label for="time_id" class="mr-2">Select Time:</label>
        <select name="time_id" id="time_id" class="form-control">
            <option value="">-- All Times --</option>
            @foreach($times as $time)
                <option value="{{ $time->id }}" {{ request('time_id') == $time->id ? 'selected' : '' }}>
                    {{ $time->time }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- Academic Year Filter -->
    <div class="form-group mr-2">
        <label for="academic_year_id" class="mr-2">Academic Year:</label>
        <select name="academic_year_id" id="academic_year_id" class="form-control">
            <option value="">-- All Years --</option>
            @foreach($academicYears as $year)
                <option value="{{ $year->id }}" {{ request('academic_year_id') == $year->id ? 'selected' : '' }}>
                    {{ $year->year }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- Program Filter -->
    <div class="form-group mr-2">
        <label for="program_id" class="mr-2">Program:</label>
        <select name="program_id" id="program_id" class="form-control">
            <option value="">-- All Programs --</option>
            @foreach($programs as $program)
                <option value="{{ $program->id }}" {{ request('program_id') == $program->id ? 'selected' : '' }}>
                    {{ $program->name }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- Date Range -->
    <div class="form-group col-md-2">
        <label for="from">From:</label>
        <input type="date" name="from" id="from" value="{{ request('from') }}" class="form-control">
    </div>

    <div class="form-group col-md-2">
        <label for="to">To:</label>
        <input type="date" name="to" id="to" value="{{ request('to') }}" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">Filter</button>
</form>

<!-- Export & Print Buttons -->
<div class="mb-3">
    <a href="{{ route('attendances.exportExcel', request()->all()) }}" class="btn btn-success">
        <i class="fas fa-file-excel"></i> Export to Excel
    </a>

    <a href="{{ route('attendances.exportPDF', request()->all()) }}" class="btn btn-danger" target="_blank">
        <i class="fas fa-file-pdf"></i> Export to PDF
    </a>

    <button onclick="window.print()" class="btn btn-secondary">
        <i class="fas fa-print"></i> Print
    </button>
</div>

<!-- @if(request('time_id'))
    <p><strong>Filtered by Time:</strong> {{ $times->find(request('time_id'))->time ?? 'Unknown' }}</p>
@endif -->

@php
    use Carbon\Carbon;
    $currentMonth = now()->month;
    $currentYear = now()->year;
    $daysInMonth = Carbon::now()->daysInMonth;
@endphp

<div class="table-responsive" >
    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQZ7u8T1VKwbh_ab7DvuaCMymGfpHvJqJqLOA&s=10" alt="" width="250" style="max-height: 250px;">
    
    <h2 class="text-center" style="margin-top: 20px; font-weight: bold; font-size: 20px;">
        បញ្ចីអវត្តមានសិស្សប្រចាំខែ ({{ now()->format('F Y') }})
    </h2>

    <table class="table table-bordered text-center table-sm" style="color: black;">
        <thead>
            <tr>
                <th rowspan="2">ID</th>
                <th rowspan="2">NameKH</th>
                <th rowspan="2">Gender</th>
                <th rowspan="2">Phone</th>
                @for ($d = 1; $d <= $daysInMonth; $d++)
                    @php
                        $date = Carbon::create($currentYear, $currentMonth, $d);
                    @endphp
                    <th>{{ $date->format('D') }}</th> {{-- Short day: Mon, Tue, etc. --}}
                @endfor
            </tr>

            <tr>
                @for ($d = 1; $d <= $daysInMonth; $d++)
                    <th>{{ $d }}</th>
                @endfor
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td class="text-left">{{ $student->NameKH }}</td>
                    <td>{{ ucfirst($student->gender) }}</td>
                    <td>{{ $student->phone }}</td>
                    @for ($d = 1; $d <= $daysInMonth; $d++)
                        @php
                            $date = Carbon::createFromDate($currentYear, $currentMonth, $d)->format('Y-m-d');
                            $present = $student->attendances->contains('attendance_date', $date);
                        @endphp
                        <td>{{ $present ? '✓' : '' }}</td>
                    @endfor
                </tr>
            @empty
                <tr>
                    <td colspan="{{ 4 + $daysInMonth }}">No students found for the selected time.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@push('css')
<style>
    @media print {
        @page {
            size: A4 landscape; /* A4 paper in landscape orientation */
            margin: 1cm; /* Optional: adjust margin as needed */
        }

        .btn, .form-inline, .mb-3, nav, header, footer {
            display: none !important;
        }

        body {
            zoom: 80%;
        }

        table {
            font-size: 12px;
            border-collapse: collapse;
            width: 100%;
            border: 1px solid black;
            
        }
    }
</style>

@endpush

@stop
