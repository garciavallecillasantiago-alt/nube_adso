<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    private function rules(): array
    {
        return [
            'name' => 'required|string|max:150',
            'description' => 'required|string',
            'owner' => 'required|string|max:120',
            'status' => 'required|in:En desarrollo,Terminado,En revisión',
        ];
    }

    public function index()
    {
        $projects = Project::latest()->get();
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.create', ['project' => new Project()]);
    }

    public function store(Request $request)
    {
        Project::create($request->validate($this->rules()));
        return redirect()->route('projects.index')->with('success', 'Proyecto registrado correctamente.');
    }

    public function edit(Project $project)
    {
        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $project->update($request->validate($this->rules()));
        return redirect()->route('projects.index')->with('success', 'Proyecto actualizado correctamente.');
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return redirect()->route('projects.index')->with('success', 'Proyecto eliminado correctamente.');
    }
}
