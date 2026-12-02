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
        Schema::create('current_events', function (Blueprint $table) {
            $table->id();
            $table->string('top_label')->nullable();
            $table->string('title')->nullable();
            $table->string('objetive_message')->nullable();
            $table->text('prime_description')->nullable();
            $table->text('description')->nullable();
            $table->string('text_date')->nullable();
            $table->string('text_hour')->nullable();
            $table->string('place')->nullable();
            $table->string('url_map')->nullable();
            $table->integer('max_ppl')->nullable();
            $table->integer('current_ppl')->nullable();
            $table->boolean('open_service')->nullable();
            $table->string('close_message')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('current_events');
    }
};
