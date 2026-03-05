<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('presentations', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->enum('type', ['dzo_fl', 'health', 'life']);
            $table->text('content')->nullable();
            $table->string('file_path')->nullable();
            $table->string('youtube_url')->nullable();
            $table->string('category')->default('general');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('presentations'); }
};
