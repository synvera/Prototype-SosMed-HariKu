<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_root_shows_authentication_choices_to_guests(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Welcome to Hariku');
        $response->assertSee(route('register'));
        $response->assertSee(route('login'));
    }
}
