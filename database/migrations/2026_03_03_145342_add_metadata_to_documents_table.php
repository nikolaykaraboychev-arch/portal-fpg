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
        Schema::table('documents', function (Blueprint $table) {
            $table->unsignedBigInteger('erp_id')->nullable()->unique()->after('id');
            $table->string('source_path')->nullable()->after('file_path');
            $table->boolean('is_missing')->default(false)->after('has_pii');
            $table->json('meta')->nullable()->after('is_missing');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropColumn(['erp_id', 'source_path', 'is_missing', 'meta']);
        });
    }
};
