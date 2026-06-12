<x-layouts.admin title="Mouvements de stock">

    <div class="mb-6 flex justify-end">
        <a href="{{ route('admin.stock.create') }}"
           class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">
            + Nouveau mouvement
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Produit</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Date</th>
                    <th class="px-5 py-3 text-center text-xs font-semibold uppercase tracking-wide text-slate-500">Type</th>
                    <th class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Quantité</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($mouvements as $mouvement)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-5 py-3 text-sm font-medium text-slate-800">{{ $mouvement->product->name }}</td>
                        <td class="px-5 py-3 text-sm text-slate-500">{{ $mouvement->mouvement_date->format('d/m/Y H:i') }}</td>
                        <td class="px-5 py-3 text-center">
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold
                                         {{ $mouvement->type === 'in' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                {{ $mouvement->type === 'in' ? 'Entrée' : 'Sortie' }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-right text-sm font-semibold
                                   {{ $mouvement->type === 'in' ? 'text-emerald-600' : 'text-red-600' }}">
                            {{ $mouvement->type === 'in' ? '+' : '-' }}{{ $mouvement->qte }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-5 py-8 text-center text-sm text-slate-400">Aucun mouvement enregistré.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $mouvements->links() }}</div>

</x-layouts.admin>
