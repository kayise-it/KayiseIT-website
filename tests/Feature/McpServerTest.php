<?php

namespace Tests\Feature;

use App\Http\Middleware\EnsureMcpHost;
use App\Mcp\Actor;
use App\Models\User;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;
use Tests\TestCase;

class McpServerTest extends TestCase
{
    public function test_unknown_host_is_rejected(): void
    {
        $request = Request::create('http://evil.example/mcp', 'POST');
        $response = app(EnsureMcpHost::class)->handle($request, fn () => response('ok'));

        $this->assertSame(403, $response->getStatusCode());
    }

    public function test_production_host_requires_https(): void
    {
        $request = Request::create('http://www.kayiseit.com/mcp', 'POST');
        $response = app(EnsureMcpHost::class)->handle($request, fn () => response('ok'));

        $this->assertSame(403, $response->getStatusCode());
    }

    public function test_production_https_and_local_http_are_allowed(): void
    {
        $https = Request::create('https://www.kayiseit.com/mcp', 'POST');
        $local = Request::create('http://127.0.0.1:8000/mcp', 'POST');

        $httpsResponse = app(EnsureMcpHost::class)->handle($https, fn () => response('ok'));
        $localResponse = app(EnsureMcpHost::class)->handle($local, fn () => response('ok'));

        $this->assertSame(200, $httpsResponse->getStatusCode());
        $this->assertSame(200, $localResponse->getStatusCode());
    }

    public function test_mcp_requires_a_bearer_token(): void
    {
        $response = $this->postJson('/mcp', [
            'jsonrpc' => '2.0',
            'id' => 1,
            'method' => 'initialize',
            'params' => ['protocolVersion' => '2025-03-26'],
        ]);

        $response->assertStatus(401);
    }

    public function test_machine_actor_is_read_only_even_with_a_wildcard_token(): void
    {
        $user = new User(['email' => 'os-bot@kayiseit.com']);
        $token = new PersonalAccessToken;
        $token->forceFill(['abilities' => ['*']]);
        $user->withAccessToken($token);

        $actor = new Actor($user, true);

        $this->assertTrue($actor->allows('catalog:read'));
        $this->assertTrue($actor->allows('staff:read'));
        $this->assertTrue($actor->allows('crm:read'));
        $this->assertFalse($actor->allows('crm:write'));
        $this->assertFalse($actor->allows('staff:write'));
        $this->assertFalse($actor->canMutateClients('clients.create'));
    }
}
