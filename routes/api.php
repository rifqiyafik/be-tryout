<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TestController;
use App\Http\Controllers\Api\AttemptController;
use App\Http\Controllers\Api\ExamCategoryController;
use App\Http\Controllers\Api\QuestionController;
use App\Http\Controllers\Api\QuestionOptionController;
use App\Http\Controllers\Api\QuestionCategoryController;
use App\Http\Controllers\Api\PassingGradeController;
use App\Http\Controllers\Api\BookmarkedQuestionController;
use App\Http\Controllers\Api\QuestionDiscussionController;
use App\Http\Controllers\Api\UserStreakController;
use App\Http\Controllers\Api\QuestionReportController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CouponController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\UserAccessController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected Routes (JWT Required)
Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'profile']);

    // API Resource CRUD otomatis untuk Kategori & Paket Ujian
    Route::apiResource('categories', ExamCategoryController::class);
    Route::apiResource('exams', TestController::class);
    Route::apiResource('question-categories', QuestionCategoryController::class);
    
    // Passing Grade
    Route::get('/categories/{categoryId}/passing-grades', [PassingGradeController::class, 'index']);
    Route::post('/categories/{categoryId}/passing-grades', [PassingGradeController::class, 'store']);
    Route::put('/passing-grades/{id}', [PassingGradeController::class, 'update']);
    Route::delete('/passing-grades/{id}', [PassingGradeController::class, 'destroy']);

    // Soal & Opsi (Questions & Options)
    Route::get('/exams/{testId}/questions', [QuestionController::class, 'index']);
    Route::post('/exams/{testId}/questions', [QuestionController::class, 'store']);
    Route::get('/questions/{id}', [QuestionController::class, 'show']);
    Route::put('/questions/{id}', [QuestionController::class, 'update']);
    Route::delete('/questions/{id}', [QuestionController::class, 'destroy']);

    Route::get('/questions/{questionId}/options', [QuestionOptionController::class, 'index']);
    Route::post('/questions/{questionId}/options', [QuestionOptionController::class, 'store']);
    Route::get('/options/{id}', [QuestionOptionController::class, 'show']);
    Route::put('/options/{id}', [QuestionOptionController::class, 'update']);
    Route::delete('/options/{id}', [QuestionOptionController::class, 'destroy']);

    // Attempt (Ujian)
    Route::post('/exams/{testId}/attempt', [AttemptController::class, 'start']);
    Route::post('/attempts/{attemptId}/submit', [AttemptController::class, 'submit']);
    Route::get('/attempts/{attemptId}/results', [AttemptController::class, 'results']);

    // Fitur Interaktif (Bookmark, Diskusi, Report, Streak)
    Route::apiResource('bookmarks', BookmarkedQuestionController::class)->only(['index', 'store', 'destroy']);
    
    Route::get('/questions/{questionId}/discussions', [QuestionDiscussionController::class, 'index']);
    Route::post('/questions/{questionId}/discussions', [QuestionDiscussionController::class, 'store']);
    Route::delete('/discussions/{id}', [QuestionDiscussionController::class, 'destroy']);

    Route::get('/question-reports', [QuestionReportController::class, 'index']);
    Route::post('/questions/{questionId}/reports', [QuestionReportController::class, 'store']);

    Route::get('/streaks', [UserStreakController::class, 'index']);

    // E-Commerce (Produk, Kupon, Transaksi)
    Route::apiResource('products', ProductController::class);
    Route::apiResource('coupons', CouponController::class);
    Route::post('/coupons/validate', [CouponController::class, 'validateCoupon']);
    Route::apiResource('orders', OrderController::class)->only(['index', 'store', 'show']);
    
    Route::get('/user/accesses', [UserAccessController::class, 'index']);
});
