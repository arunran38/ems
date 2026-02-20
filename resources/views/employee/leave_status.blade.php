@extends('layouts.employee')
@section('content')

<style>
    .status-container {
        padding: 20px;
        min-height: 80vh;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        border-radius: 15px;
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 20px;
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
        overflow: hidden;
    }

    .card-header-gradient {
        background: linear-gradient(45deg, #4e73df, #224abe);
        color: white;
        padding: 25px;
        border: none;
    }

    .table {
        margin-bottom: 0;
    }

    .table thead th {
        background-color: #f8f9fc;
        border-bottom: 2px solid #e3e6f0;
        color: #4e73df;
        text-transform: uppercase;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        padding: 15px;
    }

    .table tbody td {
        padding: 20px 15px;
        vertical-align: middle;
        color: #5a5c69;
        font-size: 0.9rem;
    }

    .badge-status {
        padding: 8px 12px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 0.75rem;
        text-transform: uppercase;
    }

    .bg-pending { background-color: #f6c23e; color: #fff; }
    .bg-approved { background-color: #1cc88a; color: #fff; }
    .bg-rejected { background-color: #e74a3b; color: #fff; }
</style>

<div class="status-container">
    <div class="d-flex justify-content-between align-items-center mb-4 ps-2">
        <div>
            <h3 class="fw-bold mb-0 text-dark"><i class="bi bi-list-check me-2 text-primary"></i>Leave Status</h3>
            <p class="text-muted small mb-0">Monitor the progress of your leave requests</p>
        </div>
        <a href="{{ route('leave_apply') }}" class="btn btn-primary rounded-pill shadow-sm">
            <i class="bi bi-plus-lg me-1"></i> Apply New Leave
        </a>
    </div>

    <div class="card glass-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Designation</th>
                            <th>Leave Type</th>
                            <th>From Date</th>
                            <th>To Date</th>
                            <th class="text-center">Days</th>
                            <th>Reason</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($leaves as $leave)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->designation }}</td>
                            <td class="fw-bold text-primary">{{ $leave->leave_type }}</td>
                            <td><i class="bi bi-calendar-event me-2"></i>{{ date('d M, Y', strtotime($leave->from_date)) }}</td>
                            <td><i class="bi bi-calendar-event-fill me-2"></i>{{ date('d M, Y', strtotime($leave->to_date)) }}</td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border">{{ $leave->number_of_days }} Days</span>
                            </td>
                            <td>
                                <span class="text-truncate d-inline-block" style="max-width: 200px;" title="{{ $leave->reason }}">
                                    {{ $leave->reason }}
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-status bg-{{ $leave->status == 'approved' ? 'success' : ($leave->status == 'rejected' ? 'danger' : 'warning') }}">
                                    <i class="bi {{ $leave->status == 'approved' ? 'bi-check-circle' : ($leave->status == 'rejected' ? 'bi-x-circle' : 'bi-hourglass-split') }} me-1"></i>
                                    {{ ucfirst($leave->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-3 opacity-25"></i>
                                No leave requests found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection