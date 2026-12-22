<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_home_page_is_displayed(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('PS Fashion Avenue BD');
        $response->assertSee('Apparel sourcing');
        $response->assertSee('Product gallery');
        $response->assertSee('Our services');
    }

    public function test_about_page_is_displayed(): void
    {
        $response = $this->get(route('about'));

        $response->assertOk();
        $response->assertSee('About PS Fashion Avenue BD');
        $response->assertSee('Our management');
        $response->assertDontSee('Explore about us');
    }

    public function test_company_profile_page_shows_explore_and_vision_sections(): void
    {
        $response = $this->get(route('about.profile'));

        $response->assertOk();
        $response->assertSee('Brand expertise');
        $response->assertSee('Explore us');
        $response->assertSee('Chairman\'s Message');
        $response->assertSee('Director\'s Message');
        $response->assertSee('Our vision');
        $response->assertSee('Standards you can reference.');
    }

    public function test_about_subpages_are_displayed(): void
    {
        $pages = [
            'about.profile' => 'Company Profile',
            'about.message' => 'MD\'s Message',
            'about.management' => 'Our Management',
            'about.sister-concern' => 'Sister Concern',
        ];

        foreach ($pages as $route => $heading) {
            $this->get(route($route))
                ->assertOk()
                ->assertSee($heading);
        }
    }

    public function test_services_page_is_displayed(): void
    {
        $response = $this->get(route('services'));

        $response->assertOk();
        $response->assertSee('Our services');
        $response->assertSee('Manufacturer Sourcing');
        $response->assertSee('Quality Assurance');
    }

    public function test_products_page_lists_every_product_category(): void
    {
        $response = $this->get(route('products'));

        $response->assertOk();

        foreach (Product::all() as $product) {
            $response->assertSee($product->name);
        }
    }

    public function test_every_product_category_has_its_own_page(): void
    {
        foreach (Product::all() as $product) {
            $this->get(route('products.show', $product->slug))
                ->assertOk()
                ->assertSee($product->name)
                ->assertSee($product->summary)
                ->assertSee($product->specList()[0]['value'])
                ->assertSee('data-gallery-open', false)
                ->assertSee('data-lightbox', false)
                ->assertSee('data-lightbox-prev', false)
                ->assertSee('data-lightbox-next', false);
        }
    }

    public function test_unknown_product_category_returns_not_found(): void
    {
        $this->get(route('products.show', 'not-a-category'))->assertNotFound();
    }

    public function test_quality_page_is_displayed(): void
    {
        $response = $this->get(route('quality'));

        $response->assertOk();
        $response->assertSee('Quality assurance');
        $response->assertSee('The QC workflow');
    }

    public function test_compliance_page_is_displayed(): void
    {
        $response = $this->get(route('compliance'));

        $response->assertOk();
        $response->assertSee('Compliance');
        $response->assertSee('Audit framework');
    }

    public function test_innovation_page_is_displayed(): void
    {
        $response = $this->get(route('innovation'));

        $response->assertOk();
        $response->assertSee('Innovation');
        $response->assertSee('What we explore');
    }

    public function test_career_page_is_displayed(): void
    {
        $response = $this->get(route('career'));

        $response->assertOk();
        $response->assertSee('Career');
        $response->assertSee('Current opportunities');
    }

    public function test_sustainability_page_is_displayed(): void
    {
        $response = $this->get(route('sustainability'));

        $response->assertOk();
        $response->assertSee('Sustainability is not a feature');
        $response->assertSee('Our goals');
        $response->assertSee('Our accreditations');
    }

    public function test_contact_page_is_displayed(): void
    {
        $response = $this->get(route('contact'));

        $response->assertOk();
        $response->assertSee('Tell us about your project');
        $response->assertSee('action="'.route('contact.store').'"', false);
    }
}
