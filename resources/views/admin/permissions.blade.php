@extends('layouts.admin')

@section('title', 'System Permissions — Bekiabe Portal')
@section('breadcrumb', 'Access Control › Permissions')

@section('header_actions')
    @if(auth()->user()->hasPermission('roles.view'))
        <a href="{{ route('admin.roles.index') }}" class="cs-btn-secondary text-xs">Configure Roles</a>
    @endif
@endsection

@section('content')
    <div class="space-y-6 max-w-6xl mx-auto">
        <div class="pb-3 border-b border-[var(--ict-border)]">
            <div class="flex flex-wrap items-center gap-2">
                <h1 class="text-xl font-bold tracking-tight text-[var(--ict-text)]">System Permissions Registry</h1>
                <span class="rounded-full bg-amber-700/10 text-amber-800 dark:text-amber-300 border border-amber-700/20 px-2.5 py-0.5 text-xs font-semibold">
                    {{ $total }} Defined
                </span>
            </div>
            <p class="text-xs text-[var(--ict-muted)] mt-0.5">All granular capabilities enforced across the Bekiabe Trading PLC Admin Portal and mapped across roles (`admin`, `manager`, `user`).</p>
        </div>

        <div class="space-y-4">
            @foreach($groupedPermissions as $category => $perms)
                <div class="cs-card overflow-hidden">
                    <div class="px-5 py-3 border-b border-[var(--ict-border)] bg-amber-700/5 flex flex-wrap items-center justify-between gap-2">
                        <h2 class="text-sm font-semibold text-[var(--ict-text)]">{{ $category }}</h2>
                        <span class="rounded-md border border-[var(--ict-border)] bg-[var(--ict-card)] px-2.5 py-0.5 text-xs font-mono text-[var(--ict-muted)]">
                            {{ $perms->count() }} Permissions
                        </span>
                    </div>
                    <div class="p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach($perms as $perm)
                            <div class="rounded-lg border border-[var(--ict-border)] bg-[var(--ict-bg)] p-3 space-y-1.5">
                                <div class="text-xs font-semibold text-[var(--ict-text)]">{{ $perm->label }}</div>
                                <div class="font-mono text-[10px] text-amber-800 dark:text-amber-300">{{ $perm->name }}</div>
                                <p class="text-[11px] text-[var(--ict-muted)] leading-snug">{{ $perm->description }}</p>
                                <div class="pt-1 flex flex-wrap gap-1">
                                    @foreach($perm->roles as $r)
                                        <span class="rounded bg-amber-700/10 px-1.5 py-0.5 text-[10px] font-semibold uppercase text-amber-900 dark:text-amber-200">{{ $r->name }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
