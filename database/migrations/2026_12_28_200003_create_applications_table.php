<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->increments('application_id');
            $table->unsignedInteger('applicant_id');
            $table->foreign('applicant_id')->references('applicant_id')->on('applicants')->cascadeOnDelete();
            $table->unsignedInteger('vacancy_id');
            $table->foreign('vacancy_id')->references('vacancy_id')->on('job_vacancies')->restrictOnDelete();
            $table->date('applied_date');
            $table->string('status', 20)->default('new');
        });

        Schema::table('employees', function (Blueprint $table) {
            $table->foreign('application_id')->references('application_id')->on('applications')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropForeign(['application_id']);
        });
        Schema::dropIfExists('applications');
    }
};
