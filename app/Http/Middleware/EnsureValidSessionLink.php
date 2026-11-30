<?php

namespace App\Http\Middleware;

use App\Models\CareSession;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureValidSessionLink
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = (string) $request->route('token');
        $hash = hash('sha256', $token);

        $session = CareSession::query()
            ->with(['child.guardians', 'caregiver', 'invoice'])
            ->where('access_token_hash', $hash)
            ->first();

        if ($session === null || ! $session->isLinkValid()) {
            return response()->view('parent.expired', [], 410)
                ->header('X-Robots-Tag', 'noindex, nofollow');
        }

        $request->attributes->set('care_session', $session);

        $response = $next($request);
        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');

        return $response;
    }
}
