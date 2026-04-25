<?php

use App\Enums\ActivityStatus;
use App\Enums\EventMemberRole;
use App\Enums\EventStatus;
use App\Enums\MessageType;
use App\Enums\NotificationStatus;
use App\Enums\NotificationType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('timezone');
            $table->enum('status', EventStatus::values())->default(EventStatus::Draft->value);
            $table->jsonb('settings')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('event_days', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('event_id')->constrained('events')->cascadeOnDelete();
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('label')->nullable();
            $table->integer('sort_order');
            $table->timestamps();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('event_day_id')->constrained('event_days')->cascadeOnDelete();
            $table->string('name');
            $table->time('start_time');
            $table->time('end_time');
            $table->integer('sort_order');
            $table->timestamps();
        });

        Schema::create('activities', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('session_id')->constrained('sessions')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->text('expected_outcomes')->nullable();
            $table->integer('duration_minutes');
            $table->time('start_time');
            $table->time('end_time');
            $table->integer('sort_order');
            $table->enum('status', ActivityStatus::values())->default(ActivityStatus::Pending->value);
            $table->timestamps();
        });

        Schema::create('activity_facilitators', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('activity_id')->constrained('activities')->cascadeOnDelete();
            $table->foreignUuid('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('role_in_activity')->nullable();
            $table->timestamp('invitation_sent_at')->nullable();
            $table->timestamp('account_created_at')->nullable();
            $table->timestamps();
        });

        Schema::create('event_members', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('role', EventMemberRole::values());
            $table->timestamp('joined_at');
            $table->timestamps();

            $table->unique(['event_id', 'user_id']);
        });

        Schema::create('notifications_log', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignUuid('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('type', NotificationType::values());
            $table->string('channel');
            $table->jsonb('payload');
            $table->enum('status', NotificationStatus::values())->default(NotificationStatus::Pending->value);
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });

        Schema::create('chat_rooms', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('event_id')->constrained('events')->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignUuid('created_by')->constrained('users')->cascadeOnDelete();
            $table->boolean('is_announcement_channel')->default(false);
            $table->timestamps();
        });

        Schema::create('chat_room_members', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('chat_room_id')->constrained('chat_rooms')->cascadeOnDelete();
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('joined_at');
            $table->timestamps();

            $table->unique(['chat_room_id', 'user_id']);
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('chat_room_id')->constrained('chat_rooms')->cascadeOnDelete();
            $table->foreignUuid('sender_id')->constrained('users')->cascadeOnDelete();
            $table->text('body');
            $table->enum('type', MessageType::values())->default(MessageType::Text->value);
            $table->jsonb('read_by')->nullable();
            $table->timestamps();
        });

        Schema::create('announcements', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignUuid('sender_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->text('body');
            $table->timestamp('sent_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('chat_room_members');
        Schema::dropIfExists('chat_rooms');
        Schema::dropIfExists('notifications_log');
        Schema::dropIfExists('event_members');
        Schema::dropIfExists('activity_facilitators');
        Schema::dropIfExists('activities');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('event_days');
        Schema::dropIfExists('events');
    }
};
