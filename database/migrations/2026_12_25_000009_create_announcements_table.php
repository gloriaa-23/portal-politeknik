<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('number')->nullable();
            $table->string('category');
            $table->text('excerpt')->nullable();
            $table->longText('content');
            $table->string('publisher')->nullable();
            $table->date('published_at');
            $table->string('status', 20)->default('Berlaku'); // Berlaku atau Tidak Berlaku
            $table->string('attachment')->nullable();
            $table->timestamps();

            $table->index(['status', 'published_at']);
            $table->index('category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
