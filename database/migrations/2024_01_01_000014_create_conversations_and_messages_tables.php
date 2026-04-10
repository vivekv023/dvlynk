<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('card_id')->constrained()->onDelete('cascade');
            $table->string('visitor_id')->nullable();
            $table->string('visitor_name');
            $table->string('visitor_email')->nullable();
            $table->timestamp('last_message_at')->nullable();
            $table->boolean('is_read_by_owner')->default(false);
            $table->boolean('is_read_by_visitor')->default(false);
            $table->timestamps();

            $table->index(['card_id', 'last_message_at']);
            $table->index('visitor_id');
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained()->onDelete('cascade');
            $table->enum('sender_type', ['owner', 'visitor', 'system']);
            $table->unsignedBigInteger('sender_id')->nullable();
            $table->text('content');
            $table->boolean('is_read')->default(false);
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['conversation_id', 'created_at']);
            $table->index(['sender_type', 'sender_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
        Schema::dropIfExists('conversations');
    }
};
