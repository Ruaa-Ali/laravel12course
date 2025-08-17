<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;

class HomePageController extends Controller
{
    public function about(){
        return view('about');
    }

    public function getEmp(){
        return Employee::get();
    }
}
