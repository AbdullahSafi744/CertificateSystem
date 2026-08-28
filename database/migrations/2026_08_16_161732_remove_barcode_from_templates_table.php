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
    Schema::table('templates', function (Blueprint $table) {
        // This drops the column from the table
        $table->dropColumn('barcode');
    });
}

public function down(): void
{
    Schema::table('templates', function (Blueprint $table) {
        // This restores the column if you ever roll back this migration
        $table->string('barcode')->nullable();
    });
}

};
