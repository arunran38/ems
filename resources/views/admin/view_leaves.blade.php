@extends('layouts.admin')
@section('content')
<div class="container-fluid px-4 py-3">

  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h3 class="fw-bold mb-0 text-dark">Leave Management</h3>
      <p class="text-muted small mb-0">Approve or reject employee leave requests</p>
    </div>
    <span class="badge bg-primary fs-6 px-3 py-2 shadow-sm rounded-pill">
      <i class="bi bi-calendar3 me-1"></i> {{ date('l, d M Y') }}
    </span>
  </div>

  {{-- Alert Messages --}}
  @if (session('success'))
      <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
          <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
  @endif

  <!-- Filter Form -->
  <div class="card shadow-sm border-0 mb-4 rounded-4">
    <div class="card-body p-4">
      <form id="leave-filter-form" action="{{ route('view_leaves_admin') }}" method="GET" class="row g-3 align-items-end">
        
        <!-- Employee Search -->
        <div class="col-md-4">
          <label class="form-label fw-semibold text-dark">Employee Name</label>
          <div class="input-group shadow-sm">
            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
            <input type="text" name="employee_name" id="employee-name-search" 
                   class="form-control border-start-0 py-2" placeholder="Search by name..." 
                   value="{{ $employee_name ?? '' }}" onkeyup="debounceFilter()" autocomplete="off">
          </div>
        </div>

        <!-- Status Filter -->
        <div class="col-md-3">
          <label class="form-label fw-semibold text-dark">Status</label>
          <select name="status" id="status-filter" class="form-select shadow-sm py-2" onchange="filterLeaves()">
            <option value="all" {{ ($status ?? '') == 'all' ? 'selected' : '' }}>All Requests</option>
            <option value="pending" {{ ($status ?? 'pending') == 'pending' ? 'selected' : '' }}>Pending Only</option>
            <option value="approved" {{ ($status ?? '') == 'approved' ? 'selected' : '' }}>Approved</option>
            <option value="rejected" {{ ($status ?? '') == 'rejected' ? 'selected' : '' }}>Rejected</option>
          </select>
        </div>

        <!-- Year -->
        <div class="col-md-3">
          <label class="form-label fw-semibold text-dark">Year</label>
          <select name="year" id="year-filter" class="form-select shadow-sm py-2" onchange="filterLeaves()">
            <option value="all" {{ ($selected_year ?? '') == 'all' ? 'selected' : '' }}>All Years</option>
            @for ($i = date('Y'); $i >= date('Y') - 2; $i--)
                <option value="{{ $i }}" {{ ($selected_year ?? '') == $i ? 'selected' : '' }}>{{ $i }}</option>
            @endfor
          </select>
        </div>

        <!-- Reset Button -->
        <div class="col-md-2 d-grid">
          <button type="button" onclick="resetFilters()" class="btn btn-light border py-2 shadow-sm">
            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Leave Table -->
  <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="bg-light">
            <tr>
              <th class="ps-4 py-3">Name</th>
              <th class="py-3">Designation</th>
              <th class="py-3">Leave Type</th>
              <th class="py-3">From Date</th>
              <th class="py-3">To Date</th>
              <th class="py-3">Duration</th>
              <th class="py-3">Reason</th>
              <th class="py-3">Status</th>
              <th class="text-end pe-4 py-3">Actions</th>
            </tr>
          </thead>
          <tbody id="leave-table-body">
            @include('admin.partials.leave_table_rows')
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>

<script>
let debounceTimer;

// Prevent form submission and use AJAX instead
$('#leave-filter-form').on('submit', function(e) {
    e.preventDefault();
    filterLeaves();
});

function debounceFilter() {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
        filterLeaves();
    }, 300);
}

function resetFilters() {
    $('#employee-name-search').val('');
    $('#status-filter').val('pending');
    $('#year-filter').val('{{ date('Y') }}');
    filterLeaves();
}

function filterLeaves() {
    const name = $('#employee-name-search').val();
    const status = $('#status-filter').val();
    const year = $('#year-filter').val();

    $.ajax({
        url: "{{ route('view_leaves_admin') }}",
        type: "GET",
        data: {
            employee_name: name,
            status: status,
            year: year
        },
        success: function(response) {
            $('#leave-table-body').html(response);
        },
        error: function(xhr) {
            console.error("Filter failed:", xhr.responseText);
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
  .form-select, .form-control {
    border-radius: 8px;
    border: 1px solid #e9ecef;
  }
  .form-select:focus, .form-control:focus {
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.05);
  }
</style>
@endsection
