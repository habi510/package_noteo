<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') – MTN MOMO Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .sidebar-link { @apply flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium text-gray-300 hover:bg-gray-700 hover:text-white transition-colors; }
        .sidebar-link.active { @apply bg-yellow-500 text-black; }
    </style>
</head>
<body class="bg-gray-100">
<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-gray-900 flex-shrink-0">
        <div class="p-4 border-b border-gray-800">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-black text-lg" style="background-color:#FFC300;">M</div>
                <div>
                    <p class="text-white font-bold text-sm">MTN MOMO</p>
                    <p class="text-gray-400 text-xs">Administration</p>
                </div>
            </div>
        </div>
        <nav class="p-3 space-y-1">
            <a href="{{ route('mtn-admin.index') }}"
               class="sidebar-link {{ request()->routeIs('mtn-admin.index') ? 'active' : '' }}">
                📊 Tableau de bord
            </a>
            <a href="{{ route('mtn-admin.transactions.index') }}"
               class="sidebar-link {{ request()->routeIs('mtn-admin.transactions.*') ? 'active' : '' }}">
                💳 Transactions
            </a>
            <a href="{{ route('mtn-admin.links.index') }}"
               class="sidebar-link {{ request()->routeIs('mtn-admin.links.*') ? 'active' : '' }}">
                🔗 Liens de paiement
            </a>
            <a href="{{ route('mtn-admin.users.index') }}"
               class="sidebar-link {{ request()->routeIs('mtn-admin.users.*') ? 'active' : '' }}">
                👥 Utilisateurs
            </a>
        </nav>
        <div class="absolute bottom-0 w-64 p-3 border-t border-gray-800">
            <div class="flex items-center gap-3 px-2 py-2">
                <div class="w-8 h-8 rounded-full bg-gray-700 flex items-center justify-center text-gray-300 text-xs font-bold">
                    {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-white text-sm font-medium truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
                    <p class="text-gray-400 text-xs truncate">{{ auth()->user()->email ?? '' }}</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- Contenu principal -->
    <main class="flex-1 flex flex-col">
        <!-- Header -->
        <header class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
            <h1 class="text-xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h1>
            <div class="flex items-center gap-4">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-sm text-gray-500 hover:text-gray-700">
                        Déconnexion →
                    </button>
                </form>
            </div>
        </header>

        <!-- Alertes -->
        @if(session('success'))
            <div class="mx-6 mt-4 p-3 bg-green-50 border border-green-200 rounded-lg text-green-700 text-sm">
                {!! session('success') !!}
            </div>
        @endif
        @if(session('error'))
            <div class="mx-6 mt-4 p-3 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm">
                {{ session('error') }}
            </div>
        @endif

        <!-- Page content -->
        <div class="flex-1 p-6">
            @yield('content')
        </div>
    </main>
</div>
</body>
</html>
