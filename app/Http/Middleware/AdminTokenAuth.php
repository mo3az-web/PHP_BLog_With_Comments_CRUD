<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminTokenAuth
{
   public function handle(Request $request, Closure $next)
{
    $token = $request->query('token');

    if ($token !== '123456') {
        return redirect('/login'); // abort(403);
    }

    return $next($request);
}

}
