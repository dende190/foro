<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Question;
use Illuminate\Http\Request;
use App\Http\Requests\QuestionContentRequest;

class QuestionController extends Controller
{

    public function index() {
        $questions = (
            Question
            ::with(
                [
                    'user',
                    'category',
                ]
            )
            ->latest()
            ->paginate(10)
        );

        return view('questions.list', ['questions' => $questions]);
    }

    public function show(Question $question) {
        $userId = auth()->id();
        (
            $question
            ->load(
                [
                    'user',
                    'category',
                    'answers' => (
                        fn($query) => (
                            $query
                            ->with(
                                [
                                    'user',
                                    'hearts' => (
                                        fn($query) => (
                                            $query->where('user_id', $userId)
                                        )
                                    ),
                                    'comments' => (
                                        fn($query) => (
                                            $query
                                            ->with(
                                                [
                                                    'user',
                                                    'hearts' => (
                                                        fn($query) => (
                                                            $query
                                                            ->where(
                                                                'user_id',
                                                                $userId
                                                            )
                                                        )
                                                    ),
                                                ]
                                            )
                                        )
                                    ),
                                ]
                            )
                        )
                    ),
                    'comments' => (
                        fn($query) => (
                            $query
                            ->with(
                                [
                                    'user',
                                    'hearts' => (
                                        fn($query) => (
                                            $query->where('user_id', $userId)
                                        )
                                    ),
                                ]
                            )
                        )
                    ),
                    'hearts' => (
                        fn($query) => $query->where('user_id', $userId)
                    ),
                ]
            )
        );
        return view('questions.show', ['question' => $question]);
    }

    public function deletes(Question $question) {
        $question ->delete();

        return redirect()->route('home');
    }

    public function showCreateForm() {
        $categories = Category::all();

        return view('questions.create', ['categories' => $categories]);
    }

    public function create(QuestionContentRequest $request) {
        $question = (
            Question
            ::create(
                [
                    'user_id' => auth()->id(),
                    ...$request->validated(),
                ]
            )
        );

        return redirect()->route('question.show', $question);
    }

    public function showUpdateForm(Question $question) {
        $categories = Category::all();

        return (
            view(
                'questions.edit',
                [
                    'categories' => $categories,
                    'question' => $question,
                ]
            )
        );
    }

    public function update(
        QuestionContentRequest $request,
        Question $question
    ) {
        (
            $question
            ->update(
                [
                    'user_id' => auth()->id(),
                    ...$request->validated(),
                ]
            )
        );

        return redirect()->route('question.show', $question);
    }
}
