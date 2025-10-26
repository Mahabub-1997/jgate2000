<?php

use App\Http\Controllers\API\Auth\AuthController;
use App\Http\Controllers\API\Auth\EmailAuthController;
use App\Http\Controllers\API\Auth\PhoneAuthController;
use App\Http\Controllers\API\CMS\FourthTutorial\FourthTutorialController;
use App\Http\Controllers\API\CMS\FristTutorial\FristTutorialController;
use App\Http\Controllers\API\CMS\Permission\PermissionController;
use App\Http\Controllers\API\CMS\SecoundTutorial\SecoundTutorialController;
use App\Http\Controllers\API\CMS\Splash\SplashController;
use App\Http\Controllers\API\CMS\ThirdTutorial\ThirdTutorialController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::group(['middleware' => ['auth:api']], function () {
    Route::get('me', [AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);
});

Route::prefix('cms/splash')->group(function () {
    Route::get('/', [SplashController::class, 'index']);
    Route::post('/', [SplashController::class, 'store']);
});

Route::prefix('cms')->group(function () {
    Route::get('third-tutorials', [ThirdTutorialController::class, 'index']);
    Route::post('third-tutorials', [ThirdTutorialController::class, 'store']);
});

Route::prefix('cms')->group(function () {
    Route::get('first-tutorials', [FristTutorialController::class, 'index']);
    Route::post('first-tutorials', [FristTutorialController::class, 'store']);
});

Route::prefix('cms')->group(function () {
    Route::get('secound-tutorials', [SecoundTutorialController::class, 'index']);
    Route::post('secound-tutorials', [SecoundTutorialController::class, 'store']);
});
Route::prefix('cms')->group(function () {
    Route::get('secound-tutorials', [SecoundTutorialController::class, 'index']);
    Route::post('secound-tutorials', [SecoundTutorialController::class, 'store']);
});

Route::prefix('cms')->group(function () {
    Route::get('fourth-tutorials', [FourthTutorialController::class, 'index']);
    Route::post('fourth-tutorials', [FourthTutorialController::class, 'store']);
});

Route::prefix('permission-one')->group(function () {
    Route::get('/', [PermissionController::class, 'index']);
    Route::post('/', [PermissionController::class, 'store']);
});

//Route::prefix('auth')->group(function () {
//    Route::post('/send-otp', [PhoneAuthController::class, 'sendOtp']);
//    Route::post('/verify-otp', [PhoneAuthController::class, 'verifyOtp']);
//    Route::post('/set-password', [PhoneAuthController::class, 'setPassword']);
//    Route::post('/login', [PhoneAuthController::class, 'login']);
//});
Route::post('/send-otp', [PhoneAuthController::class, 'sendOtp']);
Route::post('/verify-otp', [PhoneAuthController::class, 'verifyOtp']);
Route::post('/set-password', [PhoneAuthController::class, 'setPassword']);

Route::post('/send-email-verification', [EmailAuthController::class, 'sendEmailVerification']);
Route::post('/verify-email', [EmailAuthController::class, 'verifyEmail']);
Route::post('/set-password', [EmailAuthController::class, 'setPassword']);


Route::post('/login', [AuthController::class, 'login']);
Route::post('/forget-password', [AuthController::class, 'forgetPassword']);
