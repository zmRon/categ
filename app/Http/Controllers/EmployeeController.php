<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::all();
        return view('employee.employee',['employee'=> $employees]);
    }

    public function store(Request $request)
    {
        Employee::create([
            'FirstName' => $request->EmployeeFirstname,
            'LastName' => $request->EmployeeLastname,
            'Job' => $request->EmployeeJob,
            'salary' => $request->Employeesalary,
        ]);
        return redirect('/employees');
    }
}