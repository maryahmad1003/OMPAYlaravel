<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Services\AccountService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AccountController extends Controller
{
    protected $accountService;

    public function __construct(AccountService $accountService)
    {
        $this->accountService = $accountService;
    }

    public function index(Request $request): JsonResponse
    {
        $accounts = $this->accountService->getUserAccounts($request->user()->id);
        return response()->json($accounts);
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $account = $this->accountService->createAccount($request->all());
            return response()->json($account, 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function show(string $id): JsonResponse
    {
        try {
            $account = $this->accountService->findById($id);
            return response()->json($account);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Account not found'], 404);
        }
    }

    public function balance(string $id): JsonResponse
    {
        try {
            $balance = $this->accountService->getAccountBalance($id);
            return response()->json(['balance' => $balance]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Account not found'], 404);
        }
    }
}