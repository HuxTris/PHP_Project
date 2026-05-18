<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckOld
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->input('age') < 18) {
            return response('Bạn chưa đủ tuổi hãy vui lòng quay lại đi', 403);
        }

        return $next($request);
    }
}
