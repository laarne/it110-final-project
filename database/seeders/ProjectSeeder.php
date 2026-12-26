<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        // The last project appears first on the public page.
        $projects = [
            [
                'title' => 'KapeKultura',
                'description' => 'A demo coffee shop website where customers can browse the menu, add drinks to their bag, and place a sample order. A virtual barista named Maya helps them choose a drink. Built with HTML, CSS, and JavaScript.',
                'category' => 'Web',
                'project_url' => 'https://laarne.github.io/kapekultura/',
            ],
            [
                'title' => 'GrowMate',
                'description' => 'A mobile app that helps people care for their plants and buy from local sellers. Users can scan a plant to identify it, set watering reminders, and order plants and farm products. I am the founder of this team prototype, which is built with Expo and Supabase.',
                'category' => 'Mobile',
                'project_url' => null,
            ],
        ];

        foreach ($projects as $project) {
            // Seeding twice does not create duplicates or overwrite edits.
            Project::firstOrCreate(['title' => $project['title']], $project);
        }
    }
}
