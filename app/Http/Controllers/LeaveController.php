<?php

namespace App\Http\Controllers;

use App\Models\leave;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class LeaveController
{
    public function leave_apply()
    {
        return view('employee.leave_apply');
    }

    public function store_leave(Request $request)
    {
        $request->validate([
            'leave_type' => 'required|string',
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
            'reason' => 'required|string',
        ]);

        $fromDate = $request->from_date;
        $toDate = $request->to_date;

        // Check for overlapping leaves
        $overlap = leave::where('user_id', Auth::id())
            ->where(function ($query) use ($fromDate, $toDate) {
                $query->whereBetween('from_date', [$fromDate, $toDate])
                    ->orWhereBetween('to_date', [$fromDate, $toDate])
                    ->orWhere(function ($q) use ($fromDate, $toDate) {
                        $q->where('from_date', '<=', $fromDate)
                            ->where('to_date', '>=', $toDate);
                    });
            })
            ->where('status', '!=', 'rejected')
            ->exists();

        if ($overlap) {
            return redirect()->back()
                ->with('error', 'You have already applied for leave during these dates')
                ->withInput();
        }

        $fromDateObj = new \DateTime($fromDate);
        $toDateObj = new \DateTime($toDate);
        $interval = $fromDateObj->diff($toDateObj);
        $totalDays = $interval->days + 1;

        $leave = leave::create([
            'user_id' => Auth::id(),
            'leave_type' => $request->leave_type,
            'from_date' => $request->from_date,
            'to_date' => $request->to_date,
            'number_of_days' => $totalDays,
            'reason' => $request->reason,
            'status' => 'pending',
            'applied_on' => now()->toDateString(),
        ]);

        event(new \App\Events\LeaveApplied($leave));

        return redirect()->back()->with('success', 'Leave applied successfully!');
    }


    public function leave_status()
    {
        $user = Auth::user();
        $leaves = $user->leaves()->get();
        return view('employee.leave_status', compact('leaves', 'user'));
    }




    public function view_leaves_admin(Request $request)
    {
        $status = $request->input('status', 'pending');
        $employee_name = $request->input('employee_name');
        $selected_year = $request->input('year', date('Y'));

        $query = leave::with('user')
            ->orderBy('created_at', 'desc');

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($employee_name) {
            $query->whereHas('user', function ($q) use ($employee_name) {
                $q->where('name', 'LIKE', "%{$employee_name}%");
            });
        }

        if ($selected_year && $selected_year !== 'all') {
            $query->whereYear('from_date', $selected_year);
        }

        $leaves = $query->get();

        if ($request->ajax()) {
            return view('admin.partials.leave_table_rows', compact('leaves'))->render();
        }

        return view('admin.view_leaves', compact('leaves', 'status', 'employee_name', 'selected_year'));
    }

    public function update_leave_status(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected'
        ]);

        $leave = leave::findOrFail($id);
        $leave->status = $request->status;
        $leave->save();

        return redirect()->back()->with('success', 'Leave status updated successfully!');
    }
}
