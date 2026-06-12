<x-layouts.admin title="Modifier — {{ $category->name }}">

    <div class="mx-auto max-w-md">
        <a href="{{ route('admin.categories.index') }}" class="mb-6 inline-flex text-sm text-slate-500 hover:text-slate-700">
            ← Retour aux catégories
        </a>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="space-y-5">
                @csrf @method('PUT')
                <div>
                    <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">Nom <span class="text-red-500">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required autofocus
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 @error('name') border-red-400 @enderror">
                    @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">
                    <a href="{{ route('admin.categories.index') }}"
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
