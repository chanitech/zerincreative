<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * The four capabilities. `offerings` also fill the service list on the enquiry form.
     * `icon` is a file in public/assets/brand/icons; the photo is
     * public/assets/images/capabilities/{slug}.jpg.
     */
    public function run(): void
    {
        $services = [
            [
                'name' => 'Strategy',
                'slug' => 'strategy',
                'icon' => 'capability-strategy.webp',
                'tagline' => 'Think, Plan & Position',
                'intro' => 'Business consulting and marketing management that give ideas direction and brands a clear position.',
                'summary' => 'We help businesses make informed decisions, establish clear market positions and develop strategies that support sustainable growth.',
                'offerings' => [
                    'Business consulting',
                    'Brand strategy and positioning',
                    'Market research and analysis',
                    'Marketing strategy and planning',
                    'Marketing management',
                    'Campaign strategy',
                ],
            ],
            [
                'name' => 'Design',
                'slug' => 'design',
                'icon' => 'capability-design.webp',
                'tagline' => 'Create, Shape & Communicate',
                'intro' => 'Distinctive brand identities, editorial, print and visual communication built for recognition and consistency.',
                'summary' => 'We transform ideas and brand values into distinctive visual identities and communication materials that create recognition, consistency and lasting impressions.',
                'offerings' => [
                    'Logo and brand identity',
                    'Brand guidelines',
                    'Graphic design',
                    'Business stationery',
                    'Editorial and publication design',
                    'Packaging and print design',
                    'Marketing collateral',
                ],
            ],
            [
                'name' => 'Content',
                'slug' => 'content',
                'icon' => 'capability-content.webp',
                'tagline' => 'Produce, Tell & Engage',
                'intro' => 'Photography, film, social storytelling and campaigns that give brands a voice and audiences a reason to care.',
                'summary' => 'We create visual and written content that helps businesses tell their stories, communicate their offerings and build meaningful relationships with their audiences.',
                'offerings' => [
                    'Commercial photography',
                    'Videography and film production',
                    'Social media content',
                    'Social media management',
                    'Advertising campaigns',
                    'Copywriting and storytelling',
                    'Promotional content',
                ],
            ],
            [
                'name' => 'Digital',
                'slug' => 'digital',
                'icon' => 'digital-laptop-code.svg',
                'tagline' => 'Build, Connect & Transform',
                'intro' => 'Websites, digital products and interactive systems that make businesses easier to discover and operate.',
                'summary' => 'We design and develop digital platforms, products and systems that help businesses improve operations, strengthen their digital presence and create better experiences.',
                'offerings' => [
                    'Website design and development',
                    'Custom software development',
                    'Business management systems',
                    'Digital product development',
                    'UI/UX design',
                    'Interactive platforms',
                    'Digital transformation solutions',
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
