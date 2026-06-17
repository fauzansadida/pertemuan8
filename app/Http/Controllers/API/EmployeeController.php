<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\EmployeeService;

class EmployeeController extends Controller
{
    protected $employeeService;

    public function __construct(EmployeeService $employeeService)
    {
        $this->employeeService = $employeeService;
    }

    public function index()
    {
        return response()->json($this->employeeService->getAllEmployees());
    }

    public function show($id)
    {
        $employee = $this->employeeService->getEmployeeById($id);
        return $employee ? response()->json($employee) : response()->json(['message' => 'Employee not found'], 404);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nip' => 'required|numeric|digits_between:8,18|unique:employees,nip',
            'name' => 'required|string|min:3|max:100',
            'position' => 'required|string|min:3|max:50',
            'email' => 'required|email|unique:employees,email',
        ]);

        $employee = $this->employeeService->createEmployee($data);
        return response()->json($employee, 201);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'nip' => 'required|numeric|digits_between:8,18|unique:employees,nip,' . $id,
            'name' => 'required|string|min:3|max:100',
            'position' => 'required|string|min:3|max:50',
            'email' => 'required|email|unique:employees,email,' . $id,
        ]);

        $employee = $this->employeeService->updateEmployee($id, $data);
        return $employee ? response()->json($employee) : response()->json(['message' => 'Employee not found'], 404);
    }

    public function destroy($id)
    {
        return $this->employeeService->deleteEmployee($id)
            ? response()->json(['message' => 'Employee deleted'])
            : response()->json(['message' => 'Employee not found'], 404);
    }
}
