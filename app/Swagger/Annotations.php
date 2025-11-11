<?php

/**
 * @OA\Info(
 *     title="OMPAY API",
 *     version="1.0.0",
 *     description="Documentation de l'API OMPAY - Plateforme de gestion des comptes et transactions"
 * )
 *
 * @OA\Server(url="http://127.0.0.1:8000/", description="Local")
 * @OA\Server(url="https://ompaylaravel-1.onrender.com/", description="Production")
 */

/**
 * CREATE ACCOUNT ENDPOINT
 *
 * @OA\Post(
 *     path="/api/accounts",
 *     tags={"Accounts"},
 *     summary="Créer un nouveau compte",
 *     description="Créer un nouveau compte bancaire pour l'utilisateur authentifié",
 *     security={{"sanctum":{}}},
 *     @OA\RequestBody(
 *         required=true,
 *         description="Données du compte à créer",
 *         @OA\JsonContent(
 *             required={"account_number", "account_type", "currency"},
 *             @OA\Property(property="account_number", type="string", description="Numéro de compte unique"),
 *             @OA\Property(property="account_type", type="string", enum={"savings", "checking"}, description="Type de compte"),
 *             @OA\Property(property="currency", type="string", enum={"USD", "EUR", "XOF"}, description="Devise du compte"),
 *             @OA\Property(property="balance", type="number", format="float", description="Solde initial")
 *         )
 *     ),
 *     @OA\Response(
 *         response=201,
 *         description="Compte créé avec succès",
 *         @OA\JsonContent(
 *             @OA\Property(property="id", type="string", description="ID du compte"),
 *             @OA\Property(property="account_number", type="string"),
 *             @OA\Property(property="account_type", type="string"),
 *             @OA\Property(property="currency", type="string"),
 *             @OA\Property(property="balance", type="number"),
 *             @OA\Property(property="created_at", type="string", format="date-time")
 *         )
 *     ),
 *     @OA\Response(
 *         response=400,
 *         description="Erreur lors de la création du compte",
 *         @OA\JsonContent(
 *             @OA\Property(property="error", type="string")
 *         )
 *     )
 * )
 */

/**
 * LIST TRANSACTIONS ENDPOINT
 *
 * @OA\Get(
 *     path="/api/transactions",
 *     tags={"Transactions"},
 *     summary="Lister les transactions de l'utilisateur",
 *     description="Récupérer la liste de toutes les transactions associées à l'utilisateur authentifié",
 *     security={{"sanctum":{}}},
 *     @OA\Response(
 *         response=200,
 *         description="Liste des transactions récupérée avec succès",
 *         @OA\JsonContent(
 *             type="array",
 *             @OA\Items(
 *                 @OA\Property(property="id", type="string", description="ID de la transaction"),
 *                 @OA\Property(property="from_account_id", type="string", description="ID du compte source"),
 *                 @OA\Property(property="to_account_id", type="string", description="ID du compte destination"),
 *                 @OA\Property(property="amount", type="number", format="float", description="Montant de la transaction"),
 *                 @OA\Property(property="type", type="string", enum={"transfer", "payment"}, description="Type de transaction"),
 *                 @OA\Property(property="status", type="string", enum={"pending", "completed", "failed"}, description="Statut"),
 *                 @OA\Property(property="description", type="string", description="Description"),
 *                 @OA\Property(property="created_at", type="string", format="date-time")
 *             )
 *         )
 *     ),
 *     @OA\Response(response=401, description="Non authentifié")
 * )
 */

/**
 * Security scheme definition
 *
 * @OA\SecurityScheme(
 *     type="http",
 *     name="sanctum",
 *     in="header",
 *     scheme="bearer",
 *     bearerFormat="token",
 *     description="Laravel Sanctum Bearer Token"
 * )
 */

// Fichier uniquement pour annotations OpenAPI. Pas de code PHP exécutif requis.
