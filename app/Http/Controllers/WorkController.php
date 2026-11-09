<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\WorkCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class WorkController extends Controller
{
    public function index(Request $request): View
    {
        $categories = WorkCategory::query()
            ->ordered()
            ->with(['projects' => fn ($query) => $query->published()->ordered()])
            ->get()
            ->filter(fn (WorkCategory $category) => $category->projects->isNotEmpty())
            ->values();

        $active = $categories->firstWhere('slug', $request->query('category'));

        return view('work.index', [
            'categories' => $categories,
            'active' => $active,
            'visible' => $active ? collect([$active]) : $categories,
        ]);
    }

    public function show(Project $project): View
    {
        abort_unless($project->is_published, 404);

        $project->load('category');

        // Previous / next navigation wraps around the published portfolio.
        $ordered = Project::query()->published()->ordered()->get(['id', 'title', 'slug', 'cover_image']);
        $count = $ordered->count();
        $position = (int) $ordered->search(fn (Project $item) => $item->is($project));

        return view('work.show', [
            'project' => $project,
            'previous' => $count > 1 ? $ordered[($position - 1 + $count) % $count] : null,
            'next' => $count > 1 ? $ordered[($position + 1) % $count] : null,
            'related' => Project::query()
                ->published()
                ->where('work_category_id', $project->work_category_id)
                ->whereKeyNot($project->getKey())
                ->ordered()
                ->take(3)
                ->get(),
        ]);
    }
}
