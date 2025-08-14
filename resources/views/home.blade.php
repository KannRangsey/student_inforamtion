@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Dashboard</h1>
@stop

@section('content')
<div class="container-fluid">

    <!-- Filter form -->
    <form method="GET" action="{{ route('home') }}" class="mb-4 form-inline">
        <label for="from_date" class="mr-2">From:</label>
        <input type="date" id="from_date" name="from_date" class="form-control mr-3"
            value="{{ $fromDate ?? now()->startOfMonth()->toDateString() }}">
        <label for="to_date" class="mr-2">To:</label>
        <input type="date" id="to_date" name="to_date" class="form-control mr-3"
            value="{{ $toDate ?? now()->toDateString() }}">
        <button type="submit" class="btn btn-primary btn-sm mr-2">Filter</button>
        <a href="{{ route('home') }}" class="btn btn-secondary btn-sm">Reset</a>
    </form>

    <!-- Statistics Row -->
    <div class="row">
        <!-- Total Teachers -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $teachers_count }}</h3>
                    <p>Total Teachers</p>
                </div>
                <div class="icon">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
            </div>
        </div>

        <!-- Total Students -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-secondary">
                <div class="inner">
                    <h3>{{ $total_students }}</h3>
                    <p>Total Students (Enrolled in Month)</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>

        <!-- Male Students -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3>{{ $total_male }}</h3>
                    <p>Male Students</p>
                </div>
                <div class="icon">
                    <i class="fas fa-male"></i>
                </div>
            </div>
        </div>

        <!-- Female Students -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ $total_female }}</h3>
                    <p>Female Students</p>
                </div>
                <div class="icon">
                    <i class="fas fa-female"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Students by Type -->
    <div class="row">
        @foreach($students_by_type as $row)
            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h4>{{ $row['type_name'] }}</h4>
                        <p>Students: {{ $row['total'] }}</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-id-badge"></i>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <!-- Students by Nationality -->
    <div class="row">
        @foreach($students_by_nationality as $row)
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h4>{{ $row['nationality_name'] }}</h4>
                        <p>Students: {{ $row['total'] }}</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-flag"></i>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <!-- Students by Gender Chart -->
    <div class="card mt-4" style="max-width: 400px; margin: auto; margin-left: 20px;">              
        <div class="card-body text-center">
            <canvas id="genderChart" style="width: 250px; height: 250px;"></canvas>
        </div>
       
    </div>
   

     
    

</div>
@endsection

@section('css')
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const genderCtx = document.getElementById('genderChart').getContext('2d');
    const genderChart = new Chart(genderCtx, {
        type: 'pie',
        data: {
            labels: ['Male', 'Female'],
            datasets: [{
                data: [{{ $total_male }}, {{ $total_female }}],
                backgroundColor: ['#007bff', '#e83e8c']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>
@endsection
