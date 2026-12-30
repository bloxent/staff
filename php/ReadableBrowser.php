<?php

declare(strict_types=1);

namespace Staff;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * A browser may call itself anything, also with bytes that are no letters. The panel writes that name into each entry of its activity log and fails there,
 * after the change is already done: the change stands and nobody can see who made it. So such a name is made readable before anything else happens.
 */
final class ReadableBrowser
{
    /** @param  Closure(Request): Response  $next */
    public function handle(Request $request, Closure $next): Response
    {
        $name = $request->headers->get('User-Agent');
        if (is_string($name) && ! mb_check_encoding($name, 'UTF-8')) {
            $request->headers->set('User-Agent', mb_scrub($name, 'UTF-8'));
        }

        return $next($request);
    }
}
