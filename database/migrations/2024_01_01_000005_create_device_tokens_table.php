<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('device_tokens', function (Blueprint $table) {
            $table->id();
            $table->string('device_id')->unique();
            $table->text('token');
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('platform'); // 'android', 'ios', 'web'
            $table->string('model')->nullable();
            $table->string('brand')->nullable();
            $table->string('version')->nullable();
            $table->timestamp('registered_at')->useCurrent();
            $table->timestamps();

            $table->index(['user_id', 'device_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_tokens');
    }
};

