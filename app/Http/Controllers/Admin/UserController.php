<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $roleFilter = trim((string) $request->query('role', 'all'));
        $statusFilter = trim((string) $request->query('status', 'all'));

        $query = User::with('directPermissions');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                    ->orWhere('full_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('department', 'like', "%{$search}%");
            });
        }

        if ($roleFilter !== '' && $roleFilter !== 'all') {
            $query->where('role', $roleFilter);
        }

        if ($statusFilter === 'active') {
            $query->where('is_active', true);
        } elseif ($statusFilter === 'inactive') {
            $query->where('is_active', false);
        }

        $users = $query->orderBy('id')->get();
        $roles = Role::withCount('permissions')->orderBy('id')->get();
        $groupedPermissions = Permission::orderBy('id')->get()->groupBy('category');
        $departments = ['management', 'sales', 'marketing', 'finance', 'supply_chain', 'warehouse'];

        return view('admin.users', compact(
            'users',
            'roles',
            'groupedPermissions',
            'departments',
            'search',
            'roleFilter',
            'statusFilter'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $roleNames = Role::pluck('name')->all();

        $validated = $request->validate([
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', Rule::in($roleNames)],
            'department' => ['nullable', 'string', 'max:50'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $user = User::create([
            'username' => $validated['username'],
            'full_name' => $validated['full_name'],
            'email' => $validated['email'] ?? null,
            'password_hash' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'department' => $validated['department'] ?: null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "User \"{$user->username}\" created with {$user->role} role.");
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $roleNames = Role::pluck('name')->all();

        $validated = $request->validate([
            'username' => ['required', 'string', 'max:50', Rule::unique('users', 'username')->ignore($user->id)],
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in($roleNames)],
            'department' => ['nullable', 'string', 'max:50'],
            'is_active' => ['nullable', 'boolean'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        $user->update([
            'username' => $validated['username'],
            'full_name' => $validated['full_name'],
            'email' => $validated['email'] ?? null,
            'role' => $validated['role'],
            'department' => $validated['department'] ?: null,
            'is_active' => $user->id === Auth::id() ? true : $request->boolean('is_active', true),
        ]);

        $user->directPermissions()->sync($validated['permissions'] ?? []);

        return redirect()->route('admin.users.index')
            ->with('success', "Updated account & access for \"{$user->username}\".");
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'min:6'],
        ]);

        $user->update([
            'password_hash' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "Password reset for \"{$user->username}\".");
    }

    public function toggle(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'You cannot deactivate your own active session account.');
        }

        $user->update(['is_active' => ! $user->is_active]);

        return redirect()->route('admin.users.index')
            ->with('success', "User \"{$user->username}\" status updated.");
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'You cannot delete the currently signed-in account.');
        }

        $username = $user->username;
        $user->directPermissions()->detach();
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "User \"{$username}\" deleted.");
    }
}
