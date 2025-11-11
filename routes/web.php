<?php

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/api/projects', function (Request $request) {
    $projects = Project::with('owner')
        ->active()
        ->latest()
        ->paginate(10);
        
    return response()->json($projects);
});

Route::post('/api/projects', function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'settings' => 'nullable|array'
    ]);

    // Temporary: Use first user as owner
    $project = Project::create([
        ...$validated
        // 'owner_id' => 1 // Hardcode for testing
    ]);

    return response()->json($project, 201);
});
