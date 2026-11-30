<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardRedirectController extends Controller
{
    /**
     * Redirige l'utilisateur connecté vers l'espace correspondant à son rôle.
     */
    public function __invoke(Request $request): RedirectResponse
    {
        $user = $request->user();

        return match (true) {
            $user->isAdmin() => redirect()->route('admin.dashboard'),
            $user->isManager() => redirect()->route('manager.dashboard'),
            default => redirect()->route('client.complexes.index'),
        };
    }
}
