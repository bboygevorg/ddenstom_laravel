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
        Schema::create('section_works', function (Blueprint $table) {
            $table->id();
            $table->foreignId('section_id')->nullable()->constrained('page_sections')->onDelete('cascade');
            $table->foreignId('work_id')->nullable()->constrained('works')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('section_works');
    }
};
