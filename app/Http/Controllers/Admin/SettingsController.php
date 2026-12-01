<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyInfo;
use App\Models\CompanyStructure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(): View
    {
        $company = CompanyInfo::first();
        $structure = CompanyStructure::orderBy('level')->orderBy('order_index')->get();

        return view('admin.settings', compact('company', 'structure'));
    }

    public function updateCompany(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'established' => ['nullable', 'string', 'max:50'],
            'location' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'string', 'max:255'],
            'motto' => ['nullable', 'string', 'max:255'],
            'vision' => ['nullable', 'string', 'max:2000'],
            'mission' => ['nullable', 'string', 'max:2000'],
            'hours' => ['nullable', 'string', 'max:255'],
        ]);

        $company = CompanyInfo::first();
        if ($company) {
            $company->update($validated);
        } else {
            CompanyInfo::create($validated);
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'Company profile and contact settings saved.');
    }

    public function storeStructure(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'position' => ['required', 'string', 'max:255'],
            'level' => ['required', 'integer', 'min:1', 'max:10'],
            'reports_to' => ['nullable', 'string', 'max:255'],
            'order_index' => ['nullable', 'integer', 'min:0'],
        ]);

        CompanyStructure::create([
            'position' => $validated['position'],
            'level' => $validated['level'],
            'reports_to' => $validated['reports_to'] ?: null,
            'order_index' => $validated['order_index'] ?? 0,
        ]);

        return redirect()->route('admin.settings.index')
            ->with('success', 'Organizational position added.');
    }

    public function destroyStructure(CompanyStructure $structure): RedirectResponse
    {
        $structure->delete();

        return redirect()->route('admin.settings.index')
            ->with('success', 'Organizational position removed.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = Auth::user();
        if (! Hash::check($validated['current_password'], $user->password_hash)) {
            return back()->withErrors(['current_password' => 'Current password does not match.']);
        }

        $user->update([
            'password_hash' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.settings.index')
            ->with('success', 'Administrator password updated.');
    }
}
