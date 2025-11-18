<?php
namespace App\Core;

class Auth
{
    public static function startSession()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function login($username)
    {
        self::startSession();
        $_SESSION['user'] = $username;
        $_SESSION['logged_in'] = true;
    }

    public static function logout()
    {
        self::startSession();
        session_destroy();
    }

    public static function check()
    {
        self::startSession();
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    public static function getUser()
    {
        self::startSession();
        return $_SESSION['user'] ?? null;
    }
}