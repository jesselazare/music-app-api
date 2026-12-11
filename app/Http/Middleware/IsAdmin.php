<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->admin) {
            // Page (GET) : on renvoie vers l'accueil au lieu d'une erreur 403 en plein écran.
            // Par exemple après une inscription, Laravel redirige vers la page demandée
            // avant la connexion (/tracks/create), qui est réservée aux admins.
            if ($request->isMethod('GET')) {
                return redirect()->route('tracks.index');
            }

            abort(403);
        }

        return $next($request);
    }
}
