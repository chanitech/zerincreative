<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Service;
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
            'home' => ['/', 'that move businesses forward.'],
            'services' => ['/services', 'Meaningful business solutions.'],
            'work' => ['/work', 'Work that speaks.'],
            'products' => ['/products', 'Integrated School Management'],
            'about' => ['/about', 'Mundhir Nassor Al-Bajoun'],
            'contact' => ['/contact', 'Tell us about your project'],
            'privacy' => ['/privacy', 'Privacy Notice'],
        ];
    }

    #[DataProvider('pages')]
    public function test_public_pages_render(string $uri, string $expected): void
    {
        $this->get($uri)
            ->assertOk()
            ->assertSee($expected)
            ->assertSee('mailto:info@zarincreative.co.tz', false)
            ->assertSee('Zanzibar, Tanzania');
    }

    public function test_home_page_links_each_capability_to_its_service(): void
    {
        $response = $this->get('/')->assertOk();

        foreach (['strategy', 'design', 'content', 'digital'] as $slug) {
            $response->assertSee(route('services').'#'.$slug, false);
        }
    }

    public function test_home_page_project_links_point_at_real_projects(): void
    {
        $html = $this->get('/')->getContent();
        preg_match_all('~'.preg_quote(route('work'), '~').'#([\w-]+)~', $html, $matches);

        $this->assertCount(3, $matches[1]);
        $this->assertSame(3, Project::whereIn('slug', $matches[1])->count());
    }

    public function test_services_page_lists_every_service_and_links_to_the_form(): void
    {
        $response = $this->get('/services')
            ->assertSee('Think · Plan · Position')
            ->assertSee(route('contact', ['service' => 'UI/UX design']), false);

        foreach (Service::pluck('offerings')->flatten() as $offering) {
            $response->assertSee($offering);
        }
    }

    public function test_work_page_shows_published_projects(): void
    {
        Project::where('slug', 'misukosuko')->update(['is_published' => false]);

        $this->get('/work')
            ->assertSeeInOrder(['Arise Creative', 'YAM Enterprises', 'KAYA Wellness Foundation', 'ShulePRO'])
            ->assertDontSee('Misukosuko');
    }

    public function test_projects_without_an_image_get_a_title_card(): void
    {
        Project::query()->update(['is_published' => false]);
        Project::where('slug', 'arise-creative')->update(['is_published' => true]);
        $this->get('/work')->assertSee('assets/images/projects/arise-creative.jpg', false)->assertDontSee('title-card', false);

        Project::where('slug', 'arise-creative')->update(['cover_image' => 'not-supplied-yet.jpg']);
        $this->get('/work')->assertSee('title-card', false)->assertDontSee('not-supplied-yet.jpg', false);
    }

    public function test_old_project_links_redirect_to_the_work_page(): void
    {
        $this->get('/work/arise-creative')->assertMovedPermanently()->assertRedirect(route('work').'#arise-creative');

        Project::where('slug', 'arise-creative')->update(['is_published' => false]);
        $this->get('/work/arise-creative')->assertNotFound();
    }

    public function test_unknown_pages_return_the_branded_404(): void
    {
        $this->get('/work/not-a-real-project')->assertNotFound()->assertSee('unnoticed.');
    }

    public function test_sitemap_and_robots(): void
    {
        $sitemap = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml');

        foreach (['home', 'services', 'work', 'products', 'about', 'contact'] as $name) {
            $sitemap->assertSee('<loc>'.route($name).'</loc>', false);
        }

        $this->get('/robots.txt')->assertOk()->assertSee('Sitemap: '.route('sitemap'), false);
    }

    public function test_every_local_image_on_the_site_exists(): void
    {
        foreach (array_column(self::pages(), 0) as $uri) {
            preg_match_all('~<img[^>]+src="([^"]+)"~', $this->get($uri)->getContent(), $matches);

            foreach (array_unique($matches[1]) as $src) {
                $this->assertFileExists(public_path(ltrim(parse_url($src, PHP_URL_PATH), '/')), "{$src} on {$uri}");
            }
        }
    }
}
