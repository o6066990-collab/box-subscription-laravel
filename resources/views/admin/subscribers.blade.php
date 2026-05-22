<x-app-layout>
    <div class="flex min-h-screen bg-slate-50">
        <!-- Sidebar Identique au Dashboard -->
        <aside class="w-64 bg-blue-900 text-white hidden md:block flex-shrink-0">
            <div class="p-6 font-black text-xl italic">ADMIN <span class="text-amber-400">PANEL</span></div>
            <nav class="mt-6 px-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="block p-3 rounded-xl text-blue-200 hover:bg-blue-800">Tableau de bord</a>
                <a href="{{ route('admin.deliveries') }}" class="block p-3 rounded-xl text-blue-200 hover:bg-blue-800">Livraisons</a>
                <a href="{{ route('admin.subscribers') }}" class="block p-3 rounded-xl bg-blue-800 text-white shadow-lg">Abonnés</a>
            </nav>
        </aside>

        <main class="flex-1 p-8">
            <div class="max-w-6xl mx-auto">
                <div class="flex justify-between items-center mb-10">
                    <h2 class="text-2xl font-black text-blue-900 uppercase tracking-tighter">Gestion des Abonnés</h2>
                    <span class="bg-blue-100 text-blue-700 px-4 py-1 rounded-full font-bold text-sm">{{ $subscribers->count() }} clients</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($subscribers as $sub)
                    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition">
                        <div class="flex items-center space-x-4 mb-4">
                            <div class="w-12 h-12 bg-blue-50 rounded-full flex items-center justify-center text-blue-600 font-bold">
                                {{ substr($sub->user->name, 0, 1) }}
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-800">{{ $sub->user->name }}</h4>
                                <p class="text-xs text-slate-400 italic">{{ $sub->user->email }}</p>
                            </div>
                        </div>
                        
                        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase">Abonnement</p>
                                    <p class="font-bold text-blue-900">{{ $sub->box->name }}</p>
                                </div>
                                <span class="text-xs font-black text-blue-600">{{ number_format($sub->box->price, 0, ',', ' ') }} FCFA</span>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-between items-center">
                            <span class="px-3 py-1 {{ $sub->status == 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }} rounded-lg text-[10px] font-black uppercase">
                                {{ $sub->status }}
                            </span>
                            <p class="text-[10px] text-slate-400 font-bold italic">Depuis le {{ $sub->created_at->format('d/m/Y') }}</p>
                        </div>
                    </div>
                    @empty
                    <p class="col-span-full text-center py-10 text-slate-400 italic">Aucun abonné pour le moment.</p>
                    @endforelse
                </div>
            </div>
        </main>
    </div>
</x-app-layout>