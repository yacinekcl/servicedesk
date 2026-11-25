<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Role;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    private const MESSAGES = [
        'last_name.required' => 'Le nom est obligatoire.',
        'last_name.max' => 'Le nom ne doit pas dépasser 100 caractères.',
        'first_name.required' => 'Le prénom est obligatoire.',
        'first_name.max' => 'Le prénom ne doit pas dépasser 100 caractères.',
        'sona.required' => 'Le Sona est obligatoire.',
        'sona.max' => 'Le Sona ne doit pas dépasser 50 caractères.',
        'sona.unique' => 'Ce Sona est déjà utilisé.',
        'email.required' => "L'adresse email est obligatoire.",
        'email.email' => "L'adresse email n'est pas valide.",
        'email.max' => "L'adresse email ne doit pas dépasser 255 caractères.",
        'email.unique' => 'Cette adresse email est déjà utilisée.',
        'password.required' => 'Le mot de passe est obligatoire.',
        'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
        'password.max' => 'Le mot de passe ne doit pas dépasser 255 caractères.',
        'role_id.required' => 'Le rôle est obligatoire.',
        'role_id.exists' => "Ce rôle n'existe pas.",
        'categories.*.exists' => "Une catégorie sélectionnée n'existe pas.",
    ];

    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $roleId = $request->query('role');
        $status = $request->query('status'); // active | inactive

        $users = User::with(['role', 'categories'])
            ->withCount('tickets')
            ->when($roleId, fn ($q) => $q->where('role_id', $roleId))
            ->when($status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($status === 'inactive', fn ($q) => $q->where('is_active', false))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('sona', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(15)
            ->withQueryString();

        return view('users.index', [
            'users' => $users,
            'roles' => Role::orderBy('name')->get(['id', 'name', 'handles_tickets']),
            'categories' => Category::orderBy('name')->get(['id', 'name']),
            'search' => $search,
            'roleId' => $roleId,
            'status' => $status,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validateWithBag('user', $this->rules(), self::MESSAGES);

        $role = Role::findOrFail($data['role_id']);

        $user = User::create([
            'last_name' => $data['last_name'],
            'first_name' => $data['first_name'],
            'sona' => $data['sona'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role_id' => $role->id,
            'is_active' => true,
        ]);

        $user->categories()->sync($role->handles_tickets ? ($data['categories'] ?? []) : []);

        return redirect()
            ->route('users.index')
            ->with('success', "L'utilisateur {$user->name} a été ajouté.");
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validateWithBag('user', $this->rules($user), self::MESSAGES);

        $role = Role::findOrFail($data['role_id']);

        // Garde-fou : le dernier administrateur actif garde un rôle administrateur
        if ($this->isLastActiveAdmin($user) && ! $role->is_admin) {
            return back()
                ->withInput()
                ->withErrors(
                    ['role_id' => "Impossible : cet utilisateur est le dernier administrateur actif."],
                    'user'
                );
        }

        $fields = [
            'last_name' => $data['last_name'],
            'first_name' => $data['first_name'],
            'sona' => $data['sona'],
            'email' => $data['email'],
            'role_id' => $role->id,
        ];

        if (! empty($data['password'])) {
            $fields['password'] = $data['password'];
        }

        $user->update($fields);
        $user->categories()->sync($role->handles_tickets ? ($data['categories'] ?? []) : []);

        return redirect()
            ->route('users.index')
            ->with('success', "L'utilisateur {$user->name} a été modifié.");
    }

    // Activer / désactiver un compte
    public function toggle(Request $request, User $user)
    {
        if ($user->is_active) {
            if ($user->id === $request->user()->id) {
                return back()->withErrors(['action' => 'Vous ne pouvez pas désactiver votre propre compte.']);
            }

            if ($this->isLastActiveAdmin($user)) {
                return back()->withErrors(['action' => 'Impossible : cet utilisateur est le dernier administrateur actif.']);
            }
        }

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', $user->is_active
            ? "Le compte de {$user->name} est activé."
            : "Le compte de {$user->name} est désactivé.");
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['action' => 'Vous ne pouvez pas supprimer votre propre compte.']);
        }

        if ($this->isLastActiveAdmin($user)) {
            return back()->withErrors(['action' => 'Impossible : cet utilisateur est le dernier administrateur actif.']);
        }

        $hasTickets = Ticket::where('user_id', $user->id)
            ->orWhere('assigned_to', $user->id)
            ->exists();

        if ($hasTickets) {
            return back()->withErrors([
                'action' => "{$user->name} est lié à des tickets et ne peut pas être supprimé. Désactivez son compte à la place.",
            ]);
        }

        $name = $user->name;
        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', "L'utilisateur {$name} a été supprimé.");
    }

    private function rules(?User $user = null): array
    {
        return [
            'last_name' => ['required', 'string', 'max:100'],
            'first_name' => ['required', 'string', 'max:100'],
            'sona' => ['required', 'string', 'max:50', Rule::unique('users', 'sona')->ignore($user?->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'password' => $user
                ? ['nullable', 'string', 'min:8', 'max:255']
                : ['required', 'string', 'min:8', 'max:255'],
            'role_id' => ['required', 'exists:roles,id'],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['exists:categories,id'],
        ];
    }

    // Cet utilisateur est-il le seul administrateur actif ?
    private function isLastActiveAdmin(User $user): bool
    {
        $user->loadMissing('role');

        if (! $user->is_active || ! $user->role->is_admin) {
            return false;
        }

        return ! User::where('is_active', true)
            ->where('id', '!=', $user->id)
            ->whereHas('role', fn ($q) => $q->where('is_admin', true))
            ->exists();
    }
}