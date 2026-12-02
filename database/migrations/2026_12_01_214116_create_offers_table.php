<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offers', function (Blueprint $table): void {
            $table->id();
            $table->string('title', 150);
            $table->string('description', 350);
            $table->string('media_type', 15);
            $table->string('image_path')->nullable();
            $table->string('youtube_video_id', 11)->nullable();
            $table->string('scope', 15);
            $table->string('continent', 15)->nullable();
            $table->date('expires_on');
            $table->string('status', 15)->default('draft');

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['status', 'expires_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};