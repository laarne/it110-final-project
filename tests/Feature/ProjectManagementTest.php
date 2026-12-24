<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ProjectManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $changes
     * @return array<string, mixed>
     */
    private function fields(array $changes = []): array
    {
        return [
            'title' => 'My Project',
            'description' => 'What it does.',
            'category' => 'Web',
            'project_url' => 'https://example.com',
            ...$changes,
        ];
    }

    public function test_the_owner_can_add_a_project(): void
    {
        $this->actingAs(User::factory()->owner()->create())
            ->postJson(route('projects.store'), $this->fields())
            ->assertCreated()
            ->assertJsonPath('title', 'My Project');

        $this->assertDatabaseHas('projects', $this->fields());
    }

    public function test_the_project_link_is_optional(): void
    {
        $this->actingAs(User::factory()->owner()->create())
            ->postJson(route('projects.store'), $this->fields(['project_url' => '']))
            ->assertCreated();

        $this->assertDatabaseHas('projects', ['title' => 'My Project', 'project_url' => null]);
    }

    public function test_the_owner_can_edit_a_project(): void
    {
        $project = Project::factory()->create();

        $this->actingAs(User::factory()->owner()->create())
            ->patchJson(route('projects.update', $project), $this->fields(['title' => 'New Title']))
            ->assertOk()
            ->assertJsonPath('title', 'New Title');

        $this->assertDatabaseHas('projects', ['id' => $project->id, 'title' => 'New Title']);
    }

    public function test_the_owner_can_delete_a_project(): void
    {
        $project = Project::factory()->create();

        $this->actingAs(User::factory()->owner()->create())
            ->deleteJson(route('projects.destroy', $project))
            ->assertNoContent();

        $this->assertModelMissing($project);
    }

    #[DataProvider('invalidFields')]
    public function test_invalid_projects_are_not_saved(string $field, string $value): void
    {
        $this->actingAs(User::factory()->owner()->create())
            ->postJson(route('projects.store'), $this->fields([$field => $value]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors($field);

        $this->assertDatabaseCount('projects', 0);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function invalidFields(): array
    {
        return [
            'missing title' => ['title', ''],
            'title of only spaces' => ['title', '   '],
            'missing description' => ['description', ''],
            'unknown category' => ['category', 'Cooking'],
            'link that is not a web address' => ['project_url', 'not a link'],
            'unsafe link' => ['project_url', 'javascript:alert(1)'],
        ];
    }

    public function test_an_invalid_edit_leaves_the_project_unchanged(): void
    {
        $project = Project::factory()->create(['title' => 'Original']);

        $this->actingAs(User::factory()->owner()->create())
            ->patchJson(route('projects.update', $project), $this->fields(['title' => '']))
            ->assertUnprocessable();

        $this->assertDatabaseHas('projects', ['id' => $project->id, 'title' => 'Original']);
    }

    public function test_non_owners_cannot_change_projects(): void
    {
        $project = Project::factory()->create(['title' => 'Original']);
        $this->actingAs(User::factory()->create());

        $this->postJson(route('projects.store'), $this->fields())->assertForbidden();
        $this->patchJson(route('projects.update', $project), $this->fields())->assertForbidden();
        $this->deleteJson(route('projects.destroy', $project))->assertForbidden();

        $this->assertDatabaseCount('projects', 1);
        $this->assertDatabaseHas('projects', ['title' => 'Original']);
    }

    public function test_signed_out_visitors_cannot_change_projects(): void
    {
        $project = Project::factory()->create(['title' => 'Original']);

        $this->postJson(route('projects.store'), $this->fields())->assertUnauthorized();
        $this->patchJson(route('projects.update', $project), $this->fields())->assertUnauthorized();
        $this->deleteJson(route('projects.destroy', $project))->assertUnauthorized();

        $this->assertDatabaseCount('projects', 1);
        $this->assertDatabaseHas('projects', ['title' => 'Original']);
    }
}
