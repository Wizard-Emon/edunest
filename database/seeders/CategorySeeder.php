<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Web Development',    'slug' => 'web-development',    'icon' => '💻', 'color' => '#3B82F6'],
            ['name' => 'Mobile Development', 'slug' => 'mobile-development', 'icon' => '📱', 'color' => '#8B5CF6'],
            ['name' => 'UI/UX Design',       'slug' => 'ui-ux-design',       'icon' => '🎨', 'color' => '#EC4899'],
            ['name' => 'Data Science',       'slug' => 'data-science',       'icon' => '📊', 'color' => '#10B981'],
            ['name' => 'Cybersecurity',      'slug' => 'cybersecurity',      'icon' => '🔐', 'color' => '#EF4444'],
            ['name' => 'Cloud Computing',    'slug' => 'cloud-computing',    'icon' => '☁️', 'color' => '#F59E0B'],
            ['name' => 'DevOps',             'slug' => 'devops',             'icon' => '⚙️', 'color' => '#6366F1'],
            ['name' => 'Artificial Intelligence', 'slug' => 'ai',           'icon' => '🤖', 'color' => '#06B6D4'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }
    }
}
