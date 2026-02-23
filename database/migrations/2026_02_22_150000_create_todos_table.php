<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('todos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('title', 120);
            $table->text('description')->nullable();

            $table->boolean('is_completed')->default(false);
            $table->timestamp('due_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->unsignedTinyInteger('priority')->default(2); // 1 low, 2 medium, 3 high

            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'is_completed']);
            $table->index(['user_id', 'due_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('todos');
    }
};