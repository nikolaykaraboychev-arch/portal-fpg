<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('debit_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained();
            $table->foreignId('consultant_id')->constrained();
            $table->decimal('amount', 12, 2);
            $table->text('description');
            $table->date('period_from');
            $table->date('period_to');
            $table->string('note_number')->unique();
            $table->enum('status', ['draft', 'sent', 'paid'])->default('draft');
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('debit_notes'); }
};
