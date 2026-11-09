<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed inside each test's transaction (the in-memory schema is migrated once per run).
        $this->seed();
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function pages(): array
    {
        return [
            'home' => ['/', 'Zarin Creative'],
            'about' => ['/about', 'About Our Work'],
            'services' => ['/services', 'Business Consulting and Marketing Management'],
            'work' => ['/work', 'Selected Work'],
            'contact' => ['/contact', 'Start a project'],
        ];
    }

    #[DataProvider('pages')]
    public function test_public_pages_render(string $uri, string $expected): void
    {
        $this->get($uri)
            ->assertOk()
            ->assertSee($expected)
            ->assertSee('In collaboration with', false);
    }

    public function test_home_page_shows_services_and_featured_work(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['Strategy', 'Design', 'Content', 'Digital'])
            ->assertSee('Brand Identity &amp; Graphic Design', false)
            ->assertSee('Social Media &amp; Campaign Design', false)
            ->assertSee('Zanzibar Rovers Tours &amp; Safaris', false)
            ->assertSee('FIFA World Cup 2026 Campaign')
            ->assertSee('A great product deserves a great brand');
    }

    public function test_work_index_can_be_filtered_by_category(): void
    {
        $this->get('/work?category=social-media')
            ->assertOk()
            ->assertSee('Hisense Azikiwe Flagship')
            ->assertDontSee('YAM Enterprises');
    }

    public function test_unknown_category_filter_shows_all_work(): void
    {
        $this->get('/work?category=does-not-exist')
            ->assertOk()
            ->assertSee('Hisense Azikiwe Flagship')
            ->assertSee('YAM Enterprises');
    }

    public function test_project_page_shows_details_gallery_and_navigation(): void
    {
        $project = Project::where('slug', 'arise-creative')->firstOrFail();

        $this->get(route('work.show', $project))
            ->assertOk()
            ->assertSee('Arise Creative')
            ->assertSee('Brand Identity &amp; Guidelines Design', false)
            ->assertSee('12-page brand guidelines')
            ->assertSee('images/work/arise-creative/logo-variations.webp')
            ->assertSee('Previous project')
            ->assertSee('Next project')
            ->assertSee('Related projects');
    }

    public function test_unknown_project_returns_branded_404(): void
    {
        $this->get('/work/not-a-real-project')
            ->assertNotFound()
            ->assertSee('This page went unnoticed');
    }

    public function test_unpublished_project_is_hidden(): void
    {
        $project = Project::where('slug', 'yam-enterprises')->firstOrFail();
        $project->update(['is_published' => false]);

        $this->get(route('work.show', $project))->assertNotFound();
        $this->get('/work')->assertDontSee('YAM Enterprises');
    }

    public function test_sitemap_lists_pages_and_published_projects(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee(route('home'), false)
            ->assertSee(route('contact'), false)
            ->assertSee(route('work.show', 'zanzibar-rovers-tours-and-safaris'), false);
    }

    public function test_robots_txt_points_to_sitemap(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Sitemap: '.route('sitemap'), false);
    }

    public function test_contact_details_are_shown_when_configured(): void
    {
        config([
            'zarin.contact.email' => 'studio@example.test',
            'zarin.contact.phone' => '+255 700 000 000',
            'zarin.social' => ['instagram' => 'https://instagram.com/example'],
        ]);

        $this->get('/contact')
            ->assertOk()
            ->assertSee('mailto:studio@example.test', false)
            ->assertSee('tel:+255700000000', false)
            ->assertSee('https://instagram.com/example', false);
    }
}
