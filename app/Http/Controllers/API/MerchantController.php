<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Services\MerchantService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MerchantController extends Controller
{
    protected $merchantService;

    public function __construct(MerchantService $merchantService)
    {
        $this->merchantService = $merchantService;
    }

    public function index(): JsonResponse
    {
        $merchants = $this->merchantService->getAllActiveMerchants();
        return response()->json($merchants);
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $merchant = $this->merchantService->createMerchant($request->all());
            return response()->json($merchant, 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function show(string $id): JsonResponse
    {
        try {
            $merchant = $this->merchantService->getMerchantDetails($id);
            return response()->json($merchant);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Merchant not found'], 404);
        }
    }

    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $merchant = $this->merchantService->updateMerchant($id, $request->all());
            return response()->json($merchant);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function destroy(string $id): JsonResponse
    {
        try {
            $this->merchantService->deleteMerchant($id);
            return response()->json(null, 204);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }
}