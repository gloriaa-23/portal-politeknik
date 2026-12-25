<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('director_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('position')->nullable();
            $table->string('period')->nullable();
            $table->string('photo')->nullable();
            $table->string('greeting_title')->nullable();
            $table->text('greeting_body');
            $table->string('education')->nullable();
            $table->string('expertise')->nullable();
            $table->string('certification')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('director_messages');
    }
};
