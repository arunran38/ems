@extends('layouts.admin')
@section('content')

<main class="flex-grow-1 p-3">

    <div class="container" style="min-height: 80vh;">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">Employees</h3>
            <a href="{{ route('add_employee') }}" class="btn btn-primary fw-semibold">
                <i class="bi bi-person-plus-fill me-2"></i>Add Employee
            </a>
        </div>

        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Sl No </th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Designation</th>
                                <th>Phone</th>
                                <th>Date of Joining</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($employees as $employee)
                                <tr>
                                    <td>{{ $employees->firstItem() + $loop->index }}</td>
                                    <td class="fw-semibold">{{ $employee->name }}</td>
                                    <td>{{ $employee->email }}</td>
                                    <td>{{ $employee->designation }}</td>
                                    <td>{{ $employee->phone_number }}</td>
                                    <td>{{ \Carbon\Carbon::parse($employee->date_of_joining)->format('d M Y') }}</td>
                                    <td class="text-center">
                                    <div class="d-flex justify-content-center align-items-center gap-2">

                                        <!-- Edit -->
                                        <a href="{{ route('edit_employee', $employee->id) }}"
                                        onclick="return confirm('Are you sure you want to edit this employee?');"
                                        class="btn btn-sm btn-outline-primary rounded-circle action-btn"
                                        title="Edit">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>

                                        <!-- Delete -->
                                        <a href="{{ route('delete_employee', $employee->id) }}"
                                        onclick="return confirm('Are you sure you want to delete this employee?');"
                                        class="btn btn-sm btn-outline-danger rounded-circle action-btn"
                                        title="Delete">
                                            <i class="bi bi-trash-fill"></i>
                                        </a>

                                    </div>
                                </td>



                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        No employees found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4 px-4">
                        {{ $employees->links() }}
                    </div>
                </div>
            </div>
        </div>

    </div>

</main>

@endsection
    