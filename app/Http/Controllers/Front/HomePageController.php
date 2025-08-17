<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\TaskRequest;
use App\Models\Employee;
use App\Models\Task;
use Illuminate\Http\Request;

class HomePageController extends Controller
{
    public function about()
    {
        return view('about');
    }

    public function getEmp()
    {
        return Employee::get();
    }

    public function getTask()
    {
        return view('add_task');
    }

    public function saveTask(TaskRequest $r)
    {
        Task::create([
            'name' => $r->name,
            'phone' => $r->phone,
        ]);

        return 'added';
    }

    public function index()
    {
        return view('page1');
    }

    public function index2()
    {
        return view('page2');
    }
}