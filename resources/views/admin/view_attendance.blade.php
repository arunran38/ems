@extends('layouts.admin')
@section('content')
<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Employee Attendance</h3>
    <span class="badge bg-primary fs-6">
        {{ date('F Y', mktime(0, 0, 0, $selected_month, 1, $selected_year)) }}
    </span>
  </div>

  <div class="card shadow-sm mb-4">
    <div class="card-body">
      <form id="attendance-filter-form" action="{{ route('view_attendance_admin') }}" method="GET" class="row g-3 align-items-end">
        <!-- Employee Name (Custom AJAX OnKeyUp) -->
        <div class="col-md-3">
          <label class="form-label">Employee Name</label>
          <input type="text" name="employee_name" id="employee-name-search" 
                 class="form-control" placeholder="Type to search..." 
                 onkeyup="debounceFilter()" autocomplete="off">
          {{-- Legacy hidden select for compatibility if needed, but we'll use the input primarily --}}
          <input type="hidden" name="user_id" value="all">
        </div>

        <!-- Designation -->
        <div class="col-md-3">
          <label class="form-label">Designation</label>
          <select name="designation" id="designation-filter" class="form-select" onchange="filterAttendance()">
            <option value="all" {{ $selected_designation == 'all' ? 'selected' : '' }}>All Designations</option>
            @foreach($designations as $designation)
            <option value="{{ $designation }}" {{ $selected_designation == $designation ? 'selected' : '' }}>{{ $designation }}</option>
            @endforeach
          </select>
        </div>  

        <!-- Month -->
        <div class="col-md-2">
          <label class="form-label">Month</label>
          <select name="month" id="month-filter" class="form-select" onchange="filterAttendance()">
            @for ($i = 1; $i <= 12; $i++)
                <option value="{{ sprintf('%02d', $i) }}" {{ $selected_month == sprintf('%02d', $i) ? 'selected' : '' }}>
                    {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                </option>
            @endfor
          </select>
        </div>

        <!-- Year -->
        <div class="col-md-2">
          <label class="form-label">Year</label>
          <select name="year" id="year-filter" class="form-select" onchange="filterAttendance()">
            @for ($i = date('Y'); $i >= date('Y') - 2; $i--)
                <option value="{{ $i }}" {{ $selected_year == $i ? 'selected' : '' }}>{{ $i }}</option>
            @endfor
          </select>
        </div>

        <!-- Filter Button (Optional now but kept for UI) -->
        <div class="col-md-2 d-grid">
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-funnel"></i> Filter
          </button>
        </div>
      </form>
    </div>
  </div>

  <div class="card shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Date</th>
            <th>Employee</th>
            <th>Designation</th>
            <th>Login Time</th>
            <th class="text-end">Status</th>
          </tr>
        </thead>
        <tbody id="attendance-table-body">
          @include('admin.partials.attendance_table_rows')
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
let debounceTimer;

function debounceFilter() {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
        filterAttendance();
    }, 300); // 300ms delay
}

function filterAttendance() {
    const name = $('#employee-name-search').val();
    const designation = $('#designation-filter').val();
    const month = $('#month-filter').val();
    const year = $('#year-filter').val();

    $.ajax({
        url: "{{ route('view_attendance_admin') }}",
        type: "GET",
        data: {
            employee_name: name,
            designation: designation,
            month: month,
            year: year
        },
        success: function(response) {
            $('#attendance-table-body').html(response);
        },
        error: function(xhr) {
            console.error("Search failed:", xhr.responseText);
        }
    });
}

// Ensure first load data is correct if filters are preset
$(document).ready(function() {
    // We don't necessarily need to trigger filterAttendance on load 
    // because the initial HTML is already server-side rendered.
});
</script>
@endsection