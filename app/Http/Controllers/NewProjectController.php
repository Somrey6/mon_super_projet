<?php

namespace App\Http\Controllers;

use App\Models\NewProject;
use Illuminate\Http\Request;

class NewProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $messages = Message::all();

        return view('messages', compact('messages'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    use Illuminate\Http\Request;

    public function store(Request $request)
    {

        $request->validate([

            'title' => 'required|max:255',
            'description' => 'required'

        ]);

        Project::create($request->all());

        return redirect('/projects');

    }

    /**
     * Display the specified resource.
     */
    public function show(NewProject $newProject)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        return view('edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {

        $project->update($request->all());

        return redirect('/projects');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {

        $project->delete();

        return redirect('/projects');

    }
}
