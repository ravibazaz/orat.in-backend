<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Customer API endpoints read the account from `user_id` (and `user.id`) in
 * the request body. This replaces those values with the account that owns the
 * bearer token, so a customer can only ever act on their own data.
 *
 * Use after `auth:api` (required login) or alone as `bind.user:optional`, where
 * guests are allowed and `user_id` becomes null unless a valid token is sent.
 */
class BindAuthenticatedUser
{
    public function handle(Request $request, Closure $next, string $mode = 'required'): Response
    {
        $user = Auth::guard('api')->user();

        if (!$user && $mode !== 'optional') {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        if ($user) {
            Auth::shouldUse('api'); // so $request->user() / Auth::user() in controllers return the token owner
        }

        $id = $user?->id;
        $request->merge(['user_id' => $id]);
        if ($request->has('user')) {
            $request->merge(['user' => $id ? ['id' => $id] : null]);
        }

        return $next($request);
    }
}
