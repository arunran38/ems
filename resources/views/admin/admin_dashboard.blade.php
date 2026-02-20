@extends('layouts.admin')
@section('content')
            <div class="py-4">

                <h3 class="fw-bold mb-4"> Welcome {{ Auth::user()->name }}</h3>

                <div class="row g-4 mb-5">
                    <div class="col-md-3">
                        <div class="card stat-card text-center p-4 bg-primary text-white">
                            <h6>Total Employees</h6>
                            <h2>{{ $employeecount }}</h2>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stat-card text-center green p-4 bg-success">
                            <h6>Today Present</h6>
                            <h2>{{ $present }}</h2>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stat-card text-center orange p-4 bg-danger">
                            <h6>Total Leaves</h6>
                            <h2>{{$leaves}}</h2>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stat-card text-center orange p-4 bg-warning">
                            <h6>Pending Leaves</h6>
                            <h2>{{$pending}}</h2>
                        </div>
                    </div>
                </div>

                <h5 class="fw-bold mb-3">Quick Actions</h5>
                <div class="row g-4">

    <div class="col-lg-4 col-md-6">
        <div class="card text-center p-4 h-100 d-flex flex-column justify-content-center align-items-center">
            <div class="mb-3 rounded-3 d-inline-flex align-items-center justify-content-center "
                 style="width:60px;height:60px;">
                <i class="bi bi-person-plus fs-3 text-primary"></i>
            </div>
            <h6 class="fw-bold">Add Employee</h6>
            <p class="text-muted small">Register new employee</p>
            <a href="{{ route('add_employee') }}" class="btn btn-primary w-100">Add Employee</a>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="card text-center p-4 h-100 d-flex flex-column justify-content-center align-items-center">
            <div class="mb-3 rounded-3 d-inline-flex align-items-center justify-content-center"
                 style="width:60px;height:60px;background:#e9f7ef;">
                <i class="bi bi-cash-stack fs-3 text-success"></i>
            </div>
            <h6 class="fw-bold">Process Salary</h6>
            <p class="text-muted small">Manage monthly payments</p>
            <a href="{{ route('add_salary') }}" class="btn btn-success w-100">Add Salary</a>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="card text-center p-4 h-100 d-flex flex-column justify-content-center align-items-center">
            <div class="mb-3 rounded-3 d-inline-flex align-items-center justify-content-center"
                 style="width:60px;height:60px;background:#e6f9ff;">
                <i class="bi bi-file-earmark-text fs-3 text-info"></i>
            </div>
            <h6 class="fw-bold">Reports</h6>
            <p class="text-muted small">View comprehensive data</p>
            <a href="{{route('reports')}}" class="btn btn-info text-white w-100">View Reports</a>
        </div>
    </div>

</div>

            </div>
@endsection 