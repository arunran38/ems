<?php

use App\Http\Controllers\SalaryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\LeaveController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;


Route::get('/', function () {return view('index');});

Route::get('/employee.check',[UserController::class, 'ec'])->name('employee.check');

Route::get('/login',[UserController::class, 'login'])->name('login');

Route::post('/login-user',[UserController::class, 'login_user'])->name('login_user');

Route::middleware(['auth', 'role:admin'])->group(function () {

            Route::get('/admin_dashboard', [UserController::class, 'admin_dashboard'])->name('admin_dashboard');    

            Route::get('/add_employee',[UserController::class, 'add_employee'])->name('add_employee');

            Route::post('/save_employee',[UserController::class, 'store_employee'])->name('store_employee');

            Route::get('/view_employees',[UserController::class, 'view_employees'])->name('view_employees');

            Route::get('/edit_employee/{id}',[UserController::class, 'edit_employee'])->name('edit_employee');

            Route::post('/update_employee/{id}',[UserController::class, 'update_employee'])->name('update_employee');

            Route::get('/delete_employee/{id}',[UserController::class, 'delete_employee'])->name('delete_employee');

            Route::get('/add_salary',[SalaryController::class, 'add_salary'])->name('add_salary');

            Route::post('/store_salary',[SalaryController::class, 'store_salary'])->name('salary_store');

            Route::get('/get-user/{id}', [UserController::class, 'get_user']);

            Route::get('/admin/view_attendance', [AttendanceController::class, 'view_attendance_admin'])->name('view_attendance_admin');

            Route::get('/admin/search-employees', [UserController::class, 'search_employees'])->name('search_employees');

            Route::get('/admin/view_leaves', [LeaveController::class, 'view_leaves_admin'])->name('view_leaves_admin');

            Route::post('/admin/update_leave_status/{id}', [LeaveController::class, 'update_leave_status'])->name('update_leave_status');

            Route::get('/admin/view_salary', [SalaryController::class, 'view_salary_admin'])->name('view_salary_admin');

            Route::get('/reports', [UserController::class, 'reports'])->name('reports');

            Route::get('/search-reports', [UserController::class, 'search_reports'])->name('search.reports');   

            Route::get('/logout',[UserController::class, 'logout'])->name('logout');

            Route::get('/admin/change-password', [UserController::class, 'admin_change_password'])->name('admin.change_password');

            Route::post('/admin/change-password', [UserController::class, 'change_password'])->name('admin_change_password');
                
});


Route::middleware(['auth', 'role:employee'])->group(function () {

            Route::get('/employee_dashboard', [UserController::class, 'employee_dashboard'])->name('employee_dashboard');

            Route::get('/mark_attendance', [AttendanceController::class, 'mark_attendance'])->name('mark_attendance');

            Route::post('/store_attendance', [AttendanceController::class, 'store_attendance'])->name('store_attendance');

            Route::get('/leave_apply', [LeaveController::class, 'leave_apply'])->name('leave_apply');

            Route::post('/store_leave', [LeaveController::class, 'store_leave'])->name('store_leave');

            Route::get('/leave_status', [LeaveController::class, 'leave_status'])->name('leave_status');

            Route::get('/view_attendance', [AttendanceController::class, 'view_attendance'])->name('view_attendance');

            Route::get('/employee_salary', [SalaryController::class, 'employee_salary'])->name('employee_salary');

            Route::get('/logout',[UserController::class, 'logout'])->name('logout');

            Route::get('/employee/change-password', [UserController::class, 'employee_change_password'])->name('employee.change_password');

            Route::post('/employee/change-password', [UserController::class, 'change_password'])->name('employee_change_password');
    
});

Route::get('/test-broadcast', function () {
    $leave = \App\Models\leave::first();
    if (!$leave) return "No leave records found to test with.";
    event(new \App\Events\LeaveApplied($leave));
    return "Broadcast sent for " . $leave->user->name;
});









