<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    /**
     * Projects on the "Our Work" page, in display order.
     *
     * Images live in public/assets/images/projects. A project whose image file
     * does not exist yet is shown with a branded title card instead.
     */
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Zanzibar Rovers Tours & Safaris',
                'slug' => 'zanzibar-rovers-tours-and-safaris',
                'discipline' => 'Brand Identity & Graphic Design',
                'summary' => 'ZARIN developed a distinctive tourism identity inspired by Zanzibar’s heritage. The logo brings together a traditional Zanzibar door and a dhow, creating a visual identity rooted in the island’s architectural and maritime character.',
                'deliverables' => ['Logo design', 'brand identity'],
                'cover_image' => 'zanzibar-rovers.jpg',
            ],
            [
                'title' => 'Arise Creative',
                'slug' => 'arise-creative',
                'discipline' => 'Brand Identity & Guidelines',
                'summary' => 'A 12 page brand guide defining the visual style, imagery, tone of voice and principles needed to maintain brand consistency.',
                'deliverables' => ['Brand identity', 'guidelines design'],
                'cover_image' => 'arise-creative.jpg',
            ],
            [
                'title' => 'YAM Enterprises',
                'slug' => 'yam-enterprises',
                'discipline' => 'Business Stationery Design',
                'summary' => 'A coordinated stationery system developed for business communication, including business cards, letterhead, receipts and documents.',
                'deliverables' => ['Business stationery', 'graphic design'],
                'cover_image' => 'yam-enterprises.jpg',
            ],
            [
                'title' => 'Hisense Azikiwe Flagship',
                'slug' => 'hisense-azikiwe-flagship',
                'discipline' => 'Social Media & Campaign Design',
                'summary' => 'Ongoing social media management for the Hisense Azikiwe Flagship, including consistent content creation, community engagement and timely updates that keep the brand visible to its audience.',
                'deliverables' => ['Social media management', 'content creation', 'community engagement'],
                'cover_image' => 'hisense-azikiwe.jpg',
            ],
            [
                'title' => 'Hisense FIFA World Cup 2026 Campaign',
                'slug' => 'fifa-world-cup-2026-campaign',
                'discipline' => 'Campaign Design & Execution',
                'summary' => 'A high impact campaign built around a 20% discount on products, using football themed promotions and engaging visual content.',
                'deliverables' => ['Campaign strategy', 'campaign design', 'promotional content'],
                'cover_image' => 'hisense-fifa-world-cup.jpg',
            ],
            [
                'title' => 'Hisense Content Series',
                'slug' => 'engaging-content-series',
                'discipline' => 'Promotions, Lifestyle & Brand Awareness',
                'summary' => 'A collection of lifestyle focused posts and promotional highlights created to inform, inspire and build brand awareness across social media touchpoints.',
                'deliverables' => ['Social media content', 'promotional content'],
                'cover_image' => 'hisense-content-series.jpg',
            ],
            [
                'title' => 'Dr. Nassor Hamad',
                'slug' => 'dr-nassor-hamad',
                'discipline' => 'Educational Content Production',
                'summary' => 'An educational storytelling series focused on self understanding, presented by Dr. Nassor H. Albajoun. The videos use an accessible format to communicate ideas that encourage viewers to reflect and learn.',
                'deliverables' => ['Educational content', 'video production', 'storytelling'],
                'cover_image' => 'dr-nassor-hamad.jpg',
            ],
            [
                'title' => 'Misukosuko',
                'slug' => 'misukosuko',
                'discipline' => 'Documentary Filmmaking & Music Production',
                'summary' => 'A meaningful life song project that preserves a real story and conveys its message through visual storytelling and music.',
                'deliverables' => ['Documentary filmmaking', 'music production'],
                'cover_image' => 'misukosuko.jpg',
            ],
            [
                'title' => 'KAYA Wellness Foundation',
                'slug' => 'kaya-wellness-foundation',
                'discipline' => 'Website Design & Development',
                'summary' => 'A responsive wellness website designed to make online consultations easy to discover and access. The experience presents the foundation’s services through clear navigation across desktop, tablet and mobile devices.',
                'deliverables' => ['Website design', 'responsive development', 'user experience'],
                'cover_image' => 'kaya-wellness-foundation.jpg',
            ],
            [
                'title' => 'ShulePRO',
                'slug' => 'shulepro',
                'discipline' => 'Digital Product & System Development',
                'summary' => 'An integrated school management and performance platform designed to simplify school administration, streamline daily operations, improve communication between departments and connect school management, teachers and parents through a digital platform.',
                'deliverables' => ['Digital product development', 'system design', 'software development'],
                'cover_image' => 'shulepro.webp',
            ],
        ];

        foreach ($projects as $order => $project) {
            Project::updateOrCreate(
                ['slug' => $project['slug']],
                $project + ['is_published' => true, 'sort_order' => $order + 1],
            );
        }
    }
}
