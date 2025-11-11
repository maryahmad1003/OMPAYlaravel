<?php

/**
 * @OA\Info(
 *     title="OMPAY API",
 *     version="1.0.0",
 *     description="Documentation de l'API OMPAY"
 * )
 *
 * @OA\Server(url="http://127.0.0.1:8000/", description="Local")
 * @OA\Server(url="https://ompaylaravel-1.onrender.com/", description="Production")
 */

/**
 * Un endpoint minimal pour satisfaire swagger-php (au moins un PathItem requis)
 *
 * @OA\Get(
 *     path="/",
 *     tags={"Default"},
 *     summary="Root endpoint",
 *     @OA\Response(response=200, description="OK")
 * )
 */

// Fichier uniquement pour annotations OpenAPI. Pas de code PHP exécutif requis.
