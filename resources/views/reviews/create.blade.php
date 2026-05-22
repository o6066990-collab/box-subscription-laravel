<x-app-layout>
    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-3xl shadow-sm border border-blue-100">
                <h2 class="text-2xl font-black text-blue-900 mb-2 tracking-tight">Votre avis compte</h2>
                <p class="text-slate-500 mb-8 italic text-sm">Comment s'est passée votre expérience avec la {{ $box->name }} ?</p>

                <form action="{{ route('review.store', $box->id) }}" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-widest">Note (sur 5)</label>
                        <select name="rating" class="w-full rounded-xl border-slate-200 text-amber-500 font-bold focus:ring-blue-500">
                            <option value="5">⭐⭐⭐⭐⭐ - Excellent</option>
                            <option value="4">⭐⭐⭐⭐ - Très bien</option>
                            <option value="3">⭐⭐⭐ - Moyen</option>
                            <option value="2">⭐⭐ - Déçu</option>
                            <option value="1">⭐ - Mauvais</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-widest">Commentaire</label>
                        <textarea name="comment" rows="4" class="w-full rounded-xl border-slate-200 focus:ring-blue-500" placeholder="Qu'avez-vous pensé des produits ?"></textarea>
                    </div>

                    <button type="submit" class="w-full bg-blue-700 text-white font-bold py-4 rounded-xl hover:bg-blue-800 transition shadow-lg uppercase tracking-widest text-sm">
                        Publier mon avis
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>