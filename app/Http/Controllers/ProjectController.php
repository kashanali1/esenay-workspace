<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use Illuminate\Http\Request;
use App\Models\Project;

class ProjectController extends Controller
{
    public function index()
{
    $projects = Project::latest()->paginate(10);

    return view('projects.index', compact('projects'));
}

    public function create()
    {
        return view('projects.create');
    }

    public function store(StoreProjectRequest $request)
{
    Project::create([

    ...$request->validated(),

    'created_by' => auth()->id(),

]);

    return redirect()
        ->route('projects.index')
        ->with('success', 'Project created successfully!');
}

    public function show(Project $project)
{
    return view('projects.show', compact('project'));
}

    public function edit(Project $project)
{
    return view('projects.edit', compact('project'));
}

    public function update(StoreProjectRequest $request, Project $project)
{
    $project->update(
        $request->validated()
    );

    return redirect()
        ->route('projects.show', $project)
        ->with('success', 'Project updated successfully!');
}

    public function destroy(Project $project)
{
    $project->delete();

    return redirect()
        ->route('projects.index')
        ->with('success','Project deleted successfully!');
}
}