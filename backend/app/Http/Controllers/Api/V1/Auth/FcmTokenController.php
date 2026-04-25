<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Auth\UpdateFcmTokenRequest;
use App\Http\Resources\Api\V1\UserResource;

class FcmTokenController extends Controller
{
    public function __invoke(UpdateFcmTokenRequest $request)
    {
        $user = $request->user();
        $user->forceFill($request->validated())->save();

        return $this->ok(new UserResource($user->fresh()), 'FCM token updated successfully.');
    }
}
