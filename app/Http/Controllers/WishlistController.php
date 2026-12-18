<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    // L'utilisateur vient toujours de la session, jamais d'un champ du formulaire
    public function store(Request $request, Game $game)
    {
        // syncWithoutDetaching : ajoute sans doublon et sans retirer les autres jeux
        $request->user()->wishlist()->syncWithoutDetaching([$game->id]);

        return back()->with('success', 'Jeu ajouté à votre wishlist !');
    }
}
