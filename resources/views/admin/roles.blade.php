@extends('layouts.admin')

@section('title', 'Roles & Access Control — Bekiabe Portal')
@section('breadcrumb', 'Access Control › Roles')

@section('header_actions')
    @if(auth()->user()->hasPermission('roles.manage'))
        <button type="button" data-modal-open="create-role-modal" class="cs-btn-primary text-xs">+ Create Role</button>
    @endif
@endsection

@section('content')
    <div class="space-y-5 max-w-6xl mx-auto">
        <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-[var(--ict-border)]">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="text-xl font-bold tracking-tight text-[var(--ict-text)]">Roles &amp; Access Control</h1>
                    <span class="rounded-full bg-amber-700/10 text-amber-800 dark:text-amber-300 border border-amber-700/20 px-2.5 py-0.5 text-xs font-semibold">
                        {{ $roles->count() }} Roles
                    </span>
                </div>
                <p class="text-xs text-[var(--ict-muted)] mt-0.5">Define access policies for core roles (`admin`, `manager`, `user`) and custom portal roles.</p>
            </div>

            <form method="GET" action="{{ route('admin.roles.index') }}" class="flex gap-2">
                <input type="search" name="q" value="{{ $search }}" placeholder="Search roles..." class="cs-input w-48 sm:w-56">
                <button type="submit" class="cs-btn-secondary text-xs">Search</button>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($roles as $role)
                @php
                    $assignedCount = $userCounts[$role->name] ?? 0;
                    $roleColor = match($role->name) {
                        'admin' => 'bg-amber-700/12 text-amber-900 dark:text-amber-200 border-amber-700/30',
                        'manager' => 'bg-blue-600/10 text-blue-800 dark:text-blue-200 border-blue-600/25',
                        default => 'bg-emerald-600/10 text-emerald-800 dark:text-emerald-200 border-emerald-600/25',
                    };
                @endphp
                <div class="cs-card p-5 flex flex-col justify-between space-y-4">
                    <div class="space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <span class="inline-flex rounded-full border px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider {{ $roleColor }}">
                                    {{ $role->name }}
                                </span>
                                <h2 class="text-base font-bold text-[var(--ict-text)] mt-2">{{ $role->display_name }}</h2>
                            </div>
                            @if($role->is_system)
                                <span class="rounded-md bg-amber-700/10 px-2 py-0.5 text-[10px] font-semibold text-amber-800 dark:text-amber-300">System Role</span>
                            @endif
                        </div>

                        <p class="text-xs text-[var(--ict-muted)] leading-relaxed">{{ $role->description }}</p>

                        <div class="flex flex-wrap items-center gap-3 text-xs pt-1">
                            <span class="font-semibold text-[var(--ict-text)]">{{ $role->permissions->count() }} Permissions</span>
                            <span class="text-[var(--ict-border)]">&bull;</span>
                            <span class="text-[var(--ict-muted)]">{{ $assignedCount }} User{{ $assignedCount === 1 ? '' : 's' }}</span>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-[var(--ict-border)] flex items-center justify-between gap-2">
                        @if(auth()->user()->hasPermission('roles.manage'))
                            <button type="button" data-modal-open="edit-role-{{ $role->id }}" class="cs-btn-secondary text-xs flex-1">
                                Configure Permissions
                            </button>
                            @if(! $role->is_system)
                                <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" onsubmit="return confirm('Delete role {{ $role->display_name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg border border-red-300 px-3 py-2 text-xs font-medium text-red-600 hover:bg-red-50">Delete</button>
                                </form>
                            @endif
                        @else
                            <span class="text-xs text-[var(--ict-muted)]">Read-only view</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Edit Role Permissions Modals -->
    @foreach($roles as $role)
        @php $rolePermIds = $role->permissions->pluck('id')->all(); @endphp
        <div id="edit-role-{{ $role->id }}" data-modal class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs">
            <div class="cs-card w-full max-w-2xl p-6 space-y-4 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between border-b border-[var(--ict-border)] pb-3">
                    <h2 class="text-base font-bold">Configure Permissions: {{ $role->display_name }} ({{ $role->name }})</h2>
                    <button type="button" data-modal-close class="text-xs font-medium text-[var(--ict-muted)]">Close</button>
                </div>
                <form method="POST" action="{{ route('admin.roles.update', $role) }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-medium mb-1">Display Name *</label>
                        <input name="display_name" type="text" required value="{{ $role->display_name }}" class="cs-input">
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Description</label>
                        <textarea name="description" rows="2" class="cs-input">{{ $role->description }}</textarea>
                    </div>

                    <div class="space-y-3">
                        <p class="text-xs font-semibold">Module Permissions Matrix</p>
                        @foreach($groupedPermissions as $category => $perms)
                            <div class="rounded-lg border border-[var(--ict-border)] p-3.5 space-y-2">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-amber-800 dark:text-amber-300">{{ $category }}</p>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                    @foreach($perms as $perm)
                                        <label class="flex items-start gap-2 text-xs cursor-pointer">
                                            <input type="checkbox" name="permissions[]" value="{{ $perm->id }}" @checked(in_array($perm->id, $rolePermIds, true)) class="mt-0.5 rounded border-[var(--ict-border)]">
                                            <span>
                                                <span class="font-medium block">{{ $perm->label }}</span>
                                                <span class="font-mono text-[10px] text-[var(--ict-muted)]">{{ $perm->name }}</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex justify-end gap-2 pt-2 border-t border-[var(--ict-border)]">
                        <button type="button" data-modal-close class="cs-btn-secondary">Cancel</button>
                        <button type="submit" class="cs-btn-primary">Save Role Permissions</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

    <!-- Create Custom Role Modal -->
    <div id="create-role-modal" data-modal class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs">
        <div class="cs-card w-full max-w-2xl p-6 space-y-4 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-[var(--ict-border)] pb-3">
                <h2 class="text-base font-bold">Create Custom Role</h2>
                <button type="button" data-modal-close class="text-xs font-medium text-[var(--ict-muted)]">Close</button>
            </div>
            <form method="POST" action="{{ route('admin.roles.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium mb-1">Role Name *</label>
                    <input name="display_name" type="text" required placeholder="e.g. Sales Coordinator" class="cs-input">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Description</label>
                    <textarea name="description" rows="2" class="cs-input"></textarea>
                </div>

                <div class="space-y-3">
                    <p class="text-xs font-semibold">Assign Permissions</p>
                    @foreach($groupedPermissions as $category => $perms)
                        <div class="rounded-lg border border-[var(--ict-border)] p-3.5 space-y-2">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-amber-800 dark:text-amber-300">{{ $category }}</p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                @foreach($perms as $perm)
                                    <label class="flex items-start gap-2 text-xs cursor-pointer">
                                        <input type="checkbox" name="permissions[]" value="{{ $perm->id }}" class="mt-0.5 rounded border-[var(--ict-border)]">
                                        <span>
                                            <span class="font-medium block">{{ $perm->label }}</span>
                                            <span class="font-mono text-[10px] text-[var(--ict-muted)]">{{ $perm->name }}</span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="flex justify-end gap-2 pt-2 border-t border-[var(--ict-border)]">
                    <button type="button" data-modal-close class="cs-btn-secondary">Cancel</button>
                    <button type="submit" class="cs-btn-primary">Create Role</button>
                </div>
            </form>
        </div>
    </div>
@endsection
