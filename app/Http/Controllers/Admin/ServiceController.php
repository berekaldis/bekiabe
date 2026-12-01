<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $query = Service::query();
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('features', 'like', "%{$search}%");
            });
        }

        $services = $query->orderBy('id')->get();

        return view('admin.services', compact('services', 'search'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'features' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $features = collect(preg_split('/[\r\n,]+/', (string) ($validated['features'] ?? '')))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->implode(', ');

        $service = Service::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? '',
            'icon' => '',
            'features' => $features,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.services.index')
            ->with('success', "Service \"{$service->title}\" created.");
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'features' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $features = collect(preg_split('/[\r\n,]+/', (string) ($validated['features'] ?? '')))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->implode(', ');

        $service->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? '',
            'features' => $features,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.services.index')
            ->with('success', "Service \"{$service->title}\" updated.");
    }

    public function toggle(Service $service): RedirectResponse
    {
        $service->update(['is_active' => ! $service->is_active]);

        return redirect()->route('admin.services.index')
            ->with('success', "Service \"{$service->title}\" status updated.");
    }

    public function destroy(Service $service): RedirectResponse
    {
        $title = $service->title;
        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', "Service \"{$title}\" removed.");
    }
}
