<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

</head>
<body>

<nav class="navbar navbar-dark top-navbar sticky-top">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold fs-4 ">
            <a href="{{ route('employee_dashboard') }}" class="text-white text-decoration-none">
                <i class="bi bi-person-workspace"></i> EMPLOYEE PORTAL
            </a>
        </span>

        <div class="d-flex gap-2">
            <a href="{{ route('employee.change_password') }}" class="d-flex align-items-center gap-2 px-3 py-2 text-white text-decoration-none rounded-pill bg-warning bg-opacity-75 border border-warning font-monospace" style="font-size: 0.85rem;">
                <i class="bi bi-lock-fill"></i> Change Password
            </a>
            <a href="{{ route('logout') }}" class="d-flex align-items-center gap-2 px-3 py-2 text-white text-decoration-none rounded-pill bg-danger bg-opacity-75 border border-danger font-monospace" style="font-size: 0.85rem;">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">

        <nav class="col-md-3 col-lg-2 sidebar collapse show d-md-block">
            <ul class="nav flex-column mt-4" id="sidebar-nav">
                
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('employee_dashboard') ? 'active' : '' }}" href="{{ route('employee_dashboard') }}">
                        <span><i class="bi bi-house-door-fill me-2"></i> Dashboard</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link collapsed" data-bs-toggle="collapse" href="#attendanceMenu" role="button" aria-expanded="false" aria-controls="attendanceMenu">
                        <span><i class="bi bi-calendar2-check-fill me-2"></i> Attendance</span>
                        <i class="bi bi-chevron-down small"></i>
                    </a>
                    
                    <div class="collapse submenu" id="attendanceMenu" data-bs-parent="#sidebar-nav">
                        <div class="d-flex flex-column py-2">
                            <a class="nav-link text-decoration-none" href="{{ route('mark_attendance') }}">Mark Attendance</a>
                            <a class="nav-link text-decoration-none" href="{{ route('view_attendance') }}">View Attendance</a>
                        </div>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link collapsed" data-bs-toggle="collapse" href="#leaveMenu" role="button" aria-expanded="false" aria-controls="leaveMenu">
                        <span><i class="bi bi-calendar-plus-fill me-2"></i> Leave</span>
                        <i class="bi bi-chevron-down small"></i>
                    </a>
                    
                    <div class="collapse submenu" id="leaveMenu" data-bs-parent="#sidebar-nav">
                        <div class="d-flex flex-column py-2">
                            <a class="nav-link text-decoration-none" href="{{ route('leave_apply') }}">Apply Leave</a>
                            <a class="nav-link text-decoration-none" href="{{ route('leave_status') }}">Leave Status</a>
                        </div>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ Route::is('employee_salary') ? 'active' : '' }}" href="{{ route('employee_salary') }}">
                        <span><i class="bi bi-cash-stack me-2"></i> My Salary</span>
                    </a>
                </li>

            </ul>
        </nav>

        <main class="col-md-9 col-lg-10 ms-sm-auto px-md-4">
            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const currentUrl = window.location.href;
        const submenuLinks = document.querySelectorAll('.submenu .nav-link');

        submenuLinks.forEach(link => {
            if (link.href === currentUrl) {
                link.classList.add('active');
                const parentMenu = link.closest('.collapse');
                
                if (parentMenu) {
                    parentMenu.classList.add('show');
                    const parentId = parentMenu.getAttribute('id');
                    const parentToggle = document.querySelector(`.sidebar .nav-link[href="#${parentId}"]`);
                    
                    if (parentToggle) {
                        parentToggle.classList.add('parent-active');
                        parentToggle.classList.remove('collapsed');
                        parentToggle.setAttribute('aria-expanded', 'true');
                    }
                }
            }
        });

        submenuLinks.forEach(link => {
            link.addEventListener('click', function() {
                submenuLinks.forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            });
        });
    });
</script>

</body>
</html>
