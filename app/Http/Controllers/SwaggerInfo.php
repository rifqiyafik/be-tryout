<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Oxerity Tryout API',
    description: 'Dokumentasi API platform Oxerity Tryout'
)]
#[OA\Server(
    url: 'http://localhost:8000',
    description: 'API Server Utama'
)]
#[OA\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    name: 'Authorization',
    in: 'header',
    scheme: 'bearer',
    bearerFormat: 'JWT'
)]
class SwaggerInfo
{
}
