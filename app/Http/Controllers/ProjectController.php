<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response as HttpResponse;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    /**
     * Show the public portfolio, newest project first.
     */
    public function index(): Response
    {
        return Inertia::render('Portfolio', [
            'projects' => Project::query()->latest('id')->get(),
        ]);
    }

    /**
     * Show the owner's Manage Projects page, newest project first.
     */
    public function manage(): Response
    {
        return Inertia::render('Projects/Manage', [
            'projects' => Project::query()->latest('id')->get(),
            'categories' => Project::CATEGORIES,
        ]);
    }

    /**
     * Add a project. 201 means "created".
     */
    public function store(ProjectRequest $request): JsonResponse
    {
        $project = Project::create($request->validated());

        return response()->json($project, 201);
    }

    /**
     * Save changes to an existing project.
     */
    public function update(ProjectRequest $request, Project $project): JsonResponse
    {
        $project->update($request->validated());

        return response()->json($project);
    }

    /**
     * Delete a project. 204 means "done, nothing to send back".
     */
    public function destroy(Project $project): HttpResponse
    {
        $project->delete();

        return response()->noContent();
    }
}
