<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Question;
use App\Models\Answer;
use App\Models\Comment;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $categories = Category::factory(5)->create();
        $usersRandomOrder = User::inRandomOrder();
        $questions = (
            Question
            ::factory(30)
            ->create(
                [
                    'category_id' => fn() => $categories->random()->id,
                    'user_id' => fn() => $usersRandomOrder->first()->id,
                ]
            )
        );
        (
            Comment
            ::factory(20)
            ->create(
                [
                    'user_id' => fn() => $usersRandomOrder->first()->id,
                    'commentable_id' => fn() => $questions->random()->id,
                    'commentable_type' => fn() => Question::class,
                ]
            )
        );

        $answers = (
            Answer
            ::factory(50)
            ->create(
                [
                    'question_id' => fn() => $questions->random()->id,
                    'user_id' => fn() => $usersRandomOrder->first()->id,
                ]
            )
        );

        (
            Comment
            ::factory(20)
            ->create(
                [
                    'user_id' => fn() => $usersRandomOrder->first()->id,
                    'commentable_id' => fn() => $answers->random()->id,
                    'commentable_type' => fn() => Answer::class,
                ]
            )
        );
    }
}
