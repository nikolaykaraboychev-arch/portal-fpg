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
        Schema::table('policies', function (Blueprint $table) {
            $table->foreignId('consultant_id')->nullable()->after('client_id')->constrained('consultants');
            $table->string('type')->nullable()->after('product');
            $table->unsignedInteger('payments_count')->default(0)->after('installment');
            $table->decimal('amount_total', 12, 2)->nullable()->after('amount');
            $table->text('notes')->nullable()->after('status');
            $table->json('meta')->nullable()->after('notes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('policies', function (Blueprint $table) {
            $table->dropConstrainedForeignId('consultant_id');
            $table->dropColumn(['type', 'payments_count', 'amount_total', 'notes', 'meta']);
        });
    }
};
