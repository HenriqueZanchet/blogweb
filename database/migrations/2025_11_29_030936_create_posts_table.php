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
        Schema::create('posts', function (Blueprint $table) {
            $table->id(); // [cite: 43]
            $table->string('titulo'); // [cite: 44]
            $table->longText('corpo'); // [cite: 45]
            $table->date('data_criacao')->default(now()); // [cite: 46]
            
            // Chave estrangeira para usuários [cite: 49-52]
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade') // [cite: 53]
                  ->onUpdate('cascade'); // [cite: 54]
                  
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
