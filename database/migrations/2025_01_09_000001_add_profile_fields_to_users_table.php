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
        Schema::table('users', function (Blueprint $table) {
            $table->string('location')->nullable()->after('website_url');
            $table->string('company')->nullable()->after('location');
            $table->string('occupation')->nullable()->after('company');
            $table->string('availability_status')->default('available')->after('occupation');
            $table->text('skills')->nullable()->after('availability_status'); // JSON
            $table->text('tech_stack')->nullable()->after('skills'); // JSON
            $table->string('theme_preference')->default('dark')->after('tech_stack');
            $table->string('accent_color')->default('primary')->after('theme_preference');
            $table->string('language')->default('en')->after('accent_color');
            $table->string('timezone')->default('UTC')->after('language');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'location',
                'company',
                'occupation',
                'availability_status',
                'skills',
                'tech_stack',
                'theme_preference',
                'accent_color',
                'language',
                'timezone',
            ]);
        });
    }
};
