<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        // Placeholder projects. Replace them with real work before submitting.
        $projects = [
            [
                'title' => 'Sample Portfolio Website',
                'description' => 'A sample entry for a personal website that introduces its owner and lists their work.',
                'category' => 'Web',
                'project_url' => 'https://example.com/portfolio',
            ],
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
        ];

        foreach ($projects as $project) {
            // Seeding twice does not create duplicates or overwrite edits.
            Project::firstOrCreate(['title' => $project['title']], $project);
        }
    }
}
