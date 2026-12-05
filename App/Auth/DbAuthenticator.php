<?php

namespace App\Auth;

use App\Models\User;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\IIdentity;

/**
 * Class DbAuthenticator
 * Overuje používateľov proti tabuľke `users` v databáze. Heslá sa porovnávajú cez password_verify (hash).
 *
 * Čiastočne vygenerované pomocou AI (Claude), upravené.
 *
 * @package App\Auth
 */
class DbAuthenticator extends SessionAuthenticator
{
    protected function authenticate(string $username, string $password): ?IIdentity
    {
        $user = User::findByUsername($username);
        if ($user !== null && password_verify($password, (string)$user->passwordHash)) {
            return new UserIdentity((int)$user->id, (string)$user->name, (string)$user->role);
        }
        return null;
    }

    /**
     * Po úspešnom prihlásení vygeneruje nové ID session (ochrana pred session fixation).
     */
    public function login(string $username, string $password): bool
    {
        $logged = parent::login($username, $password);
        if ($logged) {
            session_regenerate_id(true);
        }
        return $logged;
    }
}
