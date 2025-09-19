<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;

class EnsureFrontendTokenIsValid
{
    public function handle(Request $request, Closure $next, $role = null)
    {
        $token = $request->cookie('api_token') ?? $request->bearerToken() ?? session('api_token');

        if (!$token) {
            return redirect()->route('login')->with('error', 'Please log in.');
        }

        $user = User::whereHas('tokens', function ($q) use ($token) {
            $q->where('token', hash('sha256', $token));
        })->first();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Invalid or expired session.');
        }

        // Optional: store user in request
        auth()->setUser($user);

        // If role restriction
        if ($role && $user->role !== $role) {
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}
