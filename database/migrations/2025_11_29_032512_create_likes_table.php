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
        Schema::create('likes', function (Blueprint $table) {
            // Chaves estrangeiras compostas [cite: 59-60]
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade')->onUpdate('cascade'); // [cite: 63-67]
            $table->foreignId('post_id')->constrained('posts')->onDelete('cascade')->onUpdate('cascade'); // [cite: 68-72]
            
            // Chave primária composta (evita like duplicado do mesmo user no mesmo post) [cite: 61]
            $table->primary(['user_id', 'post_id']); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('likes');
    }
};
