<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;

class ProjectController extends Controller
{

    public function index()
    {

        $projects = Project::all();

        return view('projects', compact('projects'));

    }


    public function store(Request $request)
    {

        Project::create([

            'title' => $request->title,
            'description' => $request->description,
            'technologies' => $request->technologies

        ]);

        return redirect('/projects');

    }


    public function destroy($id)
    {

        Project::destroy($id);

        return redirect('/projects');

    }
    public function edit($id)
    {
        $project = Project::findOrFail($id);

        return view('edit_project', compact('project'));
    }


    public function update(Request $request, $id)
    {

        $project = Project::findOrFail($id);

        $project->update([

            'title' => $request->title,
            'description' => $request->description,
            'technologies' => $request->technologies

        ]);

        return redirect('/projects');

    }

}
