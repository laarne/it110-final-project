<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ProjectAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_signed_out_visitors_are_sent_to_login(): void
    {
        $this->get(route('projects.manage'))->assertRedirect(route('login'));
    }

    public function test_signed_in_non_owners_are_denied(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('projects.manage'))
            ->assertForbidden();
    }

    public function test_the_owner_can_see_saved_projects(): void
    {
        $project = Project::factory()->create();

        $this->actingAs(User::factory()->owner()->create())
            ->get(route('projects.manage'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Projects/Manage')
                ->has('projects', 1)
                ->where('projects.0.title', $project->title));
    }

    public function test_registering_cannot_create_an_owner(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Visitor',
            'email' => 'visitor@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'is_owner' => true,
        ]);

        $this->assertFalse(User::where('email', 'visitor@example.com')->firstOrFail()->is_owner);
    }

    public function test_seeding_twice_keeps_one_owner_and_no_duplicate_projects(): void
    {
        config(['portfolio.owner' => ['name' => 'Owner', 'email' => 'owner@example.com', 'password' => 'password']]);

        $this->seed(DatabaseSeeder::class);
        $projectCount = Project::count();
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(1, User::where('is_owner', true)->count());
        $this->assertGreaterThan(0, $projectCount);
        $this->assertSame($projectCount, Project::count());
    }
}
