<?php

namespace Vendor\MtnMomoBenin\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    /**
     * GET /mtn-admin/users – Liste des utilisateurs admin.
     */
    public function index(): View
    {
        $users = User::latest()->paginate(20);

        return view('mtn-momo::dashboard.users', compact('users'));
    }

    /**
     * POST /mtn-admin/users – Créer un nouvel utilisateur admin.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'password' => ['required', Password::min(8)->letters()->numbers()],
        ]);

        User::create([
            'name'     => $request->input('name'),
            'email'    => $request->input('email'),
            'password' => Hash::make($request->input('password')),
        ]);

        return redirect()->route('mtn-admin.users.index')
            ->with('success', 'Utilisateur créé avec succès.');
    }

    /**
     * DELETE /mtn-admin/users/{user} – Supprimer un utilisateur.
     */
    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $user->delete();

        return redirect()->route('mtn-admin.users.index')
            ->with('success', 'Utilisateur supprimé.');
    }
}
