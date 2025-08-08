<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function studentInfo(){
    return response() ->json([
        "student1" => ['Name' => 'Marc Brys',
                        'Matricule' => 'BTS001'],
        "student2" => ['Name' => 'John Doe',
                        'Matricule' => 'BTS002'],
        "student3" => ['Name' => 'Harry Kane',
                        'Matricule' => 'BTS003'],
        "student4" => ['Name' => 'Phill Foden',
                        'Matricule' => 'BTS004'] 
    ]);
    }
}
