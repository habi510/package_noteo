@extends('mtn-momo::dashboard.layout')

@section('title', 'Liens de paiement')
@section('page-title', 'Liens de paiement')

@section('content')
<div class="flex justify-between items-center mb-4">
    <p class="text-sm text-gray-500">{{ $links->total() }} lien(s) au total</p>
    <a href="{{ route('mtn-admin.links.create') }}"
       class="inline-flex items-center gap-2 px-4 py-2 text-black rounded-lg text-sm font-semibold hover:opacity-90 transition-colors"
       style="background-color:#FFC300;">
        + Créer un lien
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-200">
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Client</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Montant</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Statut</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Expiration</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Paiements</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Lien</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($links as $link)
                <tr>
                    <td class="px-4 py-3">
                        <p class="font-medium text-gray-800">{{ $link->prenom }} {{ $link->nom }}</p>
                        @if(!empty($link->services))
                            <p class="text-xs text-gray-400">{{ implode(', ', (array) $link->services) }}</p>
                        @endif
                    </td>
                    <td class="px-4 py-3 font-semibold text-gray-800">
                        {{ number_format($link->montant, 0, ',', ' ') }} XOF
                    </td>
                    <td class="px-4 py-3">
                        @if($link->is_used)
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">✅ Utilisé</span>
                        @elseif($link->isExpired())
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">⌛ Expiré</span>
                        @else
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">🟢 Actif</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-500">
                        {{ $link->expires_at ? $link->expires_at->format('d/m/Y') : '—' }}
                    </td>
                    <td class="px-4 py-3 text-center">
                        <span class="text-sm font-medium text-gray-700">{{ $link->transactions->count() }}</span>
                    </td>
                    <td class="px-4 py-3">
                        <a href="{{ route('mtn-momo.payment.show', ['token' => $link->token]) }}"
                           target="_blank"
                           class="text-xs text-yellow-600 hover:text-yellow-800 font-medium underline">
                            Ouvrir ↗
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-gray-400">
                        Aucun lien de paiement créé.
                        <a href="{{ route('mtn-admin.links.create') }}" class="text-yellow-600 underline ml-1">Créer le premier</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    @if($links->hasPages())
        <div class="px-4 py-3 border-t border-gray-100">
            {{ $links->links() }}
        </div>
    @endif
</div>
@endsection
