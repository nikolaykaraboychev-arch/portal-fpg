<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('dashboard_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consultant_id')->constrained();
            $table->date('period');
            $table->string('metric'); // sales, commissions, policies, etc.
            $table->decimal('value', 15, 2);
            $table->integer('rank')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('dashboard_stats'); }
};
