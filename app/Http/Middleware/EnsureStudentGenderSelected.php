<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStudentGenderSelected
{
    /**
     * Ensure student users have a confirmed gender for single-gender institutional housing isolation.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->role === 'student' && empty($user->gender)) {
            // Avoid infinite redirect loops for gender selection and logout routes
            if (!$request->routeIs('student.gender.*') && !$request->routeIs('logout')) {
                return redirect()->route('student.gender.select')
                    ->with('info', 'Please confirm your gender to view eligible accommodation listings.');
            }
        }

        return $next($request);
    }
}
