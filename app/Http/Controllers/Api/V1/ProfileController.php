<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request): UserResource
    {
        $user = $request->user();

        abort_unless($user instanceof User && $user->tokenCan('profile:read'), 403);

        return new UserResource($user);
    }
}
