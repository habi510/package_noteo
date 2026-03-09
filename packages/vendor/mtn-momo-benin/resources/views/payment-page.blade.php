<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement MTN Mobile Money</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        mtn: { yellow: '#FFC300', black: '#000000' }
                    }
                }
            }
        }
    </script>
    <style>
        .btn-mtn { background-color: #FFC300; color: #000000; }
        .btn-mtn:hover { background-color: #e6af00; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center py-8">
    <div class="w-full max-w-lg mx-4">
        <!-- Logo et en-tête -->
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-mtn-yellow mb-3" style="background-color:#FFC300;">
                <span class="text-3xl font-bold text-black">M</span>
            </div>
            <h1 class="text-2xl font-bold text-gray-800">MTN Mobile Money</h1>
            <p class="text-gray-500 text-sm">Paiement sécurisé</p>
        </div>

        <!-- Carte de paiement -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Bannière MTN -->
            <div class="px-6 py-4" style="background-color:#FFC300;">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm font-medium text-black opacity-70">Client</p>
                        <h2 class="text-xl font-bold text-black">{{ $link->prenom }} {{ $link->nom }}</h2>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-medium text-black opacity-70">Montant</p>
                        <p class="text-2xl font-bold text-black">
                            {{ number_format($link->montant, 0, ',', ' ') }} XOF
                        </p>
                    </div>
                </div>
            </div>

            <!-- Détails -->
            <div class="px-6 py-4 border-b border-gray-100">
                @if(!empty($link->services))
                    <div class="mb-3">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Services</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($link->services as $service)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                    {{ $service }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($link->description)
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Description</p>
                        <p class="text-gray-700 text-sm">{{ $link->description }}</p>
                    </div>
                @endif

                @if($link->expires_at)
                    <div class="mt-3">
                        <p class="text-xs text-gray-400">
                            Expire le : {{ $link->expires_at->format('d/m/Y à H:i') }}
                        </p>
                    </div>
                @endif
            </div>

            <!-- Formulaire de paiement -->
            <div class="px-6 py-6">
                @if(session('error'))
                    <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('mtn-momo.payment.process', ['token' => $link->token]) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="phone_number" class="block text-sm font-semibold text-gray-700 mb-2">
                            Numéro MTN Mobile Money
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 text-sm">🇧🇯</span>
                            </div>
                            <input
                                type="tel"
                                id="phone_number"
                                name="phone_number"
                                value="{{ old('phone_number') }}"
                                placeholder="229 97 00 00 00"
                                class="w-full pl-10 pr-4 py-3 border @error('phone_number') border-red-400 @else border-gray-300 @enderror rounded-xl focus:ring-2 focus:ring-yellow-400 focus:border-transparent outline-none text-lg"
                                maxlength="11"
                                pattern="229[0-9]{8}"
                                required
                            >
                        </div>
                        @error('phone_number')
                            <p class="mt-1 text-red-500 text-xs">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-gray-400 text-xs">Format : 229 suivi de 8 chiffres (ex: 22997000000)</p>
                    </div>

                    <div class="mb-4 p-4 bg-gray-50 rounded-xl">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Montant à payer :</span>
                            <span class="text-lg font-bold text-gray-800">
                                {{ number_format($link->montant, 0, ',', ' ') }} XOF
                            </span>
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="w-full btn-mtn font-bold py-4 px-6 rounded-xl text-lg transition-all duration-200 transform hover:scale-[1.01] focus:outline-none focus:ring-4 focus:ring-yellow-300"
                        style="background-color:#FFC300; color:#000000;"
                    >
                        💳 Payer maintenant
                    </button>
                </form>
            </div>

            <div class="px-6 pb-4 text-center">
                <p class="text-xs text-gray-400">
                    🔒 Paiement sécurisé par MTN Mobile Money Bénin
                </p>
            </div>
        </div>
    </div>
</body>
</html>
