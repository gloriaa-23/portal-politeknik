<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('internships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partner_id')->constrained('partners')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('description');
            $table->longText('requirements');
            $table->string('location');
            $table->string('duration');
            $table->date('deadline');
            $table->string('status', 20)->default('Tersedia'); // Tersedia atau Ditutup
            $table->string('application_url')->nullable();
            $table->unsignedSmallInteger('quota')->nullable();
            $table->json('benefits')->nullable();
            $table->string('target_majors')->nullable();
            $table->timestamps();

            $table->index(['status', 'deadline']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('internships');
    }
};
