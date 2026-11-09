<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\WorkCategory;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    /**
     * Portfolio content from the "Selected Work" deck.
     *
     * Images live in public/images/work/{project}/. To add a project, add an
     * entry below (or insert a row in the `projects` table) and run:
     *   php artisan db:seed --class=PortfolioSeeder
     */
    public function run(): void
    {
        $brand = WorkCategory::updateOrCreate(['slug' => 'brand-identity'], [
            'title' => 'Brand Identity & Graphic Design',
            'short_title' => 'Brand Identity',
            'intro' => 'We create distinctive brand identities and compelling graphic designs, from memorable logos to professional marketing materials, helping businesses stand out and leave a lasting impression.',
            'theme' => 'light',
            'sort_order' => 1,
        ]);

        $social = WorkCategory::updateOrCreate(['slug' => 'social-media'], [
            'title' => 'Social Media & Campaign Design',
            'short_title' => 'Social Media',
            'intro' => 'We create engaging social content and campaigns that connect brands with audiences, bring offers to life, and build a consistent digital presence.',
            'theme' => 'dark',
            'sort_order' => 2,
        ]);

        $projects = [
            // Brand Identity & Graphic Design
            [
                'category' => $brand,
                'title' => 'Zanzibar Rovers Tours & Safaris',
                'slug' => 'zanzibar-rovers-tours-and-safaris',
                'client' => 'Zanzibar Rovers Tours & Safaris',
                'discipline' => 'Logo & Brand Design',
                'summary' => "A distinctive tourism identity inspired by Zanzibar's heritage; beyond the usual palm tree and ocean designs used by most Zanzibar tourism companies.",
                'body' => "Most tourism brands on the island lean on the same visual shorthand: palm trees, beaches and ocean waves. For Zanzibar Rovers we looked to Zanzibar's heritage instead, creating a mark that feels rooted, premium and unmistakably local.\n\nThe identity was developed into a full set of logo lockups and colourways, then brought to life on real-world touchpoints, from branded merchandise to reception signage.",
                'deliverables' => ['Logo design', 'Logo lockups & colourways', 'Merchandise application', 'Signage application'],
                'cover_image' => 'images/work/zanzibar-rovers/reception-signage.webp',
                'gallery' => [
                    ['src' => 'images/work/zanzibar-rovers/reception-signage.webp', 'alt' => 'Zanzibar Rovers logo on reception signage'],
                    ['src' => 'images/work/zanzibar-rovers/cap-mockup.webp', 'alt' => 'Zanzibar Rovers logo embroidered on a green cap'],
                    ['src' => 'images/work/zanzibar-rovers/brand-artboard.webp', 'alt' => 'Zanzibar Rovers logo variations on the design artboard'],
                ],
            ],
            [
                'category' => $brand,
                'title' => 'Arise Creative',
                'slug' => 'arise-creative',
                'client' => 'Arise Creative',
                'discipline' => 'Brand Identity & Guidelines Design',
                'summary' => 'A 12-page guide defining visual style, imagery, tone of voice, and brand consistency.',
                'body' => "Arise Creative needed a single source of truth to keep their brand consistent as it grows. We designed a 12-page brand guidelines document covering logo variations, visual style, imagery and tone of voice.\n\nThe result gives their team clear, practical rules for applying the identity with confidence across every channel.",
                'deliverables' => ['Brand identity', 'Logo variations', '12-page brand guidelines', 'Imagery & tone of voice'],
                'cover_image' => 'images/work/arise-creative/guidelines-book.webp',
                'gallery' => [
                    ['src' => 'images/work/arise-creative/guidelines-book.webp', 'alt' => 'Arise Creative brand guidelines: tone of voice and imagery style spreads'],
                    ['src' => 'images/work/arise-creative/logo-variations.webp', 'alt' => 'Arise Creative logo variations page'],
                    ['src' => 'images/work/arise-creative/guidelines-screen.webp', 'alt' => 'Arise Creative brand guidelines on a laptop screen'],
                ],
            ],
            [
                'category' => $brand,
                'title' => 'YAM Enterprises',
                'slug' => 'yam-enterprises',
                'client' => 'YAM Enterprises Limited',
                'discipline' => 'Business Stationery Design',
                'summary' => 'A complete stationery system, including business cards, letterhead, receipts, and documents.',
                'body' => 'We extended the YAM Enterprises identity into a cohesive stationery system. Rich burgundy and gold detailing carries through every piece, so each card, letter and document reinforces a polished, professional first impression.',
                'deliverables' => ['Business cards', 'Letterhead', 'Receipts', 'Business documents', 'Branded notebook'],
                'cover_image' => 'images/work/yam-enterprises/business-cards.webp',
                'gallery' => [
                    ['src' => 'images/work/yam-enterprises/business-cards.webp', 'alt' => 'YAM Enterprises business cards'],
                    ['src' => 'images/work/yam-enterprises/letterhead.webp', 'alt' => 'YAM Enterprises letterhead'],
                    ['src' => 'images/work/yam-enterprises/notebook.webp', 'alt' => 'YAM Enterprises branded notebook'],
                ],
            ],

            // Social Media & Campaign Design
            [
                'category' => $social,
                'title' => 'Hisense Azikiwe Flagship',
                'slug' => 'hisense-azikiwe-flagship',
                'client' => 'Hisense Azikiwe Flagship',
                'discipline' => 'Social Media Management',
                'summary' => 'We manage the Hisense Azikiwe Flagship social media accounts with consistent content creation, community engagement, and timely updates that keep the brand top of mind.',
                'body' => 'As the official Hisense flagship store at Azikiwe, Dar es Salaam, the brand needs a social presence that is always on. We plan, create and publish content for its accounts, engage with the community and keep followers up to date with products, offers and in-store moments.',
                'deliverables' => ['Social media management', 'Content creation', 'Community engagement', 'Product & offer updates'],
                'cover_image' => 'images/work/hisense-azikiwe/instagram-profile.webp',
                'gallery' => [
                    ['src' => 'images/work/hisense-azikiwe/instagram-profile.webp', 'alt' => 'Hisense Azikiwe Instagram profile managed by Zarin Creative'],
                    ['src' => 'images/work/hisense-azikiwe/in-store-content.webp', 'alt' => 'In-store football content for Hisense Azikiwe'],
                ],
            ],
            [
                'category' => $social,
                'title' => 'FIFA World Cup 2026 Campaign',
                'slug' => 'fifa-world-cup-2026-campaign',
                'client' => 'Hisense Azikiwe Flagship',
                'discipline' => 'Campaign Design & Execution',
                'summary' => 'We designed and executed a high impact campaign around the FIFA World Cup 2026, featuring a 20% discount on all products through football themed promotions and engaging visuals.',
                'body' => 'With Hisense as an official sponsor of the FIFA World Cup 2026, the tournament was the perfect moment to drive store traffic. We built a football-themed campaign around a 20% discount on all products, from the hero key visual to supporting social creatives, and carried it through execution.',
                'deliverables' => ['Campaign concept', 'Key visual', 'Social media creatives', 'Campaign execution'],
                'cover_image' => 'images/work/fifa-world-cup-2026/twenty-percent-off.webp',
                'gallery' => [
                    ['src' => 'images/work/fifa-world-cup-2026/twenty-percent-off.webp', 'alt' => 'Hisense FIFA World Cup 2026 campaign: 20% off on all products'],
                    ['src' => 'images/work/fifa-world-cup-2026/fans-and-tv.webp', 'alt' => 'Football fans celebrating beside a Hisense TV'],
                ],
                'year' => 2026,
            ],
            [
                'category' => $social,
                'title' => 'Engaging Content Series',
                'slug' => 'engaging-content-series',
                'client' => 'Hisense Azikiwe Flagship',
                'discipline' => 'Promotions, Lifestyle & Brand Awareness',
                'summary' => 'From lifestyle focused posts to promotional highlights, we create content that informs, inspires, and drives brand awareness across every touchpoint.',
                'body' => 'Beyond campaigns, a brand needs a steady rhythm of content people want to see. This ongoing series mixes lifestyle storytelling, product promotions and community moments such as customer giveaways, keeping the brand visible and relatable.',
                'deliverables' => ['Lifestyle content', 'Promotional posts', 'Giveaways & community moments', 'Brand awareness'],
                'cover_image' => 'images/work/engaging-content-series/cool-comfort.webp',
                'gallery' => [
                    ['src' => 'images/work/engaging-content-series/cool-comfort.webp', 'alt' => 'Hisense air conditioner lifestyle post: Cool comfort for every moment'],
                    ['src' => 'images/work/engaging-content-series/giveaway-winners.webp', 'alt' => 'Hisense customer giveaway winners'],
                ],
            ],
        ];

        foreach ($projects as $order => $data) {
            $category = $data['category'];
            unset($data['category']);

            Project::updateOrCreate(
                ['slug' => $data['slug']],
                $data + [
                    'work_category_id' => $category->id,
                    'is_featured' => true,
                    'is_published' => true,
                    'sort_order' => $order + 1,
                ],
            );
        }
    }
}
