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
        Schema::create('service_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->onDelete('cascade');
            $table->foreignId('image_id')->nullable()->constrained('files')->nullOnDelete();
            $table->unsignedInteger('position')->default(0);
            $table->json('status')->nullable();
            $table->json('title')->nullable();
            $table->json('slug')->nullable();
            $table->json('body')->nullable();
            $table->json('sub_title')->nullable();
            $table->json('summary')->nullable();
            $table->json('gallery_title')->nullable();
            $table->json('gallery_sub_title')->nullable();
            $table->json('doctor_block_title')->nullable();
            $table->json('doctor_block_sub_title')->nullable();
            $table->json('price_block_title')->nullable();
            $table->json('price_block_sub_title')->nullable();
            $table->json('amount')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_sections');
    }
};
