<?php
require_once(__DIR__.'/../Services/Session.php');

class CSRF
{

    function __construct()
    {
        Session::start();
    }

   public static function generateCsrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function csrfField(): string
    {
        return '<input type="hidden" name="csrf_token" value="' .
            htmlspecialchars(Self::generateCsrfToken(), ENT_QUOTES, 'UTF-8') .
            '">';
    }


    public static function validateCsrfToken(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed');
        }

        $token = $_POST['csrf_token'] ?? '';

        if (
            !is_string($token) ||
            !isset($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            http_response_code(403);
            exit('CSRF validation failed');
        }
    }
    
}

$csrf = new CSRF();
