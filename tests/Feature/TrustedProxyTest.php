<?php

namespace Tests\Feature;

use Tests\TestCase;

class TrustedProxyTest extends TestCase
{
    public function test_generated_urls_use_https_behind_forwarded_proto(): void
    {
        $this->withHeaders(['X-Forwarded-Proto' => 'https'])->get('/login')->assertOk();

        $this->assertStringStartsWith('https://', url('/'));
    }
}
