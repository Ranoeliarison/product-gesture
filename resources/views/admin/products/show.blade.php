<x-layouts.admin title="{{ $product->name }}">

    <div class="mx-auto max-w-3xl">
        <div class="mb-6 flex items-center justify-between">
            <a href="{{ route('admin.products.index') }}" class="text-sm text-slate-500 hover:text-slate-700">
                ← Retour aux produits
            </a>
            <a href="{{ route('admin.products.edit', $product) }}"
               class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">
                Modifier
            </a>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex gap-6">
                @if ($product->image_feature_path)
                    <img src="{{ Storage::url($product->image_feature_path) }}" alt="{{ $product->name }}"
                         class="h-32 w-32 shrink-0 rounded-xl object-cover">
                @else
                    <div class="flex h-32 w-32 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-400">
                        <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                @endif
                <div class="flex-1">
                    <h2 class="text-xl font-bold text-slate-900">{{ $product->name }}</h2>
                    <p class="mt-0.5 text-sm text-slate-400">SKU : {{ $product->sku }}</p>
                    @if ($product->description)
                        <p class="mt-3 text-sm text-slate-600">{{ $product->description }}</p>
                    @endif
                    <div class="mt-4 flex items-center gap-6">
                        <div>
                            <p class="text-xs text-slate-400">Prix</p>
                            <p class="text-lg font-bold text-slate-900">{{ number_format($product->price, 2, ',', ' ') }} €</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400">Stock</p>
                            <p class="text-lg font-bold {{ $product->stock_qte > 0 ? 'text-emerald-600' : 'text-red-600' }}">
                                {{ $product->stock_qte }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Historique des mouvements --}}
        <div class="mt-6 rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <h3 class="font-semibold text-slate-800">Historique des mouvements</h3>
                <a href="{{ route('admin.stock.create') }}" class="text-sm text-indigo-600 hover:underline">+ Nouveau mouvement</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($mouvements as $mouvement)
                    <div class="flex items-center justify-between px-5 py-3">
                        <span class="text-sm text-slate-600">{{ $mouvement->mouvement_date->format('d/m/Y H:i') }}</span>
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold
                                     {{ $mouvement->type === 'in' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                            {{ $mouvement->type === 'in' ? 'Entrée +' : 'Sortie -' }}{{ $mouvement->qte }}
                        </span>
                    </div>
                @empty
                    <p class="px-5 py-4 text-sm text-slate-400">Aucun mouvement enregistré.</p>
                @endforelse
            </div>
            <div class="p-4">{{ $mouvements->links() }}</div>
        </div>
    </div>

</x-layouts.admin>
