<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocumentUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_returns_successfully(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
