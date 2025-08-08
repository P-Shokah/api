<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HelloController extends Controller
{
    public function courseInfo(){
    return response() ->json([
        'Course Name' => 'Laravel Api Developement',
        'Course Description' => 'A comprehensive course on building apis with laravel',
        'Instructor' => 'Eng. Adzefe Abdulraman',
        'Course Duration' => '3 months',
        'Start date' => '2025-08-05',
        'End Date' => '2025-11-05'
    ]);
    }
}
