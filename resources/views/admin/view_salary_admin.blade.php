@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 py-3">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0 text-dark">Salary Management</h3>
            <p class="text-muted small mb-0">View and track employee salary records</p>
        </div>
        <span class="badge bg-primary fs-6 px-3 py-2 shadow-sm rounded-pill">
            <i class="bi bi-cash-stack me-1"></i> {{ date('l, d M Y') }}
        </span>
    </div>

    {{-- Alert Messages --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filter Section -->
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body p-4">
            <form id="salary-filter-form" action="{{ route('view_salary_admin') }}" method="GET" class="row g-3 align-items-end">
                <!-- Employee Name -->
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted">Employee Name</label>
                    <input type="text" name="employee_name" id="employee-name-search" class="form-control border-light-subtle shadow-none" 
                           placeholder="Type to search..." value="{{ request('employee_name') }}" onkeyup="debounceFilter()" autocomplete="off">
                </div>

                <!-- Designation -->
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted">Designation</label>
                    <select name="designation" id="designation-filter" class="form-select border-light-subtle shadow-none" onchange="filterSalary()">
                        <option value="">All Designations</option>
                        @foreach($designations as $designation)
                            <option value="{{ $designation }}" {{ request('designation') == $designation ? 'selected' : '' }}>
                                {{ $designation }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Month -->
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted">Month</label>
                    <select name="month" id="month-filter" class="form-select border-light-subtle shadow-none" onchange="filterSalary()">
                        <option value="">All Months</option>
                        @php
                            $months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
                        @endphp
                        @foreach($months as $month)
                            <option value="{{ $month }}" {{ request('month') == $month ? 'selected' : '' }}>
                                {{ $month }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Year -->
                <div class="col-md-2">
                    <label class="form-label small fw-bold text-muted">Year</label>
                    <select name="year" id="year-filter" class="form-select border-light-subtle shadow-none" onchange="filterSalary()">
                        <option value="">All Years</option>
                        @foreach($years as $year)
                            <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endforeach
                        @if(!in_array(date('Y'), $years->toArray()))
                             <option value="{{ date('Y') }}" {{ request('year') == date('Y') ? 'selected' : '' }}>
                                {{ date('Y') }}
                            </option>
                        @endif
                    </select>
                </div>

                <!-- Filter Button -->
                <div class="col-md-2">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100 fw-bold shadow-sm">
                            <i class="bi bi-funnel me-1"></i> Filter
                        </button>
                        <a href="{{ route('view_salary_admin') }}" class="btn btn-light border w-100 fw-bold shadow-sm {{ request()->anyFilled(['employee_name', 'designation', 'month', 'year']) ? '' : 'd-none' }}" id="clear-btn">
                            <i class="bi bi-x-lg me-1"></i> Clear
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Salary Table -->
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3">Month</th>
                            <th class="py-3">Year</th>
                            <th class="py-3">Employee Details</th>
                            <th class="py-3">Basic Pay</th>
                            <th class="py-3">Allowances (DA)</th>
                            <th class="py-3">Deductions</th>
                            <th class="py-3 fw-bold text-primary">Net Salary</th>
                        </tr>
                    </thead>
                    <tbody id="salary-table-body">
                        @include('admin.partials.salary_table_rows')
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
let debounceTimer;

function debounceFilter() {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
        filterSalary();
    }, 300);
}

function filterSalary() {
    const name = $('#employee-name-search').val();
    const designation = $('#designation-filter').val();
    const month = $('#month-filter').val();
    const year = $('#year-filter').val();

    // Show/hide clear button
    if (name || designation || month || year) {
        $('#clear-btn').removeClass('d-none');
    } else {
        $('#clear-btn').addClass('d-none');
    }

    $.ajax({
        url: "{{ route('view_salary_admin') }}",
        type: "GET",
        data: {
            employee_name: name,
            designation: designation,
            month: month,
            year: year
        },
        success: function(response) {
            $('#salary-table-body').html(response);
        },
        error: function(xhr) {
            console.error("Search failed:", xhr.responseText);
        }
    });
}
</script>

<style>
  .card { border-radius: 12px; }
  .table thead th { 
    font-size: 0.8rem; 
    text-transform: uppercase; 
    letter-spacing: 0.8px;
    font-weight: 700;
    color: #495057;
  }
</style>
@endsection
