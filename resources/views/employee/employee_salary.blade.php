@extends('layouts.employee')

@section('content')
<div class="container-fluid px-4 py-3">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0 text-dark">My Salary Records</h3>
        </div>
        <span class="badge bg-primary fs-6 px-3 py-2 shadow-sm rounded-pill">
            <i class="bi bi-person-badge me-1"></i> {{ auth()->user()->name }}
        </span>
    </div>

    <!-- Employee Info -->
    <div class="mb-3 small text-muted">
        <strong>Name:</strong> {{ auth()->user()->name }} &nbsp; | &nbsp;
        <strong>Designation:</strong> {{ auth()->user()->designation }}
    </div>

    <!-- Salary Table Card -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 salary-table">

                    <thead class="table-light">
                        <tr class="text-muted small text-uppercase">
                            <th>Month</th>
                            <th>Year</th>
                            <th>Basic Pay</th>
                            <th>DA</th>
                            <th>Deductions</th>
                            <th class="text-primary">Net Salary</th>
                            <th>Generated On</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($salaries as $salary)
                            <tr>
                                <td class="fw-semibold">
                                    {{ \Carbon\Carbon::parse($salary->salary_month)->format('F') }}
                                </td>
                                <td>
                                    {{ \Carbon\Carbon::parse($salary->Year)->format('Y') }}
                                </td>
                                <td>₹{{ number_format($salary->basic_pay, 2) }}</td>
                                <td>₹{{ number_format($salary->allowances, 2) }}</td>
                                <td class="text-danger">
                                    -₹{{ number_format($salary->deductions, 2) }}
                                </td>
                                <td class="fw-bold text-primary fs-5">
                                    ₹{{ number_format($salary->net_salary, 2) }}
                                </td>
                                <td class="text-muted small">
                                    {{ $salary->created_at->format('d M Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="bi bi-cash-stack fs-2 d-block mb-2 opacity-25"></i>
                                        <h6 class="fw-bold">No Salary Records Yet</h6>
                                        <p class="small mb-0">
                                            Your monthly salary information will appear here once processed.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>
    </div>

</div>

<style>
/* Table Styling */
.salary-table thead th {
    font-weight: 600;
    letter-spacing: 0.5px;
    font-size: 13px;
}

.salary-table tbody tr {
    transition: all 0.2s ease;
}

.salary-table tbody tr:hover {
    background: #f8f9fa;
    transform: scale(1.005);
}

.salary-table td, 
.salary-table th {
    padding: 14px 18px;
    vertical-align: middle;
}

/* Blue side border for month column */
.salary-table tbody tr td:first-child {
    border-left: 4px solid #0d6efd;
}

/* Rounded corners */
.rounded-4 { border-radius: 1rem !important; }
</style>
@endsection
