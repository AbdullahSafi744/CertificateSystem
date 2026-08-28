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
        Schema::create('templates', function (Blueprint $table) {
            $table->id();            
            $table->string('template_name'); 
            $table->string('certificate_title'); 
            $table->string('organization_name'); 
            $table->text('description');
            $table->string('logo_path')->nullable(); 
            $table->date('certificate_date');
            $table->enum('gender', ['male', 'female', 'both'])->default('both');
            $table->boolean('is_active')->default(true); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('templates');
    }
};
