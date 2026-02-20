@extends('layouts.employee')
@section('content')

<style>
    .leave-container {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        padding: 20px;
        border-radius: 15px;
    }

    .glass-card {
        background: rgba(255, 255, 255, 1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 20px;
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
        overflow: hidden;
    }

    .card-header-gradient {
        background: linear-gradient(45deg, #4e73df, #224abe);
        color: blue;
        padding: 25px;
        border: none;
        text-align: center;
    }

    .form-label {
        font-size: 0.8rem;
        text-transform: uppercase;
        color: #858796;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .btn-submit {
        background: linear-gradient(45deg, #4e73df, #224abe);
        border: none;
        padding: 15px;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    .btn-submit:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(78, 115, 223, 0.4);
    }
</style>

<div class="leave-container">
    <div class="col-md-8 col-lg-6">
        <div class="card glass-card">
            <div class="card-header card-header-gradient">
                <h3 class="mb-0"><i class="bi bi-airplane-engines me-2"></i>Apply for Leave</h3>
                <p class="mb-0 opacity-75">Submit your request for time off</p>
            </div>

            <div class="card-body p-4">
                <!-- Alert Messages -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ route('store_leave') }}" method="POST">
                    @csrf
                    
                    <!-- Leave Type -->
                    <div class="mb-3">
                        <label for="leave_type" class="form-label"><i class="bi bi-tag me-2"></i>Leave Type</label>
                        <select class="form-select form-select-lg border-0 bg-light rounded-3" name="leave_type" id="leave_type" required>
                            <option value="">Select Leave Type</option>
                            <option value="Casual Leave">Casual Leave</option>
                            <option value="Medical Leave">Medical Leave</option>
                            <option value="Half Pay Leave">Half Pay Leave</option>
                            <option value="LWA">LWA</option>
                        </select>
                    </div>

                    <!-- Dates -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="from_date" class="form-label"><i class="bi bi-calendar-date me-2"></i>From Date</label>
                            <input type="date" class="form-control form-control-lg border-0 bg-light rounded-3" name="from_date" id="from_date" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="to_date" class="form-label"><i class="bi bi-calendar-date me-2"></i>To Date</label>
                            <input type="date" class="form-control form-control-lg border-0 bg-light rounded-3" name="to_date" id="to_date" required>
                        </div>
                    </div>

                    <!-- Total Days -->
                    <div class="mb-3">
                        <label for="total_days" class="form-label"><i class="bi bi-calculator me-2"></i>Total Days</label>
                        <input type="text" class="form-control form-control-lg border-0 bg-light rounded-3" id="total_days_display" placeholder="Calculated automatically" readonly>
                    </div>

                    <!-- Reason -->
                    <div class="mb-4">
                        <label for="reason" class="form-label"><i class="bi bi-chat-left-text me-2"></i>Reason for Leave</label>
                        <textarea class="form-control border-0 bg-light rounded-3" name="reason" id="reason" rows="3" placeholder="Please provide a brief reason..." required></textarea>
                    </div>

                    <!-- Submit -->
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-submit btn-lg">
                            Submit Application <i class="bi bi-send ms-2"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const fromDateInput = document.getElementById('from_date');
    const toDateInput = document.getElementById('to_date');
    const totalDaysDisplay = document.getElementById('total_days_display');

    function calculateDays() {
        const fromDate = new Date(fromDateInput.value);
        const toDate = new Date(toDateInput.value);

        if (fromDate && toDate && toDate >= fromDate) {
            const diffTime = Math.abs(toDate - fromDate);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
            totalDaysDisplay.value = diffDays + (diffDays === 1 ? ' Day' : ' Days');
        } else {
            totalDaysDisplay.value = '';
        }
    }

    fromDateInput.addEventListener('change', calculateDays);
    toDateInput.addEventListener('change', calculateDays);
</script>

@endsection
