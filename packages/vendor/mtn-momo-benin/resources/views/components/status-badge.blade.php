@props(['status'])

@php
$config = match(strtoupper($status)) {
    'SUCCESSFUL' => ['bg' => 'bg-green-100', 'text' => 'text-green-800', 'icon' => '✅', 'label' => 'Réussi'],
    'FAILED'     => ['bg' => 'bg-red-100',   'text' => 'text-red-800',   'icon' => '❌', 'label' => 'Échoué'],
    default      => ['bg' => 'bg-yellow-100','text' => 'text-yellow-800','icon' => '⏳', 'label' => 'En attente'],
};
@endphp

<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold {{ $config['bg'] }} {{ $config['text'] }}">
    {{ $config['icon'] }} {{ $config['label'] }}
</span>
