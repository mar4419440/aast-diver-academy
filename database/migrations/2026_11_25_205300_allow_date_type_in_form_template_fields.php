<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Alter type column to VARCHAR(30) to support 'date' and future types safely
        DB::statement("ALTER TABLE form_template_fields MODIFY COLUMN type VARCHAR(30) NOT NULL DEFAULT 'text'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE form_template_fields MODIFY COLUMN type ENUM('text', 'number', 'checkbox', 'select', 'date') NOT NULL DEFAULT 'text'");
    }
};
