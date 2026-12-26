<?php

declare(strict_types=1);

require_once __DIR__ . '/_auth.php';

if (empty($_SESSION['user_id'])) {
    authJsonResponse(200, [
        'success' => true,
        'authenticated' => false,
        'csrf_token' => generateCsrfToken(),
    ]);
}

authJsonResponse(200, [
    'success' => true,
    'authenticated' => true,
    'csrf_token' => generateCsrfToken(),
    'user' => $_SESSION['user'] ?? null,
]);