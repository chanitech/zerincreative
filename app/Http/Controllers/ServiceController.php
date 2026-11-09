<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Service;
use Illuminate\Contracts\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('services.index', [
            'services' => Service::query()->ordered()->get(),
            'recentProjects' => Project::query()->published()->ordered()->with('category')->take(3)->get(),
        ]);
    }
}
