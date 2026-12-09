<?php

namespace App\Http\Controllers;

use App\Mcp\Server;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class McpController extends Controller
{
    public function __invoke(Request $request, Server $server): Response
    {
        return $server->http($request);
    }
}
