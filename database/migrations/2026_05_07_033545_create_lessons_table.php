<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
    Schema::create('lessons', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->text('content'); // Link de video o texto
        $table->string('type'); // video, pdf, quiz
        $table->boolean('is_preview')->default(false);
        $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};
