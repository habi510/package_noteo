<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statut du paiement – MTN Mobile Money</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="reference-id" content="{{ $referenceId ?? '' }}">
    <meta name="check-url" content="{{ route('mtn-momo.payment.check-status', ['token' => $token]) }}">
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md mx-4">
        <div class="bg-white rounded-2xl shadow-xl p-8 text-center">
            <!-- Logo -->
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full mb-4" style="background-color:#FFC300;">
                <span class="text-2xl font-bold text-black">M</span>
            </div>

            <h1 class="text-xl font-bold text-gray-800 mb-6">Statut du paiement</h1>

            <!-- Zone de statut -->
            <div id="status-container">
                @if($transaction)
                    @if($transaction->status === 'SUCCESSFUL')
                        <x-mtn-momo::status-badge status="SUCCESSFUL" />
                        <p class="text-green-700 font-semibold text-lg mt-3">Paiement réussi !</p>
                        <p class="text-gray-500 text-sm mt-1">
                            Montant : {{ number_format($transaction->amount, 0, ',', ' ') }} {{ $transaction->currency }}
                        </p>
                        @if($transaction->paid_at)
                            <p class="text-gray-400 text-xs mt-1">{{ $transaction->paid_at->format('d/m/Y H:i:s') }}</p>
                        @endif
                    @elseif($transaction->status === 'FAILED')
                        <x-mtn-momo::status-badge status="FAILED" />
                        <p class="text-red-700 font-semibold text-lg mt-3">Paiement échoué</p>
                        <p class="text-gray-500 text-sm mt-1">Veuillez réessayer ou contacter le support.</p>
                    @else
                        <div id="pending-indicator">
                            <!-- Spinner -->
                            <div class="flex justify-center mb-4">
                                <div class="w-16 h-16 border-4 border-yellow-200 border-t-yellow-400 rounded-full animate-spin"></div>
                            </div>
                            <p class="text-yellow-700 font-semibold text-lg" id="status-text">Paiement en cours...</p>
                            <p class="text-gray-500 text-sm mt-1">
                                Veuillez confirmer le paiement sur votre téléphone MTN.
                            </p>
                            <p class="text-gray-400 text-xs mt-3" id="refresh-text">Vérification automatique dans <span id="countdown">5</span>s</p>
                        </div>
                    @endif
                @else
                    <div class="flex justify-center mb-4">
                        <div class="w-16 h-16 border-4 border-yellow-200 border-t-yellow-400 rounded-full animate-spin"></div>
                    </div>
                    <p class="text-yellow-700 font-semibold text-lg">En attente de confirmation...</p>
                @endif
            </div>

            @if($referenceId)
                <div class="mt-6 p-3 bg-gray-50 rounded-lg">
                    <p class="text-xs text-gray-400">Référence : <span class="font-mono text-gray-600">{{ $referenceId }}</span></p>
                </div>
            @endif

            <div class="mt-6">
                <a href="{{ route('mtn-momo.payment.show', ['token' => $token]) }}"
                   class="text-sm text-gray-400 hover:text-gray-600 underline">
                    ← Retour à la page de paiement
                </a>
            </div>
        </div>
    </div>

    @if($referenceId && isset($transaction) && $transaction && $transaction->isPending())
    <script>
        (function() {
            const referenceId = document.querySelector('meta[name="reference-id"]').content;
            const checkUrl    = document.querySelector('meta[name="check-url"]').content;
            let countdown = 5;
            let interval;

            function updateCountdown() {
                const el = document.getElementById('countdown');
                if (el) el.textContent = countdown;
            }

            function checkStatus() {
                if (!referenceId) return;

                fetch(checkUrl + '?reference_id=' + encodeURIComponent(referenceId), {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(r => r.json())
                .then(data => {
                    if (data.status === 'SUCCESSFUL') {
                        clearInterval(interval);
                        document.getElementById('status-container').innerHTML = `
                            <div class="flex justify-center mb-4">
                                <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center">
                                    <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                            </div>
                            <p class="text-green-700 font-semibold text-lg">Paiement réussi !</p>
                            <p class="text-gray-500 text-sm mt-1">Montant : ${data.amount} ${data.currency}</p>
                        `;
                    } else if (data.status === 'FAILED') {
                        clearInterval(interval);
                        document.getElementById('status-container').innerHTML = `
                            <div class="flex justify-center mb-4">
                                <div class="w-16 h-16 rounded-full bg-red-100 flex items-center justify-center">
                                    <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </div>
                            </div>
                            <p class="text-red-700 font-semibold text-lg">Paiement échoué</p>
                            <p class="text-gray-500 text-sm mt-1">Veuillez réessayer ou contacter le support.</p>
                        `;
                    }
                })
                .catch(() => {});
            }

            interval = setInterval(function() {
                countdown--;
                updateCountdown();
                if (countdown <= 0) {
                    countdown = 5;
                    checkStatus();
                }
            }, 1000);
        })();
    </script>
    @endif
</body>
</html>
