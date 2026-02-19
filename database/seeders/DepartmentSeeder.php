<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Department::insert([
            ['depart_name' => 'Web Development'],
            ['depart_name' => 'UI/UX Design'],
            ['depart_name' => 'Testing'],
            ['depart_name' => 'DevOps'],
        ]);
    }
}
