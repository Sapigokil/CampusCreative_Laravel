<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifySeohubApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $expectedKey = config('services.seohub.api_key');
        $providedKey = $request->bearerToken();

        if (empty($expectedKey) || empty($providedKey) || ! hash_equals($expectedKey, $providedKey)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized: API Key tidak valid.',
            ], 401);
        }

        return $next($request);
    }
}