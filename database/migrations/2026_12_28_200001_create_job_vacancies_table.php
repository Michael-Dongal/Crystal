<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_vacancies', function (Blueprint $table) {
            $table->increments('vacancy_id');
            $table->unsignedInteger('position_id');
            $table->foreign('position_id')->references('position_id')->on('positions')->restrictOnDelete();
            $table->unsignedInteger('user_id');
            $table->foreign('user_id')->references('user_id')->on('users')->restrictOnDelete();
            $table->text('description');
            $table->date('posted_date');
            $table->date('closing_date')->nullable();
            $table->string('status', 20)->default('open');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_vacancies');
    }
};
