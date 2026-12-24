<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_anyone_can_see_saved_projects_newest_first(): void
    {
        Project::factory()->create(['title' => 'Older']);
        Project::factory()->create(['title' => 'Newer']);

        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Portfolio')
                ->has('projects', 2)
                ->where('projects.0.title', 'Newer')
                ->where('projects.1.title', 'Older'));
    }

    public function test_the_page_works_with_no_projects(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->has('projects', 0));
    }

    public function test_owner_changes_appear_on_the_public_page(): void
    {
        $project = Project::factory()->create(['title' => 'Before']);
        $this->actingAs(User::factory()->owner()->create());

        $this->patchJson(route('projects.update', $project), [
            'title' => 'After',
            'description' => 'Updated.',
            'category' => 'Web',
        ])->assertOk();

        $this->get(route('home'))->assertInertia(fn (Assert $page) => $page
            ->where('projects.0.title', 'After'));

        $this->deleteJson(route('projects.destroy', $project))->assertNoContent();

        $this->get(route('home'))->assertInertia(fn (Assert $page) => $page
            ->has('projects', 0));
    }
}
