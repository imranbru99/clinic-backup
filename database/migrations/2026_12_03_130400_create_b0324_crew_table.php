<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0324_crew', function (Blueprint $table) {
            $table->id();
            $table->string('skill_name');
            $table->boolean('overtime_ok')->default(false);
            $table->string('badge_code');
            $table->string('shift_name');
            $table->date('hired_on')->nullable();
            $table->unsignedInteger('hours_week')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0324_crew');
    }
};
