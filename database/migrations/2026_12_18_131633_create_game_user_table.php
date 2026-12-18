<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Table pivot de la wishlist : quel joueur veut quel jeu
        Schema::create('game_user', function (Blueprint $table) {
            // cascadeOnDelete : supprimer un jeu le retire des wishlists (pas d'erreur 500)
            $table->foreignId('game_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->primary(['game_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_user');
    }
};
