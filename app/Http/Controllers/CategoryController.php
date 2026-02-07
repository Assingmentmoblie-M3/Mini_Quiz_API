<?php

namespace App\Http\Controllers;

use App\Http\Resources\CategoryResource;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index(Request $req)
    {
        $req->validate([
            'search' => 'nullable|string',
        ]);
        $categories = Category::when($req->search, function ($query, $search) {
            $query->where('name', 'like', '%' . $search . '%');
        })->get();

        return response()->json([
            'result' => true,
            'message' => 'get all categories successfully',
            'data' => CategoryResource::collection($categories)
        ]);
    }

    public function show($id)
    {
        $category = Category::where('category_id', $id)->first();
        if (!$category) {
            return response()->json([
                'result' => false,
                'message' => 'Category not found',
            ], 404);
        }
        return response()->json([
            'result' => true,
            'message' => 'get category successfully',
            'data' => new CategoryResource($category)
        ]);
    }

    public function store(Request $req)
    {
        $req->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $category = Category::create([
            'name' => $req->name,
            'description' => $req->description,
        ]);
        return response()->json([
            'result' => true,
            'message' => 'Category created successfully',
            
        ], 201);
    }
 
    public function update(Request $req, $id)
    {
        $category = Category::findOrFail($id);
        $req->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|nullable|string',
        ]);
        $category->update($req->only(array_keys($req->all())));
        return response()->json([
            'result' => true,
            'message' => 'Category updated successfully',
            'data' => new CategoryResource($category)
        ]);
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        if (!$category) {
            return response()->json([
                'result' => false,
                'message' => 'Category not found',
            ], 404);
        }
        $category->delete();
        return response()->json([
            'result' => true,
            'message' => 'Category deleted successfully',
        ]);
    }
}
