<?php

namespace App\Http\Controllers;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Salary;
use App\Models\Leave;
use Illuminate\Support\Facades\Middleware;
use Illuminate\Support\Facades\Hash;
use App\Events\SubmitAddEmployeeForm;

class UserController
{   

    public function admin_dashboard()
    {
        $employeecount=User::where('role', 'employee')->count();
        $present = Attendance::whereDate('date', today())->where('status', 'present')->count();
        $pending = Leave::where('status', 'pending')->count();
        $leaves = Leave::where('status', 'approved')->whereDate('from_date', '<=', today())->whereDate('to_date', '>=', today())->count();
        return view('admin.admin_dashboard', compact('employeecount', 'present', 'pending', 'leaves'));
    }
    public function add_employee()
    {
        return view('admin.add_employee');
    }

    public function store_employee(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:3',
            'designation' => 'required|string|max:255',
            'phone' => 'required|digits:10',
            'date_of_joining' => 'required|date',
            'role' => 'required|string|max:50',
        ]);

        // Create a new user record
        User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => bcrypt($validatedData['password']),
            'designation' => $validatedData['designation'],
            'phone_number' => $validatedData['phone'],
            'date_of_joining' => $validatedData['date_of_joining'],
            'role' => $validatedData['role'],
            
        ]);

        event(new SubmitAddEmployeeForm($validatedData));

        // Redirect back with a success message
        return redirect()->back()->with('success', 'Employee added successfully!');
    }

public function view_employees()
    {
         $employees = User::where('role', 'employee')->paginate(15);
        return view('admin.view_employees', compact('employees'));
    }   

    public function edit_employee($id)
    {
        $employee = User::findOrFail($id);
        return view('admin.edit_employee', compact('employee'));
    }

    public function update_employee(Request $request, $id)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'phone' => 'required|digits:10',
            'date_of_joining' => 'required|date',
            'role' => 'required|string|max:50',
        ]);

        $user = User::findOrFail($id);
        $user->update([
            'name' => $validatedData['name'],
            'designation' => $validatedData['designation'],
            'phone_number' => $validatedData['phone'],
            'date_of_joining' => $validatedData['date_of_joining'],
            'role' => $validatedData['role'],
        ]);

        return redirect()->route('view_employees')->with('success', 'Employee updated successfully!');
    }

    public function delete_employee($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('view_employees')->with('success', 'Employee deleted successfully!');
    }

    public function get_user($id)
    {
        $user = User::findOrFail($id);
        return response()->json($user);
    }
    public function login()
    {
        return view('login');
    }
 public function login_user()
{
    $credentials = request()->only('email', 'password');

    if (Auth::attempt($credentials, request('remember'))) {
        $user = Auth::user(); 

        // Redirect based on role from database
        if ($user->role === 'admin') {
            return redirect()->route('admin_dashboard');
        } elseif ($user->role === 'employee') {
            return redirect()->route('employee_dashboard');
        }
    }

    return redirect()->back()->with('error', 'Invalid Credentials');
}

public function logout()
{
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login');
}   

public function employee_dashboard()
{
    return view('employee.employee_dashboard');
}   

    public function search_employees(Request $request)
    {
        $search = $request->input('q');
        
        $employees = User::where('role', 'employee')
            ->where('name', 'LIKE', "%{$search}%")
            ->get(['id', 'name as text']);

        return response()->json($employees);
    }



    public function reports()
    {
        $employees = User::where('role', 'employee')->with(['salaries', 'leaves', 'attendance'])->get();
        $salaries = Salary::all();
        $leaves = Leave::all();
        $attendances = Attendance::all();
        return view('admin.reports', compact('employees', 'salaries', 'leaves', 'attendances'));
    }

    public function search_reports(Request $request)
    {
        $search = $request->input('search');
        $employees = User::where('role', 'employee')
            ->where(function($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%");
            })
            ->with(['salaries', 'leaves', 'attendance'])
            ->get();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $employees,
            ]);
        }

        $salaries = Salary::where('user_id', 'LIKE', "%{$search}%")->get();
        $leaves = Leave::where('user_id', 'LIKE', "%{$search}%")->get();
        $attendances = Attendance::where('user_id', 'LIKE', "%{$search}%")->get();
        
        return view('admin.reports', compact('employees', 'salaries', 'leaves', 'attendances'));
    }

    public function admin_change_password()
    {
        return view('admin.admin_change_password');
    }

    public function change_password(Request $request)
    {
        $validatedData = $request->validate([
            'current_password' => 'required',
            'new_password' => 'required',
            'confirm_password' => 'required',
        ]);

        $user = Auth::user();
        if (!Hash::check($validatedData['current_password'] , $user->password)) {
            return redirect()->back()->with('error', 'Current password does not match');
        }

        if ($validatedData['new_password'] !== $validatedData['confirm_password']) {
            return redirect()->back()->with('error', 'New password and confirm password do not match');
        }

        $user->password = bcrypt($validatedData['new_password']);
        $user->save();

        return redirect()->back()->with('success', 'Password changed successfully');
    }

    public function employee_change_password()
    {
        return view('employee.employee_change_password');
    }

        public function ec()
    {
        return view('ec');
    }



}