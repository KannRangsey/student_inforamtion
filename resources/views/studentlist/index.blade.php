@extends('adminlte::page')

@section('title', 'Student Report by Year')

@section('content_header')
    <h1>Student Report by Academic Year</h1>
@stop

@section('content')
<form method="GET" action="{{ route('studentlist.index') }}" class="form-inline mb-3 row">
    <div class="form-group col-md-3">
        <label for="academic_year_id" class="mr-2">Select Year:</label>
        <select name="academic_year_id" id="academic_year_id" class="form-control" required>
            <option value="">-- Select Academic Year --</option>
            @foreach($academicyear as $year)
                <option value="{{ $year->id }}" {{ $selectedYearId == $year->id ? 'selected' : '' }}>
                    {{ $year->year }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group col-md-2">
        <label for="from">From:</label>
        <input type="date" name="from" id="from" value="{{ request('from') }}" class="form-control">
    </div>

    <div class="form-group col-md-2">
        <label for="to">To:</label>
        <input type="date" name="to" id="to" value="{{ request('to') }}" class="form-control">
    </div>

    <div class="form-group col-md-3">
        <label for="program_id" class="mr-2">Select Class:</label>
        <select name="program_id" id="program_id" class="form-control">
            <option value="">-- All Class --</option>
            @foreach($programs as $program)
                <option value="{{ $program->id }}" {{ (isset($selectedProgramId) && $selectedProgramId == $program->id) ? 'selected' : '' }}>
                    {{ $program->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group col-md-2 align-self-end d-flex">
        <button type="submit" class="btn btn-primary mr-2">
            <i class="fas fa-filter"></i>
        </button>

        <a href="{{ route('studentlist.excel', request()->all() ?? '') }}" class="btn btn-success">
            <i class="fas fa-file-excel"></i>
        </a>

        <a href="{{ route('studentlist.pdf', request()->all()) }}" class="btn btn-danger ml-2">
            <i class="fas fa-file-pdf"></i>
        </a>
    </div>

</form>

@if($students->count() > 0)
    <div class="card">
        <div class="card-header">
            Student List for Academic Year: {{ optional($students->first()->academicYear)->year ?? 'N/A' }}
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered table-striped table-hover mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NameKH</th>
                        <th>NameEN</th>
                        <th>Gender</th>
                        <th>Date of Birth</th>
                        <th>Nationality</th>
                        <th>Type</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Photo</th>
                        <!-- <th>Actions</th> -->
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $index => $student)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $student->NameKH }}</td>
                            <td>{{ $student->NameEN }}</td>
                            <td>{{ ucfirst($student->gender) }}</td>
                            <td>{{ optional($student->date_of_birth)->format('Y-m-d') }}</td>
                            <td>{{ optional($student->nationality)->name ?? '-' }}</td>
                            <td>{{ optional($student->studentType)->name ?? '-' }}</td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->phone }}</td>
                            <td>
                                @if($student->image)
                                    <img src="{{ asset('storage/' . $student->image) }}" alt="Student Image" width="50" height="50" style="object-fit: cover; border-radius: 4px;">
                                @else
                                    No Image
                                @endif
                            </td>
                            <!-- <td>
                                <a href="#" class="btn btn-info btn-sm">View</a>
                            </td> -->
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3 ml-2">
        {{ $students->links() }}
    </div>
@elseif($selectedYearId)
    <div class="alert alert-info mt-3">No students found for this academic year.</div>
@endif

{{-- Summary Cards --}}
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">សិស្សសរុប</h5>
                <p class="card-text display-6">{{ $students->total() }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-success mb-3 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">សិស្សស្រីសរុប</h5>
                <p class="card-text display-6">{{ $totalFemaleStudents }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-info mb-3 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">សិស្សប្រុសសរុប</h5>
                <p class="card-text display-6">{{ $totalMaleStudents }}</p>
            </div>
        </div>
    </div>

    @foreach($nationalityCounts as $nat)
        <div class="col-md-3">
            <div class="card text-white bg-dark mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">{{ $nat['name'] }}</h5>
                    <p class="card-text display-6">{{ $nat['count'] }}</p>
                </div>
            </div>
        </div>
    @endforeach

    @foreach($studentTypeCounts as $stdty)
        <div class="col-md-3">
            <div class="card text-white bg-dark mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">{{ $stdty['name'] }}</h5>
                    <p class="card-text display-6">{{ $stdty['count'] }}</p>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="mt-3">
    <a href="{{ route('studentlist.index') }}" class="btn btn-primary">Back</a>
</div>
@stop
