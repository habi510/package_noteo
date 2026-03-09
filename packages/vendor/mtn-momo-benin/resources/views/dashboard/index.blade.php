@extends('mtn-momo::dashboard.layout')

@section('title', 'Tableau de bord')
@section('page-title', 'Tableau de bord')

@section('content')
<!-- KPI Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Total transactions</p>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ number_format($totalTransactions) }}</p>
            </div>
            <div class="w-12 h-12 rounded-full flex items-center justify-center text-2xl" style="background-color:#FFC300;">💳</div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Montant collecté</p>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ number_format($totalCollected, 0, ',', ' ') }} <span class="text-base font-normal text-gray-500">XOF</span></p>
            </div>
            <div class="w-12 h-12 rounded-full flex items-center justify-center text-2xl" style="background-color:#FFC300;">💰</div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Taux de succès</p>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ $successRate }}<span class="text-base font-normal text-gray-500">%</span></p>
            </div>
            <div class="w-12 h-12 rounded-full flex items-center justify-center text-2xl" style="background-color:#FFC300;">📈</div>
        </div>
    </div>
</div>

<!-- Actions rapides -->
<div class="flex justify-between items-center mb-4">
    <h2 class="text-lg font-semibold text-gray-700">Transactions récentes</h2>
    <div class="flex gap-3">
        <a href="{{ route('mtn-admin.transactions.export') }}"
           class="inline-flex items-center gap-2 px-4 py-2 bg-gray-800 text-white rounded-lg text-sm hover:bg-gray-700 transition-colors">
            📥 Exporter CSV
        </a>
        <a href="{{ route('mtn-admin.links.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 text-black rounded-lg text-sm font-semibold hover:opacity-90 transition-colors"
           style="background-color:#FFC300;">
            + Créer un lien
        </a>
    </div>
</div>

<!-- Table des transactions -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-200">
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Client</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Montant</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Téléphone</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Plateforme</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Statut</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Date</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($recentTransactions as $transaction)
                <x-mtn-momo::transaction-row :transaction="$transaction" />
            @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-gray-400">
                        Aucune transaction pour le moment.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4 text-right">
    <a href="{{ route('mtn-admin.transactions.index') }}" class="text-sm text-yellow-600 hover:text-yellow-800 font-medium">
        Voir toutes les transactions →
    </a>
</div>

<script>
function refreshTransaction(id) {
    const btn = document.getElementById('btn-' + id);
    const row = document.getElementById('row-' + id);
    btn.disabled = true;
    btn.textContent = '...';

    fetch(`{{ url(config('mtn_momo.dashboard_prefix')) }}/transactions/${id}/refresh`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Erreur: ' + data.message);
            btn.disabled = false;
            btn.textContent = '🔄';
        }
    })
    .catch(() => {
        btn.disabled = false;
        btn.textContent = '🔄';
    });
}
</script>
@endsection
