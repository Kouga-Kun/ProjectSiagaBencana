<?php

namespace Tests\Feature;

use Tests\TestCase;

class TrustedProxyFeatureTest extends TestCase
{
    public function test_proxied_https_request_generates_https_urls_for_forwarded_host(): void
    {
        $response = $this->withServerVariables([
            'REMOTE_ADDR' => '127.0.0.1',
            'HTTP_HOST' => 'demo.trycloudflare.com',
            'HTTP_X_FORWARDED_PROTO' => 'https',
            'HTTP_X_FORWARDED_HOST' => 'demo.trycloudflare.com',
            'HTTP_X_FORWARDED_PORT' => '443',
        ])->get('/');

        $response->assertOk();
        $response->assertSee('https://demo.trycloudflare.com/berita', false);
        $response->assertSee('https://demo.trycloudflare.com/evakuasi', false);
    }

    public function test_proxied_https_login_form_uses_https_action_url(): void
    {
        $response = $this->withServerVariables([
            'REMOTE_ADDR' => '127.0.0.1',
            'HTTP_HOST' => 'demo.trycloudflare.com',
            'HTTP_X_FORWARDED_PROTO' => 'https',
            'HTTP_X_FORWARDED_HOST' => 'demo.trycloudflare.com',
            'HTTP_X_FORWARDED_PORT' => '443',
        ])->get('/masuk');

        $response->assertOk();
        $response->assertSee('action="https://demo.trycloudflare.com/masuk"', false);
    }
}
