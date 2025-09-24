<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use PhpParser\Node\Expr\PostDec;

class ProjectController extends Controller
{
    
    public function index(){

        $projects = Project::with('type', 'technologies')->get();

        return response()->json([
            'success' => true,
            'data' => $projects
        ]);
    }

    public function show (string $id) {

            $project = Project::find($id);
            $project->load('technologies', 'type');

            return response()->json([
                'success' => true,
                "data" => $project
            ]);
            

           
    }
}
