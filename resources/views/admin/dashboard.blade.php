<x-app-layout>
    <div class="flex min-h-screen bg-slate-50">
        
        <!-- SIDEBAR -->
        <aside class="w-64 bg-blue-900 text-white hidden md:block flex-shrink-0">
            <div class="p-6">
                <h1 class="text-xl font-black tracking-tighter">ADMIN <span class="text-amber-400">PANEL</span></h1>
            </div>
            <nav class="mt-6 px-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center p-3 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-blue-800 text-white' : 'text-blue-200 hover:bg-blue-800' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                    Tableau de bord
                </a>
                <a href="{{ route('admin.deliveries') }}" class="flex items-center p-3 rounded-xl text-blue-200 hover:bg-blue-800 transition">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    Livraisons
                </a>
                <a href="{{ route('admin.subscribers') }}" class="flex items-center p-3 rounded-xl text-blue-200 hover:bg-blue-800 transition">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    Abonnés
                </a>
                <div class="pt-10">
                    <a href="{{ route('dashboard') }}" class="text-xs font-bold text-blue-400 uppercase px-3 tracking-widest">Retour au site</a>
                </div>
            </nav>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 p-8 overflow-y-auto">
            <div class="max-w-6xl mx-auto space-y-8">
                
                <!-- HEADER AVEC DEUX CARTES PAR LIGNE -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 flex items-center justify-between">
                        <div>
                            <p class="text-slate-400 text-sm font-bold uppercase tracking-widest">Revenu Total</p>
                            <p class="text-3xl font-black text-blue-900 mt-1">{{ number_format($stats['total_revenue'], 0, ',', ' ') }} <span class="text-sm">FCFA</span></p>
                        </div>
                        <div class="bg-blue-50 p-4 rounded-2xl text-blue-600">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3 3-1.343 3-3-1.343-3-3-3zM12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2z"></path></svg>
                        </div>
                    </div>

                    <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 flex items-center justify-between">
                        <div>
                            <p class="text-slate-400 text-sm font-bold uppercase tracking-widest">Abonnés Actifs</p>
                            <p class="text-3xl font-black text-slate-800 mt-1">{{ $stats['active_subs'] }}</p>
                        </div>
                        <div class="bg-green-50 p-4 rounded-2xl text-green-600">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- FORMULAIRE (Petit à gauche) -->
                    <div class="lg:col-span-1">
                        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
                            <h3 class="font-bold text-slate-800 mb-6">Nouvelle Box</h3>
                            <!-- Bloc pour afficher les erreurs de saisie -->
@if ($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-4 text-sm">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
                            <form action="{{ route('admin.boxes.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="text" name="name" placeholder="Nom de la box" class="w-full rounded-xl border-slate-200 focus:ring-blue-600" required>
                                <input type="number" name="price" placeholder="Prix (FCFA)" class="w-full rounded-xl border-slate-200" required>
                                <select name="category" class="w-full rounded-xl border-slate-200">
                                    <option value="Food">Food</option>
                                    <option value="Beauté">Beauté</option>
                                </select>
                                 <div>
        <label class="text-sm font-bold text-slate-600">Photo de la Box</label>
        <input type="file" name="image" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
    </div>

                                <textarea name="description" placeholder="Description courte" class="w-full rounded-xl border-slate-200" rows="3"></textarea>
                                <button class="w-full bg-blue-700 text-white font-bold py-3 rounded-xl hover:bg-blue-800 transition">Créer la Box</button>
                            </form>
                        </div>
                    </div>

                    <!-- TABLEAU DES BOX (Large à droite) -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                            <table class="w-full text-left">
                                <thead class="bg-slate-50 text-slate-400 text-xs font-bold uppercase tracking-widest">
                                    <tr>
                                        <th class="px-6 py-4">Nom</th>
                                        <th class="px-6 py-4 text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    @foreach($boxes as $box)
                                    <tr class="hover:bg-slate-50 transition">
                                        <td class="px-6 py-4">
                                            <p class="font-bold text-slate-700">{{ $box->name }}</p>
                                            <p class="text-xs text-blue-600 font-bold">{{ number_format($box->price, 0, ',', ' ') }} FCFA</p>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <form action="{{ route('admin.boxes.delete', $box->id) }}" method="POST" onsubmit="return confirm('Supprimer cette box ?')">
                                                @csrf @method('DELETE')
                                                <button class="text-red-500 text-sm font-bold">Supprimer</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>
</x-app-layout>