<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('monitored_blogs', function (Blueprint $table) {
            $table->id();

            $table->string('resource_code', 50);
            $table->string('external_blog_id', 255);

            $table->string('title')->nullable();
            $table->decimal('rating', 8, 2)->nullable();
            $table->string('cat_name')->nullable();
            $table->string('author')->nullable();

            $table->unsignedTinyInteger('monitoring_frequency_hours');

            $table->timestamp('last_monitored_at')->nullable();
            $table->timestamp('next_monitoring_at')->index();

            $table->timestamps();

            $table->unique(['resource_code', 'external_blog_id']);
            $table->index('resource_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('monitored_blogs');
    }
};