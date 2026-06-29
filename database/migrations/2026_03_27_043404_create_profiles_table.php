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
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unique('user_id');
            $table->enum('status', ['draft', 'pending', 'approved', 'rejected'])->default('pending');
            $table->text('reason')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->foreignId('rejected_by')->nullable()->constrained('users');
            $table->timestamp('rejected_at')->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestamp('last_edited_at')->nullable();
            $table->enum('gender', ['мужской', 'женский'])->nullable()->default(null);
            $table->integer('height')->nullable();
            $table->integer('weight')->nullable();
            $table->enum('material', ['холост/холостая', 'женат/замужем', 'разведен/разведена'])->nullable()->default(null);
            $table->string('children')->nullable();
            $table->string('language')->nullable();
            $table->string('country')->nullable();
            $table->string('town')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->string('telegram')->nullable();
            $table->string('ok')->nullable();
            $table->string('vk')->nullable();
            $table->string('website')->nullable();

            $table->index('country');
            $table->index('town');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
