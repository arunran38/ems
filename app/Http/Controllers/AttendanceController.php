<?php

namespace App\Http\Controllers;

use App\Models\attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AttendanceController
{


    public function mark_attendance()
    {
        $user = Auth::user();
        return view('employee.mark_attendance', compact('user'));
    }

    public function store_attendance(Request $request)
    {
        $userId = Auth::id();
        $date = $request->date;

        // Check if attendance already marked for this user on this date
        $exists = attendance::where('user_id', $userId)->where('date', $date)->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'Attendance already marked for today.');
        }

        $attendance = new attendance();
        $attendance->user_id = $userId;
        $attendance->date = $date;
        $attendance->status = 'present';
        $attendance->save();

        return redirect()->route('mark_attendance')->with('success', 'Attendance marked successfully');
    }

    public function view_attendance(Request $request)
    {
        $user = Auth::user();
        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));

        $attendance = attendance::where('user_id', $user->id)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->orderBy('date', 'desc')
            ->get();

        $selected_month = $month;
        $selected_year = $year;

        return view('employee.view_attendance', compact('attendance', 'user', 'selected_month', 'selected_year'));
    }

    public function view_attendance_admin(Request $request)
    {
        $employees = User::where('role', 'employee')->get();
        // Fetch unique designations for the filter
        $designations = User::where('role', 'employee')
            ->whereNotNull('designation')
            ->distinct()
            ->pluck('designation'); 

        
        $search_name = $request->input('employee_name');
        $selected_user = $request->input('user_id');
        $selected_designation = $request->input('designation');
        $selected_month = $request->input('month', date('m'));
        $selected_year = $request->input('year', date('Y'));

        $query = attendance::with('user')
            ->whereMonth('date', $selected_month)
            ->whereYear('date', $selected_year);

        if ($search_name) {
            $query->whereHas('user', function ($q) use ($search_name) {
                $q->where('name', 'LIKE', "%{$search_name}%");
            });
        }

        if ($selected_user && $selected_user !== 'all') {
            $query->where('user_id', $selected_user);
        }

        if ($selected_designation && $selected_designation !== 'all') {
            $query->whereHas('user', function ($q) use ($selected_designation) {
                $q->where('designation', $selected_designation);
            });
        }

        $attendance = $query->orderBy('date', 'desc')->get();

        if ($request->ajax()) {
            return view('admin.partials.attendance_table_rows', compact('attendance'))->render();
        }

        $attendancecount=attendance::count();
        $pr= attendance::whereDate('date', today())->where('status', 'present')->count();

        $today=today();

        return view('admin.view_attendance', compact(
            'attendance', 
            'employees', 
            'designations',
            'selected_user', 
            'selected_designation',
            'selected_month', 
            'selected_year',
            'attendancecount',
            'today',
            'pr',
     ));
    }
}
