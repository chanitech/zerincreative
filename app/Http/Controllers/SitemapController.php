<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        return response()
            ->view('sitemap', ['urls' => collect(['home', 'services', 'work', 'products', 'about', 'contact'])->map(fn (string $name) => route($name))])
            ->header('Content-Type', 'application/xml');
    }
}
