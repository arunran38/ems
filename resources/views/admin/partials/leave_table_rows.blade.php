@forelse ($leaves as $leave)
<tr>
  <td class="ps-4">
    <div class="fw-bold">{{ $leave->user->name }}</div>
    <small class="text-muted">{{ $leave->user->email }}</small>
  </td>
  <td><span class="badge bg-light text-dark border">{{ $leave->user->designation }}</span></td>
  <td class="text-capitalize">{{ str_replace('_', ' ', $leave->leave_type) }}</td>
  <td>{{ date('d M Y', strtotime($leave->from_date)) }}</td>
  <td>{{ date('d M Y', strtotime($leave->to_date)) }}</td>
  <td><span class="badge bg-info-subtle text-info px-3">{{ $leave->number_of_days }} Days</span></td>
  <td>
    <div class="text-truncate" style="max-width: 150px;" title="{{ $leave->reason }}">
        {{ $leave->reason }}
    </div>
  </td>
  <td class="text-center">
    @php
        $statusClass = 'warning';
        if($leave->status == 'approved') $statusClass = 'success';
        if($leave->status == 'rejected') $statusClass = 'danger';
    @endphp
    <span class="badge bg-{{ $statusClass }}-subtle text-{{ $statusClass }} px-3">
        {{ ucfirst($leave->status) }}
    </span>
  </td>
  <td class="pe-4 text-end">
    @if ($leave->status == 'pending')
      <div class="d-flex justify-content-end gap-2">
        <form action="{{ route('update_leave_status', $leave->id) }}" method="POST" onsubmit="return confirm('Approve this leave request?')">
          @csrf
          <input type="hidden" name="status" value="approved">
          <button type="submit" class="btn btn-sm btn-success shadow-sm" title="Approve">
            <i class="bi bi-check-lg"></i>
          </button>
        </form>
        <form action="{{ route('update_leave_status', $leave->id) }}" method="POST" onsubmit="return confirm('Reject this leave request?')">
          @csrf
          <input type="hidden" name="status" value="rejected">
          <button type="submit" class="btn btn-sm btn-outline-danger shadow-sm" title="Reject">
            <i class="bi bi-x-lg"></i>
          </button>
        </form>
      </div>
    @else
      <small class="text-muted italic">Processed</small>
    @endif
  </td>
</tr>
@empty
<tr>
  <td colspan="9" class="text-center py-5 text-muted">
    <i class="bi bi-inbox fs-1 d-block mb-3"></i>
    No leave requests found.
  </td>
</tr>
@endforelse
