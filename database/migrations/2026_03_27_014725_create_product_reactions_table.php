<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_reactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['like', 'love', 'fire', 'clap', 'sad']);
            $table->timestamps();
            
            $table->unique(['product_id', 'user_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_reactions');
    }
};
