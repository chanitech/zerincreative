<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Service;
use App\Models\WorkCategory;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $categories = WorkCategory::query()
            ->ordered()
            ->with(['projects' => fn ($query) => $query->published()->where('is_featured', true)->ordered()])
            ->get()
            ->filter(fn (WorkCategory $category) => $category->projects->isNotEmpty())
            ->values();

        return view('pages.home', [
            'services' => Service::query()->ordered()->get(),
            'categories' => $categories,
            'projectCount' => Project::query()->published()->count(),
        ]);
    }

    public function about(): View
    {
        return view('pages.about', [
            'services' => Service::query()->ordered()->get(),
        ]);
    }
}
