<?php

namespace App\Http\Controllers;

use App\Models\Box;
use App\Models\Subscription;
use App\Models\Delivery;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'active_subs' => Subscription::where('status', 'active')->count(),
            'total_revenue' => Subscription::join('boxes', 'subscriptions.box_id', '=', 'boxes.id')->sum('boxes.price'),
            'pending_deliveries' => Delivery::where('status', 'pending')->count(),
        ];

        $boxes = Box::all();
        $recent_subs = Subscription::with(['user', 'box'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'boxes', 'recent_subs'));
    }

    public function storeBox(Request $request)
{
    
    // 1. Validation stricte
    $request->validate([
        'name' => 'required|string|max:255',
        'price' => 'required|numeric|min:0',
        'category' => 'required',
        'description' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Max 2Mo
    ]);

    $data = $request->except('image');

    // 2. Gestion de l'image
    if ($request->hasFile('image')) {
        // Enregistre dans storage/app/public/boxes
        $path = $request->file('image')->store('boxes', 'public');
        $data['image'] = $path;
    }

    // 3. Création en base de données
    \App\Models\Box::create($data);

    return redirect()->route('admin.dashboard')->with('status', 'La box a été créée avec succès !');
}

    public function deleteBox($id) {
    \App\Models\Box::findOrFail($id)->delete();
    return back()->with('status', 'Box supprimée avec succès.');
}

public function manageDeliveries() {
    $deliveries = \App\Models\Delivery::with('subscription.user', 'subscription.box')->latest()->get();
    return view('admin.deliveries', compact('deliveries'));
}

public function updateDeliveryStatus(Request $request, $id) {
    $delivery = \App\Models\Delivery::findOrFail($id);
    $delivery->update(['status' => $request->status]);
    return back()->with('status', 'Statut de livraison mis à jour !');
}

public function manageSubscribers() {
    // On récupère tout le monde qui a une ligne dans la table subscriptions
    $subscribers = \App\Models\Subscription::with(['user', 'box'])->get();
    return view('admin.subscribers', compact('subscribers'));
}
}