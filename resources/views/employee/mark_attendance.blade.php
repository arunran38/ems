@extends('layouts.employee')
@section('content')

<style>
    .attendance-container {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        padding: 20px;
        border-radius: 15px;
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 20px;
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
        overflow: hidden;
        transition: transform 0.3s ease;
    }

    .card-header-gradient {
        background: linear-gradient(45deg, #4e73df, #224abe);
        color: white;
        padding: 25px;
        border: none;
        text-align: center;
    }

    .digital-clock {
        font-family: 'Orbitron', sans-serif;
        font-size: 2.5rem;
        font-weight: bold;
        color: #4e73df;
        text-shadow: 0 0 10px rgba(78, 115, 223, 0.2);
        margin: 15px 0;
    }

    .info-item {
        background: #f8f9fc;
        padding: 15px;
        border-radius: 12px;
        margin-bottom: 15px;
        border-left: 5px solid #4e73df;
    }

    .info-label {
        font-size: 0.8rem;
        text-transform: uppercase;
        color: #858796;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .info-value {
        font-size: 1.1rem;
        color: #3a3b45;
        font-weight: 600;
    }

    .btn-mark {
        background: linear-gradient(45deg, #4e73df, #224abe);
        border: none;
        padding: 15px;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    .btn-mark:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(78, 115, 223, 0.4);
        background: linear-gradient(45deg, #224abe, #4e73df);
    }
</style>

<div class="attendance-container">
    <div class="col-md-6 col-lg-5">
        <div class="card glass-card">
            <div class="card-header card-header-gradient">
                <h3 class="mb-0"><i class="bi bi-calendar-check me-2"></i>Mark Attendance</h3>
                <p class="mb-0 opacity-75">Confirm your presence for today</p>
            </div>

            <div class="card-body p-4">
                <!-- Real-time Clock -->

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

                <form id="attendanceForm" method="POST" action="{{ route('store_attendance') }}">
                    @csrf
                    
                    <div class="info-item">
                        <div class="info-label"><i class="bi bi-person me-2"></i>Employee Name</div>
                        <div class="info-value">{{ $user->name }}</div>
                    </div>

                    <div class="info-item">
                        <div class="info-label"><i class="bi bi-briefcase me-2"></i>Designation</div>
                        <div class="info-value">{{ $user->designation }}</div>
                    </div>

                    <div class="mb-4">
                        <label class="info-label"><i class="bi bi-calendar-event me-2"></i>Attendance Date</label>
                        <input type="date" class="form-control form-control-lg border-0 bg-light rounded-3" id="attendanceDate" name="date" value="{{ date('Y-m-d') }}" readonly>
                    </div>

                    <!-- Attendance Result (Visible if already marked) -->
                    <div class="mb-4 d-none" id="attendanceResult">
                        <div class="alert alert-info border-0 bg-light text-center">
                            <i class="bi bi-info-circle me-2"></i>Attendance Status: 
                            <span class="badge bg-success rounded-pill ms-2">Present</span>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-mark btn-lg">
                            Mark Attendance <i class="bi bi-arrow-right ms-2"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function updateClock() {
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        document.getElementById('clock').textContent = `${hours}:${minutes}:${seconds}`;
    }

    setInterval(updateClock, 1000);
    updateClock();

    // Set today's date if not already set (safety)
    const today = new Date().toISOString().split('T')[0];
    const dateInput = document.getElementById("attendanceDate");
    if (!dateInput.value) {
        dateInput.value = today;
    }
</script>

@endsection
