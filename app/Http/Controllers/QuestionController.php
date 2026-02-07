<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Http\Resources\QuestionResource;
class QuestionController extends Controller
{
    public function index(Request $req)
    {
        $req->validate([
            'search' => 'nullable|string',       
        ]);
        $questions = Question::when($req->search, function ($query, $search) {
            $query->where('question', 'like', '%' . $search . '%');
        })->get();

        return response()->json([
            'result' => true,
            'message' => 'get all questions successfully',
            'data' => QuestionResource::collection($questions)
        ]);
    }

    public function show($id)
    {
        $question = Question::where('question_id', $id)->first();
        if (!$question) {
            return response()->json([
                'result' => false,
                'message' => 'Question not found',
            ], 404);
        }
        return response()->json([
            'result' => true,
            'message' => 'get question successfully',
            'data' => new QuestionResource($question)
        ]);
    }

    public function store(Request $req)
    {
        $req->validate([
            'level_id' => 'required|integer|exists:levels,level_id',
            'category_id' => 'required|integer|exists:categories,category_id',
            'question' => 'required|string|max:255',
            'score' => 'required|integer',
        ]);
        $question = Question::create([
            'level_id' => $req->level_id,
            'category_id' => $req->category_id,
            'question' => $req->question,
            'score' => $req->score,
        ]);
        return response()->json([
            'result' => true,
            'message' => 'Question created successfully',
            
        ], 201);
    }
 
    public function update(Request $req, $id)
    {
        $question = Question::findOrFail($id);
        if (!$question) {
            return response()->json([
                'result' => false,
                'message' => 'Question not found',
            ], 404);
        }
        $req->validate([
            'level_id' => 'sometimes|integer|exists:levels,level_id',
            'category_id' => 'sometimes|integer|exists:categories,category_id',
            'question' => 'sometimes|string|max:255',
            'score' => 'sometimes|integer',
        ]);
        $question->update($req->only(array_keys($req->all())));
        return response()->json([
            'result' => true,
            'message' => 'Question updated successfully',
            'data' => new QuestionResource($question)
        ]);
    }

    public function destroy($id)
    {
        $question = Question::findOrFail($id);
        if (!$question) {
            return response()->json([
                'result' => false,
                'message' => 'Question not found',
            ], 404);
        }
        $question->delete();
        return response()->json([
            'result' => true,
            'message' => 'Question deleted successfully',
        ]);
    }
}
