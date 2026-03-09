<?php

namespace Vendor\MtnMomoBenin\Http\Controllers\Admin;

use Illuminate\Routing\Controller;
use Illuminate\Contracts\View\View;
use Vendor\MtnMomoBenin\Models\MtnTransaction;
use Vendor\MtnMomoBenin\Models\MtnPaymentLink;

class DashboardController extends Controller
{
    /**
     * GET /mtn-admin – Vue principale du tableau de bord.
     */
    public function index(): View
    {
        $totalTransactions = MtnTransaction::count();
        $totalCollected    = MtnTransaction::where('status', 'SUCCESSFUL')->sum('amount');
        $successCount      = MtnTransaction::where('status', 'SUCCESSFUL')->count();
        $successRate       = $totalTransactions > 0
            ? round(($successCount / $totalTransactions) * 100, 1)
            : 0;

        $recentTransactions = MtnTransaction::with('paymentLink')
            ->latest()
            ->take(10)
            ->get();

        return view('mtn-momo::dashboard.index', compact(
            'totalTransactions',
            'totalCollected',
            'successRate',
            'recentTransactions'
        ));
    }
}
