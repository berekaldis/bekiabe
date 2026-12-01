<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PartnerController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $type = trim((string) $request->query('type', 'all'));

        $query = Partner::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($type !== '' && $type !== 'all' && array_key_exists($type, Partner::TYPES)) {
            $query->where('type', $type);
        }

        $partners = $query->orderBy('id')->get();
        $types = Partner::TYPES;

        return view('admin.partners', compact('partners', 'types', 'search', 'type'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(array_keys(Partner::TYPES))],
            'description' => ['nullable', 'string', 'max:2000'],
            'website' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'file', 'mimes:svg,png,jpg,jpeg,webp', 'max:2048'],
            'logo_path' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $logoPath = trim((string) ($validated['logo_path'] ?? ''));
        if ($request->hasFile('logo')) {
            $logoPath = $this->storeLogo($request->file('logo'), $validated['name']);
        }

        $partner = Partner::create([
            'name' => $validated['name'],
            'type' => $validated['type'],
            'description' => $validated['description'] ?? '',
            'website' => $validated['website'] ?? '',
            'logo' => $logoPath ?: null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.partners.index')
            ->with('success', "Partner \"{$partner->name}\" added.");
    }

    public function update(Request $request, Partner $partner): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(array_keys(Partner::TYPES))],
            'description' => ['nullable', 'string', 'max:2000'],
            'website' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'file', 'mimes:svg,png,jpg,jpeg,webp', 'max:2048'],
            'logo_path' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $logoPath = $partner->logo;
        if ($request->hasFile('logo')) {
            $logoPath = $this->storeLogo($request->file('logo'), $validated['name']);
        } elseif (! empty($validated['logo_path'])) {
            $logoPath = trim((string) $validated['logo_path']);
        }

        $partner->update([
            'name' => $validated['name'],
            'type' => $validated['type'],
            'description' => $validated['description'] ?? '',
            'website' => $validated['website'] ?? '',
            'logo' => $logoPath,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.partners.index')
            ->with('success', "Partner \"{$partner->name}\" updated.");
    }

    public function toggle(Partner $partner): RedirectResponse
    {
        $partner->update(['is_active' => ! $partner->is_active]);

        return redirect()->route('admin.partners.index')
            ->with('success', "Partner \"{$partner->name}\" visibility updated.");
    }

    public function destroy(Partner $partner): RedirectResponse
    {
        $name = $partner->name;
        $partner->delete();

        return redirect()->route('admin.partners.index')
            ->with('success', "Partner \"{$name}\" deleted.");
    }

    private function storeLogo(\Illuminate\Http\UploadedFile $file, string $name): string
    {
        $dir = public_path('images/partners');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
        $filename = Str::slug($name).'-'.time().'.'.$ext;
        $file->move($dir, $filename);

        return 'images/partners/'.$filename;
    }
}
