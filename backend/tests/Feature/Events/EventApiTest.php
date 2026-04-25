<?php

namespace Tests\Feature\Events;

use App\Enums\EventStatus;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_event(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/v1/events', [
            'name' => 'SOLCI Leadership Summit',
            'description' => 'A two-day leadership event.',
            'timezone' => 'Africa/Accra',
            'settings' => [
                'reminders' => ['60m', '30m', '5m'],
            ],
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('data.name', 'SOLCI Leadership Summit')
            ->assertJsonPath('data.status', EventStatus::Draft->value);
    }

    public function test_event_owner_can_publish_event(): void
    {
        $user = User::factory()->create();

        $event = Event::create([
            'owner_id' => $user->id,
            'name' => 'EventFlow Launch',
            'timezone' => 'Africa/Accra',
            'status' => EventStatus::Draft,
            'settings' => [],
        ]);

        $response = $this->actingAs($user, 'sanctum')->postJson("/api/v1/events/{$event->id}/publish");

        $response
            ->assertOk()
            ->assertJsonPath('data.status', EventStatus::Published->value);
    }
}
