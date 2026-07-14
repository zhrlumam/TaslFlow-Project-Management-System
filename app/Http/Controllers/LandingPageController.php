<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LandingPageController extends Controller
{
    /**
     * Display the landing page with statistics.
     */
    public function index()
    {
        $statistics = [
            'categories' => Category::count(),
            'projects' => Project::count(),
            'tasks' => Task::count(),
            'users' => User::count(),
            'completed_tasks' => Task::where('completed', true)->count(),
        ];

        return Inertia::render('Landing', [
            'statistics' => $statistics,
            'canLogin' => route('login'),
            'canRegister' => route('register'),
        ]);
    }
}
