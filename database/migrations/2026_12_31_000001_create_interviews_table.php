<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interviews', function (Blueprint $table) {
            $table->increments('interview_id');
            $table->unsignedInteger('application_id');
            $table->foreign('application_id')->references('application_id')->on('applications')->cascadeOnDelete();
            $table->unsignedInteger('user_id');
            $table->foreign('user_id')->references('user_id')->on('users')->restrictOnDelete();
            $table->dateTime('scheduled_at');
            $table->string('location', 150)->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_passed')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interviews');
    }
};
