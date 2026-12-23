<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class ControlAuth {
    public function handle(Request $request, Closure $next) {
        if (!session('control_id') || !session('control_activity_id')) return redirect()->route('control.login');
        return $next($request);
    }
}
