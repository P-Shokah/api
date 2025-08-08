<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function studentInfo(){
    return response() ->json([
        ['Name' => 'Marc Brys',
         'Matricule' => 'BTS001'],
        ['Name' => 'John Doe',
         'Matricule' => 'BTS002']
    ]);
    }
}
