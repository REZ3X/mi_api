<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Member;
use App\Models\Department;

class MembersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $it = Department::where('name', 'IT')->first();
        $hr = Department::where('name', 'HR')->first();

        if ($it) {
            Member::updateOrCreate(
                ['name' => 'Alice'],
                [
                    'position' => 'Manager',
                    'department_id' => $it->id,
                ]
            );

            Member::updateOrCreate(
                ['name' => 'Charlie'],
                [
                    'position' => 'Technician',
                    'department_id' => $it->id,
                ]
            );
        }

        if ($hr) {
            Member::updateOrCreate(
                ['name' => 'Bob'],
                [
                    'position' => 'Staff',
                    'department_id' => $hr->id,
                ]
            );
        }
    }
}
