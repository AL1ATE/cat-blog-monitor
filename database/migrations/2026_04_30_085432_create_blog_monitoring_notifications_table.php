<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_monitoring_notifications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('monitored_blog_id')
                ->constrained('monitored_blogs')
                ->cascadeOnDelete();

            $table->json('new_posts');

            $table->timestamps();

            $table->index(['monitored_blog_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_monitoring_notifications');
    }
};