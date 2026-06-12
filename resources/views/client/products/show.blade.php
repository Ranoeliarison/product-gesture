<x-layouts.client title="{{ $product->name }}">

    <div class="mb-6">
        <a href="{{ route('client.products.index') }}" class="text-sm text-slate-500 hover:text-slate-700">
            ← Retour au catalogue
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="grid grid-cols-1 gap-0 lg:grid-cols-2">
            @if ($product->image_feature_path)
                <img src="{{ Storage::url($product->image_feature_path) }}" alt="{{ $product->name }}"
                     class="h-80 w-full object-cover lg:h-full">
            @else
                <div class="flex h-80 w-full items-center justify-center bg-slate-100 text-slate-300 lg:h-full">
                    <svg class="h-20 w-20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
            @endif

            <div class="flex flex-col justify-center p-8">
                <p class="text-sm text-slate-400">SKU : {{ $product->sku }}</p>
                <h1 class="mt-2 text-3xl font-bold text-slate-900">{{ $product->name }}</h1>

                @if ($product->description)
                    <p class="mt-4 text-slate-600 leading-relaxed">{{ $product->description }}</p>
                @endif

                <div class="mt-8 flex items-center gap-6">
                    <div>
                        <p class="text-sm text-slate-400">Prix</p>
                        <p class="text-3xl font-bold text-slate-900">{{ number_format($product->price, 2, ',', ' ') }} €</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-400">Disponibilité</p>
                        <p class="font-semibold {{ $product->stock_qte > 0 ? 'text-emerald-600' : 'text-red-600' }}">
                            {{ $product->stock_qte > 0 ? 'En stock (' . $product->stock_qte . ' unités)' : 'Rupture de stock' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-layouts.client>
