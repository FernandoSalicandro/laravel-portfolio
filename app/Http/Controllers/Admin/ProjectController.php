<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Technology;
use App\Models\Type;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //

        $projects = Project::all();
        $types = Type::all();

        return view('Admin.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
       
        $types = Type::all();
        $technologies= Technology::all(); 
        return view('Admin.create', compact('types', 'technologies'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $data = $request->all();
     

       
        $project= new Project();

        $project->title = $data['title'];
        $project->description = $data['description'];
        $project->url = $data['url'];
        $project->type_id = $data['type'];

        $project->save();

        

        $project->technologies()->sync($data['technologies'] ?? []);

        return redirect()->route('projects.show', $project->id);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $project = Project::find($id);

        return view('Admin.show', compact('project'));
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $project = Project::find($id);
        $types = Type::all();
        $technologies = Technology::all();

        return view('Admin.edit', compact('project', 'technologies', 'types'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $data = $request->all();
        $project = Project::find($id);

        $project->title = $data['title'];
        $project->description = $data['description'];
        $project->url = $data['url'];
        $project->type_id = $data['type'];

        $project->update();

        if($request->has('techonologies')){
            $project->technologies()->sync($data['technologies']);
        } else {
            $project->technologies()->detach();
        }

        

        return redirect()->route('projects.show', $project->id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $project = Project::find($id);
        $project->technologies()->detach();
        $project->delete();

        return redirect()->route('projects.index');
    }
}
