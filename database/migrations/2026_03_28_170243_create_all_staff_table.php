<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->integer('sn')->nullable();
            $table->string('name');
            $table->string('psn')->nullable();
            $table->string('cadre')->nullable();
            $table->string('proposed_rank');
            $table->integer('gl'); // Grade Level
            $table->string('mda'); // Ministry/Department/Agency
            $table->string('gsm_no')->nullable();
            $table->text('remark')->nullable();
            $table->timestamps();
            
            // Add indexes for better performance
            $table->index('mda');
            $table->index('gl');
            $table->index('proposed_rank');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};