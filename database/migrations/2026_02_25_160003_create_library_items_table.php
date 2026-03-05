<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('library_items', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->enum('type', ['document', 'video', 'link']);
            $table->string('file_path')->nullable();
            $table->string('youtube_url')->nullable();
            $table->string('category');
            $table->json('tags')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('library_items'); }
};
