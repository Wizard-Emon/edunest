<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\CourseReview;
use App\Models\Enrollment;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $student = User::where('email', 'student@edunest.test')->first();
        $student2 = User::where('email', 'student2@edunest.test')->first();
        $courses = Course::published()->get();

        // Enroll students
        foreach ($courses as $course) {
            Enrollment::create([
                'student_id' => $student->id,
                'course_id' => $course->id,
                'progress' => rand(10, 80),
                'enrolled_at' => now()->subDays(rand(1, 30)),
            ]);
        }

        if ($courses->count() > 0) {
            Enrollment::create([
                'student_id' => $student2->id,
                'course_id' => $courses->first()->id,
                'progress' => 45,
                'enrolled_at' => now()->subDays(5),
            ]);
        }

        // Add reviews
        foreach ($courses as $course) {
            CourseReview::create([
                'course_id' => $course->id,
                'student_id' => $student->id,
                'rating' => rand(4, 5),
                'review' => 'Excellent course! Very detailed explanations and practical examples.',
            ]);
        }

        // Add assignments to first course
        if ($courses->count() > 0) {
            $course = $courses->first();
            Assignment::create([
                'course_id' => $course->id,
                'title' => 'Build a REST API',
                'description' => 'Create a fully functional REST API using Laravel with authentication, CRUD operations, and proper error handling. The API should include endpoints for users and posts.',
                'due_date' => now()->addDays(14),
                'total_marks' => 100,
                'allow_late' => false,
            ]);

            Assignment::create([
                'course_id' => $course->id,
                'title' => 'Database Design Project',
                'description' => 'Design and implement a complete database schema for an e-commerce application. Include ERD diagram and Laravel migrations.',
                'due_date' => now()->addDays(21),
                'total_marks' => 100,
                'allow_late' => true,
            ]);

            // Add a quiz
            $quiz = Quiz::create([
                'course_id' => $course->id,
                'title' => 'PHP Fundamentals Quiz',
                'description' => 'Test your PHP knowledge',
                'duration' => 30,
                'total_marks' => 10,
                'pass_marks' => 6,
                'attempts_allowed' => 2,
                'is_active' => true,
            ]);

            $questions = [
                ['What does PHP stand for?', ['PHP: Hypertext Preprocessor', 'Personal Home Page', 'Private Hypertext Processor', 'Processed Hypertext Page'], 0],
                ['Which symbol is used to declare a variable in PHP?', ['$', '#', '@', '&'], 0],
                ['What function is used to output text in PHP?', ['echo', 'print_text', 'output', 'display'], 0],
            ];

            foreach ($questions as $i => [$questionText, $options, $correctIdx]) {
                $question = Question::create([
                    'quiz_id' => $quiz->id,
                    'question' => $questionText,
                    'type' => 'mcq',
                    'marks' => 1,
                    'order_index' => $i,
                ]);

                foreach ($options as $j => $opt) {
                    $question->options()->create([
                        'option_text' => $opt,
                        'is_correct' => $j === $correctIdx,
                        'order_index' => $j,
                    ]);
                }
            }
        }
    }
}
