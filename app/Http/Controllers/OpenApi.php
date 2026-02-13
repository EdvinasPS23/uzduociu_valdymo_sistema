<?php

/**
 * @OA\Info(
 *     title="Uzduociu valdymo sistema API",
 *     version="1.0.0",
 *     description="REST API su autentifikacija (Sanctum), autorizacija (Policy), XML eksportu ir testais."
 * )
 *
 * @OA\Server(
 *     url="http://127.0.0.1:8000",
 *     description="Local server"
 * )
 *
 * @OA\Get(
 *     path="/api/swagger-ping",
 *     tags={"Swagger"},
 *     summary="Swagger ping",
 *     @OA\Response(response=200, description="OK")
 * )
 */
