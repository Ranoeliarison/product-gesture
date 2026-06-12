<x-layouts.admin title="Nouveau mouvement de stock">

    <div class="mx-auto max-w-lg">
        <a href="{{ route('admin.stock.index') }}" class="mb-6 inline-flex text-sm text-slate-500 hover:text-slate-700">
            ← Retour aux mouvements
        </a>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <form method="POST" action="{{ route('admin.stock.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="product_id" class="mb-1.5 block text-sm font-medium text-slate-700">Produit <span class="text-red-500">*</span></label>
                    <select id="product_id" name="product_id" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 @error('product_id') border-red-400 @enderror">
                        <option value="">Sélectionner un produit</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                {{ $product->name }} (stock : {{ $product->stock_qte }})
                            </option>
                        @endforeach
                    </select>
                    @error('product_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-5">
                    <div>
                        <label for="type" class="mb-1.5 block text-sm font-medium text-slate-700">Type <span class="text-red-500">*</span></label>
                        <select id="type" name="type" required
                                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20">
                            <option value="in"  {{ old('type') === 'in'  ? 'selected' : '' }}>Entrée</option>
                            <option value="out" {{ old('type') === 'out' ? 'selected' : '' }}>Sortie</option>
                        </select>
                        @error('type') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="qte" class="mb-1.5 block text-sm font-medium text-slate-700">Quantité <span class="text-red-500">*</span></label>
                        <input type="number" id="qte" name="qte" value="{{ old('qte', 1) }}" min="1" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 @error('qte') border-red-400 @enderror">
                        @error('qte') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="mouvement_date" class="mb-1.5 block text-sm font-medium text-slate-700">Date du mouvement <span class="text-red-500">*</span></label>
                    <input type="datetime-local" id="mouvement_date" name="mouvement_date"
                           value="{{ old('mouvement_date', now()->format('Y-m-d\TH:i')) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 @error('mouvement_date') border-red-400 @enderror">
                    @error('mouvement_date') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">
                    <a href="{{ route('admin.stock.index') }}"
                       class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 transition">
                        Annuler
                    </a>
                    <button type="submit"
                            class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>

</x-layouts.admin>
