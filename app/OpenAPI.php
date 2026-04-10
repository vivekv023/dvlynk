<?php

/**
 * @OA\OpenAPI(
 *      @OA\Info(
 *          title="Digital VCard API",
 *          version="1.0.0",
 *          description="API for Digital Visiting Card SaaS Platform"
 *      ),
 *      @OA\Server(
 *          url="/api/v1",
 *          description="API v1 Server"
 *      ),
 *      @OA\SecurityScheme(
 *          securityScheme="sanctum",
 *          type="http",
 *          scheme="bearer",
 *          bearerFormat="JWT"
 *      )
 * )
 *
 * @OA\PathItem(
 *      path="/api/v1"
 * )
 */
