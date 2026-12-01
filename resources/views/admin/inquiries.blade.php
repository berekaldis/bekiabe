@extends('layouts.admin')

@section('title', 'Inquiries — Admin Workspace')
@section('breadcrumb', 'Inquiries')

@section('content')
    <div class="space-y-6 max-w-7xl">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-zinc-950">Customer Inquiries</h1>
            <p class="text-sm text-zinc-500">Track quotation requests, commercial leads, and follow-up status.</p>
        </div>

        <!-- Tabs + Search -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="inline-flex rounded-lg border border-zinc-200 bg-white p-1 gap-1 w-fit">
                @foreach(['all' => 'All', 'pending' => 'Pending', 'processing' => 'Processing', 'completed' => 'Completed'] as $key => $label)
                    <a href="{{ route('admin.inquiries.index', array_filter(['status' => $key, 'q' => $search])) }}"
                       class="rounded-md px-3 py-1.5 text-xs font-medium transition-colors {{ $status === $key ? 'bg-zinc-900 text-white' : 'text-zinc-600 hover:text-zinc-950' }}">
                        {{ $label }} ({{ $counts[$key] ?? 0 }})
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('admin.inquiries.index') }}" class="flex gap-2">
                <input type="hidden" name="status" value="{{ $status }}">
                <input type="search" name="q" value="{{ $search }}" placeholder="Search name, company, message..." class="cs-input w-64">
                <button type="submit" class="cs-btn-secondary">Search</button>
            </form>
        </div>

        <div class="cs-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-zinc-50 border-b border-zinc-200 text-xs text-zinc-500">
                        <tr>
                            <th class="text-left font-medium px-5 py-3">Sender</th>
                            <th class="text-left font-medium px-5 py-3">Topic &amp; Message</th>
                            <th class="text-left font-medium px-5 py-3">Status</th>
                            <th class="text-right font-medium px-5 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @forelse($inquiries as $inq)
                            <tr class="hover:bg-zinc-50/70 align-top">
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <p class="font-medium text-zinc-950">{{ $inq->name }}</p>
                                    <p class="text-xs text-zinc-500">{{ $inq->email }}</p>
                                    @if($inq->phone)
                                        <p class="text-xs text-zinc-500">{{ $inq->phone }}</p>
                                    @endif
                                    @if($inq->company)
                                        <p class="text-[11px] font-medium text-zinc-700 mt-0.5">{{ $inq->company }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 max-w-lg">
                                    <p class="text-xs font-semibold text-zinc-800">{{ $inq->service ?: 'General Inquiry' }}</p>
                                    <p class="text-xs text-zinc-600 mt-1 whitespace-pre-line">{{ $inq->message }}</p>
                                    <p class="text-[11px] text-zinc-400 mt-1.5">{{ $inq->created_at?->format('Y-m-d H:i') }}</p>
                                </td>
                                <td class="px-5 py-3.5">
                                    <form method="POST" action="{{ route('admin.inquiries.status', $inq) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status_filter" value="{{ $status }}">
                                        <select name="status" onchange="this.form.submit()" class="rounded-md border border-zinc-200 bg-white px-2.5 py-1 text-xs font-medium text-zinc-800">
                                            <option value="pending" @selected($inq->status === 'pending')>Pending</option>
                                            <option value="processing" @selected($inq->status === 'processing')>Processing</option>
                                            <option value="completed" @selected($inq->status === 'completed')>Completed</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <form method="POST" action="{{ route('admin.inquiries.destroy', $inq) }}" onsubmit="return confirm('Delete this inquiry?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-red-600 hover:text-red-800">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-10 text-center text-xs text-zinc-500">No inquiries match this filter.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
