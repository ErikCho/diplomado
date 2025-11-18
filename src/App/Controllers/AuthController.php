<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;

class AuthController
{
    public function login($username, $password)
    {
        if (Database::validateUser($username, $password)) {
            Auth::login($username);
            return true;
        }
        return false;
    }

    public function logout()
    {
        Auth::logout();
    }

    public function checkAuth()
    {
        return Auth::check();
    }

    public function getUser()
    {
        return Auth::getUser();
    }
}