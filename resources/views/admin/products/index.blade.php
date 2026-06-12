<x-layouts.admin title="Produits">

    <div class="mb-6 flex items-center justify-between">
        <form method="GET" action="{{ route('admin.products.index') }}" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher..."
                   class="rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20">
            <button type="submit" class="rounded-lg bg-slate-100 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-200 transition">
                Rechercher
            </button>
        </form>
        <a href="{{ route('admin.products.create') }}"
           class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">
            + Nouveau produit
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Produit</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">SKU</th>
                    <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Prix</th>
                    <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Stock</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($products as $product)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-5 py-3">
                            <p class="text-sm font-medium text-slate-800">{{ $product->name }}</p>
                            @if ($product->description)
                                <p class="text-xs text-slate-400 line-clamp-1">{{ $product->description }}</p>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-sm text-slate-500">{{ $product->sku }}</td>
                        <td class="px-5 py-3 text-right text-sm font-medium text-slate-800">{{ number_format($product->price, 2, ',', ' ') }} €</td>
                        <td class="px-5 py-3 text-right">
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold
                                         {{ $product->stock_qte > 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                {{ $product->stock_qte }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.products.show', $product) }}"
                                   class="rounded px-2.5 py-1 text-xs font-medium text-slate-600 hover:bg-slate-100 transition">Voir</a>
                                <a href="{{ route('admin.products.edit', $product) }}"
                                   class="rounded px-2.5 py-1 text-xs font-medium text-indigo-600 hover:bg-indigo-50 transition">Modifier</a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                      onsubmit="return confirm('Supprimer ce produit ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="rounded px-2.5 py-1 text-xs font-medium text-red-600 hover:bg-red-50 transition">
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-sm text-slate-400">Aucun produit trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $products->withQueryString()->links() }}</div>

</x-layouts.admin>
