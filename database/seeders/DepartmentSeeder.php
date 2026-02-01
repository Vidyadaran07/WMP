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
        $departments = [
            ['name' => 'Development', 'description' => 'Software and web development'],
            ['name' => 'Design', 'description' => 'UI/UX and graphic design'],
            ['name' => 'Marketing', 'description' => 'Digital marketing and SEO'],
            ['name' => 'Sales', 'description' => 'Sales and client acquisition'],
            ['name' => 'Support', 'description' => 'Customer support and maintenance'],
            ['name' => 'Management', 'description' => 'Project and operations management'],
        ];

        foreach ($departments as $dept) {
            Department::create($dept);
        }

        $this->command->info('Departments created successfully!');
    }
}
