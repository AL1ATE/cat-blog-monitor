<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('monitored_blog_id')
                ->constrained('monitored_blogs')
                ->cascadeOnDelete();

            $table->string('external_post_id', 255);

            $table->string('title');
            $table->text('text');
            $table->decimal('rating', 8, 2);
            $table->json('reactions');

            $table->timestamps();

            $table->unique(['monitored_blog_id', 'external_post_id']);
            $table->index('monitored_blog_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_posts');
    }
};