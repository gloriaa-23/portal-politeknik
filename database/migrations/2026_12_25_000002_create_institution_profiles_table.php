<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('institution_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('institution_name');
            $table->string('tagline')->nullable();
            $table->unsignedSmallInteger('founded_year')->nullable();
            $table->string('accreditation')->nullable();
            $table->longText('history')->nullable();
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('partnership_phone')->nullable();
            $table->string('email')->nullable();
            $table->string('partnership_email')->nullable();
            $table->string('office_hours')->nullable();
            $table->string('website')->nullable();
            $table->string('instagram')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('youtube')->nullable();
            $table->string('map_label')->nullable();
            $table->string('map_latitude')->nullable();
            $table->string('map_longitude')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('institution_profiles');
    }
};
