<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('songs', function (Blueprint $table) {
            $table->string('external_url')->nullable()->after('file_path');
            $table->string('source')->default('local')->after('external_url'); // local | itunes | jamendo
            $table->string('external_id')->nullable()->after('source');
        });
    }

    public function down(): void
    {
        Schema::table('songs', function (Blueprint $table) {
            $table->dropColumn(['external_url', 'source', 'external_id']);
        });
    }
};
