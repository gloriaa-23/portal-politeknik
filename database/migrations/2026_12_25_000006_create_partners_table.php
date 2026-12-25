<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partners', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('logo')->nullable();
            $table->string('industry');
            $table->string('location');
            $table->text('description');
            $table->string('website')->nullable();
            $table->unsignedSmallInteger('partnership_year')->nullable();
            $table->timestamps();

            $table->index('industry');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partners');
    }
};
