<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;

class AnswerController extends Controller
{
    public function create(Request $request, Question $question) {
        $request->validate(['content' => 'required|string|max:2000']);

        (
            $question
            ->answers()
            ->create(
                [
                    'content' => $request->content,
                    'user_id' => auth()->id(),
                ]
            )
        );

        return back();
    }
}
