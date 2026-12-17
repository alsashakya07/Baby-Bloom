<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class EnsureIsAdmin {
    public function handle(Request $request, Closure $next) {
        abort_unless($request->user()?->isAdmin(), 403, 'Admin access only.');
        return $next($request);
    }
}
// Register in bootstrap/app.php: ->withMiddleware(fn ($m) => $m->alias(['is_admin' => EnsureIsAdmin::class]))
