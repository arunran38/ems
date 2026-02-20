@extends('layouts.employee')
@section('content')
 <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold mb-0">Welcome, Employee</h3>
                    <p class="text-muted small mb-0">Employee Portal Overview</p>
                </div>
                <span class="badge bg-primary fs-6 px-3 py-2">
                    {{ date('l, d M Y') }}
                </span>
            </div>

            <!-- Dashboard Cards -->
            <div class="row g-4">

                <div class="col-md-6 col-lg-3">
                    <div class="card text-center p-4 shadow-sm border-0">
                        <i class="bi bi-clock-history fs-2 text-primary mb-2"></i>
                        <h6 class="fw-bold">Attendance</h6>
                        <p class="text-muted small">Check in daily</p>
                        <a href="{{route('mark_attendance')}}" class="btn btn-primary btn-sm">Mark Now</a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card text-center p-4 shadow-sm border-0">
                        <i class="bi bi-calendar-plus fs-2 text-danger mb-2"></i>
                        <h6 class="fw-bold">Apply Leave</h6>
                        <p class="text-muted small">Request time off</p>
                        <a href="{{route('leave_apply')}}" class="btn btn-outline-danger btn-sm">Apply</a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card text-center p-4 shadow-sm border-0">
                        <i class="bi bi-info-circle fs-2 text-info mb-2"></i>
                        <h6 class="fw-bold">Leave Status</h6>
                        <p class="text-muted small">Track requests</p>
                        <a href="{{route('leave_status')}}" class="btn btn-outline-info btn-sm">View</a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card text-center p-4 shadow-sm border-0">
                        <i class="bi bi-cash-coin fs-2 text-warning mb-2"></i>
                        <h6 class="fw-bold">My Salary</h6>
                        <p class="text-muted small">View details</p>
                        <a href="{{route('employee_salary')}}" class="btn btn-outline-warning btn-sm">View</a>
                    </div>
                </div>

            </div>
@endsection