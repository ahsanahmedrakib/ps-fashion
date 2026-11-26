<?php

namespace Tests\Feature;

use Tests\TestCase;

class PageTest extends TestCase
{
    public function test_home_page_is_displayed(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('PS Fashion Avenue BD');
        $response->assertSee('Knitwear & Jersey');
        $response->assertSee('Product portfolio');
    }

    public function test_about_page_is_displayed(): void
    {
        $response = $this->get(route('about'));

        $response->assertOk();
        $response->assertSee('About PS Fashion');
        $response->assertSee('Our services include');
        $response->assertSee('Certifications');
    }

    public function test_products_page_lists_every_product_category(): void
    {
        $response = $this->get(route('products'));

        $response->assertOk();

        foreach (config('site.products') as $product) {
            $response->assertSee($product['name']);
        }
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
