<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckProjectAccess
{
    public function handle(Request $request, Closure $next, string $role = 'member'): Response
    {
        $project = $request->route('project');
        $user = $request->user();

        if (!$project) {
            return response()->json(['error' => 'Project not found'], 404);
        }

        if ($role === 'owner') {
            if (!$user->isProjectOwner($project->id)) {
                return response()->json(['error' => 'Project owner access required'], 403);
            }
        } else {
            if (!$user->isProjectMember($project->id)) {
                return response()->json(['error' => 'Project member access required'], 403);
            }
        }

        return $next($request);
    }
}
