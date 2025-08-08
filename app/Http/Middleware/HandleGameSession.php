<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\GameSession;
use Symfony\Component\HttpFoundation\Response;

class HandleGameSession
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->cookie('session_token') ?? $request->header('X-Session-Token');

        if (!$token) {
            return response()->json(['error' => 'Session token missing'], 401);
        }

        $session = GameSession::where('token', $token)->first();

        if (!$session) {
            return response()->json(['error' => 'Session not found'], 401);
        }

        $request->attributes->set('gameSession', $session);

        return $next($request);
    }
}

