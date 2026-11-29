<?php
namespace Database\Seeders;

use App\Models\Course;
use App\Models\Instructor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            'Dr. Lina Ahmed' => [
                ['SENG 201', 'Software Design', 'Design maintainable applications with interfaces and design patterns.'],
                ['SENG 301', 'Requirements Engineering', 'Elicit, model, and validate software requirements.'],
                ['SENG 410', 'Software Testing', 'Build a test strategy and write unit and integration tests.'],
                ['SENG 494', 'Web Application Development', 'Build database-backed web applications with PHP and Laravel.'],
            ],
            'Dr. Omar Khalid' => [
                ['CS 205', 'Data Structures', 'Compare structures for storing and organizing data.'],
                ['CS 310', 'Database Systems', 'Design relational schemas and query them with SQL.'],
                ['CS 332', 'Computer Networks', 'Study how network protocols carry data between applications.'],
            ],
            'Dr. Sara Nasser' => [
                ['CS 330', 'Operating Systems', 'Explore processes, memory management, and file systems.'],
                ['CS 360', 'Human Computer Interaction', 'Evaluate interfaces through usability studies and prototypes.'],
                ['CS 420', 'Software Project Management', 'Plan iterations, track dependencies, and manage delivery risks.'],
            ],
        ];

        DB::transaction(function () use ($catalog) {
            foreach ($catalog as $name => $courses) {
                $instructor = Instructor::firstOrCreate(['name' => $name]);
                foreach ($courses as [$code, $title, $description]) {
                    Course::updateOrCreate(['code' => $code], [
                        'title' => $title,
                        'description' => $description,
                        'instructor_id' => $instructor->id,
                    ]);
                }
            }
        });
    }
}
