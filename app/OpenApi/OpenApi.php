<?php

declare(strict_types=1);

namespace App\OpenApi;

/**
 * @OA\Info(
 *     version="1.0.0",
 *     title="Tasks API",
 *     description="REST API для управління завданнями (Sanctum Bearer Token)"
 * )
 *
 * @OA\Server(
 *     url=L5_SWAGGER_CONST_HOST,
 *     description="Local"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="BearerToken",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="Token"
 * )
 */
class OpenApi {}
