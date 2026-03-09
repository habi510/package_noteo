<tr id="row-{{ $transaction->id }}">
    <td class="px-4 py-3">
        <div>
            <p class="font-medium text-gray-800">{{ $transaction->payer_firstname }} {{ $transaction->payer_name }}</p>
            @if(!empty($transaction->services))
                <p class="text-xs text-gray-400 mt-0.5">
                    {{ implode(', ', (array) $transaction->services) }}
                </p>
            @endif
        </div>
    </td>
    <td class="px-4 py-3">
        <span class="font-semibold text-gray-800">{{ number_format($transaction->amount, 0, ',', ' ') }}</span>
        <span class="text-xs text-gray-400">{{ $transaction->currency }}</span>
    </td>
    <td class="px-4 py-3 font-mono text-sm text-gray-600">{{ $transaction->phone_number }}</td>
    <td class="px-4 py-3">
        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
            📱 {{ $transaction->platform }}
        </span>
    </td>
    <td class="px-4 py-3">
        <x-mtn-momo::status-badge :status="$transaction->status" />
    </td>
    <td class="px-4 py-3 text-sm text-gray-500">
        {{ $transaction->created_at->format('d/m/Y') }}<br>
        <span class="text-xs text-gray-400">{{ $transaction->created_at->format('H:i') }}</span>
    </td>
    <td class="px-4 py-3">
        @if($transaction->isPending())
            <button
                id="btn-{{ $transaction->id }}"
                onclick="refreshTransaction({{ $transaction->id }})"
                class="text-xs px-2 py-1 rounded text-yellow-700 bg-yellow-50 hover:bg-yellow-100 transition-colors"
            >🔄</button>
        @endif
    </td>
</tr>
