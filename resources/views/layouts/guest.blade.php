<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'BoxApp') }}</title>

        <!-- Fonts & Scripts -->
        <script src="https://cdn.tailwindcss.com"></script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-blue-900 relative overflow-hidden">
            
            <!-- Décoration d'arrière-plan (Bulles bleues) -->
            <div class="absolute top-0 left-0 w-64 h-64 bg-blue-800 rounded-full -ml-32 -mt-32 opacity-50"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-700 rounded-full -mr-48 -mb-48 opacity-20"></div>

            <div class="z-10 text-center mb-8">
                <a href="/" class="text-3xl font-bold text-white underline decoration-amber-400 decoration-4">
                    Box<span class="text-blue-200">App</span>
                </a>
            </div>

            <div class="z-10 w-full sm:max-w-md mt-6 px-8 py-10 bg-white shadow-2xl overflow-hidden sm:rounded-2xl border border-blue-100">
                {{ $slot }}
            </div>

            <div class="z-10 mt-8 text-blue-200 text-sm">
                &copy; {{ date('Y') }} BoxApp - Livraison de bonheur à domicile.
            </div>
        </div>
    </body>
</html>