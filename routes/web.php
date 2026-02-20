<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UrlController;
use App\Http\Controllers\UserController;

// Route::get('/', function () {
//     $path = storage_path('logs/price_checks.log');
//     $price = '0'; // Default value

//     if (file_exists($path)) {
//         $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
//         if (!empty($lines)) {
//             // Get the very last line
//             $lastLine = end($lines);
//             // Extract numbers only (turns "The price is: 3077" into "3077")
//             $price = preg_replace('/[^0-9]/', '', $lastLine);
//         }
//     }

//     // IMPORTANT: The 'price' key here must match the variable in Blade
//     return view('welcome', ['price' => $price]);
// });

Route::get('/',[UserController::class,'showLogin'])->name('auth.show');

Route::middleware('auth')->group(function () {
    Route::get('/',[UrlController::class,'show'])->name('url.dashboard');
    Route::get('/create',[UrlController::class,'showCreate'])->name('url.create');
    Route::get('/profile/{id}',[UserController::class,'showProfile'])->name('profile');
    Route::post('/store',[UrlController::class,'store'])->name('url.store');
    Route::get('/show',[UrlController::class,'showUrl'])->name('url.show');
});

Route::middleware('guest')->group (function(){
    Route::get('/login',[UserController::class,'showLogin'])->name('auth.show');
    Route::post('/login',[UserController::class,'login'])->name('auth.login');
    Route::get('/register',[UserController::class,'showRegister'])->name('auth.register');
    Route::post('/register',[UserController::class,'store'])->name('auth.store');
});