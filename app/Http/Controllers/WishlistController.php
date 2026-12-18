<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        return view('wishlist', [
            // with() : catégorie et plateformes en une requête chacune (pas de N+1)
            'games' => $request->user()->wishlist()->with(['category', 'platforms'])->orderBy('title')->get(),
        ]);
    }

    // L'utilisateur vient toujours de la session, jamais d'un champ du formulaire
    public function store(Request $request, Game $game)
    {
        // syncWithoutDetaching : ajoute sans doublon et sans retirer les autres jeux
        $request->user()->wishlist()->syncWithoutDetaching([$game->id]);

        return back()->with('success', 'Jeu ajouté à votre wishlist !');
    }

    public function destroy(Request $request, Game $game)
    {
        $request->user()->wishlist()->detach($game->id);

        return back()->with('success', 'Jeu retiré de votre wishlist.');
    }
}
