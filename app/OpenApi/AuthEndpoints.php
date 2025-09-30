<?php

declare(strict_types=1);

namespace App\OpenApi;

/**
 * Схеми запитів/відповідей для авторизації
 *
 * @OA\Schema(
 *   schema="AuthTokenRequest",
 *   type="object",
 *   required={"email","password","device_name"},
 *   @OA\Property(property="email", type="string", format="email", example="user@example.test"),
 *   @OA\Property(property="password", type="string", example="secret123"),
 *   @OA\Property(property="device_name", type="string", example="swagger")
 * )
 *
 * @OA\Schema(
 *   schema="AuthTokenResponse",
 *   type="object",
 *   @OA\Property(property="token", type="string", example="1|abcdef123...")
 * )
 */
class AuthEndpoints
{
    /**
     * Видати персональний токен (Sanctum). **Без авторизації.**
     *
     * @OA\Post(
     *   path="/api/auth/token",
     *   tags={"Auth"},
     *   summary="Отримати Bearer токен",
     *   @OA\RequestBody(
     *     required=true,
     *     @OA\JsonContent(ref="#/components/schemas/AuthTokenRequest")
     *   ),
     *   @OA\Response(
     *     response=201,
     *     description="Created",
     *     @OA\JsonContent(ref="#/components/schemas/AuthTokenResponse")
     *   ),
     *   @OA\Response(
     *     response=422,
     *     description="Invalid credentials / validation error",
     *     @OA\JsonContent(ref="#/components/schemas/ValidationError")
     *   )
     * )
     */
    public function issueToken(): void {}

    /**
     * Відмінити поточний токен. **Потрібен Bearer.**
     *
     * @OA\Delete(
     *   path="/api/auth/token",
     *   tags={"Auth"},
     *   summary="Відмінити поточний токен",
     *   security={{"BearerToken":{}}},
     *   @OA\Response(response=204, description="No Content"),
     *   @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function revokeToken(): void {}
}
