@forelse ($salaries as $salary)
    <tr>
        <td class="ps-4 fw-semibold text-dark">
            {{ \Carbon\Carbon::parse($salary->salary_month)->format('F') }}
        </td>
        <td>
            <span class="badge bg-light text-dark border">{{ \Carbon\Carbon::parse($salary->Year)->format('Y') }}</span>
        </td>
        <td>
            <div class="fw-bold text-dark">{{ $salary->user->name }}</div>
            <small class="text-muted">{{ $salary->user->designation }}</small>
        </td>
        <td>₹{{ number_format($salary->basic_pay, 2) }}</td>
        <td>₹{{ number_format($salary->allowances, 2) }}</td>
        <td class="text-danger">₹{{ number_format($salary->deductions, 2) }}</td>
        <td class="fw-bold text-primary">₹{{ number_format($salary->net_salary, 2) }}</td>
    </tr>
@empty
    <tr>
        <td colspan="7" class="text-center py-5 text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-3"></i>
            No salary records found.
        </td>
    </tr>
@endforelse
