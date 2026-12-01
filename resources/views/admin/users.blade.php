@extends('layouts.admin')

@section('title', 'Users Management — Bekiabe Portal')
@section('breadcrumb', 'Access Control › Users')

@section('header_actions')
    @if(auth()->user()->hasPermission('users.create'))
        <button type="button" data-modal-open="create-user-modal" class="cs-btn-primary text-xs">+ Add User</button>
    @endif
@endsection

@section('content')
    <div class="space-y-5 max-w-6xl mx-auto">
        <!-- Header -->
        <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-[var(--ict-border)]">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="text-xl font-bold tracking-tight text-[var(--ict-text)]">User Management</h1>
                    <span class="rounded-full bg-amber-700/10 text-amber-800 dark:text-amber-300 border border-amber-700/20 px-2.5 py-0.5 text-xs font-semibold">
                        {{ $users->count() }} Users
                    </span>
                </div>
                <p class="text-xs text-[var(--ict-muted)] mt-0.5">Manage portal accounts, assign roles (`admin`, `manager`, `user`), and configure direct permissions.</p>
            </div>
        </div>

        <!-- Filters -->
        <form method="GET" action="{{ route('admin.users.index') }}" class="cs-card p-4 grid grid-cols-1 sm:grid-cols-12 gap-3">
            <div class="sm:col-span-5">
                <input type="search" name="q" value="{{ $search }}" placeholder="Search username, full name, email..." class="cs-input">
            </div>
            <div class="sm:col-span-3">
                <select name="role" class="cs-input">
                    <option value="all">All Roles</option>
                    @foreach($roles as $r)
                        <option value="{{ $r->name }}" @selected($roleFilter === $r->name)>{{ $r->display_name }} ({{ $r->name }})</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2">
                <select name="status" class="cs-input">
                    <option value="all" @selected($statusFilter === 'all')>All Status</option>
                    <option value="active" @selected($statusFilter === 'active')>Active</option>
                    <option value="inactive" @selected($statusFilter === 'inactive')>Inactive</option>
                </select>
            </div>
            <div class="sm:col-span-2 flex gap-2">
                <button type="submit" class="cs-btn-secondary flex-1">Filter</button>
                @if($search !== '' || $roleFilter !== 'all' || $statusFilter !== 'all')
                    <a href="{{ route('admin.users.index') }}" class="cs-btn-secondary">Reset</a>
                @endif
            </div>
        </form>

        <!-- Users Table -->
        <div class="cs-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-amber-700/5 border-b border-[var(--ict-border)] text-xs text-[var(--ict-muted)]">
                        <tr>
                            <th class="text-left font-semibold px-4 py-3">User</th>
                            <th class="text-left font-semibold px-4 py-3">Role</th>
                            <th class="text-left font-semibold px-4 py-3">Department</th>
                            <th class="text-left font-semibold px-4 py-3">Status</th>
                            <th class="text-left font-semibold px-4 py-3">Last Login</th>
                            <th class="text-right font-semibold px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--ict-border)]">
                        @forelse($users as $u)
                            @php
                                $roleBadge = match(strtolower($u->role)) {
                                    'admin' => 'bg-amber-700/15 text-amber-900 dark:text-amber-200 border-amber-700/30',
                                    'manager' => 'bg-blue-600/10 text-blue-800 dark:text-blue-200 border-blue-600/25',
                                    default => 'bg-zinc-500/10 text-zinc-700 dark:text-zinc-300 border-zinc-500/25',
                                };
                            @endphp
                            <tr class="hover:bg-amber-700/5 transition-colors">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <span class="h-8 w-8 rounded-full bg-amber-700/15 text-amber-900 dark:text-amber-200 text-xs font-bold flex items-center justify-center shrink-0">
                                            {{ strtoupper(substr($u->full_name ?: $u->username, 0, 1)) }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="font-semibold text-[var(--ict-text)] truncate">{{ $u->full_name ?: $u->username }} <span class="text-xs font-normal text-[var(--ict-muted)]">({{ $u->username }})</span></p>
                                            <p class="text-xs text-[var(--ict-muted)] truncate">{{ $u->email ?: 'No email set' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex rounded-full border px-2.5 py-0.5 text-[11px] font-semibold uppercase tracking-wide {{ $roleBadge }}">
                                        {{ $u->role }}
                                    </span>
                                    @if($u->directPermissions->count() > 0)
                                        <span class="ml-1 text-[10px] text-[var(--ict-muted)]">+{{ $u->directPermissions->count() }} custom</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-xs text-[var(--ict-muted)] capitalize">{{ str_replace('_', ' ', $u->department ?: '—') }}</td>
                                <td class="px-4 py-3">
                                    @if(auth()->user()->hasPermission('users.edit') && $u->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.toggle', $u) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="inline-flex rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $u->is_active ? 'bg-emerald-600/10 text-emerald-700 dark:text-emerald-300 border-emerald-600/25' : 'bg-red-600/10 text-red-700 dark:text-red-300 border-red-600/25' }}">
                                                {{ $u->is_active ? 'Active' : 'Disabled' }}
                                            </button>
                                        </form>
                                    @else
                                        <span class="inline-flex rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $u->is_active ? 'bg-emerald-600/10 text-emerald-700 border-emerald-600/25' : 'bg-red-600/10 text-red-700 border-red-600/25' }}">
                                            {{ $u->is_active ? 'Active' : 'Disabled' }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-xs text-[var(--ict-muted)] whitespace-nowrap">{{ $u->last_login?->format('M d, H:i') ?? 'Never' }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                    @if(auth()->user()->hasPermission('users.edit'))
                                        <button type="button" data-modal-open="edit-user-{{ $u->id }}" class="text-xs font-semibold text-amber-800 dark:text-amber-300 hover:underline">Role &amp; Access</button>
                                        <button type="button" data-modal-open="reset-pw-{{ $u->id }}" class="text-xs font-medium text-[var(--ict-muted)] hover:text-[var(--ict-text)]">Password</button>
                                    @endif
                                    @if(auth()->user()->hasPermission('users.delete') && $u->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="inline" onsubmit="return confirm('Delete user {{ $u->username }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-medium text-red-600 hover:underline">Delete</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-10 text-center text-xs text-[var(--ict-muted)]">No matching users found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Edit User & Assign Role/Permissions Modals -->
    @foreach($users as $u)
        @php $directIds = $u->directPermissions->pluck('id')->all(); @endphp
        <div id="edit-user-{{ $u->id }}" data-modal class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs">
            <div class="cs-card w-full max-w-2xl p-6 space-y-4 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between border-b border-[var(--ict-border)] pb-3">
                    <h2 class="text-base font-bold">Manage User Access: {{ $u->full_name ?: $u->username }}</h2>
                    <button type="button" data-modal-close class="text-xs font-medium text-[var(--ict-muted)] hover:text-[var(--ict-text)]">Close</button>
                </div>
                <form method="POST" action="{{ route('admin.users.update', $u) }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium mb-1">Username *</label>
                            <input name="username" type="text" required value="{{ $u->username }}" class="cs-input">
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1">Full Name *</label>
                            <input name="full_name" type="text" required value="{{ $u->full_name }}" class="cs-input">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-medium mb-1">Email</label>
                            <input name="email" type="email" value="{{ $u->email }}" class="cs-input">
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1">Assigned Role *</label>
                            <select name="role" class="cs-input">
                                @foreach($roles as $r)
                                    <option value="{{ $r->name }}" @selected(strtolower($u->role) === strtolower($r->name))>{{ $r->display_name }} ({{ $r->name }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium mb-1">Department</label>
                            <select name="department" class="cs-input">
                                <option value="">None</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept }}" @selected($u->department === $dept)>{{ ucfirst(str_replace('_', ' ', $dept)) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <label class="flex items-center gap-2 text-xs">
                        <input type="checkbox" name="is_active" value="1" @checked($u->is_active) class="rounded border-[var(--ict-border)]">
                        <span>Account Active</span>
                    </label>

                    <!-- Direct Custom Permissions Override -->
                    <div class="border-t border-[var(--ict-border)] pt-3 space-y-2.5">
                        <p class="text-xs font-semibold">Additional Direct Permissions (optional override on top of Role)</p>
                        <div class="space-y-3 max-h-56 overflow-y-auto pr-1">
                            @foreach($groupedPermissions as $category => $perms)
                                <div class="rounded-lg border border-[var(--ict-border)] p-3 space-y-2">
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-amber-800 dark:text-amber-300">{{ $category }}</p>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5">
                                        @foreach($perms as $perm)
                                            <label class="flex items-center gap-2 text-xs cursor-pointer">
                                                <input type="checkbox" name="permissions[]" value="{{ $perm->id }}" @checked(in_array($perm->id, $directIds, true)) class="rounded border-[var(--ict-border)]">
                                                <span>{{ $perm->label }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-2 border-t border-[var(--ict-border)]">
                        <button type="button" data-modal-close class="cs-btn-secondary">Cancel</button>
                        <button type="submit" class="cs-btn-primary">Save Access Settings</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Reset Password Modal -->
        <div id="reset-pw-{{ $u->id }}" data-modal class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs">
            <div class="cs-card w-full max-w-sm p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-[var(--ict-border)] pb-3">
                    <h2 class="text-base font-bold">Reset Password: {{ $u->username }}</h2>
                    <button type="button" data-modal-close class="text-xs font-medium text-[var(--ict-muted)]">Close</button>
                </div>
                <form method="POST" action="{{ route('admin.users.password', $u) }}" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label class="block text-xs font-medium mb-1">New Password (min 6 chars) *</label>
                        <input name="password" type="text" value="admin123" required minlength="6" class="cs-input">
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" data-modal-close class="cs-btn-secondary">Cancel</button>
                        <button type="submit" class="cs-btn-primary">Reset Password</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

    <!-- Create User Modal -->
    <div id="create-user-modal" data-modal class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs">
        <div class="cs-card w-full max-w-lg p-6 space-y-4 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-[var(--ict-border)] pb-3">
                <h2 class="text-base font-bold">Create Portal User</h2>
                <button type="button" data-modal-close class="text-xs font-medium text-[var(--ict-muted)]">Close</button>
            </div>
            <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium mb-1">Username *</label>
                        <input name="username" type="text" required placeholder="e.g. dawit" class="cs-input">
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Full Name *</label>
                        <input name="full_name" type="text" required placeholder="Dawit Bekele" class="cs-input">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium mb-1">Email</label>
                        <input name="email" type="email" placeholder="dawit@bekiabe.com" class="cs-input">
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Initial Password *</label>
                        <input name="password" type="password" required minlength="6" placeholder="Minimum 6 characters" class="cs-input">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium mb-1">Role *</label>
                        <select name="role" class="cs-input">
                            @foreach($roles as $r)
                                <option value="{{ $r->name }}" @selected($r->name === 'user')>{{ $r->display_name }} ({{ $r->name }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Department</label>
                        <select name="department" class="cs-input">
                            <option value="">Select department</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept }}">{{ ucfirst(str_replace('_', ' ', $dept)) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <label class="flex items-center gap-2 text-xs">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-[var(--ict-border)]">
                    <span>Activate account immediately</span>
                </label>
                <div class="flex justify-end gap-2 pt-2 border-t border-[var(--ict-border)]">
                    <button type="button" data-modal-close class="cs-btn-secondary">Cancel</button>
                    <button type="submit" class="cs-btn-primary">Create User</button>
                </div>
            </form>
        </div>
    </div>
@endsection
