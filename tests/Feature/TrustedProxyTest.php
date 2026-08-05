<?php

namespace Tests\Feature;

use Tests\TestCase;

class TrustedProxyTest extends TestCase
{
    public function test_forwarded_https_request_generates_an_https_redirect(): void
    {
        $response = $this
            ->withServerVariables([
                'REMOTE_ADDR' => '10.0.0.10',
                'SERVER_PORT' => 8080,
                'HTTPS' => 'off',
            ])
            ->withHeaders([
                'Host' => 'internal-service:8080',
                'X-Forwarded-For' => '198.51.100.25',
                'X-Forwarded-Host' => 'appointments.example.test',
                'X-Forwarded-Port' => '443',
                'X-Forwarded-Proto' => 'https',
            ])
            ->get('/');

        $response->assertRedirect('https://appointments.example.test/login');
    }
}
