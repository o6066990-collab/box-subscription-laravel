<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscription;
use App\Models\Delivery;
use Illuminate\Support\Facades\Auth;

class ClientController extends Controller
{
    public function index()
    {
         if (Auth::user()->is_admin) {
        return redirect()->route('admin.dashboard');
    }
        $user = Auth::user();
        
        // On récupère l'abonnement actif de l'utilisateur avec les infos de la box
        $subscription = Subscription::where('user_id', $user->id)
                                    ->with('box')
                                    ->first();

        // On récupère les livraisons liées à cet abonnement
        $deliveries = $subscription 
            ? Delivery::where('subscription_id', $subscription->id)->orderBy('delivery_date', 'desc')->get()
            : [];

        // Note : On utilise 'dashboard' et non 'tableau de bord' pour le nom du fichier
        return view('dashboard', compact('subscription', 'deliveries'));
    }

    public function pauseSubscription($id)
    {
        $sub = Subscription::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $sub->update(['status' => 'paused']);
        
        return back()->with('status', 'Votre abonnement a été mis en pause.');
    }

    public function resumeSubscription($id)
    {
        $sub = Subscription::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $sub->update(['status' => 'active']);
        
        return back()->with('status', 'Votre abonnement est de nouveau actif !');
    }
    public function subscribe($box_id)
{
    $user = Auth::user();

    // 1. Vérifier si l'utilisateur est déjà abonné (optionnel : on peut autoriser plusieurs abonnements)
    $exists = \App\Models\Subscription::where('user_id', $user->id)->first();
    if ($exists) {
        return back()->with('error', 'Vous avez déjà un abonnement actif.');
    }

    // 2. Créer l'abonnement
    $subscription = \App\Models\Subscription::create([
        'user_id' => $user->id,
        'box_id' => $box_id,
        'status' => 'active',
        'next_delivery_at' => now()->addMonth(),
    ]);

    // 3. Créer automatiquement la première livraison en statut "En préparation"
    \App\Models\Delivery::create([
        'subscription_id' => $subscription->id,
        'delivery_date' => now()->addDays(5), // Livraison prévue dans 5 jours
        'status' => 'pending',
    ]);

    return redirect()->route('dashboard')->with('status', 'Félicitations ! Votre abonnement est activé.');
}
}