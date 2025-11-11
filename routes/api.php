<?php

use App\Http\Controllers\KidsController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\SpaceApiController;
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
Route::post('/rcVerification', [MainController::class, 'rcVerification']);

Route::post('/space_login', [SpaceApiController::class, 'login']);
Route::post('/space_logout', [SpaceApiController::class, 'logout']);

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