<?php

/**
 * @OA\Info(
 *     title="Užduočių valdymo sistema API",
 *     version="1.0.0",
 *     description="REST API su autentifikacija (Sanctum), autorizacija (Policy), XML eksportu ir testais."
 * )
 *
 * @OA\Server(
 *     url=L5_SWAGGER_CONST_HOST,
 *     description="Local server"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="Token"
 * )
 *
 * @OA\Get(
 *     path="/api/swagger-ping",
 *     tags={"Swagger"},
 *     summary="Swagger ping (test endpoint)",
 *     @OA\Response(response=200, description="OK")
 * )
 */
