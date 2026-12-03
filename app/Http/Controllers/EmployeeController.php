<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $empleados = Employee::orderBy('emp_lastname')->orderBy('emp_firstname')->Paginate(10);
        return view('employees.index', compact('empleados'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('employees.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'emp_id' => ['required', 'integer',],
            'emp_firstname' => ['required', 'string', 'max:100'],
            'emp_lastname' => ['required', 'string', 'max:100'],
            'emp_birth_date' => ['required', 'date'],
            'emp_hire_date' => ['required', 'date'],
            'salary' => ['required', 'numeric'],
        ]);

        Employee::create($datos);

        return redirect()->route('employees.index')->with('success', 'Usuario creado correctamente');;
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $employee = Employee::findOrFail($id);
        return view('employees.show', compact('employee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {   
        $employee = Employee::findOrFail($id);
        return view('employees.edit', compact('employee'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $employee = Employee::findOrFail($id);

        $employee->update($request->all());

        return redirect()->route('employees.index')->with('success', 'Usuario actualizado correctamente');;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'Usuario boorrado correctamente');
    }
}
