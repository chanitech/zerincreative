<?php

namespace Tests\Unit;

use App\Models\Project;
use Tests\TestCase;

class ProjectGalleryTest extends TestCase
{
    public function test_gallery_images_include_their_intrinsic_size(): void
    {
        $project = new Project([
            'title' => 'Arise Creative',
            'cover_image' => 'images/work/arise-creative/guidelines-book.webp',
            'gallery' => [
                ['src' => 'images/work/arise-creative/logo-variations.webp', 'alt' => 'Logo variations'],
                'images/work/arise-creative/guidelines-screen.webp',
            ],
        ]);

        $images = $project->galleryImages();

        $this->assertCount(2, $images);
        $this->assertSame('Logo variations', $images[0]['alt']);
        $this->assertSame('Arise Creative', $images[1]['alt']);
        $this->assertStringEndsWith('/images/work/arise-creative/logo-variations.webp', $images[0]['src']);
        $this->assertGreaterThan(0, $images[0]['width']);
        $this->assertEqualsWithDelta($images[0]['width'] / $images[0]['height'], $images[0]['ratio'], 0.001);
    }

    public function test_cover_is_used_when_the_gallery_is_empty(): void
    {
        $project = new Project([
            'title' => 'Solo',
            'cover_image' => 'images/work/yam-enterprises/notebook.webp',
        ]);

        $this->assertCount(1, $project->galleryImages());
        $this->assertStringEndsWith('notebook.webp', $project->galleryImages()->first()['src']);
    }

    public function test_remote_and_missing_images_fall_back_to_four_by_three(): void
    {
        $this->assertSame([1200, 900], Project::imageSize('https://cdn.example.test/photo.jpg'));
        $this->assertSame([1200, 900], Project::imageSize('images/does-not-exist.webp'));
        $this->assertSame('https://cdn.example.test/photo.jpg', Project::imageUrl('https://cdn.example.test/photo.jpg'));
    }
}
