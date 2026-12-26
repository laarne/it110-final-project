<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        // The last project appears first on the public page.
        // Replace the sample entries with real work before submitting.
        $projects = [
            [
                'title' => 'Sample Task Tracker',
                'description' => 'A sample entry for an app that lists tasks and marks them as finished.',
                'category' => 'Web',
                'project_url' => 'https://example.com/tasks',
            ],
            [
                'title' => 'Sample Poster Design',
                'description' => 'A sample entry for design work that has no website link.',
                'category' => 'Design',
                'project_url' => null,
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
