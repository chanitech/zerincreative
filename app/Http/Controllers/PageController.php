<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Service;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', ['services' => Service::query()->ordered()->get()]);
    }

    public function services(): View
    {
        return view('pages.services', ['services' => Service::query()->ordered()->get()]);
    }

    public function work(): View
    {
        return view('pages.work', ['projects' => Project::query()->published()->ordered()->get()]);
    }

    /**
     * Projects used to have their own pages. Send old links to the project's card.
     */
    public function project(Project $project): RedirectResponse
    {
        abort_unless($project->is_published, 404);

        return redirect()->to(route('work').'#'.$project->slug, 301);
    }
}
