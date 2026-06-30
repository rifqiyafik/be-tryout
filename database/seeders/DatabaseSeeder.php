<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ExamCategory;
use App\Models\QuestionCategory;
use App\Models\PassingGrade;
use App\Models\Test;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@oxerity.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'subscription_status' => 'pro'
        ]);

        $user = User::create([
            'name' => 'Rifqi Yafik',
            'email' => 'user@oxerity.com',
            'password' => bcrypt('password123'),
            'role' => 'user',
            'subscription_status' => 'free',
            'streak_count' => 12,
            'last_active_at' => now()->subDay()
        ]);

        // 2. Coupons
        Coupon::create([
            'code' => 'OXERITYHEBAT',
            'type' => 'percent',
            'value' => 20, // Diskon 20%
            'valid_from' => now()->subDay(),
            'valid_until' => now()->addMonth()
        ]);

        // 3. Products
        $productPro = Product::create([
            'name' => 'Paket Pro Bulanan',
            'slug' => 'paket-pro-bulanan',
            'description' => 'Akses penuh ke semua kategori tryout dan pembahasan lengkap.',
            'price' => 79000,
            'discount_price' => 59000,
            'duration_days' => 30,
            'is_active' => true
        ]);

        // 4. Categories & Passing Grade
        $cpns = ExamCategory::create(['name' => 'CPNS', 'slug' => 'cpns', 'description' => 'Seleksi CPNS']);
        $bumn = ExamCategory::create(['name' => 'BUMN', 'slug' => 'bumn', 'description' => 'Rekrutmen BUMN']);

        PassingGrade::create([
            'exam_category_id' => $cpns->id,
            'score_minimum' => 311,
            'year' => 2025,
            'description' => 'Ambang Batas CPNS Umum'
        ]);

        // Sub categories
        $twk = QuestionCategory::create(['exam_category_id' => $cpns->id, 'name' => 'Tes Wawasan Kebangsaan', 'slug' => 'twk']);
        $tiu = QuestionCategory::create(['exam_category_id' => $cpns->id, 'name' => 'Tes Inteligensia Umum', 'slug' => 'tiu']);

        // 5. Test (Tryout)
        $test = Test::create([
            'exam_category_id' => $cpns->id,
            'title' => 'SKD CPNS 2025 - Paket A',
            'slug' => 'skd-cpns-2025-paket-a',
            'type' => 'simulasi',
            'scoring_system' => 'standard',
            'description' => 'Simulasi Tryout Lengkap SKD CPNS 2025.',
            'duration_minutes' => 100,
            'max_attempts' => 3,
            'total_questions' => 2,
            'is_published' => true
        ]);

        // Assign test to Product Pro
        $productPro->tests()->attach($test->id);

        // 6. Questions with Explanations
        $q1 = Question::create([
            'exam_category_id' => $cpns->id,
            'question_category_id' => $twk->id,
            'question_text' => 'Manakah pilar kebangsaan yang menjadi dasar negara Republik Indonesia?',
            'explanation_text' => 'Pancasila berkedudukan sebagai ideologi, falsafah hidup, dan dasar negara Republik Indonesia.',
            'explanation_video_url' => 'https://www.youtube.com/watch?v=example',
            'difficulty' => 'easy',
            'score' => 5
        ]);

        $test->questions()->attach($q1->id, ['question_order' => 1]);

        QuestionOption::create(['question_id' => $q1->id, 'option_label' => 'A', 'option_text' => 'Pancasila', 'is_correct' => true, 'score_value' => 5]);
        QuestionOption::create(['question_id' => $q1->id, 'option_label' => 'B', 'option_text' => 'UUD 1945', 'is_correct' => false, 'score_value' => 0]);

        $q2 = Question::create([
            'exam_category_id' => $cpns->id,
            'question_category_id' => $tiu->id,
            'question_text' => 'Jika 3x + 5 = 20, berapakah nilai dari x?',
            'explanation_text' => '3x + 5 = 20 -> 3x = 15 -> x = 5.',
            'difficulty' => 'easy',
            'score' => 5
        ]);

        $test->questions()->attach($q2->id, ['question_order' => 2]);

        QuestionOption::create(['question_id' => $q2->id, 'option_label' => 'A', 'option_text' => '5', 'is_correct' => true, 'score_value' => 5]);
        QuestionOption::create(['question_id' => $q2->id, 'option_label' => 'B', 'option_text' => '10', 'is_correct' => false, 'score_value' => 0]);
    }
}
