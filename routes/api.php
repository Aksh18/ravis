<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\OTPController;
use App\Http\Controllers\IssueController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::get('/get-data',function(){
    return "hello";
});

Route::group(['prefix' => 'auth'], function ($router) {

    Route::post('login', [AuthController::class,'login']);
    Route::post('register', [AuthController::class,'register']);
    // Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
    // Route::post('/reset-password', [AuthController::class, 'resetPassword']);

});

Route::post('password/email',[ForgotPasswordController :: class, 'sendResetLinkEmail']);
Route::post('/reset-password',[ResetPasswordController :: class, 'reset'])->name('password.reset');
Route::post('send-otp', [OTPController::class, 'sendOTP']);
Route::post('verify-otp', [OTPController::class, 'verifyOTP']);
Route::post('send-otp-email', [OTPController::class, 'sendOTPEmail']);
Route::post('verify-otp-email', [OTPController::class, 'verifyOTPEmail']);
Route::post('complaints', [IssueController::class, 'store']);
Route::get('complaints/{userId}', [IssueController::class, 'index']);

// Route::post('password/reset',[ResetPasswordController :: class, 'reset'])->name('password.reset');
Route::middleware(['auth:api'])->group(function(){
    Route::post('me',[AuthController::class,'me']);
    Route::post('logout', [AuthController::class,'logout']);
    Route::post('refresh', [AuthController::class,'refresh']);
});
