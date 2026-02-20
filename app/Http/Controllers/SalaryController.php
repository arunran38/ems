<?php

namespace App\Http\Controllers;

use App\Models\salary;
use App\Models\User;

use Illuminate\Http\Request;

class SalaryController
{
    public function add_salary()
    {
        $users = User::all();
        return view('admin.add_salary', compact('users'));
    }

    public function store_salary(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'month' => 'required|string',
            'year' => 'required|integer|min:2000|max:2100',
            'basic_pay' => 'required|numeric|min:0',
            'allowances' => 'required|numeric|min:0',
            'deductions' => 'required|numeric|min:0',
        ]);

        $net_pay = $request->basic_pay + $request->allowances - $request->deductions;

        // Convert month and year to valid date strings for the database
        $salary_month = date('Y-m-01', strtotime($request->month . ' ' . $request->year));
        $year_val = date('Y-01-01', strtotime($request->year . '-01-01'));

        salary::create([
            'user_id' => $request->user_id,
            'salary_month' => $salary_month,
            'Year' => $year_val,
            'basic_pay' => $request->basic_pay,
            'allowances' => $request->allowances,
            'deductions' => $request->deductions,
            'net_salary' => $net_pay,
        ]);

        return redirect()->route('add_salary')->with('success', 'Salary record added successfully.');
    }

    public function view_salary_admin(Request $request)
    {
        $query = salary::with('user');

        // Filter by Employee Name
        if ($request->filled('employee_name')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->employee_name . '%');
            });
        }

        // Filter by Designation
        if ($request->filled('designation')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('designation', $request->designation);
            });
        }

        // Filter by Month
        if ($request->filled('month')) {
            $query->whereMonth('salary_month', date('m', strtotime($request->month)));
        }

        // Filter by Year
        if ($request->filled('year')) {
            $query->whereYear('salary_month', $request->year);
        }

        $salaries = $query->latest('salary_month')->get();
        
        $designations = User::distinct()->pluck('designation')->filter();
        $years = salary::distinct()->selectRaw('YEAR(salary_month) as year')->pluck('year')->sortDesc();

        if ($request->ajax()) {
            return view('admin.partials.salary_table_rows', compact('salaries'))->render();
        }

        return view('admin.view_salary_admin', compact('salaries', 'designations', 'years'));
    }

    public function employee_salary()
    {
        $user = auth()->user();
        $salaries = salary::where('user_id', $user->id)->get();
        return view('employee.employee_salary', compact('salaries', 'user'));
    }
}
