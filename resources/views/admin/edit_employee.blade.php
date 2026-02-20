@extends('layouts.admin')
@section('content')
<main class="flex-grow-1 p-2">

    <div class="container d-flex flex-column align-items-center justify-content-center" style="min-height: 80vh;">
        
        <div class="card stat-card shadow-sm border-0 p-5" style="max-width: 650px; width: 100%;">
            
            <div class="text-center mb-4">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary mx-auto mb-3" style="width: 70px; height: 70px;">
                    <i class="bi bi-person-gear fs-2"></i>
                </div>
                <h3 class="fw-bold mb-1">Edit Employee</h3>
                <p class="text-muted">Update information for {{ $employee->name }}</p>
            </div>

            <form method="POST" action="{{ route('update_employee', $employee->id) }}">
                @csrf
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="row">
                    <div class="col-md-6 mb-2">
                        <label class="form-label fw-semibold">Full Name</label>
                        <input type="text" name="name" 
                               class="form-control bg-light border-0 py-2" 
                               value="{{ old('name', $employee->name) }}" placeholder="Enter Full Name" required>
                    </div>

                    <div class="col-md-6 mb-2">
                        <label class="form-label fw-semibold">Designation</label>
                        <select name="designation" class="form-select bg-light border-0 py-2" required>
                            <option value="">Select Designation</option>
                            @php
                            $designations = ["Software Developer", "Senior Software Developer", "Technical Lead", "Project Manager"];
                            @endphp
                            @foreach ($designations as $d)
                                <option value="{{ $d }}" @if(old('designation', $employee->designation) == $d) selected @endif>{{ $d }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Email Address</label>
                        <input type="email" name="email" 
                               class="form-control bg-light border-0 py-2 @error('email') is-invalid @enderror" 
                               value="{{ old('email', $employee->email) }}" placeholder="Enter Email Address" disabled>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror   
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Phone Number</label>
                        <input type="text" name="phone" 
                               class="form-control bg-light border-0 py-2 @error('phone') is-invalid @enderror" 
                               value="{{ old('phone', $employee->phone_number) }}" placeholder="Enter 10 Digit Phone Number" 
                               maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Role</label>
                        <select name="role" class="form-select bg-light border-0 py-2 @error('role') is-invalid @enderror" required>
                            <option value="">Select Role</option>
                            <option value="admin" @if(old('role', $employee->role) == 'admin') selected @endif>Admin</option>
                            <option value="employee" @if(old('role', $employee->role) == 'employee') selected @endif>Employee</option>
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Date of Joining</label>
                        <input type="date" name="date_of_joining" 
                               class="form-control bg-light border-0 py-2" 
                               value="{{ old('date_of_joining', $employee->date_of_joining) }}" required>
                    </div>
                </div>

                <div class="d-grid gap-2 mt-4">
                    <button type="submit" class="btn btn-primary py-3 rounded-3 fw-bold shadow-sm">
                        <i class="bi bi-check-circle-fill me-2"></i>Update Employee
                    </button>
                    <a href="{{ route('view_employees') }}" class="btn btn-light py-2 rounded-3 fw-semibold">Cancel</a>
                </div>

            </form>
        </div>

    </div>

</main>
@endsection