@extends('mtn-momo::dashboard.layout')

@section('title', 'Créer un lien de paiement')
@section('page-title', 'Créer un lien de paiement')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form action="{{ route('mtn-admin.links.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="nom" class="block text-sm font-medium text-gray-700 mb-1">Nom <span class="text-red-500">*</span></label>
                    <input type="text" id="nom" name="nom" value="{{ old('nom') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-yellow-400 focus:border-transparent outline-none"
                           required>
                    @error('nom') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="prenom" class="block text-sm font-medium text-gray-700 mb-1">Prénom <span class="text-red-500">*</span></label>
                    <input type="text" id="prenom" name="prenom" value="{{ old('prenom') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-yellow-400 focus:border-transparent outline-none"
                           required>
                    @error('prenom') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="montant" class="block text-sm font-medium text-gray-700 mb-1">Montant (XOF) <span class="text-red-500">*</span></label>
                <input type="number" id="montant" name="montant" value="{{ old('montant') }}"
                       min="1" step="1"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-yellow-400 focus:border-transparent outline-none"
                       required>
                @error('montant') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Services dynamiques -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Services</label>
                <div id="services-container" class="space-y-2">
                    @if(old('services'))
                        @foreach(old('services') as $service)
                            <div class="flex gap-2 service-row">
                                <input type="text" name="services[]" value="{{ $service }}"
                                       placeholder="Nom du service"
                                       class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-yellow-400 outline-none">
                                <button type="button" onclick="removeService(this)"
                                        class="px-3 py-2 bg-red-50 text-red-500 rounded-lg hover:bg-red-100 text-sm">✕</button>
                            </div>
                        @endforeach
                    @else
                        <div class="flex gap-2 service-row">
                            <input type="text" name="services[]"
                                   placeholder="Ex: Frais de scolarité"
                                   class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-yellow-400 outline-none">
                            <button type="button" onclick="removeService(this)"
                                    class="px-3 py-2 bg-red-50 text-red-500 rounded-lg hover:bg-red-100 text-sm">✕</button>
                        </div>
                    @endif
                </div>
                <button type="button" onclick="addService()"
                        class="mt-2 text-sm text-yellow-600 hover:text-yellow-800 font-medium">
                    + Ajouter un service
                </button>
                @error('services.*') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea id="description" name="description" rows="3"
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-yellow-400 focus:border-transparent outline-none"
                          placeholder="Description optionnelle du paiement...">{{ old('description') }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-6">
                <label for="expires_at" class="block text-sm font-medium text-gray-700 mb-1">
                    Date d'expiration
                    <span class="text-gray-400 font-normal">(optionnel, défaut : {{ config('mtn_momo.link_expiry_days') }} jours)</span>
                </label>
                <input type="datetime-local" id="expires_at" name="expires_at" value="{{ old('expires_at') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-yellow-400 focus:border-transparent outline-none">
                @error('expires_at') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-3">
                <button type="submit"
                        class="flex-1 py-3 font-semibold rounded-lg text-sm text-black hover:opacity-90 transition-opacity"
                        style="background-color:#FFC300;">
                    Créer le lien de paiement
                </button>
                <a href="{{ route('mtn-admin.links.index') }}"
                   class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg text-sm hover:bg-gray-50 transition-colors">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function addService() {
    const container = document.getElementById('services-container');
    const div = document.createElement('div');
    div.className = 'flex gap-2 service-row';
    div.innerHTML = `
        <input type="text" name="services[]" placeholder="Nom du service"
               class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-yellow-400 outline-none">
        <button type="button" onclick="removeService(this)"
                class="px-3 py-2 bg-red-50 text-red-500 rounded-lg hover:bg-red-100 text-sm">✕</button>
    `;
    container.appendChild(div);
}

function removeService(btn) {
    const rows = document.querySelectorAll('.service-row');
    if (rows.length > 1) {
        btn.closest('.service-row').remove();
    }
}
</script>
@endsection
