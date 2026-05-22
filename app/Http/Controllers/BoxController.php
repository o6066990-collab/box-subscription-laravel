<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Box;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class BoxController extends Controller
{
    /**
     * Affiche les détails d'une box spécifique.
     */
    public function show($id) 
    {
        $box = Box::findOrFail($id);
        return view('boxes.show', compact('box'));
    } // <--- L'accolade qui manquait était ici

    /**
     * Affiche le formulaire pour laisser une note.
     */
    public function createReview($box_id)
    {
        $box = Box::findOrFail($box_id);
        return view('reviews.create', compact('box'));
    }

    /**
     * Enregistre l'avis du client en base de données.
     */
    public function storeReview(Request $request, $box_id)
    {
        // Validation des données
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:10',
        ]);

        // Création de la note
        Review::create([
            'user_id' => Auth::id(),
            'box_id' => $box_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->route('dashboard')->with('status', 'Merci pour votre avis ! Votre retour nous aide à nous améliorer.');
    }
}