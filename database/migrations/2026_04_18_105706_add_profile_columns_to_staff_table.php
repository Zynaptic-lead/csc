<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('staff', function (Blueprint $table) {
            if (!Schema::hasColumn('staff', 'has_disability')) {
                $table->boolean('has_disability')->default(false)->after('passport');
            }
            if (!Schema::hasColumn('staff', 'disability_description')) {
                $table->text('disability_description')->nullable()->after('has_disability');
            }
            if (!Schema::hasColumn('staff', 'is_profile_complete')) {
                $table->boolean('is_profile_complete')->default(false)->after('disability_description');
            }
            if (!Schema::hasColumn('staff', 'profile_completed_at')) {
                $table->timestamp('profile_completed_at')->nullable()->after('is_profile_complete');
            }
        });
    }

    public function down()
    {
        Schema::table('staff', function (Blueprint $table) {
            $table->dropColumn(['has_disability', 'disability_description', 'is_profile_complete', 'profile_completed_at']);
        });
    }
};