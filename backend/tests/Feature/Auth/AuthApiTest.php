<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_receive_token(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Ama Owusu',
            'email' => 'ama@example.com',
            'phone' => '+233241234567',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'user' => ['id', 'name', 'email'],
                    'token',
                ],
                'message',
                'errors',
            ]);
    }

    public function test_authenticated_user_can_update_fcm_token(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/v1/auth/fcm-token', [
            'fcm_token' => 'sample-fcm-token',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('data.fcm_token', 'sample-fcm-token');
    }
}
