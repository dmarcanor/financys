<?php

/**
 * @OA\Info(
 *     title="Financys API",
 *     version="1.0.0",
 *     description="Personal finance management API for tracking accounts, movements, and transfers",
 *     @OA\Contact(
 *         email="support@financys.com"
 *     )
 * )
 * @OA\Server(
 *     url="http://localhost:8000/api",
 *     description="Local Development Server"
 * )
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     description="JWT Authorization header using the Bearer scheme"
 * )
 */
