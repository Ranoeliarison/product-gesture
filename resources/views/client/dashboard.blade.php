<x-layouts.client title="Tableau de bord">

    <div class="mb-8">
        <h2 class="text-2xl font-bold text-slate-900">
            Bonjour, {{ $user->firstname ?? $user->name }} 👋
        </h2>
        <p class="mt-1 text-slate-500">Bienvenue dans votre espace client.</p>
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <a href="{{ route('client.products.index') }}"
           class="group flex flex-col gap-4 rounded-xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-indigo-200 hover:shadow-md">
            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 transition group-hover:bg-indigo-600 group-hover:text-white">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                </svg>
            </div>
            <div>
                <h3 class="font-semibold text-slate-800">Catalogue produits</h3>
                <p class="mt-0.5 text-sm text-slate-500">Parcourir tous les produits disponibles.</p>
            </div>
        </a>
    </div>

</x-layouts.client>
