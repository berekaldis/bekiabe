@extends('layouts.admin')

@section('title', 'Partners — Admin Workspace')
@section('breadcrumb', 'Partners')

@section('header_actions')
    <button type="button" data-modal-open="create-partner-modal" class="cs-btn-primary text-xs">+ Add Partner</button>
@endsection

@section('content')
    <div class="space-y-6 max-w-7xl">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-zinc-950">Partner Network</h1>
            <p class="text-sm text-zinc-500">Manage partner logos, business classifications, websites, and public showcase status.</p>
        </div>

        <form method="GET" action="{{ route('admin.partners.index') }}" class="cs-card p-4 grid grid-cols-1 sm:grid-cols-12 gap-3">
            <div class="sm:col-span-6">
                <input type="search" name="q" value="{{ $search }}" placeholder="Search partner name or description..." class="cs-input">
            </div>
            <div class="sm:col-span-4">
                <select name="type" class="cs-input">
                    <option value="all">All Partner Types</option>
                    @foreach($types as $key => $label)
                        <option value="{{ $key }}" @selected($type === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2 flex gap-2">
                <button type="submit" class="cs-btn-secondary flex-1">Filter</button>
                @if($search !== '' || $type !== 'all')
                    <a href="{{ route('admin.partners.index') }}" class="cs-btn-secondary">Reset</a>
                @endif
            </div>
        </form>

        <div class="cs-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-zinc-50 border-b border-zinc-200 text-xs text-zinc-500">
                        <tr>
                            <th class="text-left font-medium px-5 py-3">Partner &amp; Logo</th>
                            <th class="text-left font-medium px-5 py-3">Type</th>
                            <th class="text-left font-medium px-5 py-3">Website</th>
                            <th class="text-left font-medium px-5 py-3">Status</th>
                            <th class="text-right font-medium px-5 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @forelse($partners as $partner)
                            <tr class="hover:bg-zinc-50/70">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="h-10 w-16 rounded-md border border-zinc-200 bg-white flex items-center justify-center p-1 shrink-0">
                                            <img src="{{ $partner->logo_url }}" alt="{{ $partner->name }}" class="max-h-full max-w-full object-contain">
                                        </div>
                                        <div class="min-w-0 max-w-xs">
                                            <p class="font-medium text-zinc-950 truncate">{{ $partner->name }}</p>
                                            <p class="text-xs text-zinc-500 truncate">{{ $partner->description }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-xs text-zinc-700">{{ $partner->type_label }}</td>
                                <td class="px-5 py-3 text-xs text-zinc-600">
                                    @if($partner->safe_website)
                                        <a href="{{ $partner->safe_website }}" target="_blank" rel="noopener noreferrer" class="underline hover:text-zinc-950">{{ $partner->website }}</a>
                                    @else
                                        <span class="text-zinc-400">&mdash;</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3">
                                    <form method="POST" action="{{ route('admin.partners.toggle', $partner) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-flex rounded-full border px-2.5 py-0.5 text-[11px] font-medium {{ $partner->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-zinc-100 text-zinc-600 border-zinc-200' }}">
                                            {{ $partner->is_active ? 'Active' : 'Hidden' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-5 py-3 text-right whitespace-nowrap">
                                    <button type="button" data-modal-open="edit-partner-{{ $partner->id }}" class="text-xs font-medium text-zinc-700 hover:text-zinc-950 mr-3">Edit</button>
                                    <form method="POST" action="{{ route('admin.partners.destroy', $partner) }}" class="inline" onsubmit="return confirm('Remove this partner?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-red-600 hover:text-red-800">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-10 text-center text-xs text-zinc-500">No partners found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @foreach($partners as $partner)
        <div id="edit-partner-{{ $partner->id }}" data-modal class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-zinc-950/60">
            <div class="cs-card w-full max-w-lg p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-zinc-200 pb-3">
                    <h2 class="text-base font-semibold text-zinc-950">Edit Partner</h2>
                    <button type="button" data-modal-close class="text-xs font-medium text-zinc-500 hover:text-zinc-950">Close</button>
                </div>
                <form method="POST" action="{{ route('admin.partners.update', $partner) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Partner Name *</label>
                        <input name="name" type="text" required value="{{ $partner->name }}" class="cs-input">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1">Type *</label>
                            <select name="type" class="cs-input">
                                @foreach($types as $key => $label)
                                    <option value="{{ $key }}" @selected($partner->type === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1">Website</label>
                            <input name="website" type="text" value="{{ $partner->website }}" class="cs-input">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Description</label>
                        <textarea name="description" rows="2" class="cs-input">{{ $partner->description }}</textarea>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1">Upload New Logo</label>
                            <input name="logo" type="file" accept=".svg,.png,.jpg,.jpeg,.webp" class="text-xs text-zinc-600">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1">Or Logo Path</label>
                            <input name="logo_path" type="text" value="{{ $partner->logo }}" class="cs-input">
                        </div>
                    </div>
                    <label class="flex items-center gap-2 text-xs text-zinc-700">
                        <input type="checkbox" name="is_active" value="1" @checked($partner->is_active) class="rounded border-zinc-300">
                        <span>Visible on public website</span>
                    </label>
                    <div class="flex justify-end gap-2 pt-2 border-t border-zinc-100">
                        <button type="button" data-modal-close class="cs-btn-secondary">Cancel</button>
                        <button type="submit" class="cs-btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

    <div id="create-partner-modal" data-modal class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-zinc-950/60">
        <div class="cs-card w-full max-w-lg p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-zinc-200 pb-3">
                <h2 class="text-base font-semibold text-zinc-950">Add Partner</h2>
                <button type="button" data-modal-close class="text-xs font-medium text-zinc-500 hover:text-zinc-950">Close</button>
            </div>
            <form method="POST" action="{{ route('admin.partners.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-zinc-700 mb-1">Partner Name *</label>
                    <input name="name" type="text" required class="cs-input">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Type *</label>
                        <select name="type" class="cs-input">
                            @foreach($types as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Website</label>
                        <input name="website" type="text" placeholder="https://..." class="cs-input">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-700 mb-1">Description</label>
                    <textarea name="description" rows="2" class="cs-input"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-700 mb-1">Partner Logo (SVG/PNG/JPG)</label>
                    <input name="logo" type="file" accept=".svg,.png,.jpg,.jpeg,.webp" class="text-xs text-zinc-600">
                </div>
                <label class="flex items-center gap-2 text-xs text-zinc-700">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-zinc-300">
                    <span>Publish immediately</span>
                </label>
                <div class="flex justify-end gap-2 pt-2 border-t border-zinc-100">
                    <button type="button" data-modal-close class="cs-btn-secondary">Cancel</button>
                    <button type="submit" class="cs-btn-primary">Create Partner</button>
                </div>
            </form>
        </div>
    </div>
@endsection
