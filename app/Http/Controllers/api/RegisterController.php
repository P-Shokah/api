<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function register(Request $request){
        $name = $request -> input('name');
        $email = $request -> input('email');

        return response() -> json([
            'message' => "Registration succesfull $name with email $email",
            ['name' => $name, 'email' => $email]
        ]);
    }
}
