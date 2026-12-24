<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the website content (services and portfolio).
     */
    public function run(): void
    {
        $this->call([
            ServiceSeeder::class,
            PortfolioSeeder::class,
        ]);
    }
}
