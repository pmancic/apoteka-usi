<?php

namespace App\Http\Middleware;

use App\Models\Zaposleni;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        /** @var Zaposleni|null $user */
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! empty($roles) && ! $user->hasRole(...$roles)) {
            abort(403, 'Nemate dozvolu za pristup ovoj funkcionalnosti.');
        }

        return $next($request);
    }
}
