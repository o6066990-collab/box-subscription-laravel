<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ __('Mon Espace Client') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Notification de succès -->
            @if(session('status'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm mb-6 flex justify-between items-center" role="alert">
                    <p class="font-medium">{{ session('status') }}</p>
                    <button onclick="this.parentElement.remove()" class="text-green-700 font-bold">&times;</button>
                </div>
            @endif

            @if(!$subscription)
                <!-- CAS : PAS D'ABONNEMENT -->
                <div class="bg-white p-12 text-center rounded-2xl shadow-sm border border-blue-100">
                    <div class="w-20 h-20 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800">Vous n'avez pas encore d'abonnement</h3>
                    <p class="text-slate-500 mt-2 max-w-md mx-auto">Rejoignez la communauté BoxApp et recevez chaque mois une sélection de produits exclusifs directement chez vous.</p>
                    <a href="{{ route('home') }}" class="inline-block mt-8 bg-blue-700 text-white px-10 py-4 rounded-xl font-bold hover:bg-blue-800 transition transform hover:scale-105 shadow-lg">
                        Découvrir nos Box
                    </a>
                </div>
            @else
                <!-- CAS : ABONNEMENT ACTIF OU PAUSE -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    
                    <!-- COLONNE GAUCHE : CARTE ABONNEMENT -->
                    <div class="lg:col-span-1">
                        <div class="bg-white shadow-sm border border-blue-100 sm:rounded-2xl p-6 sticky top-24">
                            <h3 class="text-lg font-bold text-slate-800 mb-4 border-b pb-2">Mon Abonnement</h3>
                            
                            <div class="flex items-center justify-between mb-6">
                                <span class="px-3 py-1 {{ $subscription->status == 'active' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }} rounded-full text-xs font-bold uppercase tracking-wider">
                                    {{ $subscription->status == 'active' ? 'Actif' : 'En Pause' }}
                                </span>
                                <span class="text-blue-700 font-bold text-xl">
                                    {{ number_format($subscription->box->price, 0, ',', ' ') }} 
                                    <small class="text-xs font-bold">FCFA</small>
                                </span>
                            </div>

                            <div class="space-y-5">
                                <div>
                                    <p class="text-xs text-slate-400 uppercase font-bold tracking-widest">Box actuelle</p>
                                    <p class="font-semibold text-slate-700 text-lg">{{ $subscription->box->name }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400 uppercase font-bold tracking-widest">Prochaine livraison</p>
                                    <p class="font-semibold text-slate-700 italic">
                                        {{ \Carbon\Carbon::parse($subscription->next_delivery_at)->translatedFormat('d F Y') }}
                                    </p>
                                </div>
                            </div>

                            <div class="mt-10 space-y-3">
                                @if($subscription->status == 'active')
                                    <form action="{{ route('subscription.pause', $subscription->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full border-2 border-amber-200 text-amber-700 font-bold py-3 rounded-xl hover:bg-amber-50 transition flex items-center justify-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            Mettre en pause
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('subscription.resume', $subscription->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full bg-green-600 text-white font-bold py-3 rounded-xl hover:bg-green-700 transition shadow-md flex items-center justify-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            Reprendre l'abonnement
                                        </button>
                                    </form>
                                @endif
                                
                                <a href="{{ route('home') }}#catalogue" class="w-full bg-slate-100 text-slate-600 font-bold py-3 rounded-xl hover:bg-slate-200 transition inline-block text-center">
    Changer de formule
</a>
                            </div>
                        </div>
                    </div>

                    <!-- COLONNE DROITE : HISTORIQUE ET ACTIONS -->
                    <div class="lg:col-span-2 space-y-6">
                        
                        <!-- TABLEAU DES LIVRAISONS -->
                        <div class="bg-white shadow-sm border border-blue-100 sm:rounded-2xl overflow-hidden">
                            <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                                <h3 class="text-lg font-bold text-slate-800">Suivi de mes Box</h3>
                                <span class="text-sm text-slate-400 font-medium italic">Dernières expéditions</span>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead class="bg-slate-50/50 text-slate-400 text-xs uppercase tracking-widest font-bold">
                                        <tr>
                                            <th class="px-6 py-4">Date prévue / Réelle</th>
                                            <th class="px-6 py-4">N° de Suivi</th>
                                            <th class="px-6 py-4">Statut</th>
                                            <th class="px-6 py-4 text-right">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @forelse($deliveries as $delivery)
                                        <tr class="hover:bg-blue-50/30 transition">
                                            <td class="px-6 py-5 font-semibold text-slate-700">
                                                {{ \Carbon\Carbon::parse($delivery->delivery_date)->format('d/m/Y') }}
                                            </td>
                                            <td class="px-6 py-5">
                                                <span class="text-slate-500 font-mono bg-slate-100 px-2 py-1 rounded text-sm tracking-tight">
                                                    {{ $delivery->tracking_number ?? 'Bientôt disponible' }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-5">
                                                @if($delivery->status == 'delivered')
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700 border border-blue-200">
                                                        <span class="w-2 h-2 bg-blue-500 rounded-full mr-2"></span> Livrée
                                                    </span>
                                                @elseif($delivery->status == 'shipped')
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700 border border-amber-200">
                                                        <span class="w-2 h-2 bg-amber-500 rounded-full mr-2 animate-pulse"></span> Expédiée
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600">
                                                        En préparation
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-5 text-right">
                                                <a href="{{ route('box.show', $subscription->box->id) }}" class="text-blue-600 hover:text-blue-800 font-bold text-sm underline decoration-2">
    Détails
</a>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4" class="px-6 py-10 text-center text-slate-400 italic">
                                                Votre première box est en cours de préparation...
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- SECTION FEEDBACK RAPIDE -->
                        <div class="bg-amber-400 rounded-2xl p-8 flex flex-col md:flex-row items-center justify-between text-blue-900 shadow-lg relative overflow-hidden">
                            <!-- Décoration fond -->
                            <div class="absolute -right-10 -bottom-10 opacity-10 transform rotate-12">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-40 w-40" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 22 12 18.27 5.82 22 7 14.14l-5-4.87 6.91-1.01L12 2z"/></svg>
                            </div>

                            <div class="z-10 mb-6 md:mb-0 text-center md:text-left">
                                <h4 class="text-xl font-black uppercase tracking-tight">Partagez votre avis !</h4>
                                <p class="font-medium opacity-90">Avez-vous aimé les produits de votre dernière Box ?</p>
                            </div>
                            <div class="z-10 flex gap-2">
                                <a href="{{ route('review.create', $subscription->box->id) }}" class="bg-blue-900 text-white px-6 py-3 rounded-xl font-bold hover:bg-blue-800 transition shadow-md text-center">
    Laisser une note
</a>
                            </div>
                        </div>

                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>