<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingPageTest extends TestCase
{
    public function test_landing_page_renders(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('EduHUB');
        $response->assertSee('Masuk ke Portal');
        $response->assertSee('/portal', false);
    }

    public function test_portal_login_page_renders(): void
    {
        $response = $this->get('/portal');

        $response->assertOk();
        $response->assertSee('Portal Login');
        $response->assertSee('/student/login', false);
        $response->assertSee('/teacher/login', false);
        $response->assertSee('/manager/login', false);
    }
}