<?php

namespace App\Services;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Collection;

class EmployeeService
{
    public function getAllEmployees(): Collection
    {
        return Employee::all();
    }

    public function getEmployeeById(int $id): ?Employee
    {
        return Employee::find($id);
    }

    public function createEmployee(array $data): Employee
    {
        return Employee::create($data);
    }

    public function updateEmployee(int $id, array $data): ?Employee
    {
        $employee = Employee::find($id);
        if ($employee) {
            $employee->update($data);
        }
        return $employee;
    }

    public function deleteEmployee(int $id): bool
    {
        $employee = Employee::find($id);
        if ($employee) {
            return $employee->delete();
        }
        return false;
    }
}
