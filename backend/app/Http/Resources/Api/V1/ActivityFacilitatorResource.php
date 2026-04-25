<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ActivityFacilitatorResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'role_in_activity' => $this->role_in_activity,
            'invitation_sent_at' => $this->invitation_sent_at,
            'account_created_at' => $this->account_created_at,
        ];
    }
}
