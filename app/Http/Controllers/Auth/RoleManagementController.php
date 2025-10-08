<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class RoleManagementController extends Controller
{
    /**
     * Afficher la liste des utilisateurs avec leurs rôles
     */
    public function index()
    {
        $users = User::with('roles')->paginate(15);
        $roles = Role::all();
        
        return view('admin.users.roles', compact('users', 'roles'));
    }

    /**
     * Afficher le formulaire d'édition des rôles d'un utilisateur
     */
    public function edit(User $user)
    {
        $roles = Role::all();
        $userRoles = $user->roles->pluck('id')->toArray();
        
        return view('admin.users.edit-roles', compact('user', 'roles', 'userRoles'));
    }

    /**
     * Mettre à jour les rôles d'un utilisateur
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'roles' => 'array',
            'roles.*' => 'exists:roles,id'
        ]);

        $oldRoles = $user->roles->pluck('slug')->toArray();
        
        // Synchroniser les rôles
        $user->roles()->sync($request->roles ?? []);
        
        $newRoles = $user->fresh()->roles->pluck('slug')->toArray();

        // Enregistrer l'action
        Log::info('Rôles utilisateur mis à jour', [
            'admin_id' => auth()->id(),
            'target_user_id' => $user->id,
            'target_user_email' => $user->email,
            'old_roles' => $oldRoles,
            'new_roles' => $newRoles
        ]);

        return redirect()->route('admin.users.roles.index')
                        ->with('success', "Les rôles de {$user->name} ont été mis à jour avec succès.");
    }

    /**
     * Assigner rapidement un rôle à un utilisateur
     */
    public function assignRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|exists:roles,slug'
        ]);

        $role = Role::where('slug', $request->role)->first();
        
        if (!$user->roles->contains($role->id)) {
            $user->roles()->attach($role->id);
            
            Log::info('Rôle assigné', [
                'admin_id' => auth()->id(),
                'user_id' => $user->id,
                'role' => $request->role
            ]);

            return response()->json([
                'success' => true,
                'message' => "Rôle '{$role->name}' assigné à {$user->name}"
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => "L'utilisateur a déjà ce rôle"
        ]);
    }

    /**
     * Retirer un rôle d'un utilisateur
     */
    public function removeRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|exists:roles,slug'
        ]);

        $role = Role::where('slug', $request->role)->first();
        
        if ($user->roles->contains($role->id)) {
            $user->roles()->detach($role->id);
            
            Log::info('Rôle retiré', [
                'admin_id' => auth()->id(),
                'user_id' => $user->id,
                'role' => $request->role
            ]);

            return response()->json([
                'success' => true,
                'message' => "Rôle '{$role->name}' retiré de {$user->name}"
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => "L'utilisateur n'a pas ce rôle"
        ]);
    }

    /**
     * Obtenir les utilisateurs en attente d'approbation (sans rôles)
     */
    public function pendingUsers()
    {
        $pendingUsers = User::doesntHave('roles')->get();
        
        return view('admin.users.pending', compact('pendingUsers'));
    }

    /**
     * Approuver un utilisateur en lui assignant un rôle par défaut
     */
    public function approveUser(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|exists:roles,slug'
        ]);

        $role = Role::where('slug', $request->role)->first();
        $user->roles()->attach($role->id);

        Log::info('Utilisateur approuvé', [
            'admin_id' => auth()->id(),
            'approved_user_id' => $user->id,
            'approved_user_email' => $user->email,
            'assigned_role' => $request->role
        ]);

        return redirect()->back()
                        ->with('success', "{$user->name} a été approuvé avec le rôle '{$role->name}'");
    }

    /**
     * Rejeter/supprimer un utilisateur en attente
     */
    public function rejectUser(User $user)
    {
        Log::info('Utilisateur rejeté/supprimé', [
            'admin_id' => auth()->id(),
            'rejected_user_id' => $user->id,
            'rejected_user_email' => $user->email
        ]);

        $userName = $user->name;
        $user->delete();

        return redirect()->back()
                        ->with('success', "L'utilisateur {$userName} a été supprimé");
    }
}
