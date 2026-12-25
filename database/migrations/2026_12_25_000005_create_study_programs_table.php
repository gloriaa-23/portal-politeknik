<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_programs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('degree_level', 10); // D3 atau D4
            $table->string('accreditation')->nullable();
            $table->unsignedTinyInteger('duration_semesters')->default(6);
            $table->unsignedSmallInteger('credits')->nullable();
            $table->string('degree_title')->nullable();
            $table->string('internship_scheme')->nullable();
            $table->text('short_description');
            $table->longText('description')->nullable();
            $table->json('competencies')->nullable();
            $table->json('career_prospects')->nullable();
            $table->json('supporting_facilities')->nullable();
            $table->text('certification')->nullable();
            $table->string('image')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_programs');
    }
};
