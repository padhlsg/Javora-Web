<?php

namespace Database\Seeders;

use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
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

        $budi = User::query()->updateOrCreate(
            ['email' => 'budi@javora.test'],
            [
                'name' => 'Budi Santoso',
                'role' => User::ROLE_STUDENT,
                'xp' => 40,
                'level' => 1,
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'siti@javora.test'],
            [
                'name' => 'Siti Aminah',
                'role' => User::ROLE_STUDENT,
                'xp' => 0,
                'level' => 1,
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );

        $quizzesData = [
            [
                'slug' => 'java-dasar-tipe-data-operator',
                'title' => 'Java Dasar: Tipe Data, Variabel & Operator',
                'description' => 'Uji pemahaman dasar tentang tipe data primitif, String, konversi tipe, dan operator di bahasa pemrograman Java.',
                'difficulty' => 'beginner',
                'duration_minutes' => 10,
                'passing_score' => 70,
                'is_published' => true,
                'questions' => [
                    [
                        'order' => 1,
                        'points' => 20,
                        'question_text' => 'Manakah di bawah ini yang merupakan tipe data primitif di Java?',
                        'code_snippet' => null,
                        'explanation' => 'Di Java, String adalah class (reference type), sedangkan int, boolean, double, char, byte, short, long, dan float adalah tipe data primitif.',
                        'options' => [
                            ['String', false],
                            ['int', true],
                            ['ArrayList', false],
                            ['Scanner', false],
                        ],
                    ],
                    [
                        'order' => 2,
                        'points' => 20,
                        'question_text' => 'Apa output dari potongan kode Java berikut?',
                        'code_snippet' => "int a = 7;\nint b = 2;\nSystem.out.println(a / b);",
                        'explanation' => 'Pembagian antara dua bilangan int di Java menghasilkan pembagian bilangan bulat (integer division), sehingga 7 / 2 menghasilkan 3.',
                        'options' => [
                            ['3.5', false],
                            ['3', true],
                            ['4', false],
                            ['Compile error', false],
                        ],
                    ],
                    [
                        'order' => 3,
                        'points' => 20,
                        'question_text' => 'Keyword apa yang digunakan untuk mendeklarasikan konstanta (nilai yang tidak bisa diubah) di Java?',
                        'code_snippet' => null,
                        'explanation' => 'Keyword final membuat variabel hanya bisa diinisialisasi sekali dan nilainya tidak dapat diubah setelahnya.',
                        'options' => [
                            ['const', false],
                            ['static', false],
                            ['final', true],
                            ['immutable', false],
                        ],
                    ],
                    [
                        'order' => 4,
                        'points' => 20,
                        'question_text' => 'Apa hasil yang dicetak oleh kode berikut?',
                        'code_snippet' => "int x = 5;\nSystem.out.println(x++ + ++x);",
                        'explanation' => 'x++ menggunakan nilai lama (5) lalu menaikkan x menjadi 6. Kemudian ++x menaikkan x menjadi 7 lalu menggunakannya. Jadi 5 + 7 = 12.',
                        'options' => [
                            ['10', false],
                            ['11', false],
                            ['12', true],
                            ['13', false],
                        ],
                    ],
                    [
                        'order' => 5,
                        'points' => 20,
                        'question_text' => 'Bagaimana cara yang benar untuk membandingkan isi dua buah String di Java?',
                        'code_snippet' => "String s1 = new String(\"Java\");\nString s2 = new String(\"Java\");",
                        'explanation' => 'Operator == membandingkan referensi objek di memori, sedangkan method .equals() membandingkan isi karakter dari kedua String.',
                        'options' => [
                            ['s1 == s2', false],
                            ['s1.equals(s2)', true],
                            ['s1 === s2', false],
                            ['s1.compare(s2)', false],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'oop-java-class-inheritance-polymorphism',
                'title' => 'OOP di Java: Class, Inheritance & Polymorphism',
                'description' => 'Latihan konsep Object-Oriented Programming (OOP) di Java: pewarisan, overriding, interface, dan enkapsulasi.',
                'difficulty' => 'intermediate',
                'duration_minutes' => 15,
                'passing_score' => 70,
                'is_published' => true,
                'questions' => [
                    [
                        'order' => 1,
                        'points' => 20,
                        'question_text' => 'Keyword apa yang digunakan sebuah class untuk mewarisi class lain di Java?',
                        'code_snippet' => null,
                        'explanation' => 'Di Java, keyword extends digunakan untuk mewarisi class (class Anak extends Induk), sedangkan implements digunakan untuk interface.',
                        'options' => [
                            ['implements', false],
                            ['extends', true],
                            ['inherits', false],
                            ['super', false],
                        ],
                    ],
                    [
                        'order' => 2,
                        'points' => 20,
                        'question_text' => 'Apa output dari program Java berikut?',
                        'code_snippet' => "class Animal {\n    void sound() { System.out.println(\"...\"); }\n}\nclass Cat extends Animal {\n    @Override\n    void sound() { System.out.println(\"Meow\"); }\n}\nAnimal a = new Cat();\na.sound();",
                        'explanation' => 'Ini adalah runtime polymorphism (dynamic method dispatch). Meskipun tipe referensinya Animal, objek nyatanya adalah Cat sehingga Cat.sound() yang dipanggil.',
                        'options' => [
                            ['...', false],
                            ['Meow', true],
                            ['Compile error', false],
                            ['Runtime exception', false],
                        ],
                    ],
                    [
                        'order' => 3,
                        'points' => 20,
                        'question_text' => 'Access modifier mana yang membuat field hanya bisa diakses di dalam class itu sendiri?',
                        'code_snippet' => null,
                        'explanation' => 'private membatasi akses hanya di dalam class yang sama, yang merupakan inti dari prinsip enkapsulasi.',
                        'options' => [
                            ['public', false],
                            ['protected', false],
                            ['private', true],
                            ['default (package-private)', false],
                        ],
                    ],
                    [
                        'order' => 4,
                        'points' => 20,
                        'question_text' => 'Berapa banyak class yang bisa di-extends secara langsung oleh satu class di Java?',
                        'code_snippet' => null,
                        'explanation' => 'Java hanya mendukung single inheritance untuk class (maksimal 1 superclass), namun sebuah class dapat meng-implements banyak interface.',
                        'options' => [
                            ['Tidak terbatas', false],
                            ['Maksimal 2', false],
                            ['Maksimal 1', true],
                            ['Tergantung package', false],
                        ],
                    ],
                    [
                        'order' => 5,
                        'points' => 20,
                        'question_text' => 'Apa fungsi keyword super() di dalam constructor subclass?',
                        'code_snippet' => null,
                        'explanation' => 'super() memanggil constructor dari parent class (superclass) dan harus ditulis pada baris pertama di dalam constructor subclass.',
                        'options' => [
                            ['Memanggil method static di class saat ini', false],
                            ['Memanggil constructor dari superclass', true],
                            ['Menghapus instance dari memori', false],
                            ['Membuat class menjadi abstract', false],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'java-collection-stream-api',
                'title' => 'Java Collection & Stream API',
                'description' => 'Draft kuis tingkat lanjut tentang List, Set, Map, dan penggunaan Stream API di Java.',
                'difficulty' => 'advanced',
                'duration_minutes' => 25,
                'passing_score' => 75,
                'is_published' => false,
                'questions' => [
                    [
                        'order' => 1,
                        'points' => 50,
                        'question_text' => 'Implementasi Collection mana yang TIDAK mengizinkan elemen duplikat?',
                        'code_snippet' => null,
                        'explanation' => 'Interface Set (seperti HashSet dan TreeSet) menjamin setiap elemen di dalamnya unik dan tidak ada duplikat.',
                        'options' => [
                            ['ArrayList', false],
                            ['LinkedList', false],
                            ['HashSet', true],
                            ['Vector', false],
                        ],
                    ],
                    [
                        'order' => 2,
                        'points' => 50,
                        'question_text' => 'Apa output dari Stream berikut?',
                        'code_snippet' => "List<Integer> nums = List.of(1, 2, 3, 4);\nlong count = nums.stream().filter(n -> n % 2 == 0).count();\nSystem.out.println(count);",
                        'explanation' => 'Filter n % 2 == 0 menyaring bilangan genap (2 dan 4), sehingga count() menghasilkan 2.',
                        'options' => [
                            ['1', false],
                            ['2', true],
                            ['4', false],
                            ['6', false],
                        ],
                    ],
                ],
            ],
        ];

        $firstQuiz = null;
        $firstQuizQuestions = [];

        foreach ($quizzesData as $quizData) {
            $questionsData = $quizData['questions'];
            unset($quizData['questions']);

            $quiz = Quiz::query()->updateOrCreate(
                ['slug' => $quizData['slug']],
                array_merge($quizData, ['created_by' => $admin->id])
            );

            if ($quiz->slug === 'java-dasar-tipe-data-operator') {
                $firstQuiz = $quiz;
            }

            foreach ($questionsData as $questionData) {
                $optionsData = $questionData['options'];
                unset($questionData['options']);

                $question = Question::query()->updateOrCreate(
                    ['quiz_id' => $quiz->id, 'order' => $questionData['order']],
                    $questionData
                );

                $createdOptions = [];
                foreach ($optionsData as $idx => [$optionText, $isCorrect]) {
                    $createdOptions[] = Option::query()->updateOrCreate(
                        ['question_id' => $question->id, 'order' => $idx + 1],
                        [
                            'option_text' => $optionText,
                            'is_correct' => $isCorrect,
                        ]
                    );
                }

                if ($quiz->slug === 'java-dasar-tipe-data-operator') {
                    $firstQuizQuestions[$question->order] = [
                        'question' => $question,
                        'options' => $createdOptions,
                    ];
                }
            }
        }

        // Contoh riwayat pengerjaan Budi pada Kuis 1 (4 benar, 1 salah = 80/100, +40 XP, 2 nyawa tersisa)
        if ($firstQuiz && ! QuizAttempt::query()->where('user_id', $budi->id)->where('quiz_id', $firstQuiz->id)->exists()) {
            $attempt = QuizAttempt::query()->create([
                'user_id' => $budi->id,
                'quiz_id' => $firstQuiz->id,
                'status' => QuizAttempt::STATUS_COMPLETED,
                'lives_remaining' => 2,
                'xp_earned' => 40,
                'score' => 80,
                'total_points' => 100,
                'percentage' => 80.00,
                'is_passed' => true,
                'started_at' => now()->subMinutes(12),
                'completed_at' => now()->subMinutes(5),
            ]);

            // Pilihan Budi: Q1->opt2 (benar), Q2->opt2 (benar), Q3->opt3 (benar), Q4->opt3 (benar), Q5->opt1 (salah)
            $chosenOptionIndexByOrder = [
                1 => 1,
                2 => 1,
                3 => 2,
                4 => 2,
                5 => 0,
            ];

            foreach ($chosenOptionIndexByOrder as $order => $optionIdx) {
                $entry = $firstQuizQuestions[$order];
                $option = $entry['options'][$optionIdx];

                QuizAnswer::query()->create([
                    'quiz_attempt_id' => $attempt->id,
                    'question_id' => $entry['question']->id,
                    'option_id' => $option->id,
                    'is_correct' => $option->is_correct,
                ]);
            }
        }
    }
}
