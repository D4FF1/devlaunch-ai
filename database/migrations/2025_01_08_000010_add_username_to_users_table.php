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
            $table->string('username')->unique()->nullable()->after('name');
            $table->text('bio')->nullable()->after('email');
            $table->string('avatar')->nullable()->after('bio');
            $table->string('banner')->nullable()->after('avatar');
            $table->string('github_url')->nullable()->after('banner');
            $table->string('linkedin_url')->nullable()->after('github_url');
            $table->string('twitter_url')->nullable()->after('linkedin_url');
            $table->string('website_url')->nullable()->after('twitter_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'bio', 'avatar', 'banner', 'github_url', 'linkedin_url', 'twitter_url', 'website_url']);
        });
    }
};
