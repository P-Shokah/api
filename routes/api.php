<?php

use App\Http\Controllers\api\HelloController;
use App\Http\Controllers\api\RegisterController;
use App\Http\Controllers\api\StudentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/hello', function() {
    return response() ->json([
        'firstName' => 'Che David',
        'email' => 'che@gmail.com',
        'dob' => '1999-01-01',
        'pob' => 'Bamenda',
        'Address' => 'Bamenda, Cameroon',
        'Phone' => '+237 678380349',
        'message' => 'Hello World'
    ]);
});

Route::get('/course-info', [HelloController::class, 'courseInfo']);
Route::get('/student-info', [StudentController::class, 'studentInfo']);

Route::get('/greet-user', function(Request $request){
    $name = $request -> query('name', 'Guest');
    return response()->json([
        'message' => "Hello, $name! welcome to our MTN momo API"
    ]);
});

Route::post('/register', [RegisterController::class, 'register']);