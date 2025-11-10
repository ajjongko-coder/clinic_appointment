<?php

namespace App\Http\Controllers;

/**
 * @OA\Info(title="Clinic Appointment API", version="1.0.0")
 * @OA\Server(url="http://localhost", description="Local")
 * @OA\SecurityScheme(securityScheme="sanctum", type="http", scheme="bearer", bearerFormat="JWT")
 */
abstract class Controller
{
    // Base controller for Swagger annotations
}
