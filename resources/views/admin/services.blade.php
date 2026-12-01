@extends('layouts.admin')

@section('title', 'Services — Admin Workspace')
@section('breadcrumb', 'Services')

@section('header_actions')
    <button type="button" data-modal-open="create-service-modal" class="cs-btn-primary text-xs">+ Add Service</button>
@endsection

@section('content')
    <div class="space-y-6 max-w-7xl">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-zinc-950">Commercial Services</h1>
            <p class="text-sm text-zinc-500">Manage supply, logistics, and procurement service capabilities shown on the public website.</p>
        </div>

        <form method="GET" action="{{ route('admin.services.index') }}" class="cs-card p-4 flex gap-3">
            <input type="search" name="q" value="{{ $search }}" placeholder="Search services..." class="cs-input max-w-md">
            <button type="submit" class="cs-btn-secondary">Filter</button>
            @if($search !== '')
                <a href="{{ route('admin.services.index') }}" class="cs-btn-secondary">Reset</a>
            @endif
        </form>

        <div class="cs-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-zinc-50 border-b border-zinc-200 text-xs text-zinc-500">
                        <tr>
                            <th class="text-left font-medium px-5 py-3">Service</th>
                            <th class="text-left font-medium px-5 py-3">Features</th>
                            <th class="text-left font-medium px-5 py-3">Status</th>
                            <th class="text-right font-medium px-5 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @forelse($services as $service)
                            <tr class="hover:bg-zinc-50/70">
                                <td class="px-5 py-3 max-w-sm">
                                    <p class="font-medium text-zinc-950">{{ $service->title }}</p>
                                    <p class="text-xs text-zinc-500 line-clamp-2">{{ $service->description }}</p>
                                </td>
                                <td class="px-5 py-3">
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach($service->feature_list as $feat)
                                            <span class="rounded-md bg-zinc-100 px-2 py-0.5 text-[11px] text-zinc-700">{{ $feat }}</span>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-5 py-3">
                                    <form method="POST" action="{{ route('admin.services.toggle', $service) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-flex rounded-full border px-2.5 py-0.5 text-[11px] font-medium {{ $service->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-zinc-100 text-zinc-600 border-zinc-200' }}">
                                            {{ $service->is_active ? 'Active' : 'Hidden' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-5 py-3 text-right whitespace-nowrap">
                                    <button type="button" data-modal-open="edit-service-{{ $service->id }}" class="text-xs font-medium text-zinc-700 hover:text-zinc-950 mr-3">Edit</button>
                                    <form method="POST" action="{{ route('admin.services.destroy', $service) }}" class="inline" onsubmit="return confirm('Delete this service?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-red-600 hover:text-red-800">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-10 text-center text-xs text-zinc-500">No services configured.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @foreach($services as $service)
        <div id="edit-service-{{ $service->id }}" data-modal class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-zinc-950/60">
            <div class="cs-card w-full max-w-lg p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-zinc-200 pb-3">
                    <h2 class="text-base font-semibold text-zinc-950">Edit Service</h2>
                    <button type="button" data-modal-close class="text-xs font-medium text-zinc-500 hover:text-zinc-950">Close</button>
                </div>
                <form method="POST" action="{{ route('admin.services.update', $service) }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Service Title *</label>
                        <input name="title" type="text" required value="{{ $service->title }}" class="cs-input">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Description</label>
                        <textarea name="description" rows="3" class="cs-input">{{ $service->description }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Key Features (comma separated)</label>
                        <input name="features" type="text" value="{{ $service->features }}" class="cs-input">
                    </div>
                    <label class="flex items-center gap-2 text-xs text-zinc-700">
                        <input type="checkbox" name="is_active" value="1" @checked($service->is_active) class="rounded border-zinc-300">
                        <span>Active on website</span>
                    </label>
                    <div class="flex justify-end gap-2 pt-2 border-t border-zinc-100">
                        <button type="button" data-modal-close class="cs-btn-secondary">Cancel</button>
                        <button type="submit" class="cs-btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

    <div id="create-service-modal" data-modal class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-zinc-950/60">
        <div class="cs-card w-full max-w-lg p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-zinc-200 pb-3">
                <h2 class="text-base font-semibold text-zinc-950">Add Service</h2>
                <button type="button" data-modal-close class="text-xs font-medium text-zinc-500 hover:text-zinc-950">Close</button>
            </div>
            <form method="POST" action="{{ route('admin.services.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-zinc-700 mb-1">Service Title *</label>
                    <input name="title" type="text" required class="cs-input">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-700 mb-1">Description</label>
                    <textarea name="description" rows="3" class="cs-input"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-700 mb-1">Key Features (comma separated)</label>
                    <input name="features" type="text" placeholder="Same-day Addis Dispatch, COA Included, Volume Pricing" class="cs-input">
                </div>
                <label class="flex items-center gap-2 text-xs text-zinc-700">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-zinc-300">
                    <span>Publish immediately</span>
                </label>
                <div class="flex justify-end gap-2 pt-2 border-t border-zinc-100">
                    <button type="button" data-modal-close class="cs-btn-secondary">Cancel</button>
                    <button type="submit" class="cs-btn-primary">Create Service</button>
                </div>
            </form>
        </div>
    </div>
@endsection
