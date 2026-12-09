<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('courses')) {
            Schema::create('courses', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->text('description')->nullable();
                $table->integer('duration')->default(1);
                $table->decimal('fee', 10, 2)->default(0);
                $table->string('difficulty')->default('Easy');
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });

            return;
        }

        Schema::table('courses', function (Blueprint $table) {
            if (!Schema::hasColumn('courses', 'name')) {
                $table->string('name');
            }
            if (!Schema::hasColumn('courses', 'description')) {
                $table->text('description')->nullable();
            }
            if (!Schema::hasColumn('courses', 'duration')) {
                $table->integer('duration')->default(1);
            }
            if (!Schema::hasColumn('courses', 'fee')) {
                $table->decimal('fee', 10, 2)->default(0);
            }
            if (!Schema::hasColumn('courses', 'difficulty')) {
                $table->string('difficulty')->default('Easy');
            }
            if (!Schema::hasColumn('courses', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};