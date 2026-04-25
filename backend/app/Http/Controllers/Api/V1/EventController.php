<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\EventMemberRole;
use App\Enums\EventStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Event\StoreEventRequest;
use App\Http\Requests\Api\V1\Event\UpdateEventRequest;
use App\Http\Resources\Api\V1\EventResource;
use App\Models\Event;
use App\Models\EventMember;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $events = Event::query()
            ->with('owner')
            ->where(function ($query) use ($request) {
                $query->where('owner_id', $request->user()->id)
                    ->orWhereHas('members', fn ($memberQuery) => $memberQuery->where('user_id', $request->user()->id));
            })
            ->latest()
            ->get();

        return $this->ok(EventResource::collection($events), 'Events fetched successfully.');
    }

    public function store(StoreEventRequest $request)
    {
        $event = Event::create([
            ...$request->validated(),
            'owner_id' => $request->user()->id,
            'status' => $request->input('status', EventStatus::Draft->value),
            'settings' => $request->input('settings', []),
        ]);

        EventMember::create([
            'event_id' => $event->id,
            'user_id' => $request->user()->id,
            'role' => EventMemberRole::Admin->value,
            'joined_at' => now(),
        ]);

        $event->load('owner');

        return $this->created(new EventResource($event), 'Event created successfully.');
    }

    public function show(Request $request, Event $event)
    {
        $this->authorizeEvent($request, $event);

        $event->load([
            'owner',
            'days.sessions.activities.facilitators',
        ]);

        return $this->ok(new EventResource($event), 'Event fetched successfully.');
    }

    public function update(UpdateEventRequest $request, Event $event)
    {
        $this->authorizeOwner($request, $event);

        $event->update($request->validated());
        $event->load('owner');

        return $this->ok(new EventResource($event), 'Event updated successfully.');
    }

    public function destroy(Request $request, Event $event)
    {
        $this->authorizeOwner($request, $event);

        $event->delete();

        return $this->ok(null, 'Event deleted successfully.');
    }

    public function publish(Request $request, Event $event)
    {
        $this->authorizeOwner($request, $event);

        $event->update(['status' => EventStatus::Published->value]);

        return $this->ok(new EventResource($event->fresh('owner')), 'Event published successfully.');
    }

    public function goLive(Request $request, Event $event)
    {
        $this->authorizeOwner($request, $event);

        $event->update(['status' => EventStatus::Live->value]);

        return $this->ok(new EventResource($event->fresh('owner')), 'Event is now live.');
    }

    public function complete(Request $request, Event $event)
    {
        $this->authorizeOwner($request, $event);

        $event->update(['status' => EventStatus::Completed->value]);

        return $this->ok(new EventResource($event->fresh('owner')), 'Event marked as completed.');
    }

    protected function authorizeEvent(Request $request, Event $event): void
    {
        $isMember = $event->owner_id === $request->user()->id
            || $event->members()->where('user_id', $request->user()->id)->exists();

        abort_unless($isMember, 403, 'You do not have access to this event.');
    }

    protected function authorizeOwner(Request $request, Event $event): void
    {
        abort_unless($event->owner_id === $request->user()->id, 403, 'Only the event owner can perform this action.');
    }
}
