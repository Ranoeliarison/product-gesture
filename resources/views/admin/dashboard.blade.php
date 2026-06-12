<x-layouts.admin title="Tableau de bord">

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Produits</p>
            <p class="mt-1 text-3xl font-bold text-slate-900">{{ $stats['products_count'] }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Catégories</p>
            <p class="mt-1 text-3xl font-bold text-slate-900">{{ $stats['categories_count'] }}</p>
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-6 xl:grid-cols-2">

        {{-- Derniers produits --}}
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <h2 class="font-semibold text-slate-800">Derniers produits</h2>
                <a href="{{ route('admin.products.index') }}" class="text-sm text-indigo-600 hover:underline">Voir tout</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($stats['recent_products'] as $product)
                    <div class="flex items-center justify-between px-5 py-3">
                        <div>
                            <p class="text-sm font-medium text-slate-800">{{ $product->name }}</p>
                            <p class="text-xs text-slate-400">SKU : {{ $product->sku }}</p>
                        </div>
                        <span class="text-sm font-semibold text-slate-700">{{ number_format($product->price, 2, ',', ' ') }} €</span>
                    </div>
                @empty
                    <p class="px-5 py-4 text-sm text-slate-400">Aucun produit.</p>
                @endforelse
            </div>
        </div>

        {{-- Derniers mouvements --}}
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <h2 class="font-semibold text-slate-800">Derniers mouvements</h2>
                <a href="{{ route('admin.stock.index') }}" class="text-sm text-indigo-600 hover:underline">Voir tout</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($stats['recent_mouvements'] as $mouvement)
                    <div class="flex items-center justify-between px-5 py-3">
                        <div>
                            <p class="text-sm font-medium text-slate-800">{{ $mouvement->product->name }}</p>
                            <p class="text-xs text-slate-400">{{ $mouvement->mouvement_date->format('d/m/Y') }}</p>
                        </div>
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold
                                     {{ $mouvement->type === 'in' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                            {{ $mouvement->type === 'in' ? '+' : '-' }}{{ $mouvement->qte }}
                        </span>
                    </div>
                @empty
                    <p class="px-5 py-4 text-sm text-slate-400">Aucun mouvement.</p>
                @endforelse
            </div>
        </div>

    </div>

</x-layouts.admin>
