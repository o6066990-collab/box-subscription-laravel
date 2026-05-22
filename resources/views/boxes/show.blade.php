<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl p-8 border border-blue-100">
                <div class="flex flex-col md:flex-row gap-8">
                    <div class="w-full md:w-1/2 bg-slate-100 h-64 rounded-xl">
                        <!-- Image de la box -->
                    </div>
                    <div class="w-full md:w-1/2">
                        <h2 class="text-3xl font-bold text-blue-900">{{ $box->name }}</h2>
                        <p class="text-amber-600 font-bold text-2xl mt-2">{{ number_format($box->price, 0, ',', ' ') }} FCFA</p>
                        <p class="text-slate-600 mt-6 leading-relaxed">{{ $box->description }}</p>
                        
                        <div class="mt-8">
                            <h4 class="font-bold text-slate-800 mb-2">Contenu de ce mois :</h4>
                            <ul class="text-slate-500 list-disc list-inside space-y-1">
                                <li>Produit Premium 1</li>
                                <li>Produit Exclusif 2</li>
                                <li>Accessoire Surprise</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>