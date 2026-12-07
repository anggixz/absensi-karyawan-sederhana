<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $employees = [
            ['employee_code' => 'OS-001', 'full_name' => 'Anggi Setia Anggara', 'site' => 'Jakarta'],
            ['employee_code' => 'OS-002', 'full_name' => 'Budi Utomo', 'site' => 'Surabaya'],
            ['employee_code' => 'OS-003', 'full_name' => 'Edi Wahyudi', 'site' => 'Sidoarjo'],
            ['employee_code' => 'OS-004', 'full_name' => 'Sutresno', 'site' => 'Gresik'],
            ['employee_code' => 'OS-005', 'full_name' => 'Wahyu Widodo', 'site' => 'Mojokerto'],
            ['employee_code' => 'OS-006', 'full_name' => 'Rina Kartika', 'site' => 'Jakarta'],
            ['employee_code' => 'OS-007', 'full_name' => 'Hendra Gunawan', 'site' => 'Surabaya'],
            ['employee_code' => 'OS-008', 'full_name' => 'Dimas Saputra', 'site' => 'Sidoarjo'],
            ['employee_code' => 'OS-009', 'full_name' => 'Sari Wulandari', 'site' => 'Gresik'],
            ['employee_code' => 'OS-010', 'full_name' => 'Agus Firmansyah', 'site' => 'Mojokerto'],
        ];

        foreach ($employees as $employee) {
            Employee::updateOrCreate(
                ['employee_code' => $employee['employee_code']],
                $employee
            );
        }
    }
}

// Made with <3 by Anggixz