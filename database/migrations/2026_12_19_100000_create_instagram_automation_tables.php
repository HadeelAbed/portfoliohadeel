<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('instagram_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('instagram_id')->unique();
            $table->string('username');
            $table->text('access_token');
            $table->timestamp('expires_at');
            $table->boolean('subscribed')->default(false);
            $table->boolean('enabled')->default(false);
            $table->timestamps();
        });
        Schema::create('instagram_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instagram_account_id')->constrained()->cascadeOnDelete();
            $table->string('name', 100);
            $table->string('trigger', 20);
            $table->string('media_id')->nullable();
            $table->string('keyword', 100);
            $table->text('private_reply');
            $table->text('public_reply')->nullable();
            $table->boolean('enabled')->default(false);
            $table->timestamps();
        });
        Schema::create('instagram_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instagram_account_id')->constrained()->cascadeOnDelete();
            $table->foreignId('instagram_rule_id')->nullable()->constrained()->nullOnDelete();
            $table->string('event_key', 64)->unique();
            $table->string('trigger', 20);
            $table->string('status', 20);
            $table->string('detail', 100)->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('instagram_events');
        Schema::dropIfExists('instagram_rules');
        Schema::dropIfExists('instagram_accounts');
    }
};
