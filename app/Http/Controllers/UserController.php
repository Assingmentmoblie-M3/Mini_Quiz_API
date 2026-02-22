<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Resources\UserResource;
class UserController extends Controller
{
    public function index(Request $req)
    {
        $req->validate([
            'search' => 'nullable|string',
            'sort' => 'nullable|string',
            'column' => 'nullable|string',
        ]);
        $perpage = $req->input('perpage') ?? 20;
        $sort = $req->input('sort') ?? 'asc';
        $column = $req->input('column') ?? 'user_id';
        $users = User::when($req->search, function ($query, $search) {
            $query->where('email', 'like', '%' . $search . '%');
        })
        ->orderBy($column, $sort)
        ->paginate($perpage);
        return $this->respone_paginate($users, 'Get users successfully', UserResource::collection($users));
    }

    public function show($id)
    {
        $user = User::where('user_id', $id)->first();
        if (!$user ) {
            return response()->json([
                'result' => false,
                'message' => 'User not found',
            ], 404);
        }
        return response()->json([
            'result' => true,
            'message' => 'get user successfully',
            'data' => new UserResource($user)
        ]);
    }

    public function store(Request $req)
    {
        $req->validate([
            'email' => 'required|email|max:255',
            'role_id' => 'integer',
        ]);
        $user = User::create([
            'email' => $req->email,
            'role_id' => 0,
            'status' => 1
        ]);
        return response()->json([
            'result' => true,
            'message' => 'User created successfully',
            
        ], 201);
    }
 
    public function update(Request $req, $id)
    {
        $user = User::findOrFail($id);
        if (!$user) {
            return response()->json([
                'result' => false,
                'message' => 'User not found',
            ], 404);
        }
        $req->validate([
            'email' => 'sometimes|string|max:255',
            'role_id' => 'sometimes|integer',
            'status' => 'sometimes|boolean',
        ]);
        $user->update($req->only(array_keys($req->all())));
        return response()->json([
            'result' => true,
            'message' => 'User updated successfully',
            'data' => new UserResource($user)
        ]);
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        if (!$user) {
            return response()->json([
                'result' => false,
                'message' => 'User not found',
            ], 404);
        }
        $user->delete();
        return response()->json([
            'result' => true,
            'message' => 'User deleted successfully',
        ]);
    } 
    public function login(Request $req)
{
    $req->validate([
        'email' => 'required|email|max:255',
    ]);

    // Check if user exists
    $user = User::where('email', $req->email)->first();

    // If not exists → create new user
    if (!$user) {
        $user = User::create([
            'email' => $req->email,
            'role_id' => 0,
            'status' => 1
        ]);
        
    }

    return response()->json([
        'result' => true,
        'message' => 'Login successful',
        'data' => new UserResource($user)
    ], 200);
}
}
