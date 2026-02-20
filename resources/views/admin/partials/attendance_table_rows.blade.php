@forelse ($attendance as $record)
<tr>
  <td>
    <strong>{{ date('d M Y', strtotime($record->date)) }}</strong><br>
    <small class="text-muted">{{ date('l', strtotime($record->date)) }}</small>
  </td>
  <td>
    <div class="fw-semibold">{{ $record->user->name }}</div>
    <small class="text-muted">{{ $record->user->email }}</small>
  </td>
  <td>{{ $record->user->designation }}</td>
  <td>
      @if($record->status == 'present')
          {{ date('h:i A', strtotime($record->created_at)) }}
      @else
          -
      @endif
  </td>
  <td class="text-end">
    @if ($record->status == 'present')
      <span class="badge bg-success-subtle text-success px-3 py-2">✓ Present</span>
    @elseif ($record->status == 'absent')
      <span class="badge bg-danger-subtle text-danger px-3 py-2">✗ Absent</span>
    @else
      <span class="badge bg-warning-subtle text-warning px-3 py-2">{{ ucfirst($record->status) }}</span>
    @endif
  </td>
</tr>
@empty
<tr>
  <td colspan="5" class="text-center py-4 text-muted">No attendance records found for this period.</td>
</tr>
@endforelse
