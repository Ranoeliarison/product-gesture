<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Espace client' }} — Product Gesture</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans antialiased">

<nav class="sticky top-0 z-30 border-b border-slate-200 bg-white">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-6">
        <a href="{{ route('client.dashboard') }}" class="flex items-center gap-2">
            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-600">
                <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                </svg>
            </div>
            <span class="font-semibold text-slate-800">Product Gesture</span>
        </a>

        <div class="flex items-center gap-6">
            <a href="{{ route('client.products.index') }}"
               class="text-sm font-medium {{ request()->routeIs('client.products.*') ? 'text-indigo-600' : 'text-slate-500 hover:text-slate-800' }} transition-colors">
                Catalogue
            </a>

            @auth('client')
                <div class="flex items-center gap-3">
                    <span class="text-sm text-slate-500">{{ Auth::guard('client')->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="rounded-lg bg-slate-100 px-3 py-1.5 text-sm font-medium text-slate-600 transition-colors hover:bg-slate-200">
                            Déconnexion 
                        </button>
                    </form>
                </div>
            @else
                <a href="{{ route('client.login') }}"
                   class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-indigo-700">
                    Connexion
                </a>
            @endauth
        </div>
    </div>
</nav>

<main class="mx-auto max-w-7xl px-6 py-8">
    <x-shared.alert />
    {{ $slot }}
</main>

</body>
</html>
