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
        Schema::create('master_variables', function (Blueprint $table) {
            $table->id();
            $table->string('variable_key', 64)->unique();
            $table->string('name_ar');
            $table->string('name_en');
            $table->string('section')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('master_variable_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('master_variable_id')->constrained('master_variables')->cascadeOnDelete();
            $table->string('value');
            $table->string('label_ar');
            $table->string('label_en')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['master_variable_id', 'value']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_variable_options');
        Schema::dropIfExists('master_variables');
    }
};
