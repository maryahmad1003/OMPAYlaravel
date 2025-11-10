<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Services\TransactionService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TransactionController extends Controller
{
    protected $transactionService;

    public function __construct(TransactionService $transactionService)
    {
        $this->transactionService = $transactionService;
    }

    public function transfer(Request $request): JsonResponse
    {
        try {
            $transaction = $this->transactionService->createTransfer($request->all());
            return response()->json($transaction, 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function payment(Request $request): JsonResponse
    {
        try {
            $transaction = $this->transactionService->createPayment($request->all());
            return response()->json($transaction, 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function index(Request $request): JsonResponse
    {
        $userId = $request->user()->id;
        $transactions = $this->transactionService->getUserTransactions($userId);
        return response()->json($transactions);
    }

    public function show(string $id): JsonResponse
    {
        try {
            $transaction = $this->transactionService->getTransactionDetails($id);
            return response()->json($transaction);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Transaction not found'], 404);
        }
    }
}