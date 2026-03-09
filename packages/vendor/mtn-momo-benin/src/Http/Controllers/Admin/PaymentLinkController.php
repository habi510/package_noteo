<?php

namespace Vendor\MtnMomoBenin\Http\Controllers\Admin;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller;
use Vendor\MtnMomoBenin\Http\Requests\CreatePaymentLinkRequest;
use Vendor\MtnMomoBenin\Models\MtnPaymentLink;
use Vendor\MtnMomoBenin\Services\PaymentLinkService;

class PaymentLinkController extends Controller
{
    public function __construct(private readonly PaymentLinkService $linkService) {}

    /**
     * GET /mtn-admin/links – Liste des liens de paiement.
     */
    public function index(): View
    {
        $links = MtnPaymentLink::with('transactions')->latest()->paginate(20);

        return view('mtn-momo::dashboard.links', compact('links'));
    }

    /**
     * GET /mtn-admin/links/create – Formulaire de création.
     */
    public function create(): View
    {
        return view('mtn-momo::dashboard.create-link');
    }

    /**
     * POST /mtn-admin/links – Stocker un nouveau lien.
     */
    public function store(CreatePaymentLinkRequest $request): RedirectResponse
    {
        $link = $this->linkService->create($request->validated());

        $url = route('mtn-momo.payment.show', ['token' => $link->token]);
        $safeUrl = e($url);

        return redirect()->route('mtn-admin.links.index')
            ->with('success', 'Lien créé avec succès : <a href="' . $safeUrl . '" target="_blank" class="underline">' . $safeUrl . '</a>');
    }
}
