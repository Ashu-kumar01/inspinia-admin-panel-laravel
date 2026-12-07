<?php

namespace Tests\Feature;

use Tests\TestCase;

class StaticPagesTest extends TestCase
{
    public function test_all_static_inspinia_pages_render_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('assets/css/app.min.css', false);
        $response->assertSee('assets/js/app.js', false);

        foreach (config('inspinia.pages', []) as $slug) {
            $res = $this->get('/' . $slug);
            $res->assertStatus(200);
        }
    }

    public function test_layout_variants_and_page_assets_render_correctly(): void
    {
        $this->get('/layouts-horizontal')
            ->assertStatus(200)
            ->assertSee('data-layout="topnav"', false)
            ->assertSee('<header class="topnav">', false);

        $this->get('/auth-sign-in')
            ->assertStatus(200)
            ->assertDontSee('class="sidenav-menu"', false);

        $this->get('/landing')
            ->assertStatus(200)
            ->assertSee('id="landing-navbar"', false);

        $this->get('/apps-ecommerce-product-add')
            ->assertStatus(200)
            ->assertSee('assets/plugins/dropzone/dropzone.css', false);
    }

    public function test_legacy_html_urls_redirect_and_unknown_pages_return_404(): void
    {
        $this->get('/dashboard-analytics.html')
            ->assertRedirect('/dashboard-analytics');

        $this->get('/index-2.html')
            ->assertRedirect('/');

        $this->get('/apps-users-profile.html')
            ->assertRedirect('/pages-profile');

        $this->get('/nonexistent-inspinia-page')
            ->assertStatus(404)
            ->assertSee('Page Not Found');
    }
}
