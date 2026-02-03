<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Subject;
use App\Models\ClassRoom;
use App\Models\Assessment;
use App\Models\AssessmentRubric;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Users
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@marksmart.rw',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $teacher = User::create([
            'name' => 'Teacher John',
            'email' => 'teacher@marksmart.rw',
            'password' => Hash::make('password'),
            'role' => 'teacher',
        ]);

        $student = User::create([
            'name' => 'Student Alice',
            'email' => 'student@marksmart.rw',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        // 2. Create Classes and Subjects
        $math = Subject::create(['name' => 'Mathematics', 'code' => 'MATH101']);
        $eng = Subject::create(['name' => 'English', 'code' => 'ENG101']);
        
        $s1a = ClassRoom::create(['name' => 'Senior 1 A']);
        $s1b = ClassRoom::create(['name' => 'Senior 1 B']);

        // 3. Create Sample Assessment
        $assessment = Assessment::create([
            'teacher_id' => $teacher->id,
            'subject_id' => $math->id,
            'class_room_id' => $s1a->id,
            'title' => 'Mid-Term Math Exam',
            'term' => 'Term 1',
            'total_marks' => 100,
            'instructions' => 'Answer all questions.',
        ]);

        AssessmentRubric::create([
            'assessment_id' => $assessment->id,
            'rubric_data' => [
                ['question' => 'What is 2+2?', 'answer' => '4', 'marks' => 5],
                ['question' => 'Solve x for 2x = 10', 'answer' => 'x=5', 'marks' => 5],
            ],
            'version' => 1,
        ]);
    }
}
