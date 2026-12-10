<?php

use App\Http\Controllers\KidsController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ReaderController;
use App\Http\Controllers\SpaceApiController;
use App\Http\Controllers\student\LRController;
use App\Http\Controllers\teacher\TeacherController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/generateQRCode', [MainController::class, 'generateQRCode']);
Route::get('/qr_download', [MainController::class, 'qr_download']);
Route::get('/qr_data_download', [MainController::class, 'qr_data_download']);
Route::post('/rcVerification', [MainController::class, 'rcVerification']);

// Route::post('/space_login', [SpaceApiController::class, 'login']);
// Route::post('/space_logout', [SpaceApiController::class, 'logout']);

Route::post('/login', [MainController::class, 'login']);
Route::post('/register', [MainController::class, 'register']);
Route::post('/image_upload', [MainController::class, 'imageUpload']);
Route::post('/institite_list', [MainController::class, 'institite_list']);

Route::post('/story_book', [KidsController::class, 'story']);
Route::post('/story_pages', [KidsController::class, 'story_pages']);
Route::post('/kids_register', [KidsController::class, 'register']);
Route::post('/kids_login', [KidsController::class, 'login']);
Route::post('/kids_user_details', [KidsController::class, 'userDetails']);
Route::post('/password_resend', [MainController::class, 'password_resend']);

Route::prefix('reader')->group(function () {

    // 🔹 AI Generation APIs
    Route::post('/outline', [ReaderController::class, 'generateOutline']);
    Route::post('/vocabulary', [ReaderController::class, 'generateVocabulary']);
    Route::post('/page', [ReaderController::class, 'generatePage']);
    Route::post('/glossary', [ReaderController::class, 'generateGlossary']);

    // 🔹 Full Reader Generation
    Route::post('/generate-full', [ReaderController::class, 'generateFullReader']);
    Route::get('/checkProgress', [ReaderController::class, 'checkProgress']);

    // 🔹 Student APIs
    Route::get('/{id}', [ReaderController::class, 'getReader']);
    Route::post('/progress', [ReaderController::class, 'saveProgress']);
    Route::post('/saveSummaries', [ReaderController::class, 'saveSummaries']);
    Route::post('/saveLogs', [ReaderController::class, 'saveLogs']);
    Route::post('/loadLogs', [ReaderController::class, 'loadLogs']);
    Route::post('/saveVocabs', [ReaderController::class, 'saveVocabs']);
    Route::post('/reports', [ReaderController::class, 'reports']);
    Route::post('/imageApitest', [ReaderController::class, 'imageApitest2']);

});
