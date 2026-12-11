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
        Schema::create('visitors', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('current_event_id')->nullable();
            $table->foreign('current_event_id')->references('id')->on('current_events')->onDelete('cascade');
            $table->unsignedBigInteger('phone_number_operator_id')->nullable();
            $table->foreign('phone_number_operator_id')->references('id')->on('phone_number_operators');
            $table->unsignedBigInteger('agent_id')->nullable();
            $table->foreign('agent_id')->references('id')->on('agents');
            $table->unsignedBigInteger('dni_type_id')->nullable();
            $table->foreign('dni_type_id')->references('id')->on('dni_types');
            $table->string('name');
            $table->string('phone_number')->nullable();
            $table->string('email')->nullable();
            $table->string('dni')->nullable();
            $table->string('agent_name')->nullable();
            $table->string('code')->nullable();
            $table->boolean('confirmation')->nullable()->default(false);
            $table->boolean('assist_confirmation')->nullable()->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitors');
    }
};
