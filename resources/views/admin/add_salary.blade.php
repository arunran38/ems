@extends('layouts.admin')
@section('content') 

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold text-primary text-center"><i class="bi bi-currency-rupee me-2"></i>Add Employee Salary</h5>
                </div>

                <div class="card-body p-4">
                    <form method="POST" action="{{ route('salary_store') }}">
                        @csrf

                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger border-0 shadow-sm">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Month & Year -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary">Month</label>
                                <select name="month" class="form-select bg-light border-0 shadow-sm" required style="height: 50px;">
                                    <option value="">Select Month</option>
                                    @foreach(['January','February','March','April','May','June','July','August','September','October','November','December'] as $month)
                                        <option value="{{ $month }}">{{ $month }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary">Year</label>
                                <input type="number" name="year" value="{{ date('Y') }}" class="form-control bg-light border-0 shadow-sm" style="height: 50px;">
                            </div>
                        </div>

                        <!-- Employee & Designation -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary">Employee Name</label>
                                <select name="user_id" id="user_id" class="form-select bg-light border-0 shadow-sm" required style="height: 50px;">
                                    <option value="">Select Employee</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary">Designation</label>
                                <input type="text" id="designation" value="" class="form-control bg-light border-0 shadow-sm" readonly style="height: 50px;">
                            </div>
                        </div>
                        
                        <!-- Salary Details -->
                        <div class="p-3 bg-light rounded-3 mb-4">
                            <h6 class="fw-bold text-indigo mb-3">Salary Components</h6>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">Basic Pay</label>
                                    <div class="input-group">
                                        <span class="input-group-text border-0 bg-white">₹</span>
                                        <input type="number" name="basic_pay" id="basic_pay" class="form-control border-0" placeholder="0.00" required>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">Allowances (DA)</label>
                                    <div class="input-group">
                                        <span class="input-group-text border-0 bg-white">₹</span>
                                        <input type="number" name="allowances" id="allowances" class="form-control border-0" placeholder="0.00" required>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">Deductions</label>
                                    <div class="input-group">
                                        <span class="input-group-text border-0 bg-white">₹</span>
                                        <input type="number" name="deductions" id="deductions" class="form-control border-0" placeholder="0.00" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-primary">Net Salary</label>
                            <div class="input-group input-group-lg shadow-sm">
                                <span class="input-group-text border-0 bg-primary text-white">₹</span>
                                <input type="number" name="net_salary" id="net_salary" class="form-control border-0 fw-bold text-primary" readonly required placeholder="0.00">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100 py-3 fw-bold">
                            <i class="bi bi-plus-circle me-2"></i>Save Salary Record
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('user_id').addEventListener('change', function () {
    let userId = this.value;
    let designationField = document.getElementById('designation');

    if (userId) {
        fetch(`/get-user/${userId}`)
            .then(response => response.json())
            .then(data => {
                designationField.value = data.designation ?? '';
            });
    } else {
        designationField.value = '';
    }
});

function calculateNetSalary() {
    let basicPay = parseFloat(document.getElementById('basic_pay').value) || 0;
    let allowances = parseFloat(document.getElementById('allowances').value) || 0;
    let deductions = parseFloat(document.getElementById('deductions').value) || 0;
    let netSalary = basicPay + allowances - deductions;
    document.getElementById('net_salary').value = netSalary.toFixed(2);
}

document.getElementById('basic_pay').addEventListener('input', calculateNetSalary);
document.getElementById('allowances').addEventListener('input', calculateNetSalary);
document.getElementById('deductions').addEventListener('input', calculateNetSalary);
</script>

@endsection