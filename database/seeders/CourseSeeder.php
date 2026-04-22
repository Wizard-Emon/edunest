<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $teacher = User::where('email', 'teacher@edunest.test')->first();
        $teacher2 = User::where('email', 'teacher2@edunest.test')->first();

        $courses = [
            [
                'teacher_id' => $teacher->id,
                'category_id' => 1,
                'title' => 'Laravel 11 Masterclass',
                'description' => 'Complete guide to building modern web applications with Laravel 11. From basics to advanced topics including REST APIs, WebSockets, and deployment.',
                'level' => 'intermediate',
                'is_free' => true,
                'price' => 0,
                'status' => 'published',
                'what_you_learn' => 'Laravel MVC, Eloquent ORM, REST APIs, WebSockets, Authentication',
                'requirements' => 'Basic PHP knowledge required',
            ],
            [
                'teacher_id' => $teacher->id,
                'category_id' => 1,
                'title' => 'PHP for Beginners',
                'description' => 'Start your web development journey with PHP. Learn syntax, functions, OOP, and database interaction from scratch in this comprehensive beginner course.',
                'level' => 'beginner',
                'is_free' => true,
                'price' => 0,
                'status' => 'published',
                'what_you_learn' => 'PHP syntax, functions, OOP, MySQL, sessions',
                'requirements' => 'No prior programming experience needed',
            ],
            [
                'teacher_id' => $teacher2->id,
                'category_id' => 3,
                'title' => 'UI/UX Design Fundamentals',
                'description' => 'Learn the principles of user interface and user experience design. Create beautiful, intuitive interfaces using modern design tools and methodologies.',
                'level' => 'beginner',
                'is_free' => true,
                'price' => 0,
                'status' => 'published',
                'what_you_learn' => 'Design principles, Figma, wireframing, prototyping, color theory',
                'requirements' => 'No design experience required',
            ],
        ];

        foreach ($courses as $courseData) {
            $courseData['slug'] = Str::slug($courseData['title']);
            $course = Course::create($courseData);
            $this->createLessons($course);
        }
    }

    private function createLessons(Course $course): void
    {
        $sections = [
            'Getting Started' => [
                ['Introduction to ' . $course->title, 10],
                ['Setting Up Your Environment', 15],
                ['Your First Project', 20],
            ],
            'Core Concepts' => [
                ['Fundamentals Part 1', 25],
                ['Fundamentals Part 2', 30],
                ['Practical Examples', 20],
            ],
            'Advanced Topics' => [
                ['Advanced Techniques', 35],
                ['Best Practices', 20],
                ['Project: Building Something Real', 45],
            ],
        ];

        $index = 0;
        foreach ($sections as $sectionTitle => $lessons) {
            foreach ($lessons as $i => [$title, $duration]) {
                Lesson::create([
                    'course_id' => $course->id,
                    'section_title' => $sectionTitle,
                    'title' => $title,
                    'slug' => Str::slug($title) . '-' . $index,
                    'content' => "# {$title}\n\nThis lesson covers the essential concepts of {$title} in the context of {$course->title}.\n\n## Learning Objectives\n\n- Understand the core concepts\n- Apply them in practice\n- Build confidence",
                    'video_type' => 'youtube',
                    'duration' => $duration,
                    'order_index' => $index,
                    'is_preview' => $index === 0,
                    'is_published' => true,
                ]);
                $index++;
            }
        }
    }
}
