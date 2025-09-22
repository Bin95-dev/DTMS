<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use App\Http\Requests\StoreEmployeeRequest;


class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10); // Default to 10 items per page
    $employees = Employee::paginate($perPage);

    $start = ($employees->currentPage() - 1) * $employees->perPage() + 1;
    $end = min($start + $employees->count() - 1, $employees->total());
    $totalEntries = $employees->total();

    // Count total documents for the badge
    $employeeCount = Employee::count();

    if ($request->ajax()) {
        return response()->json([
            'data' => view('employees._table', compact('employees'))->render(),
            'pagination' => view('employees._pagination', compact('employees', 'perPage'))->render(),
            'start' => $start,
            'end' => $end,
            'totalEntries' => $totalEntries,
            'perPage' => $perPage,
        ]);
    }

    return view('employees.index', compact('employees', 'start', 'end', 'totalEntries', 'perPage', 'employeeCount'));

}
        // $perPage = $request->input('per_page', 10); // default to 10 if not set
        // $currentPage = $request->input('page', 1); // default to page 1 if not set
        // $totalEntries = Employee::count(); // get the total number of entries

        // $start = ($currentPage - 1) * $perPage + 1;
        // $end = min($currentPage * $perPage, $totalEntries);

        // //  // Ensure that $end does not exceed $totalEntries
        // // $end = ($end == 0) ? $totalEntries : $end;

        // $employees = Employee::paginate($perPage);

        // return view('employees.index', compact('employees', 'perPage', 'currentPage', 'totalEntries', 'start', 'end'));
       
    //     // Determine the number of items per page from the request or default to 10
    //     $perPage = $request->input('per_page', 5);

    //     // Ensure the perPage value is a valid integer and within a reasonable range
    //     $perPage = is_numeric($perPage) ? max(1, min((int) $perPage, 100)) : 10;

    //     // Retrieve paginated employees
    //     $employees = Employee::paginate($perPage);

    //     // Pass the paginated results and perPage value to the view
    //     return view('employees.index', [
    //     'employees' => $employees,
    //     'perPage' => $perPage,
    // ]);
    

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
        // Validate the request data
        $validatedData = $request->validate([
        'firstname' => 'required|string|max:255',
        'middlename' => 'nullable|string|max:255',
        'lastname' => 'required|string|max:255',
        'position' => 'required|string|max:255',
    ]);

        // Create a new employee record with the validated data
        Employee::create($validatedData);

        // Redirect back with a success message
        return redirect()->back()
        ->with('success', 'Employee created successfully.')
        ->with('message_type', 'created');
   
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $employees = Employee::findOrFail($id);

        // Pass the employee record to the view
        return view('employees.edit', compact('employees'));
        //return view('employees.edit', compact('employees'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        // Validate and update the employee
        $validatedData = $request->validate([
        'firstname' => 'required|string|max:255',
        'middlename' => 'required|string|max:255',
        'lastname' => 'required|string|max:255',
        'position' => 'required|string|max:255',
    ]);

        $employee->update($validatedData);

        // Redirect back with a success message
        return redirect()->route('employees.index')
        ->with('success', 'Employee updated successfully.')
        ->with('message_type', 'updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
       // Find the employee by ID or fail if not found
        $employees = Employee::findOrFail($id);

        // Delete the employee
        $employees->delete();

        // Redirect back to the employees index with a success message
        return redirect()->route('employees.index')
        ->with('success', 'Employee deleted successfully.')
        ->with('message_type', 'deleted');

    }
}
