<x-layouts.client title="Catalogue">

    <div class="mb-8 flex items-center justify-between">
        <h2 class="text-2xl font-bold text-slate-900">Catalogue</h2>
        <form method="GET" action="{{ route('client.products.index') }}" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher un produit..."
                   class="rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20">
            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-700">
                Rechercher
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @forelse ($products as $product)
            <a href="{{ route('client.products.show', $product) }}"
               class="group flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm transition hover:border-indigo-200 hover:shadow-md">

                @if ($product->image_feature_path)
                    <img src="{{ Storage::url($product->image_feature_path) }}" alt="{{ $product->name }}"
                         class="h-48 w-full object-cover transition group-hover:opacity-90">
                @else
                    <div class="flex h-48 w-full items-center justify-center bg-slate-100 text-slate-300">
                        <svg class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                @endif

                <div class="flex flex-1 flex-col p-4">
                    <p class="text-xs text-slate-400">{{ $product->sku }}</p>
                    <h3 class="mt-1 font-semibold text-slate-800 group-hover:text-indigo-600 transition">{{ $product->name }}</h3>
                    @if ($product->description)
                        <p class="mt-1 line-clamp-2 text-xs text-slate-500">{{ $product->description }}</p>
                    @endif
                    <div class="mt-auto flex items-center justify-between pt-4">
                        <span class="text-lg font-bold text-slate-900">{{ number_format($product->price, 2, ',', ' ') }} €</span>
                        <span class="text-xs {{ $product->stock_qte > 0 ? 'text-emerald-600' : 'text-red-500' }}">
                            {{ $product->stock_qte > 0 ? 'En stock' : 'Rupture' }}
                        </span>
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-full py-16 text-center text-slate-400">
                Aucun produit trouvé.
            </div>
        @endforelse
    </div>

    <div class="mt-8">{{ $products->withQueryString()->links() }}</div>

</x-layouts.client>
