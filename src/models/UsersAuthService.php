<?php

namespace src\models;

class UsersAuthService
{
    public static function createToken(User $user)
    {
        $token = $user->getId() . ':' . $user->getAuthToken();
        setcookie('token', $token, 0, '/', '', false, true);
    }
    public static function getUserByToken(): ?User
    {
        $token = $_COOKIE['token'] ?? '';
        if (empty($token)) {
            return null;
        }
        [$userId, $authToken] = explode(':', $token, 2);

        $user = User::getById((int) $userId);

        if ($user === null) {
            return null;
        }

        if ($user->getAuthToken() !== $authToken) {
            return null;
        }

        return $user;
    }

    public static function getUserByAuthBasic(): ?User
    {
        $login = $_SERVER['PHP_AUTH_USER'] ?? null;
        $password = $_SERVER['PHP_AUTH_PW'] ?? null;

        $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? null;
        if ($login === null && $authHeader !== null) {
            if (stripos($authHeader, 'basic ') === 0) {
                $decoded = base64_decode(substr($authHeader, 6));
                if ($decoded !== false && strpos($decoded, ':') !== false) {
                    [$login, $password] = explode(':', $decoded, 2);
                }
            }
        }

        if (empty($login) || empty($password)) {
            return null;
        }

        
        $user = User::findOneByColumn('nickname', $login);
        if ($user === null) {
            return null;
        }

        if (!password_verify($password, $user->getPasswordHash())) {
            return null;
        }

        return $user;
    }
}
