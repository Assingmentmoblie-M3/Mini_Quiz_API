<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Result;
use App\Models\Question;
use App\Models\Answer;
use App\Http\Resources\ResultResource;

class ResultController extends Controller
{
    public function index(Request $req)
{
    $req->validate([
        'search' => 'nullable|string',
        'sort' => 'nullable|string',
        'column' => 'nullable|string',
        'perpage' => 'nullable|integer',
    ]);

    $sort = $req->input('sort') ?? 'desc';
    $column = $req->input('column') ?? 'user_id';
    $perpage = $req->input('perpage') ?? 10;

    // Single query: search + sort + eager load
    $results = Result::with(['user', 'category'])
        ->when($req->search, function ($query, $search) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('user_email', 'like', '%' . $search . '%');
            });
        })
        ->orderBy($column, $sort)
        ->paginate($perpage);

    return $this->respone_paginate(
        $results,
        'Get results successfully',
        ResultResource::collection($results)
    );
}


    public function store(Request $req)
    {
        $req->validate([
            'user_id' => 'required|integer|exists:users,user_id',
            'category_id' => 'required|integer|exists:categories,category_id',
            'answers' => 'required|array',
            'answers.*.question_id' => 'required|integer|exists:questions,question_id',
            'answers.*.selected_options' => 'required|array',
        ]);

        $totalScore = 0;

        foreach ($req->answers as $answer) {

            $question = Question::where('question_id', $answer['question_id'])->first();
            $answerRow = Answer::where('question_id', $answer['question_id'])->first();

            if (!$question || !$answerRow) {
                continue;
            }

            $correctOptions = array_map(
                'trim',
                explode(',', $answerRow->correct_options)
            );

            $selectedOptions = $answer['selected_options'];

            sort($correctOptions);
            sort($selectedOptions);

            if ($correctOptions === $selectedOptions) {
                $totalScore += $question->score;
            }
        }

        Result::create([
            'user_id' => $req->user_id,
            'category_id' => $req->category_id,
            'total_score' => $totalScore,
        ]);

        return response()->json([
            'result' => true,
            'message' => 'Result created successfully',
            'total_score' => $totalScore
        ], 201);
    }


    public function update(Request $req, $id)
    {
        $result = Result::findOrFail($id);
        $req->validate([
            'user_id' => 'sometimes|integer|exists:users,user_id',
            'category_id' => 'sometimes|integer|exists:categories,category_id',
            'total_score' => 'sometimes|integer',
        ]);
        $result->update($req->only(array_keys($req->all())));
        return response()->json([
            'result' => true,
            'message' => 'Result updated successfully',
            'data' => new ResultResource($result)
        ]);
    }

    public function destroy($id)
    {
        $result = Result::findOrFail($id);
        if (!$result) {
            return response()->json([
                'result' => false,
                'message' => 'Result not found',
            ], 404);
        }
        $result->delete();
        return response()->json([
            'result' => true,
            'message' => 'Result deleted successfully',
        ]);
    }

    public function saveResult(Request $req)
    {
        $req->validate([
            'user_id' => 'required|integer|exists:users,user_id',
            'category_id' => 'required|integer|exists:categories,category_id',
            'total_score' => 'required|integer',
        ]);
        
        Result::create([
            'user_id' => $req->user_id,
            'category_id' => $req->category_id,
            'total_score' => $req->total_score,
        ]);

        return response()->json([
            'result' => true,
            'message' => 'Result created successfully',
            
        ], 201);
    }
}
