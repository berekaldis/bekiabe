@extends('layouts.admin')

@section('title', 'Products — Admin Workspace')
@section('breadcrumb', 'Products')

@section('header_actions')
    <button type="button" data-modal-open="create-product-modal" class="cs-btn-primary text-xs">+ Add Product</button>
@endsection

@section('content')
    <div class="space-y-6 max-w-7xl">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-zinc-950">Product Catalog</h1>
                <p class="text-sm text-zinc-500">Manage wholesale pricing (ETB), stock counts, product photos, and visibility.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <a href="{{ route('admin.products.index') }}" class="rounded-full border px-3 py-1 font-medium {{ $status === '' ? 'bg-zinc-900 text-white border-zinc-900' : 'bg-white text-zinc-700 border-zinc-200 hover:bg-zinc-50' }}">
                    All
                </a>
                <a href="{{ route('admin.products.index', ['status' => 'out']) }}" class="rounded-full border px-3 py-1 font-semibold {{ $status === 'out' ? 'bg-red-600 text-white border-red-600' : ($outOfStockCount > 0 ? 'bg-red-50 text-red-700 border-red-300 hover:bg-red-100' : 'bg-white text-zinc-600 border-zinc-200 hover:bg-zinc-50') }}">
                    Out of Stock (0): {{ $outOfStockCount }}
                </a>
                <a href="{{ route('admin.products.index', ['status' => 'low']) }}" class="rounded-full border px-3 py-1 font-semibold {{ $status === 'low' ? 'bg-amber-600 text-white border-amber-600' : ($lowStockCount > 0 ? 'bg-amber-50 text-amber-800 border-amber-300 hover:bg-amber-100' : 'bg-white text-zinc-600 border-zinc-200 hover:bg-zinc-50') }}">
                    Low Stock (&lt;10): {{ $lowStockCount }}
                </a>
            </div>
        </div>

        <!-- Filters -->
        <form method="GET" action="{{ route('admin.products.index') }}" class="cs-card p-4 grid grid-cols-1 sm:grid-cols-12 gap-3">
            <div class="sm:col-span-5">
                <input type="search" name="q" value="{{ $search }}" placeholder="Search product name or description..." class="cs-input">
            </div>
            <div class="sm:col-span-3">
                <select name="category" class="cs-input">
                    <option value="all">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2">
                <select name="status" class="cs-input">
                    <option value="">All Status</option>
                    <option value="active" @selected($status === 'active')>Active</option>
                    <option value="inactive" @selected($status === 'inactive')>Hidden</option>
                    <option value="out" @selected($status === 'out')>Out of Stock (0)</option>
                    <option value="low" @selected($status === 'low')>Low Stock (&lt;10)</option>
                </select>
            </div>
            <div class="sm:col-span-2 flex gap-2">
                <button type="submit" class="cs-btn-secondary flex-1">Filter</button>
                @if($search !== '' || ($category !== '' && $category !== 'all') || $status !== '')
                    <a href="{{ route('admin.products.index') }}" class="cs-btn-secondary">Reset</a>
                @endif
            </div>
        </form>

        <!-- Products Table -->
        <div class="cs-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-zinc-50 border-b border-zinc-200 text-xs text-zinc-500">
                        <tr>
                            <th class="text-left font-medium px-4 py-3">Product</th>
                            <th class="text-left font-medium px-4 py-3">Category</th>
                            <th class="text-left font-medium px-4 py-3">Price (ETB)</th>
                            <th class="text-left font-medium px-4 py-3">Stock</th>
                            <th class="text-left font-medium px-4 py-3">Status</th>
                            <th class="text-right font-medium px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @forelse($products as $product)
                            <tr class="hover:bg-zinc-50/70">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="h-10 w-10 rounded-md object-cover border border-zinc-200 bg-zinc-100 shrink-0">
                                        <div class="min-w-0 max-w-xs">
                                            <p class="font-medium text-zinc-950 truncate">{{ $product->name }}</p>
                                            <p class="text-xs text-zinc-500 truncate">{{ $product->description }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-xs text-zinc-700">{{ $product->category }}</td>
                                <td class="px-4 py-3 font-medium text-zinc-900">{{ $product->formatted_price }}</td>
                                <td class="px-4 py-3 text-xs whitespace-nowrap">
                                    @if($product->isOutOfStock())
                                        <div class="inline-flex items-center gap-1.5">
                                            <span class="inline-flex items-center gap-1 rounded-full border border-red-300 bg-red-50 px-2.5 py-0.5 text-[11px] font-bold text-red-700">
                                                Out of Stock (0 {{ $product->unit }})
                                            </span>
                                            <button type="button" data-modal-open="edit-product-{{ $product->id }}" class="text-[11px] font-semibold text-red-700 underline hover:text-red-900">Restock</button>
                                        </div>
                                    @elseif($product->isLowStock())
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-300 bg-amber-50 px-2.5 py-0.5 text-[11px] font-bold text-amber-800">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-600 animate-ping"></span>
                                            Warning: {{ $product->stock_quantity }} {{ $product->unit }}
                                        </span>
                                    @else
                                        <span class="text-zinc-700 font-medium">{{ $product->stock_quantity }} {{ $product->unit }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <form method="POST" action="{{ route('admin.products.toggle', $product) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-flex rounded-full border px-2.5 py-0.5 text-[11px] font-medium {{ $product->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-zinc-100 text-zinc-600 border-zinc-200' }}">
                                            {{ $product->is_active ? 'Active' : 'Hidden' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <button type="button" data-modal-open="edit-product-{{ $product->id }}" class="text-xs font-medium text-zinc-700 hover:text-zinc-950 mr-3">Edit</button>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="inline" onsubmit="return confirm('Delete this product?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-red-600 hover:text-red-800">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-10 text-center text-xs text-zinc-500">No products found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Edit Product Modals -->
    @foreach($products as $product)
        <div id="edit-product-{{ $product->id }}" data-modal class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-zinc-950/60">
            <div class="cs-card w-full max-w-lg p-6 space-y-4 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between border-b border-zinc-200 pb-3">
                    <h2 class="text-base font-semibold text-zinc-950">Edit Product</h2>
                    <button type="button" data-modal-close class="text-xs font-medium text-zinc-500 hover:text-zinc-950">Close</button>
                </div>
                <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Product Name *</label>
                        <input name="name" type="text" required value="{{ $product->name }}" class="cs-input">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1">Category *</label>
                            <input name="category" type="text" required value="{{ $product->category }}" class="cs-input">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1">Unit *</label>
                            <input name="unit" type="text" required value="{{ $product->unit }}" class="cs-input">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1">Price (ETB) *</label>
                            <input name="price" type="number" step="0.01" min="0" required value="{{ $product->price }}" class="cs-input">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1">Stock Quantity</label>
                            <input name="stock_quantity" type="number" min="0" value="{{ $product->stock_quantity }}" class="cs-input">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Description</label>
                        <textarea name="description" rows="3" class="cs-input">{{ $product->description }}</textarea>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1">Replace Photo</label>
                            <input name="image" type="file" accept="image/*" class="text-xs text-zinc-600">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 mb-1">Or Image Path</label>
                            <input name="image_path" type="text" value="{{ $product->image }}" class="cs-input">
                        </div>
                    </div>
                    <label class="flex items-center gap-2 text-xs text-zinc-700">
                        <input type="checkbox" name="is_active" value="1" @checked($product->is_active) class="rounded border-zinc-300">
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

    <!-- Create Product Modal -->
    <div id="create-product-modal" data-modal class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-zinc-950/60">
        <div class="cs-card w-full max-w-lg p-6 space-y-4 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between border-b border-zinc-200 pb-3">
                <h2 class="text-base font-semibold text-zinc-950">Add New Product</h2>
                <button type="button" data-modal-close class="text-xs font-medium text-zinc-500 hover:text-zinc-950">Close</button>
            </div>
            <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-zinc-700 mb-1">Product Name *</label>
                    <input name="name" type="text" required placeholder="e.g. Premium Cocoa Powder" class="cs-input">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Category *</label>
                        <input name="category" type="text" required placeholder="Bakery, Dairy, Oils..." class="cs-input">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Unit *</label>
                        <input name="unit" type="text" required placeholder="kg, liter, carton" class="cs-input">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Price (ETB) *</label>
                        <input name="price" type="number" step="0.01" min="0" required class="cs-input">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-zinc-700 mb-1">Initial Stock</label>
                        <input name="stock_quantity" type="number" min="0" value="50" class="cs-input">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-700 mb-1">Description</label>
                    <textarea name="description" rows="3" class="cs-input"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-700 mb-1">Product Image</label>
                    <input name="image" type="file" accept="image/*" class="text-xs text-zinc-600">
                </div>
                <label class="flex items-center gap-2 text-xs text-zinc-700">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-zinc-300">
                    <span>Publish immediately</span>
                </label>
                <div class="flex justify-end gap-2 pt-2 border-t border-zinc-100">
                    <button type="button" data-modal-close class="cs-btn-secondary">Cancel</button>
                    <button type="submit" class="cs-btn-primary">Create Product</button>
                </div>
            </form>
        </div>
    </div>
@endsection
