<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Web Development',
                'slug' => 'web-development',
                'description' => 'Websites, web applications, and online platforms',
                'icon' => 'globe',
                'color' => '#3B82F6',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Mobile Apps',
                'slug' => 'mobile-apps',
                'description' => 'iOS and Android mobile applications',
                'icon' => 'smartphone',
                'color' => '#10B981',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Desktop Apps',
                'slug' => 'desktop-apps',
                'description' => 'Desktop applications for Windows, Mac, and Linux',
                'icon' => 'monitor',
                'color' => '#8B5CF6',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'AI & Machine Learning',
                'slug' => 'ai-machine-learning',
                'description' => 'Artificial intelligence and machine learning projects',
                'icon' => 'brain',
                'color' => '#F59E0B',
                'order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Data Science',
                'slug' => 'data-science',
                'description' => 'Data analysis, visualization, and processing',
                'icon' => 'bar-chart',
                'color' => '#EF4444',
                'order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'DevOps & Infrastructure',
                'slug' => 'devops-infrastructure',
                'description' => 'DevOps tools, CI/CD, and infrastructure',
                'icon' => 'server',
                'color' => '#6366F1',
                'order' => 6,
                'is_active' => true,
            ],
            [
                'name' => 'UI/UX Design',
                'slug' => 'ui-ux-design',
                'description' => 'User interface and user experience design',
                'icon' => 'palette',
                'color' => '#EC4899',
                'order' => 7,
                'is_active' => true,
            ],
            [
                'name' => 'Game Development',
                'slug' => 'game-development',
                'description' => 'Video games and interactive experiences',
                'icon' => 'gamepad',
                'color' => '#14B8A6',
                'order' => 8,
                'is_active' => true,
            ],
            [
                'name' => 'Blockchain & Web3',
                'slug' => 'blockchain-web3',
                'description' => 'Blockchain, cryptocurrency, and Web3 applications',
                'icon' => 'link',
                'color' => '#F97316',
                'order' => 9,
                'is_active' => true,
            ],
            [
                'name' => 'Open Source',
                'slug' => 'open-source',
                'description' => 'Open source projects and contributions',
                'icon' => 'code',
                'color' => '#64748B',
                'order' => 10,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
