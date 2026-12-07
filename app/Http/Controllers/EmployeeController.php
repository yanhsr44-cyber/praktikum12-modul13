<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */


    public function index()
    {
        $pageTitle = 'Employee List';

        $employees = \App\Models\Employee::all();

        return view('employee.index', [
            'pageTitle' => $pageTitle,
            'employees' => $employees
        ]);
    }



    /**
     * Show the form for creating a new resource.
     */


    public function create()
    {
        $pageTitle = 'Add Employee';

        $positions = \App\Models\Position::all();

        return view('employee.create', [
            'pageTitle' => $pageTitle,
            'positions' => $positions
        ]);
    }


    /**
     * Store a newly created resource in storage.
     */



    public function store(Request $request)
    {
        $validated = $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'nullable|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'age' => 'required|integer|min:1',
            'position_id' => 'required|exists:positions,id',
        ]);

        $employee = new \App\Models\Employee();

        $employee->firstname = $validated['firstname'];
        $employee->lastname = $validated['lastname'] ?? null;
        $employee->email = $validated['email'];
        $employee->age = $validated['age'];
        $employee->position_id = $validated['position_id'];

        $employee->save();

        return redirect()->route('employees.index');
    }



    /**
     * Display the specified resource.
     */


    public function show(string $id)
    {
        $pageTitle = 'Employee Detail';

        $employee = \App\Models\Employee::with('position')
            ->findOrFail($id);

        return view('employee.show', compact(
            'pageTitle',
            'employee'
        ));
    }


    /**
     * Show the form for editing the specified resource.
     */


    public function edit(string $id)
    {
        $pageTitle = 'Edit Employee';

        $employee = \App\Models\Employee::findOrFail($id);

        $positions = \App\Models\Position::all();

        return view('employee.edit', compact(
            'pageTitle',
            'employee',
            'positions'
        ));
    }



    /**
     * Update the specified resource in storage.
     */


    public function update(Request $request, string $id)
    {
        $employee = \App\Models\Employee::findOrFail($id);

        $validated = $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'nullable|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $id,
            'age' => 'required|integer|min:1',
            'position_id' => 'required|exists:positions,id',
        ]);

        $employee->firstname = $validated['firstname'];
        $employee->lastname = $validated['lastname'] ?? null;
        $employee->email = $validated['email'];
        $employee->age = $validated['age'];
        $employee->position_id = $validated['position_id'];

        $employee->save();

        return redirect()->route('employees.index');
    }



    /**
     * Remove the specified resource from storage.
     */

    public function destroy(string $id)
    {
        $employee = \App\Models\Employee::findOrFail($id);

        $employee->delete();

        return redirect()->route('employees.index');
    }

}
