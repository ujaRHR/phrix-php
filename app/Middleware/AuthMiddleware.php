<?php

namespace App\Middleware;

use Core\Logger;

class AuthMiddleware
{
    public static function handle($request, $response, $next)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // shortcut: session presence only; add CSRF/role checks when needed
        if (empty($_SESSION['user_id'])) {

            Logger::info('Unauthorized Access');

            return $response->json([
                'status' => 'error',
                'message' => 'Unauthorized, please login and try again',
            ], 401);
        }

        // Pass to next
        return $next();
    }
}
