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
        Schema::create('form_templates', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name_ar');
            $table->string('name_en');
            $table->string('original_pdf_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('form_template_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('form_template_id')->constrained('form_templates')->cascadeOnDelete();
            $table->string('field_key');
            $table->string('label_ar');
            $table->string('label_en');
            $table->string('type', 30)->default('text');
            $table->decimal('x', 8, 2)->default(0);
            $table->decimal('y', 8, 2)->default(0);
            $table->decimal('width', 8, 2)->default(100);
            $table->decimal('height', 8, 2)->default(30);
            $table->unsignedInteger('page')->default(1);
            $table->string('section')->nullable();
            $table->boolean('is_diver_name')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index(['form_template_id', 'field_key']);
        });

        Schema::create('field_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('form_template_field_id')->constrained('form_template_fields')->cascadeOnDelete();
            $table->string('label_ar');
            $table->string('label_en');
            $table->string('value');
            $table->timestamps();
        });

        Schema::create('dive_plans', function (Blueprint $table) {
            $table->id();
            $table->string('sku', 50)->nullable()->unique();
            $table->foreignId('instructor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('form_template_id')->constrained('form_templates')->cascadeOnDelete();
            $table->string('diver_name')->nullable()->index();
            $table->enum('status', ['draft', 'completed'])->default('draft');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['instructor_id', 'created_at']);
        });

        Schema::create('dive_plan_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dive_plan_id')->constrained('dive_plans')->cascadeOnDelete();
            $table->string('field_key');
            $table->text('value')->nullable();
            $table->timestamps();

            $table->index(['dive_plan_id', 'field_key']);
        });

        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title_ar');
            $table->string('title_en');
            $table->string('file_path');
            $table->boolean('allow_download')->default(false);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('book_role', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained('books')->cascadeOnDelete();
            $table->string('role_name', 50);
            $table->timestamps();

            $table->index(['book_id', 'role_name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('book_role');
        Schema::dropIfExists('books');
        Schema::dropIfExists('dive_plan_values');
        Schema::dropIfExists('dive_plans');
        Schema::dropIfExists('field_options');
        Schema::dropIfExists('form_template_fields');
        Schema::dropIfExists('form_templates');
    }
};
