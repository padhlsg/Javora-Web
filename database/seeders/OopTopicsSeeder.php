<?php

namespace Database\Seeders;

use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OopTopicsSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@javora.test'],
            [
                'name' => 'Admin Javora',
                'role' => User::ROLE_ADMIN,
                'xp' => 0,
                'level' => 1,
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );

        $dataFiles = [
            database_path('seeders/oop/class_encapsulation.php'),
            database_path('seeders/oop/inheritance_polymorphism.php'),
            database_path('seeders/oop/abstraction_modifiers.php'),
            database_path('seeders/oop/exceptions_solid.php'),
        ];

        $topics = [];
        foreach ($dataFiles as $file) {
            $loaded = require $file;
            if (is_array($loaded)) {
                $topics = array_merge($topics, $loaded);
            }
        }

        foreach ($topics as $topicData) {
            $topicName = $topicData['topic'];
            $slugBase = Str::slug($topicName);

            // Mode Latihan: 10 soal + kunci jawaban & pembahasan (0 XP)
            $practiceQuiz = Quiz::query()->updateOrCreate(
                ['slug' => $slugBase . '-latihan'],
                [
                    'title' => $topicName . ' (Latihan)',
                    'topic' => $topicName,
                    'mode' => Quiz::MODE_PRACTICE,
                    'description' => $topicData['description'],
                    'difficulty' => $topicData['difficulty'],
                    'duration_minutes' => null,
                    'passing_score' => 70,
                    'is_published' => true,
                    'created_by' => $admin->id,
                ]
            );

            $this->syncQuestions($practiceQuiz, $topicData['practice'], 10);

            // Mode Rank: 35 soal berbeda, tanpa kunci jawaban & pembahasan (XP + Leaderboard)
            $rankedQuiz = Quiz::query()->updateOrCreate(
                ['slug' => $slugBase . '-rank'],
                [
                    'title' => $topicName . ' (Rank)',
                    'topic' => $topicName,
                    'mode' => Quiz::MODE_RANKED,
                    'description' => $topicData['description'],
                    'difficulty' => $topicData['difficulty'],
                    'duration_minutes' => 45,
                    'passing_score' => 70,
                    'is_published' => true,
                    'created_by' => $admin->id,
                ]
            );

            $this->syncQuestions($rankedQuiz, $topicData['ranked'], 10);
        }
    }

    /**
     * @param  array<int, array{0: string, 1: list<string>, 2: int, 3: string, 4?: string|null}>  $questions
     */
    private function syncQuestions(Quiz $quiz, array $questions, int $points): void
    {
        foreach ($questions as $idx => $item) {
            $order = $idx + 1;
            $questionText = $item[0];
            $options = $item[1];
            $correctIndex = $item[2];
            $explanation = $item[3];
            $codeSnippet = $item[4] ?? null;

            $question = Question::query()->updateOrCreate(
                [
                    'quiz_id' => $quiz->id,
                    'order' => $order,
                ],
                [
                    'question_text' => $questionText,
                    'code_snippet' => $codeSnippet,
                    'explanation' => $explanation,
                    'points' => $points,
                ]
            );

            foreach ($options as $optIdx => $optText) {
                Option::query()->updateOrCreate(
                    [
                        'question_id' => $question->id,
                        'order' => $optIdx + 1,
                    ],
                    [
                        'option_text' => $optText,
                        'is_correct' => $optIdx === $correctIndex,
                    ]
                );
            }
        }
    }
}
