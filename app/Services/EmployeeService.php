<?php

namespace App\Services;

use App\Models\Employee;

class EmployeeService
{
    public function store(array $data): Employee
    {
        if (isset($data['image'])) {
            $imageName = time() . '_' . $data['image']->getClientOriginalName();
            $data['image']->move(public_path('uploads/employees'), $imageName);
            $data['image'] = 'uploads/employees/' . $imageName;
        }

        return Employee::create([
            'name'     => $data['name'],
            'ar_position' => $data['ar_position'],
            'en_position' => $data['en_position'],
            'email'    => $data['email'] ?? null,
            'image'    => $data['image'],
        ]);
    }

    public function update($employee, array $data)
    {
        if (isset($data['image'])) {
            $imageName = time() . '_' . $data['image']->getClientOriginalName();
            $data['image']->move(public_path('uploads/employees'), $imageName);
            $data['image'] = 'uploads/employees/' . $imageName;

            if ($employee->image && file_exists(public_path($employee->image))) {
                @unlink(public_path($employee->image));
            }
        }

        $employee->update([
            'name'     => $data['name'],
            'ar_position' => $data['ar_position'],
            'en_position' => $data['en_position'],
            'email'    => $data['email'] ?? null,
            'image'    => $data['image'] ?? $employee->image,
        ]);

        return $employee;
    }

    public function delete(Employee $employee)
    {
        if ($employee->image && file_exists(public_path($employee->image))) {
            @unlink(public_path($employee->image));
        }

        return $employee->delete();
    }
}
