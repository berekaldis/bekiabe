<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CompanyInfo;
use App\Models\ContactInquiry;
use App\Models\Partner;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function company(): JsonResponse
    {
        return response()->json([
            'company' => CompanyInfo::first(),
        ]);
    }

    public function products(?int $id = null): JsonResponse
    {
        if ($id !== null) {
            $product = Product::find($id);
            if (! $product) {
                return response()->json(['error' => 'Product not found'], 404);
            }

            return response()->json($product);
        }

        return response()->json([
            'products' => Product::where('is_active', true)->orderBy('id')->get(),
        ]);
    }

    public function services(?int $id = null): JsonResponse
    {
        if ($id !== null) {
            $service = Service::find($id);
            if (! $service) {
                return response()->json(['error' => 'Service not found'], 404);
            }

            return response()->json($service);
        }

        return response()->json([
            'services' => Service::where('is_active', true)->orderBy('id')->get(),
        ]);
    }

    public function partners(?int $id = null): JsonResponse
    {
        if ($id !== null) {
            $partner = Partner::find($id);
            if (! $partner) {
                return response()->json(['error' => 'Partner not found'], 404);
            }

            return response()->json($partner);
        }

        return response()->json([
            'partners' => Partner::where('is_active', true)->orderBy('id')->get(),
        ]);
    }

    public function storeInquiry(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:100'],
            'company' => ['nullable', 'string', 'max:255'],
            'service' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'min:5', 'max:5000'],
        ]);

        $inquiry = ContactInquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? '',
            'company' => $validated['company'] ?? '',
            'service' => $validated['service'] ?? 'General Inquiry',
            'message' => $validated['message'],
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Inquiry received',
            'inquiry' => $inquiry,
        ], 201);
    }
}
