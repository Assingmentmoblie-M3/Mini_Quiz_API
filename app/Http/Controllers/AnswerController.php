<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Answer;
use App\Http\Resources\AnswerResource;
class AnswerController extends Controller
{
    public function index(Request $req)
    {
        $req->validate([
            'search' => 'nullable|string',
            
        ]);
        $answers = Answer::when($req->search, function ($query, $search) {
            $query->where('answer_a'||'answer_b'||'answer_c'||'answer_d', 'like', '%' . $search . '%');
        })->get();

        return response()->json([
            'result' => true,
            'message' => 'get all answers successfully',
            'data' => AnswerResource::collection($answers)
        ]);
    }

    public function show($id)
    {
        $answer = Answer::where('answer_id', $id)->first();
        if (!$answer) {
            return response()->json([
                'result' => false,
                'message' => 'Answer not found',
            ], 404);
        }
        return response()->json([
            'result' => true,
            'message' => 'get answer successfully',
            'data' => new AnswerResource($answer)
        ]);
    }

    public function store(Request $req)
    {
        $req->validate([
            'question_id' => 'required|integer|exists:questions,question_id',
            'answer_a' => 'required|string|max:255',
            'answer_b' => 'required|string|max:255',
            'answer_c' => 'required|string|max:255',
            'answer_d' => 'required|string|max:255',
            'correct_options' => 'required|string|max:255',
        ]);
        $answer = Answer::create([
            'question_id' => $req->question_id,
            'answer_a' => $req->answer_a,
            'answer_b' => $req->answer_b,
            'answer_c' => $req->answer_c,
            'answer_d' => $req->answer_d,
            'correct_options' => $req->correct_options
        ]);
        return response()->json([
            'result' => true,
            'message' => 'Answer created successfully',
            
        ], 201);
    }
 
    public function update(Request $req, $id)
    {
        $answer = Answer::findOrFail($id);
        if (!$answer) {
            return response()->json([
                'result' => false,
                'message' => 'Answer not found',
            ], 404);
        }
        $req->validate([
            'question_id' => 'sometimes|integer|exists:questions,question_id',
            'answer_a' => 'sometimes|string|max:255',
            'answer_b' => 'sometimes|string|max:255',
            'answer_c' => 'sometimes|string|max:255',
            'answer_d' => 'sometimes|string|max:255',
            'correct_options' => 'sometimes|string|max:255',
        ]);
        $answer->update($req->only(array_keys($req->all())));
        return response()->json([
            'result' => true,
            'message' => 'Answer updated successfully',
            'data' => $answer
        ]);
    }

    public function destroy($id)
    {
        $answer = Answer::findOrFail($id);
        if (!$answer) {
            return response()->json([
                'result' => false,
                'message' => 'Answer not found',
            ], 404);
        }
        $answer->delete();
        return response()->json([
            'result' => true,
            'message' => 'Answer deleted successfully',
        ]);
    }
}
