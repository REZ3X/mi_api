<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;
use App\Models\Department;
use App\Models\Member;

class ItemsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $it = Department::where('name', 'IT')->first();
        $hr = Department::where('name', 'HR')->first();

        $alice = Member::where('name', 'Alice')->first();
        $bob = Member::where('name', 'Bob')->first();

        if ($it) {
            Item::updateOrCreate([
                'inv_id' => 1001,
            ], [
                'name' => 'Laptop A',
                'serial_number' => 'SN-LAP-1001',
                'specification' => 'Intel i5, 8GB RAM',
                'status' => 'baik',
                'department_id' => $it->id,
                'member_id' => $alice ? $alice->id : null,
            ]);

            Item::updateOrCreate([
                'inv_id' => 1002,
            ], [
                'name' => 'Printer 1',
                'serial_number' => 'SN-PRT-2002',
                'specification' => 'Laser Printer',
                'status' => 'rusak',
                'department_id' => $it->id,
                'member_id' => null,
            ]);
        }

        if ($hr) {
            Item::updateOrCreate([
                'inv_id' => 2001,
            ], [
                'name' => 'Desktop HR',
                'serial_number' => 'SN-DES-2001',
                'specification' => 'Intel i3, 4GB RAM',
                'status' => 'baik',
                'department_id' => $hr->id,
                'member_id' => $bob ? $bob->id : null,
            ]);
        }
    }
}
