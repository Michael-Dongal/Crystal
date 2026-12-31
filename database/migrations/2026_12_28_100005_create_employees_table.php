<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->increments('employee_id');
            $table->unsignedInteger('position_id');
            $table->foreign('position_id')->references('position_id')->on('positions')->restrictOnDelete();
            // Foreign key is added in the applications migration, which runs later
            $table->unsignedInteger('application_id')->nullable();
            $table->string('full_name', 150);
            $table->string('email', 150)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('photo_url', 255)->nullable();
            $table->date('hire_date');
            $table->decimal('salary', 12, 2);
            $table->string('status', 20)->default('active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
