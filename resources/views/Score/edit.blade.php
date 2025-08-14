@extends('adminlte::page')
@section('title', 'Edit Score')

@section('content')
<div class="container mt-4">
    <h3>Edit Score for {{ $student->NameKH }}</h3>

    <form action="{{ route('scores.updateScores', ['studentId' => $student->id, 'academicYearId' => $academicYearId]) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Word</label>
            <input type="number" name="word" class="form-control" value="{{ $score->word ?? '' }}">
        </div>

        <div class="form-group">
            <label>Excel</label>
            <input type="number" name="excel" class="form-control" value="{{ $score->excel ?? '' }}">
        </div>

        <div class="form-group">
            <label>PowerPoint</label>
            <input type="number" name="power_point" class="form-control" value="{{ $score->power_point ?? '' }}">
        </div>

        <div class="form-group">
            <label>Internet</label>
            <input type="number" name="internet" class="form-control" value="{{ $score->internet ?? '' }}">
        </div>

        <button type="submit" class="btn btn-success mt-3">Update</button>
    </form>
</div>
@endsection
