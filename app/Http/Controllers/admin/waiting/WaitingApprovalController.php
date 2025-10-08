<?php

namespace App\Http\Controllers\admin\waiting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Facade Auth
use App\Models\User;

class WaitingApprovalController extends Controller
{
    public function index()
    {
        /** @var User|null $user */
        $user = Auth::user(); // Type hint pour Intelephense

        // Si l'utilisateur n'est pas connecté, rediriger vers login
        if (!$user) {
            return redirect()->route('login');
        }

        // Vérifier si l'utilisateur a déjà un rôle
        if ($user->roles()->count() > 0) {
            return redirect()->route('dashboard');
        }

        return view('waiting-approval');
    }
}
