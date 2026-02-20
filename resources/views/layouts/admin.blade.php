<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @vite(['resources/js/app.js'])

    <style>
        /* Sidebar transition and width adjustments */
        .sidebar {
            transition: all 0.3s;
        }

        /* Adjust content transition */
        main {
            transition: all 0.3s;
        }
    </style>

</head>
<body>

<nav class="navbar navbar-dark top-navbar sticky-top">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold fs-4 ">
            <a href="{{ route('admin_dashboard') }}" class="text-white text-decoration-none">
                <i class="bi bi-speedometer2"></i> ADMIN DASHBOARD
            </a>
        </span>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.change_password') }}" class="d-flex align-items-center gap-2 px-3 py-2 text-white text-decoration-none rounded-pill bg-light bg-opacity-25 border border-light border-opacity-25 font-monospace" style="font-size: 0.85rem;">
                <i class="bi bi-key"></i> Password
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
                    <a class="nav-link collapsed" data-bs-toggle="collapse" href="#employeeMenu" role="button" aria-expanded="false" aria-controls="employeeMenu">
                        <span><i class="bi bi-people-fill me-2"></i> Employee Details</span>
                        <i class="bi bi-chevron-down small"></i>
                    </a>
                    
                    <div class="collapse submenu" id="employeeMenu" data-bs-parent="#sidebar-nav">
                        <div class="d-flex flex-column py-2">
                            <a class="nav-link" href="{{ route('add_employee') }}">Add Employee</a>
                            <a class="nav-link" href="{{ route('view_employees') }}">View / Edit Employee</a>
                        </div>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link collapsed" data-bs-toggle="collapse" href="#attendanceMenu" role="button" aria-expanded="false" aria-controls="attendanceMenu">
                        <span><i class="bi bi-calendar2-check-fill me-2"></i> Attendance</span>
                        <i class="bi bi-chevron-down small"></i>
                    </a>
                    
                    <div class="collapse submenu" id="attendanceMenu" data-bs-parent="#sidebar-nav">
                        <div class="d-flex flex-column py-2">
                            <a class="nav-link" href="{{ route('view_attendance_admin') }}">View Attendance</a>
                            <a class="nav-link" href="{{ route('view_leaves_admin') }}">View Leaves</a>
                        </div>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link collapsed" data-bs-toggle="collapse" href="#salaryMenu" role="button" aria-expanded="false" aria-controls="salaryMenu">
                        <span><i class="bi bi-currency-dollar me-2"></i> Salary</span>
                        <i class="bi bi-chevron-down small"></i>
                    </a>
                    
                    <div class="collapse submenu" id="salaryMenu" data-bs-parent="#sidebar-nav">
                        <div class="d-flex flex-column py-2">
                            <a class="nav-link" href="{{ route('add_salary') }}">Add Salary</a>
                            <a class="nav-link" href="{{ route('view_salary_admin') }}">View Salary</a>
                        </div>
                    </div>
                </li>

                <li class="nav-item mt-2">
                    <a class="nav-link {{ Route::is('reports') ? 'active' : '' }}" href="{{ route('reports') }}">
                        <span><i class="bi bi-bar-chart-fill me-2"></i> Reports</span>
                    </a>
                </li>

            </ul>
        </nav>

        <main class="col-md-9 col-lg-10 ms-sm-auto px-md-4">
            @yield('content')
        </main>
    </div>
</div>

<!-- Core JS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        
        // --- 1. Get the current browser URL ---
        const currentUrl = window.location.href;

        // --- 2. Select all sidebar links ---
        const sidebarLinks = document.querySelectorAll('.sidebar .nav-link');

        sidebarLinks.forEach(link => {
            // Check if the link href matches the current URL
            if (link.href === currentUrl || (link.getAttribute('href').startsWith('#') === false && currentUrl.includes(link.href))) {
                
                // A. Add active class
                link.classList.add('active');

                // B. Handle Submenu (if applicable)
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

        // --- 3. Optional: Handle clicks for visual feedback before page load ---
        // This makes the UI feel responsive immediately while waiting for the server
        submenuLinks.forEach(link => {
            link.addEventListener('click', function() {
                // Remove active from all submenus momentarily
                submenuLinks.forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            });
        });
    });

    window.addEventListener('load', function() {
        if (window.Echo) {
            window.Echo.channel('admin-notifications')
                .listen('.leave-applied', (data) => {
                    console.log('Leave applied:', data);
                    
                    // Refresh table if the function exists (admin is on view_leaves page)
                    if (typeof filterLeaves === 'function') {
                        filterLeaves();
                    }

                    Swal.fire({
                        title: 'New Leave Request!',
                        text: `${data.leave.user.name} has applied for ${data.leave.leave_type} leave.`,
                        icon: 'info',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#aaa',
                        confirmButtonText: 'View Requests',
                        cancelButtonText: 'Dismiss'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "{{ route('view_leaves_admin') }}";
                        }
                    });
                });
        }
    });
</script>

</body>
</html>