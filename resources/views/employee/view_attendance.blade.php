@extends('layouts.employee')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="mb-0">My Attendance Records</h4>
      <small class="text-muted">Review your monthly log and status</small>
    </div>
    <span class="badge bg-primary fs-6">
        {{ date('F Y', strtotime($selected_year . '-' . $selected_month . '-01')) }}
    </span>
  </div>


  <!-- Filter Form -->
  <div class="card shadow-sm mb-4">
    <div class="card-body">
      <form action="{{ route('view_attendance') }}" method="GET" class="row g-3 align-items-end">
        <div class="col-md-4">
          <label class="form-label">Month</label>
          <select name="month" class="form-select">
            @for ($i = 1; $i <= 12; $i++)
                <option value="{{ sprintf('%02d', $i) }}" {{ $selected_month == sprintf('%02d', $i) ? 'selected' : '' }}>
                    {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                </option>
            @endfor
            
          </select>
        </div>

        <div class="col-md-4">
          <label class="form-label">Year</label>
          <select name="year" class="form-select">
            @for ($i = date('Y'); $i >= date('Y') - 2; $i--)
                <option value="{{ $i }}" {{ $selected_year == $i ? 'selected' : '' }}>{{ $i }}</option>
            @endfor
          </select>
        </div>

        <div class="col-md-4 d-grid">
          <button type="submit" class="btn btn-primary">
            Filter Records
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Attendance Table -->
  <div class="card shadow-sm">
    <div class="table-responsive">
      <table class="table table-borderless align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Date</th>
            <th>Login Time</th>
            <th class="text-end">Status</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($attendance as $record)
          <tr>
            <td>
              <strong>{{ date('d M Y', strtotime($record->date)) }}</strong><br>
              <small class="text-muted">{{ date('l', strtotime($record->date)) }}</small>
            </td>
            <td>
              @if($record->status == 'present')
                {{ date('h:i A', strtotime($record->created_at)) }}
              @else
                <span class="text-muted">N/A</span>
              @endif
            </td>
            <td class="text-end">
              @if ($record->status == 'present')
                <span class="badge bg-success-subtle text-success px-3 py-2">
                  ✓ Present
                </span>
              @elseif ($record->status == 'absent')
                <span class="badge bg-danger-subtle text-danger px-3 py-2">
                  ✗ Absent
                </span>
              @else
                <span class="badge bg-warning-subtle text-warning px-3 py-2">
                  {{ ucfirst($record->status) }}
                </span>
              @endif
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="3" class="text-center py-4 text-muted">No attendance records found for this period.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Footer -->
    <div class="card-footer bg-white">
      <strong>Total Present: {{ $attendance->where('status', 'present')->count() }} Days</strong>
    </div>
  </div>

</div>

@endsection