<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Query\Expression;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        Schema::create('taxonomies', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('position');
            $table->string('name');
            $table->json('title')->nullable();
            $table->json('slug')->nullable();
            $table->string('validation_rule')->nullable();
            $table->json('result_string')->nullable();
            $table->json('modules')->nullable();
            $table->timestamps();
        });
        Schema::create('terms', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('position');
            $table->foreignId('taxonomy_id')->constrained()->onDelete('cascade');
            $table->json('title')->nullable();
            $table->json('slug')->nullable();
            $table->timestamps();
        });
        Schema::create('model_has_terms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('term_id')->constrained()->onDelete('cascade');
            $table->foreignId('model_id');
            $table->string('model_type');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::drop('model_has_terms');
        Schema::drop('terms');
        Schema::drop('taxonomies');
    }
};
