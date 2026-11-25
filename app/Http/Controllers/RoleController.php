<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    private const MESSAGES = [
        'name.required' => 'Le nom est obligatoire.',
        'name.max' => 'Le nom ne doit pas dépasser 100 caractères.',
        'name.unique' => 'Ce rôle existe déjà.',
        'description.max' => 'La description ne doit pas dépasser 255 caractères.',
        'scope.max' => 'Le périmètre ne doit pas dépasser 255 caractères.',
    ];

    public function index()
    {
        return view('roles.index', [
            'roles' => Role::withCount('users')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validateWithBag('create', [
            'name' => ['required', 'string', 'max:100', 'unique:roles,name'],
            'description' => ['nullable', 'string', 'max:255'],
            'scope' => ['nullable', 'string', 'max:255'],
        ], self::MESSAGES);

        $data['is_admin'] = $request->boolean('is_admin');
        $data['handles_tickets'] = $request->boolean('handles_tickets');

        $role = Role::create($data);

        return redirect()
            ->route('roles.index')
            ->with('success', "Le rôle « {$role->name} » a été ajouté.");
    }

    public function update(Request $request, Role $role)
    {
        $data = $request->validateWithBag('edit', [
            'name' => ['required', 'string', 'max:100', Rule::unique('roles', 'name')->ignore($role->id)],
            'description' => ['nullable', 'string', 'max:255'],
            'scope' => ['nullable', 'string', 'max:255'],
        ], self::MESSAGES);

        $data['is_admin'] = $request->boolean('is_admin');
        $data['handles_tickets'] = $request->boolean('handles_tickets');

        // Garde-fou : on ne retire pas l'accès administrateur
        // s'il ne reste aucun autre administrateur actif
        if ($role->is_admin && ! $data['is_admin'] && ! $this->otherActiveAdminExists($role)) {
            return back()
                ->withInput()
                ->withErrors(
                    ['is_admin' => "Impossible : il doit rester au moins un administrateur actif avec un autre rôle."],
                    'edit'
                );
        }

        $role->update($data);

        return redirect()
            ->route('roles.index')
            ->with('success', "Le rôle « {$role->name} » a été modifié.");
    }

    public function destroy(Role $role)
    {
        if ($role->users()->exists()) {
            return back()->withErrors([
                'delete' => "Le rôle « {$role->name} » est attribué à des utilisateurs et ne peut pas être supprimé.",
            ]);
        }

        $name = $role->name;
        $role->delete();

        return redirect()
            ->route('roles.index')
            ->with('success', "Le rôle « {$name} » a été supprimé.");
    }

    // Y a-t-il un utilisateur actif, avec un autre rôle administrateur ?
    private function otherActiveAdminExists(Role $role): bool
    {
        return User::where('is_active', true)
            ->whereHas('role', fn ($q) => $q->where('is_admin', true)->where('id', '!=', $role->id))
            ->exists();
    }
}