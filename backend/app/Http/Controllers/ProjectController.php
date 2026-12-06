<?php


namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();


        if ($user->isClient()) {
            $projects = Project::with('client')
                ->where('client_id', $user->id)
                ->get();
        } else {

            $projects = Project::with('client')->get();
        }

        return response()->json([
            'success' => true,
            'data' => $projects
        ]);
    }

  public function store(Request $request)
{
    $user = $request->user();


    if ($user->isSupport()) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized'
        ], 403);
    }

    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
    ]);

    $project = Project::create([
        'name' => $request->name,
        'description' => $request->description,
        'client_id' => $user->id,
    ]);

    $project->load('client');

    return response()->json([
        'success' => true,
        'data' => $project
    ], 201);
}

}
