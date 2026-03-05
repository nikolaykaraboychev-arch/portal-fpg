<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consultant_id')->constrained();
            $table->foreignId('client_id')->nullable()->constrained();
            $table->string('product');
            $table->date('period');
            $table->decimal('premium_income', 12, 2)->default(0);
            $table->decimal('team_result', 12, 2)->default(0);
            $table->decimal('passive_income', 12, 2)->default(0);
            $table->decimal('personal_result', 12, 2)->default(0);
            $table->decimal('courier', 12, 2)->default(0);
            $table->string('report_number')->nullable();
            $table->boolean('paid')->default(false);
            $table->enum('level', ['junior', 'senior', 'manager'])->default('junior');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commissions');
    }
};
