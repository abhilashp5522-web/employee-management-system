<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Designation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DesignationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Fetch departments by name
        $webDev   = Department::where('depart_name', 'Web Development')->first();
        $uiux     = Department::where('depart_name', 'UI/UX Design')->first();
        $testing  = Department::where('depart_name', 'Testing')->first();
        $devops   = Department::where('depart_name', 'DevOps')->first();

        Designation::insert([

            // Web Development
            [
                'title'  => 'Frontend Developer',
                'department_id' => $webDev->id,
            ],
            [
                'title'  => 'Backend Developer',
                'department_id' => $webDev->id,
            ],
            [
                'title'  => 'Full Stack Developer',
                'department_id' => $webDev->id,
            ],

            // UI/UX Design
            [
                'title'  => 'UI Designer',
                'department_id' => $uiux->id,
            ],
            [
                'title'  => 'UX Designer',
                'department_id' => $uiux->id,
            ],
            [
                'title'  => 'UI/UX Designer',
                'department_id' => $uiux->id,
            ],

            // Testing
            [
                'title'  => 'QA Engineer',
                'department_id' => $testing->id,
            ],
            [
                'title'  => 'Manual Tester',
                'department_id' => $testing->id,
            ],
            [
                'title'  => 'Automation Tester',
                'department_id' => $testing->id,
            ],

            // DevOps
            [
                'title'  => 'DevOps Engineer',
                'department_id' => $devops->id,
            ],
            [
                'title'  => 'Cloud Engineer',
                'department_id' => $devops->id,
            ],
            [
                'title'  => 'System Administrator',
                'department_id' => $devops->id,
            ],
        ]);
    }
}
