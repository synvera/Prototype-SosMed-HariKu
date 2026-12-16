<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->text('caption')->nullable();
            $table->enum('visibility', ['public', 'private'])->default('public')->index();
            $table->enum('media_category', ['photo', 'video', 'carousel']);
            $table->timestamps();

            // Composite index untuk mempercepat query Home Feed (public + terbaru)
            $table->index(['visibility', 'created_at']);

            // Fulltext index hanya dibuat pada driver yang mendukung (MySQL / MariaDB)
            if (in_array(Schema::getConnection()->getDriverName(), ['mysql', 'mariadb'], true)) {
                $table->fullText('caption');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};