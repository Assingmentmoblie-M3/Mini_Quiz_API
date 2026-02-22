<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Level;
use App\Http\Resources\LevelResource;
class LevelController extends Controller
{
    public function index(Request $req)
    {
        $req->validate([
            'search' => 'nullable|string',        
        ]);
        $levels = Level::when($req->search, function ($query, $search) {
            $query->where('name', 'like', '%' . $search . '%');
        })->get();

        return response()->json([
            'result' => true,
            'message' => 'Get all levels successfully.',
            'data' => LevelResource::collection($levels)
        ]);
    }

    public function show($id)
    {
        $level = Level::where('level_id', $id)->first();
        if (!$level) {
            return response()->json([
                'result' => false,
                'message' => 'Level not found.',
            ], 404);
        }
        return response()->json([
            'result' => true,
            'message' => 'Get level successfully.',
            'data' => new LevelResource($level)
        ]);
    }

    public function getByCategory($category_id)
    {
        $levels = Level::where('category_id', $category_id)->get();
        return response()->json([
            'result' => true,
            'message' => 'Get levels by category successfully.',
            'data' => LevelResource::collection($levels)
        ]);
    }
    public function store(Request $req)
    {
        $req->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|integer|exists:categories,category_id',
        ]);
        $level = Level::create([
            'name' => $req->name,
            'description' => $req->description,
            'category_id' => $req->category_id
        ]);
        return response()->json([
            'result' => true,
            'message' => 'Level created successfully.',
            
        ], 201);
    }
 
    public function update(Request $req, $id)
    {
        $level = Level::findOrFail($id);
        if (!$level) {
            return response()->json([
                'result' => false,
                'message' => 'Level not found.',
            ], 404);
        }
        $req->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|nullable|string',
            'category_id' => 'sometimes|integer|exists:categories,category_id',
        ]);
        $level->update($req->only(array_keys($req->all())));
        return response()->json([
            'result' => true,
            'message' => 'Level updated successfully.',
            'data' => new LevelResource($level)
        ]);
    }

    public function destroy($id)
    {
        $level = Level::findOrFail($id);
        if (!$level) {
            return response()->json([
                'result' => false,
                'message' => 'Level not found.',
            ], 404);
        }
        $level->delete();
        return response()->json([
            'result' => true,
            'message' => 'Level deleted successfully.',
        ]);
    }
}
