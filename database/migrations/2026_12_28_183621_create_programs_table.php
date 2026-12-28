<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 50)->unique();
            $table->string('degree', 10)->unique();
            $table->string('level_label', 100);
            $table->string('title');
            $table->string('short_title', 100);
            $table->string('accreditation', 100)->default('Akreditasi Unggul');
            $table->string('duration', 100);
            $table->string('program_count', 100);
            $table->text('summary');
            $table->text('description');
            $table->json('requirements');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
