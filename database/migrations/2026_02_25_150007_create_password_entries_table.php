<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('password_entries', function (Blueprint $table) {
            $table->id();
            $table->string('company');
            $table->string('service')->nullable();
            $table->string('username');
            $table->text('password'); // Encrypted at application level
            $table->string('link')->nullable();
            $table->text('certificate_password')->nullable(); // Encrypted at application level
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes for performance
            $table->index('company');
            $table->index(['company', 'service']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('password_entries');
    }
};
