<?php

namespace App\Http\Middleware;

use App\Models\ApiKey;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureValidApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $plainKey = $request->header('x-api-key');

        if (! $plainKey) {
            return response()->json(['message' => 'Header x-api-key manquant.'], 401);
        }

        $apiKey = ApiKey::with('user')->where('key', ApiKey::hashKey($plainKey))->first();

        if (! $apiKey) {
            return response()->json(['message' => 'Clé API invalide.'], 401);
        }

        // Le user de la clé devient l'utilisateur de la requête : $request->user() / auth()->user()
        Auth::setUser($apiKey->user);
        $request->setUserResolver(fn () => $apiKey->user);

        return $next($request);
    }
}
