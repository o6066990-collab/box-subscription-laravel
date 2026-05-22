<x-app-layout>
    <div class="flex min-h-screen bg-slate-50">
        <!-- Re-inclure le Sidebar ici (ou faire un layout commun plus tard) -->
        <aside class="w-64 bg-blue-900 text-white hidden md:block">
            <div class="p-6 font-black text-xl italic">ADMIN <span class="text-amber-400">PANEL</span></div>
            <nav class="mt-6 px-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="block p-3 rounded-xl text-blue-200 hover:bg-blue-800">Tableau de bord</a>
                <a href="{{ route('admin.deliveries') }}" class="block p-3 rounded-xl bg-blue-800 text-white">Livraisons</a>
                <a href="{{ route('admin.subscribers') }}" class="block p-3 rounded-xl text-blue-200 hover:bg-blue-800">Abonnés</a>
            </nav>
        </aside>

        <main class="flex-1 p-8">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-2xl font-bold text-blue-900 mb-8 text-center uppercase tracking-widest">Gestion des Expéditions</h2>

                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                    <table class="w-full text-left">
                        <thead class="bg-slate-50 text-slate-400 text-xs font-bold uppercase tracking-widest">
                            <tr>
                                <th class="px-6 py-4">Client / Box</th>
                                <th class="px-6 py-4">Date prévue</th>
                                <th class="px-6 py-4">Statut actuel</th>
                                <th class="px-6 py-4 text-right">Mettre à jour</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($deliveries as $delivery)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-4">
                                    <p class="font-bold text-slate-800">{{ $delivery->subscription->user->name }}</p>
                                    <p class="text-xs text-blue-600">{{ $delivery->subscription->box->name }}</p>
                                </td>
                                <td class="px-6 py-4 text-slate-500 font-medium">
                                    {{ \Carbon\Carbon::parse($delivery->delivery_date)->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold 
                                        {{ $delivery->status == 'delivered' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                                        {{ ucfirst($delivery->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <form action="{{ route('admin.deliveries.update', $delivery->id) }}" method="POST" class="flex gap-2 justify-end">
                                        @csrf
                                        <select name="status" class="text-xs rounded-lg border-slate-200 focus:ring-blue-500">
                                            <option value="pending" {{ $delivery->status == 'pending' ? 'selected' : '' }}>En attente</option>
                                            <option value="shipped" {{ $delivery->status == 'shipped' ? 'selected' : '' }}>Expédiée</option>
                                            <option value="delivered" {{ $delivery->status == 'delivered' ? 'selected' : '' }}>Livrée</option>
                                        </select>
                                        <button class="bg-blue-700 text-white px-3 py-1 rounded-lg text-xs font-bold">OK</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</x-app-layout>