<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            // кто жалуется
            $table->foreignId('reporter_id')->constrained('users')->cascadeOnDelete();
            // на кого жалоба
            $table->foreignId('reported_user_id')->constrained('users')->cascadeOnDelete();
            // можно привязать к анкете (опционально)
            $table->foreignId('profile_id')->nullable()->constrained()->cascadeOnDelete();
            // причина
            $table->text('reason');
            // статус обработки
            $table->enum('status', ['pending', 'reviewed', 'rejected'])->default('pending');
            // кто обработал
            $table->foreignId('handled_by')->nullable()->constrained('users');
            $table->timestamp('handled_at')->nullable();
            $table->timestamps();
            // защита от спама (1 жалоба на пользователя в сутки)
            $table->unique(['reporter_id', 'reported_user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
