<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BoxApp - Vos box mensuelles préférées</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script> <!-- Pour le test rapide -->
</head>
<body class="bg-slate-50 font-sans text-slate-900">

    <!-- NAVIGATION -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-blue-700 underline decoration-amber-400">Box<span class="text-slate-800">App</span></span>
                </div>
                <div class="hidden md:flex space-x-8 items-center">
                    <a href="#" class="text-slate-600 hover:text-blue-700 transition">Nos Box</a>
                    <a href="#" class="text-slate-600 hover:text-blue-700 transition">Comment ça marche ?</a>
                    @if (Route::has('login'))
                        <div class="flex space-x-4">
                            <a href="{{ route('login') }}" class="text-blue-700 font-medium">Connexion</a>
                            <a href="{{ route('register') }}" class="bg-blue-700 text-white px-5 py-2 rounded-lg hover:bg-blue-800 transition shadow-md">S'abonner</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <header class="relative bg-blue-900 py-20 lg:py-32 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="lg:w-2/3">
                <h1 class="text-4xl lg:text-6xl font-extrabold text-white leading-tight">
                    Le bonheur livré <span class="text-amber-400">chaque mois</span> directement chez vous.
                </h1>
                <p class="mt-6 text-xl text-blue-100 max-w-2xl">
                    Découvrez une sélection exclusive de produits beauté, food et culturels soigneusement choisis pour vous. Sans engagement, plaisir garanti.
                </p>
                <div class="mt-10 flex flex-col sm:flex-row gap-4">
                    <a href="#catalogue" class="bg-amber-400 text-blue-900 font-bold px-8 py-4 rounded-xl text-center hover:scale-105 transition transform shadow-lg">
                        Découvrir les Box
                    </a>
                    <a href="#" class="border-2 border-white text-white font-bold px-8 py-4 rounded-xl text-center hover:bg-white hover:text-blue-900 transition">
                        En savoir plus
                    </a>
                </div>
            </div>
        </div>
        <!-- Décoration arrière plan -->
        <div class="absolute top-0 right-0 -mr-20 -mt-20 opacity-10">
            <svg width="600" height="600" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                <path fill="#FFFFFF" d="M44.7,-76.4C58.2,-69.2,70.1,-59,78.5,-46.3C86.9,-33.5,91.8,-18.3,90.4,-3.2C89.1,11.9,81.4,26.8,72,39.9C62.5,53,51.3,64.3,38,71.5C24.7,78.7,9.3,81.8,-5.5,80.1C-20.2,78.3,-34.4,71.7,-46.4,62.1C-58.4,52.5,-68.2,39.9,-75.1,25.7C-82,11.5,-86,0.3,-84.1,-13.4C-82.2,-27.1,-74.4,-43.3,-62.4,-53.8C-50.4,-64.3,-34.1,-69.1,-19.1,-74.4C-4.1,-79.6,9.6,-85.2,25.6,-83.7C41.6,-82.2,59.8,-73.7,44.7,-76.4Z" transform="translate(100 100)" />
            </svg>
        </div>
    </header>

    <!-- CATALOGUE SECTION -->
    <section id="catalogue" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="flex justify-between items-end mb-12">
            <div>
                <h2 class="text-3xl font-bold text-slate-900">Nos Box du Moment</h2>
                <p class="text-slate-500 mt-2">Choisissez l'univers qui vous correspond le mieux.</p>
            </div>
            <a href="#" class="text-blue-700 font-semibold hover:underline hidden sm:block">Voir tout le catalogue &rarr;</a>
        </div>

        <!-- GRID DES BOX DYNAMIQUE -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($boxes as $box)
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-2xl transition-all duration-300 group">
                <div class="h-56 bg-slate-200 relative overflow-hidden">
                    <!-- Image dynamique ou placeholder si vide -->
                    @if($box->image)
                        <img src="{{ asset('storage/' . $box->image) }}" alt="{{ $box->name }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    @else
                        <img src="https://source.unsplash.com/random/800x600?{{ $box->category }}" alt="{{ $box->name }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    @endif
                    
                    <span class="absolute top-4 left-4 bg-white/90 backdrop-blur px-4 py-1.5 rounded-full text-[10px] font-black text-blue-700 uppercase tracking-widest shadow-sm">
                        {{ $box->category }}
                    </span>
                </div>
                
                <div class="p-8">
                    <h3 class="text-xl font-black text-slate-800 tracking-tight">{{ $box->name }}</h3>
                    <p class="text-slate-500 mt-3 text-sm leading-relaxed line-clamp-2">
                        {{ $box->description }}
                    </p>
                    
                    <!-- Ancien bloc prix + flèche remplacé par le formulaire d'abonnement -->
                    <div class="mt-6">
                        @auth
                            <form action="{{ route('subscribe', $box->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full bg-blue-700 text-white font-bold py-3 rounded-xl hover:bg-blue-800 transition shadow-md">
                                    S'abonner ({{ number_format($box->price, 0, ',', ' ') }} FCFA)
                                </button>
                            </form>
                        @else
                            <a href="{{ route('register') }}" class="block w-full bg-slate-800 text-white text-center font-bold py-3 rounded-xl hover:bg-slate-900 transition">
                                S'inscrire pour s'abonner
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
            @empty
            <!-- Cas où il n'y a aucune box en base de données -->
            <div class="col-span-full text-center py-20">
                <p class="text-slate-400 italic">Notre catalogue est en cours de mise à jour. Revenez très bientôt !</p>
            </div>
            @endforelse
        </div>
    </section>

    <!-- SECTION COMMENT ÇA MARCHE -->
    <section class="bg-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-slate-900 mb-16">Comment ça marche ?</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <div>
                    <div class="w-16 h-16 bg-blue-100 text-blue-700 rounded-full flex items-center justify-center mx-auto mb-6 text-2xl font-bold">1</div>
                    <h4 class="text-xl font-bold mb-3 text-slate-800">Choisissez votre box</h4>
                    <p class="text-slate-500">Parmi nos différentes thématiques selon vos goûts.</p>
                </div>
                <div>
                    <div class="w-16 h-16 bg-blue-100 text-blue-700 rounded-full flex items-center justify-center mx-auto mb-6 text-2xl font-bold">2</div>
                    <h4 class="text-xl font-bold mb-3 text-slate-800">Abonnez-vous</h4>
                    <p class="text-slate-500">Formule mensuelle sans engagement, résiliable en un clic.</p>
                </div>
                <div>
                    <div class="w-16 h-16 bg-blue-100 text-blue-700 rounded-full flex items-center justify-center mx-auto mb-6 text-2xl font-bold">3</div>
                    <h4 class="text-xl font-bold mb-3 text-slate-800">Profitez !</h4>
                    <p class="text-slate-500">Recevez votre box chaque mois directement dans votre boîte aux lettres.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-slate-900 text-slate-400 py-12">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p>&copy; 2024 BoxApp Inc. Tous droits réservés.</p>
        </div>
    </footer>

</body>
</html>