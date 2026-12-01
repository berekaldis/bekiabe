@extends('layouts.admin')

@section('title', 'Company Settings — Admin Workspace')
@section('breadcrumb', 'Company Settings')

@section('content')
    <div class="space-y-8 max-w-5xl">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-zinc-950">Company Profile &amp; Governance</h1>
            <p class="text-sm text-zinc-500">Update public company identity, contact desk info, org structure, and administrator credentials.</p>
        </div>

        <!-- Company Info Form -->
        <div class="cs-card p-6 space-y-5">
            <h2 class="text-base font-semibold text-zinc-950 border-b border-zinc-200 pb-3">Public Profile &amp; Contact Information</h2>
            <form method="POST" action="{{ route('admin.settings.company') }}" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Company Name *</label>
                        <input name="name" type="text" required value="{{ old('name', $company?->name ?? 'Bekiabe Trading PLC') }}" class="cs-input">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Official Motto</label>
                        <input name="motto" type="text" value="{{ old('motto', $company?->motto ?? 'Peaceful Progress, Trusted Quality') }}" class="cs-input">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Established Year</label>
                        <input name="established" type="text" value="{{ old('established', $company?->established) }}" class="cs-input">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Phone</label>
                        <input name="phone" type="text" value="{{ old('phone', $company?->phone) }}" class="cs-input">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Email</label>
                        <input name="email" type="email" value="{{ old('email', $company?->email) }}" class="cs-input">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Location</label>
                        <input name="location" type="text" value="{{ old('location', $company?->location) }}" class="cs-input">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Operating Hours</label>
                        <input name="hours" type="text" value="{{ old('hours', $company?->hours) }}" class="cs-input">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-zinc-700 mb-1">Company Overview</label>
                    <textarea name="description" rows="3" class="cs-input">{{ old('description', $company?->description) }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Vision Statement</label>
                        <textarea name="vision" rows="3" class="cs-input">{{ old('vision', $company?->vision) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Mission Statement</label>
                        <textarea name="mission" rows="3" class="cs-input">{{ old('mission', $company?->mission) }}</textarea>
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="cs-btn-primary">Save Company Settings</button>
                </div>
            </form>
        </div>

        <!-- Organizational Structure -->
        <div class="cs-card p-6 space-y-5">
            <h2 class="text-base font-semibold text-zinc-950 border-b border-zinc-200 pb-3">Organizational Chart</h2>
            <form method="POST" action="{{ route('admin.settings.structure.store') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                @csrf
                <div class="sm:col-span-5">
                    <label class="block text-xs font-medium text-zinc-700 mb-1">Position Title *</label>
                    <input name="position" type="text" required placeholder="e.g. Logistics Supervisor" class="cs-input">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-zinc-700 mb-1">Tier Level *</label>
                    <input name="level" type="number" min="1" max="10" value="3" required class="cs-input">
                </div>
                <div class="sm:col-span-3">
                    <label class="block text-xs font-medium text-zinc-700 mb-1">Reports To</label>
                    <input name="reports_to" type="text" placeholder="Operations Manager" class="cs-input">
                </div>
                <div class="sm:col-span-2">
                    <button type="submit" class="cs-btn-secondary w-full">Add Role</button>
                </div>
            </form>

            <div class="divide-y divide-zinc-100 border border-zinc-200 rounded-lg overflow-hidden">
                @forelse($structure as $node)
                    <div class="px-4 py-2.5 bg-white flex items-center justify-between text-sm">
                        <div>
                            <span class="inline-block rounded bg-zinc-100 px-2 py-0.5 text-[11px] font-semibold text-zinc-700 mr-2">Tier {{ $node->level }}</span>
                            <span class="font-medium text-zinc-950">{{ $node->position }}</span>
                            @if($node->reports_to)
                                <span class="text-xs text-zinc-500 ml-2">&rarr; {{ $node->reports_to }}</span>
                            @endif
                        </div>
                        <form method="POST" action="{{ route('admin.settings.structure.destroy', $node) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-medium text-red-600 hover:text-red-800">Remove</button>
                        </form>
                    </div>
                @empty
                    <p class="p-4 text-xs text-zinc-500">No organizational structure entries found.</p>
                @endforelse
            </div>
        </div>

        <!-- Password Update -->
        <div class="cs-card p-6 space-y-4">
            <h2 class="text-base font-semibold text-zinc-950 border-b border-zinc-200 pb-3">Update Administrator Password</h2>
            <form method="POST" action="{{ route('admin.settings.password') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-medium text-zinc-700 mb-1">Current Password *</label>
                    <input name="current_password" type="password" required class="cs-input">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-700 mb-1">New Password *</label>
                    <input name="password" type="password" required class="cs-input">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-700 mb-1">Confirm New Password *</label>
                    <input name="password_confirmation" type="password" required class="cs-input">
                </div>
                <div class="sm:col-span-3 flex justify-end">
                    <button type="submit" class="cs-btn-secondary">Update Password</button>
                </div>
            </form>
        </div>
    </div>
@endsection
