<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function index(Request $request): View
    {
        $status = trim((string) $request->query('status', 'all'));
        $search = trim((string) $request->query('q', ''));

        $query = ContactInquiry::query();

        if (in_array($status, ['pending', 'processing', 'completed'], true)) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('company', 'like', "%{$search}%")
                    ->orWhere('service', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $inquiries = $query->orderByDesc('created_at')->orderByDesc('id')->get();

        $counts = [
            'all' => ContactInquiry::count(),
            'pending' => ContactInquiry::where('status', 'pending')->count(),
            'processing' => ContactInquiry::where('status', 'processing')->count(),
            'completed' => ContactInquiry::where('status', 'completed')->count(),
        ];

        return view('admin.inquiries', compact('inquiries', 'counts', 'status', 'search'));
    }

    public function updateStatus(Request $request, ContactInquiry $inquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'processing', 'completed'])],
        ]);

        $inquiry->update(['status' => $validated['status']]);

        return redirect()->route('admin.inquiries.index', $request->only('status', 'q'))
            ->with('success', "Inquiry from \"{$inquiry->name}\" marked as {$validated['status']}.");
    }

    public function destroy(ContactInquiry $inquiry): RedirectResponse
    {
        $name = $inquiry->name;
        $inquiry->delete();

        return redirect()->route('admin.inquiries.index')
            ->with('success', "Inquiry from \"{$name}\" deleted.");
    }
}
