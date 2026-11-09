<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * The four pillars of Zarin Creative: Strategy. Design. Content. Digital.
     */
    public function run(): void
    {
        $services = [
            [
                'name' => 'Strategy',
                'slug' => 'strategy',
                'tagline' => 'Business Consulting and Marketing Management',
                'summary' => 'We help businesses understand their market, sharpen their positioning and plan marketing that earns attention and trust.',
                'accent' => 'green',
                'icon' => 'target',
                'offerings' => [
                    'Business consulting',
                    'Brand positioning',
                    'Marketing strategy & planning',
                    'Marketing management',
                    'Campaign planning',
                ],
            ],
            [
                'name' => 'Design',
                'slug' => 'design',
                'tagline' => 'Editorial, Print and Visual Communication',
                'summary' => 'Distinctive identities and visual systems, from memorable logos to brand guidelines, stationery and marketing materials.',
                'accent' => 'yellow',
                'icon' => 'pen',
                'offerings' => [
                    'Logo & brand identity',
                    'Brand guidelines',
                    'Business stationery',
                    'Editorial & print design',
                    'Marketing collateral',
                ],
            ],
            [
                'name' => 'Content',
                'slug' => 'content',
                'tagline' => 'Photography, Film and Social Storytelling',
                'summary' => 'Stories that connect brands with audiences, captured through photography, film and consistent social media content.',
                'accent' => 'blue',
                'icon' => 'play',
                'offerings' => [
                    'Social media management',
                    'Campaign creatives',
                    'Photography',
                    'Film & video',
                    'Storytelling & copywriting',
                ],
            ],
            [
                'name' => 'Digital',
                'slug' => 'digital',
                'tagline' => 'Websites, Products and Interactive Systems',
                'summary' => 'Websites, digital products and interactive systems, built in collaboration with CHANI Technologies.',
                'accent' => 'red',
                'icon' => 'code',
                'offerings' => [
                    'Websites',
                    'Digital products',
                    'Interactive systems',
                    'UI & UX design',
                ],
            ],
        ];

        foreach ($services as $order => $service) {
            Service::updateOrCreate(
                ['slug' => $service['slug']],
                $service + ['sort_order' => $order + 1],
            );
        }
    }
}
