@extends('adminlte::page')

@section('title', 'Insert Scores')

@section('content')
<div class="container">
    <h3>
        Select Academic Year:
        <strong>{{ $selectedAcademicYear->year ?? 'N/A' }}</strong>
    </h3>

    {{-- Filters: Academic Year and Program --}}
    <form method="GET" action="{{ route('scores.index') }}" class="mb-3 row">
        
        <div class="col-md-3">
            <label>Academic Year</label>
            <select name="academic_year_id" class="form-control" onchange="this.form.submit()">
                <option value="">-- Select Academic Year --</option>
                @foreach($academicYears as $year)
                    <option value="{{ $year->id }}" {{ $selectedYearId == $year->id ? 'selected' : '' }}>
                        {{ $year->year }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label>Program</label>
            <select name="program_id" class="form-control" onchange="this.form.submit()">
                <option value="">-- Select Program --</option>
                @foreach($programs as $program)
                    <option value="{{ $program->id }}" {{ $selectedProgramId == $program->id ? 'selected' : '' }}>
                        {{ $program->name }}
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
       

        <div class="col-md-12 mt-2">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('scores.index') }}" class="btn btn-secondary">Reset</a>
        </div>

</form>
    {{-- Success message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Validation errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Scores submission form --}}
    <form id="scoresForm" method="POST" action="{{ route('scores.storeScores') }}">
        @csrf
        <input type="hidden" name="academic_year_id" value="{{ $selectedYearId }}">

        <table class="table table-bordered text-center">
            <thead class="bg-warning">
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Word</th>
                    <th>Excel</th>
                    <th>Power Point</th>
                    <th>Internet</th>
                    <!-- <th>Actions</th> {{-- New column --}} -->
                </tr>
            </thead>
            <tbody>
                @foreach($students as $index => $student)
                    @php
                        $score = $student->scores->first();
                    @endphp
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td style="text-align: left">{{ $student->NameKH }}</td>
                        <td>{{ $student->gender }}</td>

                        {{-- Hidden student id for form --}}
                        <td>
                            <input type="hidden" name="student_ids[]" value="{{ $student->id }}">
                            <input type="number" name="word[]" value="{{ old('word.'.$index, $score->word ?? '') }}" class="form-control" min="0">
                        </td>
                        <td><input type="number" name="excel[]" value="{{ old('excel.'.$index, $score->excel ?? '') }}" class="form-control" min="0"></td>
                        <td><input type="number" name="power_point[]" value="{{ old('power_point.'.$index, $score->power_point ?? '') }}" class="form-control" min="0"></td>
                        <td><input type="number" name="internet[]" value="{{ old('internet.'.$index, $score->internet ?? '') }}" class="form-control" min="0"></td>

                    </tr>
                @endforeach
            </tbody>
        </table>

        <button type="submit" class="btn btn-success">Save Scores</button>
    </form>
</div>

<script>
    // Optionally reset the form after submit (page reloads anyway)
    document.getElementById('scoresForm').addEventListener('submit', function() {
        setTimeout(() => this.reset(), 100);
    });
</script>
@endsection
